<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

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
        self::STATUS_CANCELLED,
    ];

    private const NEXT_STATUS = [
        self::STATUS_PENDING => self::STATUS_APPROVED,
        self::STATUS_APPROVED => self::STATUS_COMPLETED,
    ];

    protected $fillable = [
        'service_id',
        'booking_date',
        'booking_time',
        'address',
        'notes',
    ];

    protected function casts(): array
    {
        return ['booking_date' => 'date:Y-m-d'];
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

    public function canMoveTo(string $status): bool
    {
        return (self::NEXT_STATUS[$this->status] ?? null) === $status;
    }

    public function canBeCancelledByCustomer(): bool
    {
        if (! in_array($this->status, [self::STATUS_PENDING, self::STATUS_APPROVED], true)) {
            return false;
        }

        try {
            $appointment = Carbon::createFromFormat(
                'Y-m-d h:i A',
                $this->booking_date->format('Y-m-d').' '.$this->booking_time,
                'Europe/Istanbul'
            );
        } catch (\Carbon\Exceptions\InvalidFormatException $exception) {
            return false;
        }

        return $appointment !== false && now('Europe/Istanbul')->addHours(24)->lte($appointment);
    }
}
