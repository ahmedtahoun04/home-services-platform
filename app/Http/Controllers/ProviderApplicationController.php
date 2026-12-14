<?php

namespace App\Http\Controllers;

use App\Models\ProviderApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProviderApplicationController extends Controller
{
    public function create(Request $request): View
    {
        $application = ProviderApplication::where('user_id', $request->user()->id)->first();

        return view('pages.provider-application', compact('application'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'service_category' => ['required', 'string', 'max:100'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:60'],
            'district' => ['required', 'string', 'max:100'],
            'bio' => ['required', 'string', 'min:30', 'max:2000'],
        ]);

        $application = ProviderApplication::firstOrNew(['user_id' => $request->user()->id]);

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
}
