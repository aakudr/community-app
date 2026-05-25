<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display a user's profile.
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        
        return view('profile.show', [
            'user' => $user,
        ]);
    }

    /**
     * Show the edit form for the current user's profile.
     */
    public function edit()
    {
        return view('profile.edit', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Update the current user's profile.
     */
    public function update(UpdateProfileRequest $request)
    {
        $user = Auth::user();
        $validated = $request->validated();

        // Handle bio
        if (isset($validated['bio'])) {
            $user->bio = $validated['bio'];
        }

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar_path = $avatarPath;
        }

        // Handle audio upload
        if ($request->hasFile('audio')) {
            // Delete old audio if exists
            if ($user->audio_path && Storage::disk('public')->exists($user->audio_path)) {
                Storage::disk('public')->delete($user->audio_path);
            }
            
            $audioPath = $request->file('audio')->store('audio', 'public');
            $user->audio_path = $audioPath;
        }

        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
    }
}
