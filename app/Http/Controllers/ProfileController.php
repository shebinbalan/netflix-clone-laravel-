<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\WatchHistory;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = auth()->user()->load('subscription'); // eager load
         $user = $request->user(); // ✅ Fix here

        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $request->user()->avatar = $avatarPath;
            }

       if ($request->has('preferences')) {
        $user->preferences = $request->input('preferences');
    }

        $request->user()->save();
        $user = $request->user()->load('watchHistory');
        return Redirect::route('profile.edit',compact('user'))->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function index()
{
    $user = Auth::user();

    $history = WatchHistory::with('video')
        ->where('user_id', $user->id)
        ->latest('updated_at')
        ->take(10)
        ->get();

    $likedVideos = $user->likedVideos()->latest()->take(10)->get();

    return view('profile.index', compact('user', 'history', 'likedVideos'));
}

public function notifications()
{
    $notifications = auth()->user()->unreadNotifications;

    return view('profile.notifications', compact('notifications'));
}

public function show(Request $request)
{
    return view('profile.show', [
        'user' => $request->user(),
    ]);
}
}
