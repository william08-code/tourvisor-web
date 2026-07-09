@extends('layouts.main')

@section('content')
<div class="container favorite-page">

    <h1 class="favorite-title">Favorites</h1>

    {{-- EMPTY STATE --}}
    @if($favorites->isEmpty())
    <p id="favorite-empty" class="empty-favorite">
        You don’t have any favorite accommodations yet.
    </p>
    @else
    <p id="favorite-empty" class="empty-favorite" style="display:none;">
        You don’t have any favorite accommodations yet.
    </p>
    @endif


    {{-- FAVORITE GRID --}}
    <div
        id="favorite-grid"
        class="
        grid
        grid-cols-1
        sm:grid-cols-2
        lg:grid-cols-3
        xl:grid-cols-4
        gap-x-6
        gap-y-10">
        @foreach($favorites as $fav)
        @php
        $akomodasi = $fav->akomodasi;
        $foto = $akomodasi?->foto->first();
        @endphp

        <div class="favorite-card w-[272px]" data-akomodasi-id="{{ $fav->id_akomodasi }}">

            {{-- IMAGE --}}
            <div class="relative w-[272px] h-[292px] rounded-[20px] overflow-hidden mb-3">

                <img
                    src="{{ $foto ? asset($foto->filename) : asset('assets/placeholder.jpg') }}"
                    alt="{{ $akomodasi->nama_akomodasi }}"
                    class="w-full h-full object-cover">

                {{-- FAVORITE ICON (STATIC RED) --}}
                <div class="absolute top-3 right-3 w-10 h-10 bg-white rounded-full shadow
                    flex items-center justify-center">
                    <img
                        src="{{ asset('assets/red-heart.png') }}"
                        class="w-6 h-6"
                        alt="favorite">
                </div>
            </div>

            {{-- NAME --}}
            <h3 class="font-medium text-[20px] mb-1 leading-snug">
                {{ $akomodasi->nama_akomodasi }}
            </h3>

            @php
            $avgRating = $akomodasi->ulasan->avg('rating') ?? 0;
            $totalReviews = $akomodasi->ulasan->count();
            $roundedRating = floor($avgRating);
            @endphp

            <div class="flex items-center gap-2 text-sm text-gray-600 mb-3">

                {{-- STARS --}}
                <div class="flex items-center gap-[4px]">
                    @for ($i = 1; $i <= 5; $i++)
                        <img
                        src="{{ asset('assets/' . ($i <= $roundedRating ? 'star.png' : 'gray-star.png')) }}"
                        class="w-4 h-4"
                        alt="star">
                        @endfor
                </div>

                {{-- NUMBER --}}
                <span class="font-medium">
                    {{ number_format($avgRating, 1) }}
                </span>

                {{-- REVIEWS --}}
                <span class="text-gray-500">
                    ({{ $totalReviews }} reviews)
                </span>
            </div>

            {{-- REMOVE --}}
            <button
                type="button"
                data-id="{{ $fav->id_akomodasi }}"
                class="btn-remove js-remove-favorite px-4 py-2 bg-red-500 text-white rounded-full text-sm
               hover:bg-red-600 transition">
                Remove
            </button>

        </div>
        @endforeach
    </div>

</div>
@endsection