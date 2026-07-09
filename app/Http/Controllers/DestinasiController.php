<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;

class DestinasiController extends Controller
{
    public function show($slug)
    {
        $destinasi = Destinasi::where('slug', $slug)->firstOrFail();

        // BASE QUERY
        $akomodasiQuery = $destinasi->akomodasi()
            ->with(['foto', 'ulasan'])
            ->withMin('hargaOta', 'harga');

        // FILTER TYPE (Hotel / Villa)
        if (request('type')) {
            $akomodasiQuery->where('jenis', request('type'));
        }

        // FILTER PRICE
        if (request('price') === 'budget') {
            $akomodasiQuery->having('harga_ota_min_harga', '<=', 1300000);
        }

        if (request('price') === 'luxury') {
            $akomodasiQuery->having('harga_ota_min_harga', '>=', 1500000);
        }

        // SORT BY RATING
        if (request('sort') === 'rating_asc') {
            $akomodasiQuery
                ->withAvg('ulasan', 'rating')
                ->orderBy('ulasan_avg_rating', 'asc');
        }

        // SORT (OPTIONAL)
        if (request('sort') === 'rating_desc') {
            $akomodasiQuery
                ->withAvg('ulasan', 'rating')
                ->orderBy('ulasan_avg_rating', 'desc');
        }

        if (request('sort') === 'rating_asc') {
            $akomodasiQuery
                ->withAvg('ulasan', 'rating')
                ->orderBy('ulasan_avg_rating', 'asc');
        }

        $akomodasi = $akomodasiQuery->get();

        // OTHER DESTINATIONS
        $otherDestinations = Destinasi::where('id_destinasi', '!=', $destinasi->id_destinasi)
            ->limit(6)
            ->get();

        return view('destinations.detail', compact(
            'destinasi',
            'akomodasi',
            'otherDestinations'
        ));
    }

    public function index()
    {
        $destinasi = Destinasi::all();

        return view('destinations', compact('destinasi'));
    }
}
