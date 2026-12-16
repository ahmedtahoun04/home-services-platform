<?php

namespace App\Http\Controllers;

use App\Support\Inbox;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function counts(Request $request): JsonResponse
    {
        return response()->json(Inbox::counts($request->user()))->header('Cache-Control', 'private, no-store');
    }

    public function index(Request $request): View
    {
        $notifications = $request->user()->notifications()->latest()->paginate(20);

        return view('pages.notifications.index', compact('notifications'));
    }

    public function read(Request $request, string $notification): RedirectResponse
    {
        $item = $request->user()->notifications()->whereKey($notification)->firstOrFail();
        $item->markAsRead();

        $url = $item->data['url'] ?? route('notifications.index');
        $destinationHost = parse_url($url, PHP_URL_HOST);

        // Notification destinations must stay on this application; never create an open redirect.
        if ($destinationHost !== null && ! hash_equals($request->getHost(), $destinationHost)) {
            $url = route('notifications.index');
        }

        return redirect()->to($url);
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
