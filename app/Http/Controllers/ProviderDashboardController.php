<?php

namespace App\\Http\\Controllers;

use App\\Models\\Booking;
use App\\Models\\ProviderApplication;
use Illuminate\\Http\\RedirectResponse;
use Illuminate\\Http\\Request;
use Illuminate\\View\\View;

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

        $bookings = Booking::query()
            ->with(['service', 'user'])
            ->whereHas('service.providers', function ($query) use ($application) {
                $query->where('provider_applications.id', $application->id);
            })
            ->latest('booking_date')
            ->latest('booking_time')
            ->paginate(15);

        $counts = [
            'pending' => (clone $bookings->getCollection())->where('status', Booking::STATUS_PENDING)->count(),
            'approved' => (clone $bookings->getCollection())->where('status', Booking::STATUS_APPROVED)->count(),
            'completed' => (clone $bookings->getCollection())->where('status', Booking::STATUS_COMPLETED)->count(),
        ];

        return view('pages.provider-dashboard', compact('application', 'bookings', 'counts'));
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

        $booking->update(['status' => $validated['status']]);

        return back()->with('success', 'Booking status updated successfully.');
    }
}
