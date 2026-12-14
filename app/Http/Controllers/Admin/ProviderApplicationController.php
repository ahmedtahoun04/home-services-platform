<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProviderApplication;
use App\Models\Service;
use App\Http\Requests\Admin\SyncProviderServicesRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProviderApplicationController extends Controller
{
    public function index(): View
    {
        $applications = ProviderApplication::with('user', 'reviewer', 'services')->latest()->paginate(20);
        $applications->getCollection()->each(function (ProviderApplication $application) {
            $application->setRelation('availableServices', Service::active()
                ->where('category', $application->service_category)->orderBy('name')->get());
        });

        return view('admin.providers.index', compact('applications'));
    }

    public function updateServices(SyncProviderServicesRequest $request, ProviderApplication $application): RedirectResponse
    {
        abort_unless($application->status === ProviderApplication::STATUS_APPROVED, 404);

        $application->services()->sync($request->validated('service_ids', []));

        return back()->with('success', 'Provider services updated.');
    }

    public function update(Request $request, ProviderApplication $application): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
        ]);

        $application->status = $data['status'];
        $application->reviewed_by = $request->user()->id;
        $application->reviewed_at = now();
        $application->save();

        return back()->with('success', 'Provider application status updated.');
    }
}
