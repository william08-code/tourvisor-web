@extends('layouts.main')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">

    {{-- HEADER --}}
    <div class="mb-8">

        <div class="flex justify-between items-start gap-6">

            {{-- LEFT --}}
            <div>
                <h1 class="text-4xl font-bold mb-3">
                    {{ $akomodasi->nama_akomodasi }}
                </h1>

                {{-- Rating --}}
                <div class="flex items-center gap-3 text-sm text-gray-700 mb-2">
                    <div class="flex items-center gap-1">
                        @for ($i = 1; $i <= 5; $i++)
                            <img
                            src="{{ asset('assets/' . ($i <= round($avgRating) ? 'star.png' : 'gray-star.png')) }}"
                            class="h-4 w-4"
                            alt="star">
                            @endfor
                    </div>

                    <span class="font-medium">
                        {{ number_format($avgRating, 1) }}
                    </span>

                    <span class="text-gray-500">
                        ({{ number_format($totalReviews) }} reviews)
                    </span>
                </div>

                {{-- Address --}}
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <img src="{{ asset('assets/navigation.png') }}" class="h-4 w-4">
                    <span>{{ $akomodasi->alamat }}</span>
                </div>
            </div>

            {{-- RIGHT ACTIONS --}}
            <div class="flex items-center gap-4 text-sm">

                {{-- Review --}}
                <a
                    href="{{ route('reviews.create', $akomodasi->slug) }}"
                    class="flex items-center gap-2 hover:opacity-70">
                    <img src="{{ asset('assets/pen.png') }}" class="h-5 w-5">
                    <span>Review</span>
                </a>

                {{-- Share --}}
                <div class="share-wrapper">
                    <button
                        type="button"
                        id="shareBtn"
                        class="flex items-center gap-2 hover:opacity-70 relative">
                        <img src="{{ asset('assets/share.png') }}" class="h-5 w-5">
                        <span>Share</span>
                    </button>

                    <div
                        id="sharePopup"
                        class="share-popup hidden">
                        <p class="share-title">Share this place</p>

                        <button
                            type="button"
                            class="copy-link-btn"
                            id="copyLinkBtn"
                            data-link="{{ url()->current() }}">
                            Copy link
                        </button>

                        <span class="copy-feedback hidden" id="copyFeedback">
                            Link copied!
                        </span>
                    </div>
                </div>

                {{-- Favorite --}}
                @php
                $isFavorited = auth()->check() && $akomodasi->isFavoritedBy(auth()->id());
                @endphp

                <button
                    type="button"
                    class="js-toggle-favorite flex items-center gap-2 hover:opacity-70"
                    data-id="{{ $akomodasi->id_akomodasi }}"
                    data-icon-on="{{ asset('assets/red-heart.png') }}"
                    data-icon-off="{{ asset('assets/favorite.png') }}">
                    <img
                        src="{{ asset('assets/' . ($isFavorited ? 'red-heart.png' : 'favorite.png')) }}"
                        class="h-5 w-5 favorite-icon-detail"
                        alt="favorite">
                    <span class="favorite-text">
                        {{ $isFavorited ? 'Favorited' : 'Favorite' }}
                    </span>
                </button>

            </div>
        </div>

    </div>


    {{-- ===================== GALLERY ===================== --}}
    @php
    $photos = $akomodasi->foto ?? collect();
    $gallery = $photos->take(5)->values();

    $mainPhoto = $gallery->get(0);
    $sidePhotos = $gallery->slice(1, 4)->values();

    $photoUrl = function ($photo) {
    return $photo
    ? asset($photo->filename)
    : asset('assets/placeholder.jpg');
    };
    @endphp

    <div class="mt-8">
        <div class="grid grid-cols-12 gap-4">

            {{-- FOTO BESAR KIRI --}}
            <div class="col-span-12 lg:col-span-7">
                <div class="h-[360px] md:h-[420px] lg:h-[460px] overflow-hidden bg-gray-100
                        rounded-l-[30px] rounded-tr-none rounded-br-none">
                    <a
                        href="{{ $photoUrl($mainPhoto) }}"
                        class="accommodation-lightbox"
                        data-gallery="akomodasi-gallery">
                        <img
                            src="{{ $photoUrl($mainPhoto) }}"
                            alt="{{ $akomodasi->nama_akomodasi }}"
                            class="w-full h-full object-cover cursor-pointer">
                    </a>
                </div>
            </div>

            {{-- FOTO KECIL KANAN --}}
            <div class="col-span-12 lg:col-span-5">
                <div class="grid grid-cols-2 gap-4 h-[360px] md:h-[420px] lg:h-[460px]">

                    @foreach ($sidePhotos as $index => $photo)
                    @php
                    $radiusClass = match ($index) {
                    1 => 'rounded-tr-[30px]',
                    3 => 'rounded-br-[30px]',
                    default => '',
                    };
                    @endphp

                    <div class="overflow-hidden bg-gray-100 {{ $radiusClass }}">
                        <a
                            href="{{ $photoUrl($photo) }}"
                            class="accommodation-lightbox w-full h-full block"
                            data-gallery="akomodasi-gallery">
                            <img
                                src="{{ $photoUrl($photo) }}"
                                alt="Gallery photo {{ $index + 2 }}"
                                class="w-full h-full object-cover cursor-pointer">
                        </a>
                    </div>
                    @endforeach

                </div>
            </div>

        </div>
    </div>



    {{-- ================= DESCRIPTION ================= --}}
    <div class="prose max-w-prose mt-8 mb-15">
        {!! nl2br(e($akomodasi->deskripsi)) !!}
    </div>


    {{-- PRICE COMPARISON --}}
    @if($prices->count())
    <div class="border-[1.5px] rounded-[50px] p-8 mb-12 bg-white">

        <h2 class="border-b-1 border-gray-300 pb-6 text-[24px] font-semibold mb-6">
            View prices for your travel dates
        </h2>

        <div class="space-y-5">
            @foreach($prices as $price)
            <div class="flex items-center justify-between border-b-1 border-gray-300 pb-6 last:border-0 last:pb-0">

                {{-- OTA Info --}}
                <div class="flex items-center gap-4">
                    <img
                        src="{{ asset('assets/'.$price->logo_ota) }}"
                        alt="{{ $price->nama_ota }}"
                        class="h-10 w-auto object-contain">
                    <span class="text-sm text-gray-600 hidden sm:block">
                    </span>
                </div>

                {{-- Price --}}
                <div class="text-lg font-semibold">
                    IDR {{ number_format($price->harga, 0, ',', '.') }}
                </div>

                {{-- CTA --}}
                <form
                    action="{{ route('redirect.ota') }}"
                    method="POST"
                    target="_blank"
                    class="inline-block">
                    @csrf

                    <input type="hidden" name="id_akomodasi" value="{{ $akomodasi->id_akomodasi }}">
                    <input type="hidden" name="nama_ota" value="{{ $price->nama_ota }}">
                    <input type="hidden" name="redirect_url" value="{{ $price->link_booking }}">

                    <button
                        type="submit"
                        class="border-[1.5px] border-black rounded-full px-6 py-3 text-sm font-medium hover:bg-black hover:text-white transition">
                        View deal
                    </button>
                </form>
            </div>
            @endforeach
        </div>

    </div>
    @endif

    {{-- ===================== FACILITIES ===================== --}}
    @if($akomodasi->fasilitas->count())
    <section class="mt-15 mb-15">
        <div class="border-[1.5px] border-black rounded-[50px] px-8 py-10">

            {{-- Title --}}
            <h2 class="text-[24px] font-semibold mb-6">Facilities</h2>
            <div class="h-px bg-gray-300 mb-6"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

                {{-- PROPERTY AMENITIES --}}
                <div>
                    <h3 class="font-medium text-[16px] mb-6">Property amenities</h3>

                    <div class="grid grid-cols-2 gap-y-5 gap-x-6">
                        @foreach($akomodasi->fasilitas->where('kategori', 'property') as $facility)
                        <div class="flex items-center gap-3 text-sm">
                            <img
                                src="{{ asset('assets/' . $facility->icon) }}"
                                alt=""
                                class="w-5 h-5 object-contain">
                            <span>{{ $facility->nama_fasilitas }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- ROOM FEATURES --}}
                <div>
                    <h3 class="font-medium text-[16px] mb-6">Room features</h3>

                    <div class="grid grid-cols-2 gap-y-5 gap-x-6">
                        @foreach($akomodasi->fasilitas->where('kategori', 'room') as $facility)
                        <div class="flex items-center gap-3 text-sm">
                            <img
                                src="{{ asset('assets/' . $facility->icon) }}"
                                alt=""
                                class="w-5 h-5 object-contain">
                            <span>{{ $facility->nama_fasilitas }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>
    @endif



    {{-- REVIEWS --}}
    <section class="mb-15 mt-15">
        <div class="border-[1.5px] border-black rounded-[50px] px-8 py-10">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-[24px] font-semibold">Reviews</h2>
                <button
                    id="openReviewModal"
                    class="bg-black text-white px-6 py-3 rounded-full text-sm transition-transform hover:scale-105">
                    See all reviews
                </button>
            </div>

            <div class="h-px bg-gray-300 mb-6"></div>

            {{-- Reviews Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-20 gap-y-14">

                @foreach($akomodasi->ulasan->take(4) as $review)
                <div>

                    {{-- User info --}}
                    @php
                    $user = $review->user;
                    @endphp
                    <div class="flex items-center gap-4 mb-3">
                        {{-- Avatar --}}
                        <img
                            src="{{ $user->avatar }}"
                            alt="{{ $user->nama }}"
                            class="w-12 h-12 rounded-full bg-gray-300 flex-shrink-0">

                        <div>
                            <p class="font-semibold">{{ $review->user->nama ?? 'Anonymous' }}</p>
                            <p class="text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($review->tanggal_ulasan)->diffForHumans() }}
                            </p>
                        </div>
                    </div>

                    {{-- Rating --}}
                    <div class="flex items-center gap-2 mb-3">
                        <div class="flex items-center gap-1">
                            @for($i = 1; $i <= 5; $i++)
                                <img
                                src="{{ asset('assets/' . ($i <= round($review->rating) ? 'star.png' : 'gray-star.png')) }}"
                                class="w-4 h-4"
                                alt="">
                                @endfor
                        </div>
                    </div>

                    {{-- Comment --}}
                    <p class="text-sm leading-relaxed text-gray-700">
                        {{ $review->komentar }}
                    </p>

                </div>
                @endforeach

            </div>
        </div>
    </section>

    {{-- LOCATION --}}
    <section class="mb-15 mt-15">
        <div class="border-[1.5px] border-black rounded-[50px] overflow-hidden">

            {{-- Header --}}
            <div class="px-10 py-8">
                <h2 class="text-[24px] font-semibold mb-6">Location</h2>
                <div class="h-px bg-gray-300 mb-6"></div>

                {{-- Address --}}
                <div class="flex items-center gap-3 text-sm text-gray-700">
                    <img
                        src="{{ asset('assets/navigation.png') }}"
                        class="w-5 h-5"
                        alt="Location icon">
                    <span>{{ $akomodasi->alamat }}</span>
                </div>
            </div>

            {{-- Map --}}
            <div class="w-full h-[420px]">
                <iframe
                    src="{{ $akomodasi->link_maps }}"
                    class="w-full h-full border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

        </div>
    </section>



    {{-- YOU MAY ALSO LIKE --}}
    <section class="mt-16">
        <h2 class="text-[24px] font-semibold mb-6">You may also like</h2>

        <div class="relative flex justify-content mx-auto">

            {{-- LEFT --}}
            <button
                id="prevBtn"
                class="absolute -left-15 top-1/2 -translate-y-1/2 z-50">
                <img src="{{ asset('assets/left-arrow.png') }}" class="w-10 h-10">
            </button>

            {{-- SLIDER --}}
            <div
                id="youMayLikeContainer"
                class="flex gap-7 overflow-x-auto scroll-smooth no-scrollbar">
                @foreach ($youMayLike as $item)
                @include('partials.you-may-like-card', ['item' => $item])
                @endforeach
            </div>

            {{-- RIGHT --}}
            <button
                id="nextBtn"
                class="absolute -right-14 top-1/2 -translate-y-1/2 z-50">
                <img src="{{ asset('assets/right-arrow.png') }}" class="w-10 h-10">
            </button>

        </div>
    </section>
</div>

@include('partials.review-modal', [
'akomodasi' => $akomodasi,
'reviews' => $reviews,
'avgRating' => $avgRating,
'totalReviews' => $totalReviews,
'ratingStats' => $ratingStats,
])

@endsection