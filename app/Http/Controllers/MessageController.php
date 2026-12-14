<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingMessage;
use App\Models\ProviderApplication;
use App\Models\User;
use App\Notifications\HomelyNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    private function canAccess(Booking $booking, int $userId): bool
    {
        if ((int) $booking->user_id === $userId) {
            return true;
        }

        return ProviderApplication::query()
            ->where('user_id', $userId)
            ->where('status', ProviderApplication::STATUS_APPROVED)
            ->whereHas('services', fn ($query) => $query->where('services.id', $booking->service_id))
            ->exists();
    }

    public function index(Request $request): View
    {
        $userId = (int) $request->user()->id;

        $bookings = Booking::query()
            ->with(['service', 'user'])
            ->where(function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->orWhereHas('service.providers', function ($providerQuery) use ($userId) {
                        $providerQuery->where('provider_applications.user_id', $userId)
                            ->where('provider_applications.status', ProviderApplication::STATUS_APPROVED);
                    });
            })
            ->withCount('messages')
            ->withCount(['messages as unread_messages_count' => function ($messageQuery) use ($userId) {
                $messageQuery->whereNull('read_at')->where('sender_id', '!=', $userId);
            }])
            ->withMax('messages', 'created_at')
            ->latest('messages_max_created_at')
            ->latest('created_at')
            ->paginate(12);

        return view('pages.messages.index', compact('bookings'));
    }

    public function show(Request $request, Booking $booking): View
    {
        abort_unless($this->canAccess($booking, (int) $request->user()->id), 404);

        $booking->load(['service.providers.user', 'user']);
        $messages = $booking->messages()->with('sender')->oldest()->get();

        $booking->messages()
            ->whereNull('read_at')
            ->where('sender_id', '!=', $request->user()->id)
            ->update(['read_at' => now()]);

        $isProvider = (int) $booking->user_id !== (int) $request->user()->id;
        $conversationPartner = $isProvider
            ? $booking->user->name
            : $booking->service->providers->pluck('user.name')->filter()->unique()->implode(', ');

        return view('pages.messages.show', compact('booking', 'messages', 'isProvider', 'conversationPartner'));
    }

    public function store(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($this->canAccess($booking, (int) $request->user()->id), 404);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:3000', 'regex:/\\S/'],
        ]);

        BookingMessage::create([
            'booking_id' => $booking->id,
            'sender_id' => $request->user()->id,
            'body' => trim($validated['body']),
        ]);

        $recipientIds = $booking->user_id === $request->user()->id
            ? ProviderApplication::query()->where('status', ProviderApplication::STATUS_APPROVED)->whereHas('services', fn ($query) => $query->where('services.id', $booking->service_id))->pluck('user_id')
            : collect([$booking->user_id]);

        foreach ($recipientIds->unique() as $recipientId) {
            $recipient = User::find($recipientId);
            if ($recipient) {
                $recipient->notify(new HomelyNotification(
                    'New booking message',
                    'You received a new message about '.$booking->service->name.'.',
                    route('messages.show', $booking),
                    'message'
                ));
            }
        }

        return redirect()->to(route('messages.show', $booking).'#latest-message');
    }
}