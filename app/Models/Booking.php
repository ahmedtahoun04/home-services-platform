<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function canMoveTo(string $status): bool
    {
        return (self::NEXT_STATUS[$this->status] ?? null) === $status;
    }

    public function canBeCancelledByCustomer(): bool
    {
        if (! in_array($this->status, [self::STATUS_PENDING, self::STATUS_APPROVED], true)) {
            return false;
        }

        $appointment = $this->booking_date->copy()->setTimeFromTimeString(
            date('H:i:s', strtotime($this->booking_time))
        );

        return now()->diffInHours($appointment, false) >= 24;
    }
}
