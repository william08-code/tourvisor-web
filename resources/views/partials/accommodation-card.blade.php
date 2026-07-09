@php
if (!isset($item)) {
throw new Exception('accommodation-card membutuhkan variabel $item');
}
@endphp


<a
    href="{{ route('accommodations.show', $item->slug) }}"
    class="block group">

    {{-- IMAGE --}}
    <div class="relative w-[272px] h-[292px] rounded-[20px] overflow-hidden mb-3">

        @php
        $photo = $item->foto->first();
        @endphp

        <img
            src="{{ $photo ? asset($photo->filename) : asset('assets/placeholder.jpg') }}"
            alt="{{ $item->nama_akomodasi }}"
            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">

        {{-- FAVORITE ICON --}}
        <button
            type="button"
            class="favorite-btn absolute top-3 right-3 z-20
           w-10 h-10
           rounded-full
           bg-white
           flex items-center justify-center
           shadow-lg
           hover:scale-105
           transition"
           data-id="{{ $item->id_akomodasi }}">
            <img
                src="{{ auth()->check() && $item->isFavoritedBy(auth()->id())
                ? asset('assets/red-heart.png')
                : asset('assets/favorite.png') }}"
                class="w-6 h-6 block"
                alt="Favorite">
        </button>
    </div>

    {{-- NAME --}}
    <h3 class="font-medium text-[20px] mb-1 leading-snug">
        {{ $item->nama_akomodasi }}
    </h3>

    {{-- RATING --}}
    @php
    $avgRating = $item->ulasan->avg('rating') ?? 0;
    $totalReviews = $item->ulasan->count();
    $roundedRating = floor($avgRating);
    @endphp

    <div class="flex items-center gap-2 text-xs text-gray-600">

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
        <span class="font-medium text-[14px]">
            {{ number_format($avgRating, 1) }}
        </span>

        {{-- REVIEWS --}}
        <span class="text-gray-500 text-[14px]">
            ({{ $totalReviews }} reviews)
        </span>
    </div>
</a>