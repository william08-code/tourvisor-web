<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Kreait\Firebase\Factory;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Kreait\Firebase\Auth as FirebaseAuth;


class GoogleAuthController extends Controller
{
    public function login(Request $request, FirebaseAuth $firebaseAuth)
    {
        try {
            $idToken = $request->input('idToken');

            if (!$idToken) {
                return response()->json(['message' => 'No token'], 400);
            }

            // VERIFY TOKEN
            $verifiedIdToken = $firebaseAuth->verifyIdToken($idToken);
            $claims = $verifiedIdToken->claims();

            // DATA WAJIB
            $googleId = $claims->get('sub'); 
            $email    = $claims->get('email');
            $name     = $claims->get('name') ?? 'Google User';
            $avatar   = $claims->get('picture'); 

            // CREATE / UPDATE USER
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'nama'      => $name,
                    'google_id' => $googleId,
                    'avatar'    => $avatar,
                    'tanggal_daftar' => now(),
                    'role' => 'user',
                ]
            );

            if ($user->role !== 'user') {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin account cant login as user.',
                ], 403);
            }

            // Hapus token lama, buat token baru
            $user->tokens()->delete();
            $token = $user->createToken('tourvisor')->plainTextToken;

            return response()->json([
                'success' => true,
                'token'   => $token,
                'user'    => [
                    'nama'   => $user->nama,
                    'email'  => $user->email,
                    'avatar' => $user->avatar,
                ],
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 401);
        }
    }
}
