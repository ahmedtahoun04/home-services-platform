<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $application = DB::table('provider_applications')->where('user_id', $user->id)->first();
        $categories = Service::active()->pluck('category')->merge(DB::table('categories')->pluck('name'))->unique()->sort();
        $favorites = Service::active()->whereIn('id', DB::table('favorites')->select('service_id')->where('user_id', $user->id))->get();

        return view('pages.profile', compact('user', 'application', 'categories', 'favorites'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:32'],
            'district' => ['nullable', Rule::in(config('homely.districts'))],
            'language' => ['nullable', Rule::in(['English', 'Arabic', 'Turkish', 'German'])],
            'address' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'url:https', 'max:1500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $user->name = $data['name'];
        $user->email = $data['email'];
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        if ($request->filled('password')) {
            $user->password = $data['password'];
        }
        $profile = array_replace($user->profile ?? [], $request->only(['phone', 'district', 'language', 'address', 'avatar']));
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('avatars', 'public');
            $profile['upload'] = $path;
        } elseif ($request->filled('avatar') && $request->input('avatar') !== ($user->profile['avatar'] ?? null)) {
            unset($profile['upload']);
        }
        $user->profile = $profile;
        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Profile saved.');
    }

    public function favorite(Request $request, Service $service): RedirectResponse
    {
        abort_unless($service->is_active, 404);
        $keys = ['user_id' => $request->user()->id, 'service_id' => $service->id];
        if (! DB::table('favorites')->where($keys)->delete()) {
            DB::table('favorites')->insertOrIgnore($keys);
        }

        return back();
    }
}
