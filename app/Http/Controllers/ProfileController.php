<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // show profile edit form
    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // update name
        $user->update([
            'name' => $request->name
        ]);

        // update avatar
        if ($request->hasFile('avatar')) {
            $user->addMediaFromRequest('avatar')->toMediaCollection('avatar');
        }

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    //show change password form
    public function editPassword()
    {
        return view('profile.change-password');
    }

    //handle password update
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|min:6|confirmed',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password)
        ]);

        return redirect()->route('posts.index')->with('success', 'Password changed successfully!');
    }
}
