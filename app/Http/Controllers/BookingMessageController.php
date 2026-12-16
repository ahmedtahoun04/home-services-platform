<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingMessage;
use App\Models\User;
use App\Notifications\HomelyNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class BookingMessageController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;
        $bookings = Booking::forParticipant($request->user())
            ->with(['service', 'user'])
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
        abort_unless(Booking::forParticipant($request->user())->whereKey($booking)->exists(), 404);

        $booking->load(['service', 'user']);
        $messages = $booking->messages()->with('sender')->oldest()->get();

        $booking->messages()
            ->whereKey($messages->modelKeys())
            ->whereNull('read_at')
            ->where('sender_id', '!=', $request->user()->id)
            ->update(['read_at' => now()]);

        $isProvider = (int) $booking->user_id !== (int) $request->user()->id;
        $conversationPartner = $isProvider
            ? $booking->user->name
            : ($booking->providerUsers()->pluck('name')->implode(', ') ?: 'Homely team');

        return view('pages.messages.show', compact('booking', 'messages', 'isProvider', 'conversationPartner'));
    }

    public function store(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless(Booking::forParticipant($request->user())->whereKey($booking)->exists(), 404);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:3000', 'regex:/\\S/'],
        ]);

        BookingMessage::create([
            'booking_id' => $booking->id,
            'sender_id' => $request->user()->id,
            'body' => trim($validated['body']),
        ]);

        $recipients = $booking->user_id === $request->user()->id
            ? $booking->providerUsers() : collect([$booking->user]);
        if ($recipients->isEmpty() && ! $booking->provider_id) {
            $recipients = User::where('role', User::ROLE_ADMIN)->get();
        }
        Notification::send($recipients->reject(fn (User $user) => $user->is($request->user())), new HomelyNotification(
            'New booking message', 'You received a new message about '.$booking->service->name.'.',
            route('messages.show', $booking), 'message'
        ));

        return redirect()->to(route('messages.show', $booking).'#latest-message');
    }
}
