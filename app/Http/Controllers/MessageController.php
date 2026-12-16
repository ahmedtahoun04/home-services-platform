<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MessageController extends Controller
{
    /** Listings without a provider account use the admin team's inbox. */
    private function participant(User $user, Service $service, int $customer): void
    {
        $support = $service->provider_id === $user->id || (! $service->provider_id && $user->isAdmin());
        if ($customer !== $user->id) {
            abort_unless($support && DB::table('messages')->where('service_id', $service->id)->where('customer_id', $customer)->exists(), 404);
        } elseif (! $service->is_active) {
            abort_unless(DB::table('messages')->where('service_id', $service->id)->where('customer_id', $customer)->exists(), 404);
        }
    }

    public function index(Request $request, ?Service $service = null, ?int $customer = null): View
    {
        $user = $request->user();
        $threads = DB::table('messages as m')->join('services as s', 's.id', '=', 'm.service_id')->join('users as u', 'u.id', '=', 'm.customer_id')
            ->where(function ($q) use ($user) {
                $q->where('m.customer_id', $user->id)->orWhere('s.provider_id', $user->id);
                if ($user->isAdmin()) {
                    $q->orWhereNull('s.provider_id');
                }
            })->selectRaw('m.service_id, m.customer_id, s.name, s.provider, u.name as customer, max(m.id) as last_id')
            ->groupBy('m.service_id', 'm.customer_id', 's.name', 's.provider', 'u.name')->orderByDesc('last_id')->get();

        $messages = collect();
        if ($service) {
            $customer ??= $user->id;
            $this->participant($user, $service, $customer);
            $messages = DB::table('messages as m')->join('users as u', 'u.id', '=', 'm.sender_id')
                ->where('customer_id', $customer)->where('service_id', $service->id)->orderBy('m.id')->get(['m.*', 'u.name']);
        }

        return view('pages.messages', compact('threads', 'messages', 'service', 'customer', 'user'));
    }

    public function store(Request $request, Service $service, int $customer): RedirectResponse
    {
        $this->participant($request->user(), $service, $customer);
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);
        DB::table('messages')->insert($data + ['customer_id' => $customer, 'service_id' => $service->id, 'sender_id' => $request->user()->id, 'created_at' => now(), 'updated_at' => now()]);

        return redirect()->route('messages',[$service, $customer]);
    }
}
