<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Booking extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'Pending';

    public const STATUS_APPROVED = 'Approved';

    public const STATUS_COMPLETED = 'Completed';

    public const STATUS_CANCELLED = 'Cancelled';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_APPROVED,
        self::STATUS_COMPLETED,
    ];

    /** The only allowed moves: Pending -> Approved -> Completed. */
    private const NEXT_STATUS = [
        self::STATUS_PENDING => self::STATUS_APPROVED,
        self::STATUS_APPROVED => self::STATUS_COMPLETED,
    ];

    // user_id and status are NOT fillable: the server sets them, so a customer
    // cannot book on behalf of someone else or choose their own status.
    protected $fillable = [
        'service_id',
        'booking_date',
        'booking_time',
        'address',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'snapshot' => 'array', 'history' => 'array',
            'booking_date' => 'date:Y-m-d',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(BookingMessage::class);
    }

    /** Old bookings without a named provider follow the existing service assignments. */
    public function scopeForProvider(Builder $query, int $userId): Builder
    {
        return $query->where(fn (Builder $q) => $q->whereNull('bookings.provider_id')->orWhere('bookings.provider_id', $userId))
            ->whereHas('service.approvedProviders', fn (Builder $q) => $q->where('provider_applications.user_id', $userId));
    }

    public function scopeForParticipant(Builder $query, User $user): Builder
    {
        return $query->where(function (Builder $q) use ($user) {
            $q->where('bookings.user_id', $user->id)
                ->orWhere(fn (Builder $provider) => $provider->forProvider($user->id));
            if ($user->isAdmin()) {
                $q->orWhere(fn (Builder $team) => $team->whereNull('bookings.provider_id')
                    ->whereDoesntHave('service.approvedProviders'));
            }
        });
    }

    public function providerUsers(): Collection
    {
        return $this->service->approvedProviders()
            ->when($this->provider_id, fn ($q) => $q->where('provider_applications.user_id', $this->provider_id))
            ->with('user')->get()->pluck('user');
    }

    /** An existing reservation without a provider blocks the service for the whole team. */
    public function scopeReservedFor(Builder $query, Service $service, array $providerIds): Builder
    {
        return $query->whereIn('status', [self::STATUS_PENDING, self::STATUS_APPROVED])
            ->where(function (Builder $busy) use ($service, $providerIds) {
                $busy->where(fn (Builder $q) => $q->where('service_id', $service->id)->whereNull('provider_id'))
                    ->orWhereIn('provider_id', $providerIds);
            });
    }

    public function appointmentTime(): ?string
    {
        if (preg_match('/^(0[1-9]|1[0-2]):[0-5]\d [AP]M$/', $this->booking_time)) {
            return Carbon::createFromFormat('h:i A', $this->booking_time)->format('H:i');
        }

        return preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $this->booking_time) ? $this->booking_time : null;
    }

    public function canCancel(): bool
    {
        if (! in_array($this->status, [self::STATUS_PENDING, self::STATUS_APPROVED], true)
            || ! $this->appointmentTime()) {
            return false;
        }

        $visit = $this->booking_date->copy()->shiftTimezone('Europe/Istanbul')->setTimeFromTimeString($this->appointmentTime());

        return $visit->gte(now()->addDay());
    }

    public function record(User $actor, string $action): void
    {
        $this->history = [...($this->history ?? []), [
            'actor' => $actor->name, 'action' => $action, 'time' => now('Europe/Istanbul')->format('Y-m-d H:i'),
        ]];
    }

    public function canMoveTo(string $status): bool
    {
        return (self::NEXT_STATUS[$this->status] ?? null) === $status;
    }
}
