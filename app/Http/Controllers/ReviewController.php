<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $request, Service $service): RedirectResponse
    {
        abort_unless($service->is_active, 404);
        $data = $request->validate(['body' => ['required', 'string', 'max:2000'], 'rating' => ['required', 'integer', 'between:1,5']]);
        DB::transaction(function () use ($request, $service, $data) {
            $listing = Service::lockForUpdate()->findOrFail($service->id);
            DB::table('reviews')->updateOrInsert(['user_id' => $request->user()->id, 'service_id' => $listing->id], $data + ['created_at' => now(), 'updated_at' => now()]);
            $listing->update(['rating' => round(DB::table('reviews')->where('service_id', $listing->id)->avg('rating'), 1)]);
        });

        return back()->with('success', 'Review saved.');
    }

    public function react(Request $request, int $review): RedirectResponse
    {
        $row = DB::table('reviews')->where('id', $review)->firstOrFail();
        Service::active()->findOrFail($row->service_id);
        $keys = ['review_id' => $review, 'user_id' => $request->user()->id];
        if ($request->routeIs('reviews.reply')) {
            $data = $request->validate(['body' => ['required', 'string', 'max:1000']]);
            DB::table('review_replies')->insert($keys + $data + ['created_at' => now(), 'updated_at' => now()]);
        } elseif (! DB::table('review_likes')->where($keys)->delete()) {
            DB::table('review_likes')->insertOrIgnore($keys);
        }

        return back();
    }
}
