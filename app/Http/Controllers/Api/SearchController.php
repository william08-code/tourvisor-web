<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Destinasi;
use App\Models\Akomodasi;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $q = trim($request->q);

        if (!$q) {
            return response()->json([
                'success' => false,
                'message' => 'Query tidak boleh kosong'
            ], 400);
        }

        $akomodasi = Akomodasi::with(['foto', 'destinasi', 'ulasan'])
            ->where('nama_akomodasi', 'LIKE', "%$q%")
            ->orWhereHas('destinasi', function ($query) use ($q) {
                $query->where('desa', 'LIKE', "%$q%");
            })
            ->get()
            ->map(function ($a) {
                return [
                    'id_akomodasi' => $a->id_akomodasi,
                    'nama_akomodasi' => $a->nama_akomodasi,
                    'slug' => $a->slug,
                    'jenis' => $a->jenis,
                    'deskripsi' => $a->deskripsi,
                    'alamat' => $a->alamat,
                    'foto' => $a->foto,
                    'avg_rating' => $a->ulasan->avg('rating'),
                    'reviews_count' => $a->ulasan->count(),
                ];
            });

        return response()->json([
            'success' => true,
            'query' => $q,
            'count' => $akomodasi->count(),
            'data' => $akomodasi,
        ]);
    }

    public function suggest(Request $request)
    {
        $q = trim($request->q);

        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $destinations = Destinasi::where('desa', 'LIKE', "%$q%")
            ->limit(5)
            ->get()
            ->map(fn($d) => [
                'type'     => 'destination',
                'title'    => $d->desa,
                'subtitle' => 'Bali, Indonesia',
                'image'    => asset('assets/images/destinasi/' . $d->hero_image),
                'slug'     => $d->slug,
            ]);

        $accommodations = Akomodasi::where('nama_akomodasi', 'LIKE', "%$q%")
            ->with('foto')
            ->limit(5)
            ->get()
            ->map(fn($a) => [
                'type'     => 'accommodation',
                'title'    => $a->nama_akomodasi,
                'subtitle' => ucfirst($a->jenis),
                'image'    => $a->foto->first()
                    ? asset('assets/' . $a->foto->first()->filename)
                    : null,
                'slug'     => $a->slug,
            ]);

        $combined = $destinations->concat($accommodations)->values();

        return response()->json([
            'success' => true,
            'data' => $combined,
        ]);
    }
}
