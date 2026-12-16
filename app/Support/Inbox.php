<?php

namespace App\Support;

use App\Models\BookingMessage;
use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class Inbox
{
    public static function conversations(User $user): Builder
    {
        return DB::table('messages as m')->join('services as s', 's.id', '=', 'm.service_id')
            ->where(function (Builder $q) use ($user) {
                $q->where('m.customer_id', $user->id)->orWhere('s.provider_id', $user->id);
                if ($user->isAdmin()) {
                    $q->orWhereNull('s.provider_id');
                }
            });
    }

    public static function counts(User $user): array
    {
        $bookings = BookingMessage::whereNull('read_at')->where('sender_id', '!=', $user->id)
            ->whereHas('booking', fn ($q) => $q->forParticipant($user))
            ->selectRaw('booking_id, count(*) as unread')->groupBy('booking_id')->pluck('unread', 'booking_id');
        $direct = self::conversations($user)->whereNull('m.read_at')->where('m.sender_id', '!=', $user->id)->count();

        return [
            'notifications' => $user->unreadNotifications()->count(),
            'messages' => $bookings->sum() + $direct,
            'bookings' => $bookings->sum(),
            'direct' => $direct,
            'threads' => $bookings,
        ];
    }
}
