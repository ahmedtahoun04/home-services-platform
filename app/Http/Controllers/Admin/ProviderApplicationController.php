<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProviderApplication;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProviderApplicationController extends Controller
{
    public function index(): View
    {
        $applications = ProviderApplication::with('user', 'reviewer')->latest()->paginate(20);

        return view('admin.providers.index', compact('applications'));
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
