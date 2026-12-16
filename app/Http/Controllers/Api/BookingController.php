<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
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
        $data = $request->validated();
        $user = $request->user();
        $booking = DB::transaction(function () use ($request, $data, $user) {
            $service = Service::active()->lockForUpdate()->findOrFail($data['service_id']);
            if (! $service->covers($data['district'] ?? null)) {
                throw ValidationException::withMessages(['district' => 'This provider does not cover that district.']);
            }
            if (! empty($data['district'])) {
                $request->validate(['booking_date' => ['date_format:Y-m-d'], 'booking_time' => [Rule::in(config('homely.slots'))], 'address' => ['required', 'string']]);
                $visit = Carbon::parse($data['booking_date'].' '.$data['booking_time'], 'Europe/Istanbul');
                if ($visit->isPast() || $visit->isSunday()) {
                    throw ValidationException::withMessages(['booking_time' => 'Choose a future time from Monday to Saturday.']);
                }
            }
            $taken = Booking::whereBelongsTo($service)
                ->whereDate('booking_date', Carbon::parse($data['booking_date'])->toDateString())
                ->where('booking_time', $data['booking_time'])
                ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_APPROVED])->exists();
            if ($taken) {
                throw ValidationException::withMessages(['booking_time' => 'That appointment has already been requested. Please choose a different time.']);
            }
            $booking = new Booking($request->safe()->only(['service_id', 'booking_date', 'booking_time', 'address', 'notes']));
            $booking->user_id = $user->id;
            $booking->status = Booking::STATUS_PENDING;
            $booking->snapshot = [
                'name' => $data['contact_name'] ?? $user->name, 'email' => $data['email'] ?? $user->email,
                'phone' => $data['phone'] ?? null, 'district' => $data['district'] ?? null,
                'service' => $service->name, 'price' => $service->price, 'provider' => $service->providerName(),
            ];
            $booking->record($user, 'Booking requested');
            $booking->save();

            return $booking->setRelation('service', $service);
        });

        if (! $request->expectsJson()) {
            return redirect()->route('bookings.view')->with('success', 'Your booking has been submitted successfully.');
        }

        return (new BookingResource($booking))
            ->additional(['message' => 'Booking created successfully.'])
            ->response()
            ->setStatusCode(201);
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        DB::transaction(function () use ($request, $booking) {
            $own = Booking::whereBelongsTo($request->user())->lockForUpdate()->findOrFail($booking->id);
            if (! $own->canCancel()) {
                throw ValidationException::withMessages(['booking' => 'Cancellation requires an active booking and at least 24 hours’ notice.']);
            }
            $own->status = Booking::STATUS_CANCELLED;
            $own->record($request->user(), 'Cancelled');
            $own->save();
        });

        return redirect()->route('bookings.view', ['tab' => 'cancelled'])->with('success', 'Booking cancelled.');
    }

    public function index(Request $request)
    {
        $query = Booking::with(['user', 'service'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        return BookingResource::collection($query->paginate(10));
    }

    public function updateStatus(Request $request, Booking $booking): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Booking::STATUSES)],
        ]);

        $newStatus = $validated['status'];

        $booking = DB::transaction(function () use ($booking, $request, $newStatus) {
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);
            if (! $booking->canMoveTo($newStatus)) {
                throw ValidationException::withMessages([
                    'status' => ["A {$booking->status} booking cannot be changed to {$newStatus}."],
                ]);
            }

            $booking->status = $newStatus;
            $booking->record($request->user(), $newStatus);
            $booking->save();

            return $booking;
        });
        if (! $request->expectsJson()) {
            return back()->with('success', 'Booking updated.');
        }
        $booking->load(['user', 'service']);

        return (new BookingResource($booking))
            ->additional(['message' => 'Booking status updated successfully.'])
            ->response();
    }
}
