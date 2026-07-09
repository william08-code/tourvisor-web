<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destinasi;
use App\Models\Akomodasi;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $q = trim($request->q);

        if (!$q) {
            return redirect()->route('home');
        }

        // DESTINASI
        $destinasi = Destinasi::where('desa', 'LIKE', '%' . $q . '%')->first();

        if ($destinasi) {
            return redirect()->route('destinations.show', $destinasi->slug);
        }

        // AKOMODASI
        $akomodasi = Akomodasi::where('nama_akomodasi', 'LIKE', "%$q%")->first();

        if ($akomodasi) {
            return redirect()->route('accommodations.show', $akomodasi->slug);
        }

        return redirect()->route('home');
    }

    public function suggest(Request $request)
    {
        $q = trim($request->q);

        if (strlen($q) < 2) {
            return response()->json([]);
        }

        // DESTINATION
        $destinations = Destinasi::where('desa', 'LIKE', "%$q%")
            ->limit(5)
            ->get()
            ->map(fn($d) => [
                'type' => 'destination',
                'title' => $d->desa,
                'subtitle' => 'Bali, Indonesia',
                'image' => asset('assets/' . $d->hero_image),
                'url' => route('destinations.show', $d->slug),
            ]);

        // ACCOMMODATION
        $accommodations = Akomodasi::where('nama_akomodasi', 'LIKE', "%$q%")
            ->with('foto') 
            ->limit(5)
            ->get()
            ->map(fn($a) => [
                'type' => 'accommodation',
                'title' => $a->nama_akomodasi,
                'subtitle' => ucfirst($a->jenis),
                'image' => $a->foto->first()
                    ? asset($a->foto->first()->filename)
                    : asset('images/placeholder.jpg'),
                'url' => route('accommodations.show', $a->slug),
            ]);

        return response()->json(
            $destinations->merge($accommodations)->values()
        );
    }
}
