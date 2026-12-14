<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ProviderApplication;
use App\Models\Service;
use App\Models\User;
use App\Notifications\HomelyNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);

        $search = $filters['search'] ?? null;
        $category = $filters['category'] ?? null;

        $services = Service::active()->search($search)->category($category)->orderBy('id')->get();
        $categories = Service::active()->orderBy('category')->distinct()->pluck('category');

        return view('pages.home', compact('services', 'categories', 'search', 'category'));
    }

    public function showService(int $id): View
    {
        $service = Service::active()->findOrFail($id);

        return view('pages.service-details', compact('service'));
    }

    public function myBookings(Request $request): View
    {
        $tab = $request->query('tab', 'upcoming');
        if (! in_array($tab, ['upcoming', 'past', 'cancelled'], true)) {
            $tab = 'upcoming';
        }

        $bookingQuery = Booking::with('service')
            ->where('user_id', $request->user()->id);

        match ($tab) {
            'past' => $bookingQuery->where('status', Booking::STATUS_COMPLETED),
            'cancelled' => $bookingQuery->where('status', Booking::STATUS_CANCELLED),
            default => $bookingQuery->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_APPROVED]),
        };

        $bookings = $bookingQuery->latest('booking_date')
            ->latest('booking_time')
            ->paginate(10)
            ->withQueryString();

        return view('pages.my-bookings', compact('bookings', 'tab'));
    }

    public function cancelBooking(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        if (! $booking->canBeCancelledByCustomer()) {
            return back()->with('error', 'This booking can only be cancelled at least 24 hours before the appointment.');
        }

        $booking->status = Booking::STATUS_CANCELLED;
        $booking->save();
        $booking->load('service');

        // Notify only approved providers assigned to this service.
        $providerIds = ProviderApplication::query()
            ->where('status', ProviderApplication::STATUS_APPROVED)
            ->whereHas('services', fn ($query) => $query->where('services.id', $booking->service_id))
            ->pluck('user_id');

        foreach ($providerIds->unique() as $providerId) {
            $provider = User::find($providerId);
            if ($provider) {
                $provider->notify(new HomelyNotification(
                    'Booking cancelled',
                    'A customer cancelled the '.$booking->service->name.' booking.',
                    route('provider.dashboard'),
                    'booking'
                ));
            }
        }

        return redirect()->route('bookings.view')->with('success', 'Your booking has been cancelled successfully.');
    }
}
