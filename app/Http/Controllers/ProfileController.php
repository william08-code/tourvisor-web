<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile');
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'nama'   => 'required|string|max:50',
            'tentang'  => 'nullable|string|max:200',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Update basic data
        $user->nama  = $request->nama;
        $user->tentang = $request->tentang;

        // Handle avatar upload
        if ($request->hasFile('avatar')) {

            // Delete old avatar
            if ($user->avatar_local) {
                Storage::disk('public')->delete($user->avatar_local);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar_local = $path;
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully'
        ]);
    }
}
