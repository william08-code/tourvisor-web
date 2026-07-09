<?php

namespace App\Http\Controllers;

use App\Models\Akomodasi;
use App\Models\Ulasan;
use App\Models\FotoUlasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Ulasan::with(['akomodasi', 'foto'])
            ->where('id_user', auth::id())
            ->orderBy('tanggal_ulasan', 'desc')
            ->get();

        return view('reviews.mine', compact('reviews'));
    }

    public function destroy(Ulasan $review)
    {
        abort_if($review->id_user !== auth::id(), 403);

        $review->delete();
        return back()->with('success', 'Review deleted');
    }

    public function create(Request $request, string $slug)
    {
        $akomodasi = Akomodasi::where('slug', $slug)->firstOrFail();

        $review = null;

        if ($request->has('review_id')) {
            $review = Ulasan::with('foto')
                ->where('id_ulasan', $request->review_id)
                ->where('id_user', Auth::id())
                ->firstOrFail();
        }

        return view('reviews.create', compact('akomodasi', 'review'));
    }

    public function store(Request $request, string $slug)
    {
        $akomodasi = Akomodasi::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:500',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        /* EDIT */
        if ($request->has('review_id')) {

            $ulasan = Ulasan::where('id_ulasan', $request->review_id)
                ->where('id_user', Auth::id())
                ->firstOrFail();

            // UPDATE ULASAN
            $ulasan->update([
                'rating'         => $validated['rating'],
                'komentar'       => $validated['komentar'],
                'tanggal_ulasan' => Carbon::now()->toDateTimeString(),
            ]);
        } else {

            /* CREATE */

            // SIMPAN ULASAN
            $ulasan = Ulasan::create([
                'id_user'        => Auth::id(),
                'id_akomodasi'   => $akomodasi->id_akomodasi,
                'rating'         => $validated['rating'],
                'komentar'       => $validated['komentar'],
                'tanggal_ulasan' => Carbon::now()->toDateTimeString(),
            ]);
        }

        /* SIMPAN FOTO */
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $path = $file->store('reviews', 'public');

                FotoUlasan::create([
                    'id_ulasan' => $ulasan->id_ulasan,
                    'link_foto' => $path,
                ]);
            }
        }

        if ($request->filled('deleted_photos')) {
            $photoIds = explode(',', $request->deleted_photos);

            $ulasan->foto()
                ->whereIn('id_foto_ulasan', $photoIds)
                ->delete();
        }

        if ($request->has('review_id')) {
            return redirect()
                ->route('reviews.mine')
                ->with('success', 'Review was successfully updated!');
        }

        return redirect()
            ->route('accommodations.show', $akomodasi->slug)
            ->with('success', 'Review was successfully sent!');
    }
}
