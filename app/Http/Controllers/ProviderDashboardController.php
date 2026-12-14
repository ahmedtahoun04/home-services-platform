<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ProviderApplication;
use App\Notifications\HomelyNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProviderDashboardController extends Controller
{
    private function approvedApplication(int $userId): ProviderApplication
    {
        return ProviderApplication::query()
            ->where('user_id', $userId)
            ->where('status', ProviderApplication::STATUS_APPROVED)
            ->firstOrFail();
    }

    public function index(Request $request): View
    {
        $application = $this->approvedApplication((int) $request->user()->id);

        $bookingQuery = Booking::query()
            ->whereHas('service.providers', function ($query) use ($application) {
                $query->where('provider_applications.id', $application->id);
            });

        $counts = [
            'pending' => (clone $bookingQuery)->where('status', Booking::STATUS_PENDING)->count(),
            'approved' => (clone $bookingQuery)->where('status', Booking::STATUS_APPROVED)->count(),
            'completed' => (clone $bookingQuery)->where('status', Booking::STATUS_COMPLETED)->count(),
            'cancelled' => (clone $bookingQuery)->where('status', Booking::STATUS_CANCELLED)->count(),
        ];

        $statusFilter = $request->query('status');
        if (! in_array($statusFilter, Booking::STATUSES, true)) {
            $statusFilter = null;
        }

        $filteredBookings = clone $bookingQuery;
        if ($statusFilter !== null) {
            $filteredBookings->where('status', $statusFilter);
        }

        $bookings = $filteredBookings->with(['service', 'user'])
            ->withCount(['messages as unread_messages_count' => function ($messageQuery) use ($request) {
                $messageQuery->whereNull('read_at')
                    ->where('sender_id', '!=', $request->user()->id);
            }])
            ->latest('booking_date')
            ->latest('booking_time')
            ->paginate(15)
            ->withQueryString();

        return view('pages.provider-dashboard', compact('application', 'bookings', 'counts', 'statusFilter'));
    }

    public function updateBookingStatus(Request $request, Booking $booking): RedirectResponse
    {
        $application = $this->approvedApplication((int) $request->user()->id);

        abort_unless(
            $application->services()->where('services.id', $booking->service_id)->exists(),
            404
        );

        $validated = $request->validate([
            'status' => ['required', 'in:'.Booking::STATUS_APPROVED.','.Booking::STATUS_COMPLETED],
        ]);

        abort_unless($booking->canMoveTo($validated['status']), 422);

        // Status changes are server-controlled, so persist this guarded field explicitly.
        $booking->forceFill(['status' => $validated['status']])->save();

        $booking->load('service');
        $booking->user->notify(new HomelyNotification(
            'Booking status updated',
            'Your '.$booking->service->name.' booking is now '.$booking->status.'.',
            route('bookings.view'),
            'booking'
        ));

        return back()->with('success', 'Booking status updated successfully.');
    }
}
