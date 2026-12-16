<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\User;
use App\Notifications\HomelyNotification;
use App\Support\Inbox;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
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
        $messages = collect();
        if ($service) {
            $customer ??= $user->id;
            $this->participant($user, $service, $customer);
            $messages = DB::table('messages as m')->join('users as u', 'u.id', '=', 'm.sender_id')
                ->where('customer_id', $customer)->where('service_id', $service->id)->orderBy('m.id')->get(['m.*', 'u.name']);
            DB::table('messages')->whereIn('id', $messages->pluck('id'))->whereNull('read_at')
                ->where('sender_id', '!=', $user->id)->update(['read_at' => now()]);
        }

        $threads = Inbox::conversations($user)->join('users as u', 'u.id', '=', 'm.customer_id')
            ->selectRaw('m.service_id, m.customer_id, s.name, s.provider, u.name as customer, max(m.id) as last_id')
            ->selectRaw('sum(case when m.read_at is null and m.sender_id <> ? then 1 else 0 end) as unread', [$user->id])
            ->groupBy('m.service_id', 'm.customer_id', 's.name', 's.provider', 'u.name')->orderByDesc('last_id')->get();

        return view('pages.messages', compact('threads', 'messages', 'service', 'customer', 'user'));
    }

    public function store(Request $request, Service $service, int $customer): RedirectResponse
    {
        $this->participant($request->user(), $service, $customer);
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);
        DB::table('messages')->insert($data + ['customer_id' => $customer, 'service_id' => $service->id, 'sender_id' => $request->user()->id, 'created_at' => now(), 'updated_at' => now()]);

        $recipients = $customer !== $request->user()->id
            ? User::whereKey($customer)
            : ($service->provider_id ? User::whereKey($service->provider_id) : User::where('role', User::ROLE_ADMIN));
        $url = route('messages', [$service, $customer]);
        Notification::send($recipients->where('id', '!=', $request->user()->id)->get(), new HomelyNotification(
            'New service message', 'You received a message about '.$service->name.'.', $url, 'message'
        ));

        return redirect()->to($url);
    }
}
