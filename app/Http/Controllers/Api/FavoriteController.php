<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorit;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorit::with([
            'akomodasi',
            'akomodasi.foto'
        ])
        ->selectRaw('favorit.*, 
        (SELECT AVG(ulasan.rating) FROM ulasan WHERE ulasan.id_akomodasi = favorit.id_akomodasi) as avg_rating,
        (SELECT COUNT(ulasan.id_ulasan) FROM ulasan WHERE ulasan.id_akomodasi = favorit.id_akomodasi) as total_reviews'
        )
            ->where('id_user', Auth::id())
            ->latest('id_favorit')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $favorites
        ]);
    }

    public function destroy($idAkomodasi)
    {
        Favorit::where('id_user', Auth::id())
            ->where('id_akomodasi', $idAkomodasi)
            ->delete();

        return response()->json([
            'success' => true,
            'status'  => 'removed'
        ]);
    }

    public function toggle()
    {
        $idAkomodasi = request('id_akomodasi');
        $idUser      = Auth::id();

        $favorite = Favorit::where('id_user', $idUser)
            ->where('id_akomodasi', $idAkomodasi)
            ->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json([
                'success' => true,
                'status'  => 'removed'
            ]);
        }

        Favorit::create([
            'id_user'      => $idUser,
            'id_akomodasi' => $idAkomodasi,
        ]);

        return response()->json([
            'success' => true,
            'status'  => 'added'
        ]);
    }
}
