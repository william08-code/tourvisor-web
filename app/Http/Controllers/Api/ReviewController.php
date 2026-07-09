<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Akomodasi;
use App\Models\Ulasan;
use App\Models\FotoUlasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReviewController extends Controller
{
    // GET semua review milik user yang login
    public function index()
    {
        $reviews = Ulasan::with(['akomodasi.foto', 'foto', 'user'])
            ->where('id_user', Auth::id())
            ->orderBy('tanggal_ulasan', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $reviews
        ]);
    }

    // GET semua review milik sebuah akomodasi (public)
    public function indexByAkomodasi(string $slug)
    {
        $akomodasi = Akomodasi::where('slug', $slug)->firstOrFail();

        $reviews = Ulasan::with(['user', 'foto'])
            ->where('id_akomodasi', $akomodasi->id_akomodasi)
            ->orderBy('tanggal_ulasan', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $reviews
        ]);
    }

    // POST buat atau edit review
    public function store(Request $request, string $slug)
    {
        $akomodasi = Akomodasi::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'rating'    => 'required|integer|min:1|max:5',
            'komentar'  => 'required|string|max:500',
            'photos.*'  => 'image|mimes:jpg,jpeg,png,webp|max:3072',
            'review_id' => 'nullable|integer',
        ]);

        // EDIT
        if ($request->filled('review_id')) {
            $ulasan = Ulasan::where('id_ulasan', $request->review_id)
                ->where('id_user', Auth::id())
                ->firstOrFail();

            $ulasan->update([
                'rating'         => $validated['rating'],
                'komentar'       => $validated['komentar'],
                'tanggal_ulasan' => Carbon::now()->toDateTimeString(),
            ]);

            $message = 'Review updated successfully';
        } else {
            // CREATE
            $ulasan = Ulasan::create([
                'id_user'        => Auth::id(),
                'id_akomodasi'   => $akomodasi->id_akomodasi,
                'rating'         => $validated['rating'],
                'komentar'       => $validated['komentar'],
                'tanggal_ulasan' => Carbon::now()->toDateTimeString(),
            ]);

            $message = 'Review submitted successfully';
        }

        // SIMPAN FOTO BARU
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $path = $file->store('reviews', 'public');

                FotoUlasan::create([
                    'id_ulasan' => $ulasan->id_ulasan,
                    'link_foto' => $path,
                ]);
            }
        }

        // HAPUS FOTO YANG DIHAPUS USER
        if ($request->filled('deleted_photos')) {
            $paths = explode(',', $request->deleted_photos);

            $ulasan->foto()
                ->whereIn('link_foto', $paths)
                ->delete();
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $ulasan->load('foto')
        ]);
    }

    // DELETE review
    public function destroy(Ulasan $review)
    {
        abort_if($review->id_user !== Auth::id(), 403);

        $review->delete();

        return response()->json([
            'success' => true,
            'message' => 'Review deleted successfully'
        ]);
    }
}
