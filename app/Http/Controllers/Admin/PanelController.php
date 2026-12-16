<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ProviderApplication;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PanelController extends Controller
{
    public function dashboard(Request $request): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:100'], 'status' => ['nullable', 'string', 'max:20']]);
        $search = $filters['search'] ?? '';
        $status = $filters['status'] ?? '';
        $bookings = Booking::with(['user', 'service'])->when($status, fn ($q) => $q->where('status', $status))
            ->when($search, fn ($q) => $q->where(fn ($q) => $q->where('id', preg_replace('/^BK-/i', '', $search))
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))))
            ->latest('id')->paginate(15)->withQueryString();
        $total = Booking::count();
        $active = Service::active()->count();
        $pending = ProviderApplication::where('status', ProviderApplication::STATUS_PENDING)->count();
        $recent = Booking::with('service')->latest('id')->limit(5)->get();
        $months = collect(range(5, 0))->mapWithKeys(fn ($offset) => [now()->startOfMonth()->subMonths($offset)->format('Y-m') => 0]);
        $revenue = 0;
        foreach (Booking::with('service:id,price')->where('status', Booking::STATUS_COMPLETED)->lazyById(200) as $booking) {
            $amount = $booking->snapshot['price'] ?? $booking->service->price;
            $revenue += $amount;
            $completed = collect($booking->history)->firstWhere('action', Booking::STATUS_COMPLETED);
            $month = isset($completed['time']) ? substr($completed['time'], 0, 7) : $booking->booking_date->format('Y-m');
            if ($months->has($month)) {
                $months->put($month, $months->get($month) + $amount);
            }
        }

        return view('admin.dashboard', compact('bookings', 'total', 'active', 'pending', 'recent', 'months', 'revenue', 'search', 'status'));
    }

    public function services(): View
    {
        $groups = Service::orderBy('category')->orderBy('name')->get()->groupBy('category');
        $art = DB::table('categories')->get()->keyBy('name');
        $categories = $groups->keys()->merge($art->keys())->unique()->sort();

        return view('admin.services', compact('groups', 'art', 'categories'));
    }

    public function category(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name', 'unique:services,category'],
            'icon' => ['required', 'alpha_dash:ascii', 'max:40'],
            'photo' => ['nullable', 'url:https', 'max:1500'],
        ]);
        DB::table('categories')->insert($data);

        return back()->with('success', 'Category created.');
    }

    public function applications(): View
    {
        $applications = ProviderApplication::with('user', 'services')->latest('id')->paginate(12);
        $available = Service::active()->whereNull('provider_id')->orderBy('name')->get()->groupBy('category');

        return view('admin.applications', compact('applications', 'available'));
    }

    public function notes(Booking $booking, Request $request): RedirectResponse
    {
        $booking->case_notes = $request->validate(['case_notes' => ['nullable', 'string', 'max:2000']])['case_notes'] ?? null;
        $booking->record($request->user(), 'Updated internal notes');
        $booking->save();

        return back()->with('success', 'Notes saved.');
    }
}
