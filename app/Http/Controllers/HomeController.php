<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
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
        $bookings = Booking::with('service')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('pages.my-bookings', compact('bookings'));
    }

    public function cancelBooking(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        if (! $booking->canBeCancelledByCustomer()) {
            return back()->with('error', 'This booking can only be cancelled at least 24 hours before the appointment.');
        }

        $booking->status = Booking::STATUS_CANCELLED;
        $booking->save();

        return redirect()->route('bookings.view')->with('success', 'Your booking has been cancelled successfully.');
    }
}
