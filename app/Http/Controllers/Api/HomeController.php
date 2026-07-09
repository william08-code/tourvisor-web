<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Akomodasi;
use App\Models\Destinasi;

class HomeController extends Controller
{
    public function index()
    {
        $youMightLike = Akomodasi::query()
            ->leftJoin('ulasan', 'ulasan.id_akomodasi', '=', 'akomodasi.id_akomodasi')
            ->select(
                'akomodasi.id_akomodasi',
                'akomodasi.nama_akomodasi',
                'akomodasi.slug',
                'akomodasi.jenis',
                'akomodasi.deskripsi',
                'akomodasi.alamat',
                'akomodasi.link_maps',
                DB::raw('AVG(ulasan.rating) as avg_rating'),
                DB::raw('COUNT(ulasan.id_ulasan) as total_reviews')
            )
            ->groupBy(
                'akomodasi.id_akomodasi',
                'akomodasi.nama_akomodasi',
                'akomodasi.slug',
                'akomodasi.jenis',
                'akomodasi.deskripsi',
                'akomodasi.alamat',
                'akomodasi.link_maps',
                'akomodasi.id_admin',
                'akomodasi.id_destinasi'
            )
            ->with('foto')
            ->inRandomOrder()
            ->limit(8)
            ->get();

        $highestRating = Akomodasi::query()
            ->leftJoin('ulasan', 'ulasan.id_akomodasi', '=', 'akomodasi.id_akomodasi')
            ->select(
                'akomodasi.id_akomodasi',
                'akomodasi.nama_akomodasi',
                'akomodasi.slug',
                'akomodasi.jenis',
                'akomodasi.deskripsi',
                'akomodasi.alamat',
                'akomodasi.link_maps',
                'akomodasi.id_admin',
                'akomodasi.id_destinasi',
                DB::raw('AVG(ulasan.rating) as avg_rating'),
                DB::raw('COUNT(ulasan.id_ulasan) as total_reviews')
            )
            ->groupBy(
                'akomodasi.id_akomodasi',
                'akomodasi.nama_akomodasi',
                'akomodasi.slug',
                'akomodasi.jenis',
                'akomodasi.deskripsi',
                'akomodasi.alamat',
                'akomodasi.link_maps',
                'akomodasi.id_admin',
                'akomodasi.id_destinasi'
            )
            ->orderByDesc('avg_rating')
            ->orderByDesc('total_reviews')
            ->with('foto')
            ->limit(8)
            ->get();

        $destinations = Destinasi::orderBy('desa')->get();

        return response()->json([
            'success' => true,
            'data'    => [
                'you_might_like' => $youMightLike,
                'highest_rating' => $highestRating,
                'destinations'   => $destinations,
            ]
        ]);
    }
}
