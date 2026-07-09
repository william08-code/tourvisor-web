@extends('layouts.main')

@section('content')
<div class="container review-page">
    <h1 class="page-title">Reviews</h1>

    <div class="review-wrapper">
        @forelse ($reviews as $review)
        @php
        $akomodasi = $review->akomodasi;
        $user = $review->user;

        // Foto akomodasi
        $fotoAkomodasi = $akomodasi?->foto->first();

        // Rating akomodasi
        $avgRating = $akomodasi
        ? round($akomodasi->ulasan->avg('rating') ?? 0, 1)
        : 0;

        $totalReviews = $akomodasi
        ? $akomodasi->ulasan->count()
        : 0;
        @endphp

        <div class="review-card">

            <!-- LEFT: Accommodation -->
            <div class="review-accommodation">
                @if ($akomodasi)
                <img
                    src="{{ $fotoAkomodasi
                            ? asset($fotoAkomodasi->filename)
                            : asset('assets/placeholder.jpg') }}"
                    class="accommodation-img"
                    alt="{{ $akomodasi->nama_akomodasi }}">

                <div class="accommodation-info">
                    <h3>{{ $akomodasi->nama_akomodasi }}</h3>

                    <div class="rating-stars">
                        @for ($i = 1; $i <= 5; $i++)
                            <img
                            src="{{ asset('assets/' . ($i <= floor($avgRating) ? 'star.png' : 'gray-star.png')) }}"
                            class="star"
                            alt="star">
                            @endfor

                            <span class="rating-text">
                                {{ $avgRating }} ({{ $totalReviews }} reviews)
                            </span>
                    </div>
                </div>
                @else
                <img
                    src="{{ asset('assets/placeholder.jpg') }}"
                    class="accommodation-img"
                    alt="Akomodasi tidak ditemukan">

                <div class="accommodation-info">
                    <h3>Accommodations not found</h3>
                    <small>Reviews are still saved</small>
                </div>
                @endif
            </div>

            <!-- RIGHT: Review Content -->
            <div class="review-content">
                <div class="review-header">
                    <div class="user-info">
                        <img
                            src="{{ $user->avatar }}"
                            alt="{{ $user->nama }}"
                            class="user-avatar">

                        <div class="user-meta">
                            <span class="user-name">{{ $user->nama }}</span>
                            <span class="review-date">
                                {{ $review->tanggal_ulasan->diffForHumans() }}
                            </span>
                        </div>
                    </div>

                    <div class="stars">
                        @for ($i = 1; $i <= 5; $i++)
                            <img
                            src="{{ asset('assets/' . ($i <= floor($avgRating) ? 'star.png' : 'gray-star.png')) }}"
                            class="star"
                            alt="star">
                            @endfor
                    </div>
                </div>

                <p class="review-text">
                    {{ $review->komentar }}
                </p>

                @if ($review->foto->count())
                <div class="review-images">
                    @foreach ($review->foto as $foto)
                    <img
                        src="{{ asset('storage/' . $foto->link_foto) }}"
                        alt="Review photo">
                    @endforeach
                </div>
                @endif

                <div class="review-actions">
                    <a
                        href="{{ route('reviews.create', [
                            'slug' => $akomodasi->slug,
                            'review_id' => $review->id_ulasan
                        ]) }}"
                        class="btn-outline">
                        Edit
                    </a>

                    <form action="{{ route('reviews.destroy', $review) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button
                            class="btn-danger"
                            onclick="return confirm('Delete this review?')">
                            Delete
                        </button>
                    </form>
                </div>
            </div>

        </div>
        @empty
        <p>No reviews yet.</p>
        @endforelse
    </div>
</div>
@endsection