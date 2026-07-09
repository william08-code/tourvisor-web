<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return response()->json([
            'success' => true,
            'data'    => [
                'id'           => $user->id_user,
                'nama'         => $user->nama,
                'email'        => $user->email,
                'avatar'       => $user->avatar,
                'avatar_local' => $user->avatar_local
                    ? Storage::url($user->avatar_local)
                    : null,
                'tentang'      => $user->tentang,
                'role'         => $user->role,
            ]
        ]);
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'nama'    => 'required|string|max:50',
            'tentang' => 'nullable|string|max:200',
            'avatar'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user->nama    = $request->nama;
        $user->tentang = $request->tentang;

        if ($request->hasFile('avatar')) {
            if ($user->avatar_local) {
                Storage::disk('public')->delete($user->avatar_local);
            }

            $path              = $request->file('avatar')->store('avatars', 'public');
            $user->avatar_local = $path;
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data'    => [
                'id'           => $user->id_user,
                'nama'         => $user->nama,
                'email'        => $user->email,
                'avatar'       => $user->avatar,
                'avatar_local' => $user->avatar_local
                    ? Storage::url($user->avatar_local)
                    : null,
                'tentang'      => $user->tentang,
            ]
        ]);
    }

    public function logout()
    {
        Auth::user()->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }
}
