<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Kreait\Firebase\Auth as FirebaseAuth;
use Illuminate\Http\Request;
use App\Models\User;

class GoogleAuthController extends Controller
{
    public function login(Request $request, FirebaseAuth $firebaseAuth)
    {
        try {
            $idToken = $request->input('idToken');

            if (!$idToken) {
                return response()->json(['message' => 'No token'], 400);
            }

            $verifiedIdToken = $firebaseAuth->verifyIdToken($idToken);
            $claims = $verifiedIdToken->claims();

            $googleId = $claims->get('sub');
            $email    = $claims->get('email');
            $name     = $claims->get('name') ?? 'Google User';
            $avatar   = $claims->get('picture');

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'nama'           => $name,
                    'google_id'      => $googleId,
                    'avatar'         => $avatar,
                    'tanggal_daftar' => now(),
                    'role'           => 'user',
                ]
            );

            if ($user->role !== 'user') {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin account cant login as user.',
                ], 403);
            }

            $user->tokens()->delete();
            $token = $user->createToken('flutter-app')->plainTextToken;

            return response()->json([
                'success' => true,
                'token'   => $token,
                'user'    => [
                    'id'     => $user->id_user,
                    'nama'   => $user->nama,
                    'email'  => $user->email,
                    'avatar' => $user->avatar,
                    'role'   => $user->role,
                ]
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error'   => $e->getMessage()
            ], 401);
        }
    }
}
