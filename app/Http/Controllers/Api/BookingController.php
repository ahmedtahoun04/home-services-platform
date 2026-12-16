<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Service;
use App\Notifications\HomelyNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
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
            $visit = Carbon::parse($data['booking_date'].' '.$data['booking_time'], 'Europe/Istanbul');
            if ($visit->lte(now('Europe/Istanbul')) || $visit->isSunday()) {
                throw ValidationException::withMessages(['booking_date' => 'Choose a future time from Monday to Saturday.']);
            }

            $providers = $service->approvedProviders()->with('user')->lockForUpdate()->get();
            $providerId = $data['provider_id'] ?? $service->provider_id ?? ($providers->count() === 1 ? $providers->first()->user_id : null);
            $provider = $providers->firstWhere('user_id', $providerId);
            if (($providerId !== null || $providers->isNotEmpty()) && ! $provider) {
                throw ValidationException::withMessages(['provider_id' => 'Choose an assigned provider for this service.']);
            }
            $taken = Booking::reservedFor($service, $provider ? [$provider->user_id] : [])
                ->whereDate('booking_date', $visit->toDateString())
                ->whereIn('booking_time', [$visit->format('H:i'), $visit->format('h:i A')])
                ->lockForUpdate()->first(['id']);
            if ($taken) {
                throw ValidationException::withMessages(['booking_time' => 'That appointment has already been requested. Please choose a different time.']);
            }
            $booking = new Booking($request->safe()->only(['service_id', 'booking_date', 'booking_time', 'address', 'notes']));
            $booking->booking_time = $visit->format('H:i');
            $booking->provider_id = $provider?->user_id;
            $booking->user_id = $user->id;
            $booking->status = Booking::STATUS_PENDING;
            $booking->snapshot = [
                'name' => $data['contact_name'] ?? $user->name, 'email' => $data['email'] ?? $user->email,
                'phone' => $data['phone'] ?? null, 'district' => $data['district'] ?? null,
                'service' => $service->name, 'price' => $service->price, 'provider' => $provider?->user->name ?? $service->providerName(),
            ];
            $booking->record($user, 'Booking requested');
            $booking->save();

            $provider?->user->notify(new HomelyNotification(
                'New booking request', 'A customer requested '.$service->name.'.', route('provider.dashboard'), 'booking'
            ));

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
            Notification::send($own->providerUsers(), new HomelyNotification(
                'Booking cancelled', 'The customer cancelled their '.$own->service->name.' booking.', route('provider.dashboard'), 'booking'
            ));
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
            $asProvider = $request->routeIs('provider.bookings.status');
            $booking = Booking::when($asProvider, fn ($q) => $q->forProvider($request->user()->id))
                ->lockForUpdate()->findOrFail($booking->id);
            if (! $booking->canMoveTo($newStatus)) {
                throw ValidationException::withMessages([
                    'status' => ["A {$booking->status} booking cannot be changed to {$newStatus}."],
                ]);
            }

            if ($asProvider) {
                $booking->provider_id = $request->user()->id;
            }
            $booking->status = $newStatus;
            $booking->record($request->user(), $newStatus);
            $booking->save();

            $booking->user->notify(new HomelyNotification(
                'Booking status updated', 'Your '.$booking->service->name.' booking is now '.$newStatus.'.', route('bookings.view'), 'booking'
            ));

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
