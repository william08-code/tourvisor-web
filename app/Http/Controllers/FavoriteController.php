<?php

namespace App\Http\Controllers;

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
            ->where('id_user', Auth::id())
            ->latest('id_favorit')
            ->get();

        return view('favorites.index', compact('favorites'));
    }

    public function destroy($idAkomodasi)
    {
        Favorit::where('id_user', Auth::id())
            ->where('id_akomodasi', $idAkomodasi)
            ->delete();

        return response()->json(['status' => 'removed']);
    }

    public function toggle()
    {
        $idAkomodasi = request('id_akomodasi');
        $idUser = Auth::id();

        $favorite = Favorit::where('id_user', $idUser)
            ->where('id_akomodasi', $idAkomodasi)
            ->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json(['status' => 'removed']);
        }

        Favorit::create([
            'id_user' => $idUser,
            'id_akomodasi' => $idAkomodasi,
        ]);

        return response()->json(['status' => 'added']);
    }
}
