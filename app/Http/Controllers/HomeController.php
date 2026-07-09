<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Akomodasi;
use App\Models\Destinasi;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [

            // You might like these 
            'youMightLike' => Akomodasi::inRandomOrder()
                ->limit(8)
                ->get(),

            // Highest rating 
            'highestRating' => Akomodasi::query()
                ->leftJoin(
                    'ulasan',
                    'ulasan.id_akomodasi',
                    '=',
                    'akomodasi.id_akomodasi'
                )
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
                    DB::raw('COUNT(ulasan.id_ulasan) as reviews_count')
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
                ->orderByDesc('reviews_count')
                ->limit(8)
                ->get(),

                'destinations' => Destinasi::orderBy('desa')->get(),
        ]);
    }
}
