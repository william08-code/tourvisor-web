<?php

namespace App\Http\Controllers;

use App\Models\Akomodasi;
use Carbon\Carbon;

class AkomodasiController extends Controller
{
    public function show(string $slug)
    {
        // Ambil akomodasi + relasi penting
        $akomodasi = Akomodasi::with([
            'foto',
            'ulasan' => function ($q) {$q->orderBy('tanggal_ulasan', 'desc'); },
            'ulasan.user',
            'ulasan.foto',
            'fasilitas',
            'hargaOta'
        ])->where('slug', $slug)->firstOrFail();

        // Ambil ulasan dari relasi
        $reviews = $akomodasi->ulasan;

        // Total & Avg 
        $totalReviews = $reviews->count();
        $avgRating = $totalReviews > 0 ? round($reviews->avg('rating'), 1) : 0;

        // Hitung jumlah per bintang (1–5) berdasarkan floor(rating)
        $ratingStats = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = $reviews->filter(fn($r) => (int) floor((float) $r->rating) === $i)->count();

            $ratingStats[$i] = [
                'count'   => $count,
                'percent' => $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0,
            ];
        }

        $prices = $akomodasi->hargaOta ?? collect();

        $youMayLike = Akomodasi::where('id_akomodasi', '!=', $akomodasi->id_akomodasi)
            ->inRandomOrder()
            ->limit(20)
            ->get();

        return view('accommodations.accommodations-detail', compact(
            'akomodasi',
            'reviews',
            'avgRating',
            'totalReviews',
            'ratingStats',
            'prices',
            'youMayLike'
        ));
    }
}
