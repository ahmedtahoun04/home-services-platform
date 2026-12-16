<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', Rule::in(config('homely.districts'))],
        ]);
        if ($request->has('district')) {
            $request->session()->put('district', $filters['district'] ?? null);
        }
        $district = session('district');
        $search = $filters['search'] ?? null;
        $category = $filters['category'] ?? null;
        $directory = $request->routeIs('services') || filled($category) || filled($search);
        $services = Service::active()->when(! $request->routeIs('services'), fn ($q) => $q->search($search)->category($category))
            ->orderByDesc('rating')->orderBy('id')->get()->filter(fn ($service) => $service->covers($district));
        $categories = $services->groupBy('category');
        $art = DB::table('categories')->get()->keyBy('name');
        $favorites = $request->user() ? DB::table('favorites')->where('user_id', $request->user()->id)->pluck('service_id') : collect();
        $counts = DB::table('reviews')->selectRaw('service_id, count(*) as total')->groupBy('service_id')->pluck('total', 'service_id');

        return view($directory ? 'pages.services' : 'pages.home', compact('services', 'categories', 'category', 'search', 'district', 'favorites', 'counts', 'art'));
    }

    public function showService(int $id): View
    {
        $service = Service::active()->findOrFail($id);
        $reviews = DB::table('reviews')->join('users', 'users.id', '=', 'reviews.user_id')
            ->where('service_id', $id)->select('reviews.*', 'users.name')->latest('reviews.id')->paginate(12);
        $ids = $reviews->pluck('id');
        $replies = DB::table('review_replies')->join('users', 'users.id', '=', 'review_replies.user_id')
            ->whereIn('review_id', $ids)->select('review_replies.*', 'users.name')->orderBy('review_replies.id')->get()->groupBy('review_id');
        $likes = DB::table('review_likes')->whereIn('review_id', $ids)->get()->groupBy('review_id');

        return view('pages.service-details', compact('service', 'reviews', 'replies', 'likes'));
    }

    public function appointment(Service $service): View
    {
        abort_unless($service->is_active, 404);
        $services = Service::active()->orderBy('name')->get(['id', 'name', 'price']);
        $providers = $service->approvedProviders()->with('user')->get();
        $districts = collect(config('homely.districts'))->filter(fn ($item) => $service->covers($item));
        $today = now('Europe/Istanbul');
        $reserved = Booking::reservedFor($service, $providers->pluck('user_id')->all())
            ->whereDate('booking_date', '>=', $today->toDateString())
            ->get(['booking_date', 'booking_time', 'provider_id'])
            ->groupBy(fn (Booking $booking) => $booking->provider_id ?? 0)
            ->map(fn ($schedule) => $schedule->groupBy(fn (Booking $row) => $row->booking_date->toDateString())
                ->map(fn ($rows) => $rows->map(fn (Booking $row) => $row->appointmentTime())->all()));

        $selected = $providers->firstWhere('user_id', old('provider_id', request()->integer('provider_id'))) ?? $providers->first();
        $first = $today->copy()->addDay();
        while ($first->isSunday() || ! array_diff(config('homely.slots'),
            $reserved[0][$first->toDateString()] ?? [], $reserved[$selected?->user_id][$first->toDateString()] ?? [])) {
            $first->addDay();
        }

        return view('pages.appointment', compact('service', 'services', 'providers', 'districts', 'today', 'first', 'reserved'));
    }

    public function myBookings(Request $request): View
    {
        $tab = $request->query('tab', 'all');
        $bookings = Booking::with('service')->whereBelongsTo($request->user())
            ->when($tab === 'upcoming', fn ($q) => $q->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_APPROVED]))
            ->when($tab === 'past', fn ($q) => $q->where('status', Booking::STATUS_COMPLETED))
            ->when($tab === 'cancelled', fn ($q) => $q->where('status', Booking::STATUS_CANCELLED))
            ->latest('id')->paginate(10)->withQueryString();

        return view('pages.my-bookings', compact('bookings', 'tab'));
    }

    public function record(Booking $booking, Request $request): View
    {
        abort_unless($booking->user_id === $request->user()->id || $request->user()->isAdmin(), 404);

        return view('pages.record', ['booking' => $booking->load('service', 'user')]);
    }
}
