<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function myBookings(Request $request)
    {
        $bookings = Booking::with('service')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return BookingResource::collection($bookings);
    }

    public function store(BookingRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $district = $validated['district'];
        unset($validated['district']);

        $address = trim($validated['address'] ?? '');
        $districtSuffix = ', '.$district.', Istanbul';
        if (! str_ends_with($address, $districtSuffix)) {
            $validated['address'] = $address.$districtSuffix;
        }

        $booking = new Booking($validated);
        $booking->user_id = $request->user()->id;
        $booking->status = Booking::STATUS_PENDING;
        $booking->save();
        $booking->load('service');

        if (! $request->expectsJson()) {
            return redirect()->route('bookings.view')->with('success', 'Your booking has been submitted successfully.');
        }

        return (new BookingResource($booking))
            ->additional(['message' => 'Booking created successfully.'])
            ->response()
            ->setStatusCode(201);
    }

    public function index(Request $request)
    {
        $query = Booking::with(['user', 'service'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        return BookingResource::collection($query->paginate(10));
    }

    public function updateStatus(Request $request, Booking $booking): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Booking::STATUSES)],
        ]);

        $newStatus = $validated['status'];

        if (! $booking->canMoveTo($newStatus)) {
            throw ValidationException::withMessages([
                'status' => ["A {$booking->status} booking cannot be changed to {$newStatus}."],
            ]);
        }

        $booking->status = $newStatus;
        $booking->save();
        $booking->load(['user', 'service']);

        return (new BookingResource($booking))
            ->additional(['message' => 'Booking status updated successfully.'])
            ->response();
    }
}
