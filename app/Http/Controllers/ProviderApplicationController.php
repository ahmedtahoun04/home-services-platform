<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\SyncProviderServicesRequest;
use App\Models\ProviderApplication;
use App\Models\Service;
use App\Notifications\HomelyNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProviderApplicationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $categories = Service::active()->pluck('category')->merge(DB::table('categories')->pluck('name'));
        $listing = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in($categories)],
            'price' => ['required', 'numeric', 'between:15,99999999'],
            'experience' => ['required', 'integer', 'between:1,100'],
            'response_minutes' => ['required', 'integer', 'between:1,1440'],
            'languages' => ['required', 'array', 'max:10'],
            'languages.*' => ['string', Rule::in(['EN', 'TR', 'AR', 'DE', 'RU', 'FR'])],
            'areas' => ['required', 'array', 'list', 'max:39'],
            'areas.*' => ['string', Rule::in([...config('homely.districts'), 'All Istanbul'])],
            'description' => ['required', 'string', 'max:2000'],
            'photo' => ['nullable', 'url:https', 'max:1500'],
        ]);
        $listing['provider'] = $user->name;
        $saved = DB::table('provider_applications')->insertOrIgnore([
            'user_id' => $user->id, 'phone' => mb_substr($user->profile['phone'] ?? '', 0, 30),
            'service_category' => $listing['category'], 'district' => $listing['areas'][0],
            'experience_years' => $listing['experience'], 'bio' => $listing['description'],
            'status' => ProviderApplication::STATUS_PENDING,
            'listing' => json_encode($listing, JSON_THROW_ON_ERROR), 'created_at' => now(), 'updated_at' => now(),
        ]);
        if (! $saved) {
            return back()->withErrors(['application' => 'You already have a provider application.']);
        }

        return back()->with('success', 'Your application is awaiting review.');
    }

    public function create(Request $request): View
    {
        $application = ProviderApplication::where('user_id', $request->user()->id)->first();

        $categories = Service::active()->whereNull('provider_id')->pluck('category')
            ->merge(DB::table('categories')->pluck('name'))->push($application?->service_category)->filter()->unique()->sort();

        return view('pages.provider-application', compact('application', 'categories'));
    }

    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'service_category' => ['required', 'string', 'max:100'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:60'],
            'district' => ['required', 'string', 'max:100'],
            'bio' => ['required', 'string', 'min:30', 'max:2000'],
        ]);

        $application = ProviderApplication::firstOrNew(['user_id' => $request->user()->id]);

        if ($application->listing) {
            return redirect()->route('profile')->withErrors(['application' => 'You already have a service listing.']);
        }
        if ($application->exists && $application->status === ProviderApplication::STATUS_APPROVED) {
            return back()->with('error', 'Your provider application has already been approved.');
        }

        $application->fill($validated);
        $application->status = ProviderApplication::STATUS_PENDING;
        $application->reviewed_by = null;
        $application->reviewed_at = null;
        $application->save();

        return redirect()->route('provider-application.create')
            ->with('success', 'Your application has been submitted for review.');
    }

    public function decide(Request $request, int $application): RedirectResponse
    {
        $decision = $request->validate(['status' => ['required', Rule::in(['Approved', 'Rejected', 'approved', 'rejected'])]])['status'];
        DB::transaction(function () use ($request, $application, $decision) {
            $row = ProviderApplication::where('status', ProviderApplication::STATUS_PENDING)->lockForUpdate()->findOrFail($application);
            $row->status = strtolower($decision);
            $row->reviewed_by = $request->user()->id;
            $row->reviewed_at = now();
            $row->save();

            if ($row->status === ProviderApplication::STATUS_APPROVED && $row->listing) {
                $listing = new Service($row->listing);
                $listing->provider_id = $row->user_id;
                $listing->save();
                $row->services()->attach($listing);
            }

            $row->user->notify(new HomelyNotification(
                'Provider application reviewed', 'Your provider application was '.$row->status.'.',
                route($row->status === ProviderApplication::STATUS_APPROVED ? 'provider.dashboard' : 'profile'), 'application'
            ));
        });

        return back()->with('success', 'Application reviewed.');
    }

    public function updateServices(SyncProviderServicesRequest $request, ProviderApplication $application): RedirectResponse
    {
        abort_unless($application->status === ProviderApplication::STATUS_APPROVED, 404);

        // A provider's own listings always stay with that provider.
        $owned = Service::where('provider_id', $application->user_id)->pluck('id');
        $application->services()->sync($owned->merge($request->validated('service_ids', [])));

        return back()->with('success', 'Provider services updated.');
    }
}
