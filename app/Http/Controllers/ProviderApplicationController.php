<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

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
            'areas' => ['required', 'array', 'max:39'],
            'areas.*' => ['string', Rule::in([...config('homely.districts'), 'All Istanbul'])],
            'description' => ['required', 'string', 'max:2000'],
            'photo' => ['nullable', 'url:https', 'max:1500'],
        ]);
        $listing['provider'] = $user->name;
        $saved = DB::table('provider_applications')->insertOrIgnore([
            'user_id' => $user->id, 'listing' => json_encode($listing, JSON_THROW_ON_ERROR), 'created_at' => now(), 'updated_at' => now(),
        ]);
        if (! $saved) {
            return back()->withErrors(['application' => 'You already have a provider application.']);
        }

        return back()->with('success', 'Your application is awaiting review.');
    }

    public function decide(Request $request, int $application): RedirectResponse
    {
        $decision = $request->validate(['status' => ['required', Rule::in(['Approved', 'Rejected'])]])['status'];
        DB::transaction(function () use ($application, $decision) {
            $row = DB::table('provider_applications')->where('id', $application)->where('status', 'Pending')->lockForUpdate()->firstOrFail();
            if ($decision === 'Approved') {
                $listing = new Service(json_decode($row->listing, true, flags: JSON_THROW_ON_ERROR));
                $listing->provider_id = $row->user_id;
                $listing->save();
            }
            DB::table('provider_applications')->where('id', $application)->update(['status' => $decision, 'updated_at' => now()]);
        });

        return back()->with('success', 'Application reviewed.');
    }
}
