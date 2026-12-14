<?php

namespace App\Http\Controllers;

use App\Models\ProviderApplication;
use App\Models\Service;
use Illuminate\View\View;

class ProviderController extends Controller
{
    public function index(): View
    {
        $providers = ProviderApplication::query()
            ->with('user')
            ->where('status', ProviderApplication::STATUS_APPROVED)
            ->latest('reviewed_at')
            ->paginate(12);

        return view('pages.providers.index', compact('providers'));
    }

    public function show(ProviderApplication $provider): View
    {
        abort_unless($provider->status === ProviderApplication::STATUS_APPROVED, 404);

        $provider->load('user');
        $services = $provider->services()
            ->active()
            ->latest('services.created_at')
            ->get();

        return view('pages.providers.show', compact('provider', 'services'));
    }
}
