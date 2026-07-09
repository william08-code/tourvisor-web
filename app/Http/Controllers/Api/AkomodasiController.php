<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Akomodasi;

class AkomodasiController extends Controller
{
    public function show(string $slug)
    {
        $akomodasi = Akomodasi::with([
            'foto',
            'ulasan' => fn($q) => $q->orderBy('tanggal_ulasan', 'desc'),
            'ulasan.user',
            'ulasan.foto',
            'fasilitas',
            'hargaOta'
        ])->where('slug', $slug)->firstOrFail();

        $reviews      = $akomodasi->ulasan;
        $totalReviews = $reviews->count();
        $avgRating    = $totalReviews > 0 ? round($reviews->avg('rating'), 1) : 0;

        $ratingStats = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = $reviews->filter(fn($r) => (int) floor((float) $r->rating) === $i)->count();
            $ratingStats[$i] = [
                'count'   => $count,
                'percent' => $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0,
            ];
        }

        $youMayLike = Akomodasi::where('id_akomodasi', '!=', $akomodasi->id_akomodasi)
            ->with('foto')
            ->inRandomOrder()
            ->limit(20)
            ->get(['id_akomodasi', 'nama_akomodasi', 'slug', 'jenis', 'alamat']);

        return response()->json([
            'success' => true,
            'data'    => [
                'akomodasi'     => $akomodasi,
                'avg_rating'    => $avgRating,
                'total_reviews' => $totalReviews,
                'rating_stats'  => $ratingStats,
                'you_may_like'  => $youMayLike,
            ]
        ]);
    }
}
