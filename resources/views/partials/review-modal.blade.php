@php
$reviews = $reviews ?? collect();
$totalReviews = $totalReviews ?? $reviews->count();
$avgRating = $avgRating ?? ($totalReviews > 0 ? round($reviews->avg('rating'), 1) : 0);
$ratingStats = $ratingStats ?? [];
@endphp

<div id="reviewModal" class="review-overlay hidden">
    <div class="review-modal">

        {{-- HEADER --}}
        <div class="review-modal-header">
            <h2>Reviews</h2>
            <button id="closeReviewModal" class="review-close" aria-label="Close">&times;</button>
        </div>

        <div class="review-divider"></div>

        {{-- SUMMARY --}}
        <div class="review-summary">

            {{-- LEFT --}}
            <div class="review-score">
                <div class="review-score-number">{{ number_format($avgRating, 1) }}</div>

                <div class="review-score-stars">
                    @for ($i = 1; $i <= 5; $i++)
                        <img
                        src="{{ asset('assets/' . ($i <= floor($avgRating) ? 'star.png' : 'gray-star.png')) }}"
                        alt="star">
                        @endfor
                </div>
            </div>

            {{-- RIGHT --}}
            <div class="review-right">
                <div class="review-bars">
                    @for ($i = 5; $i >= 1; $i--)
                    @php
                    $count = $ratingStats[$i]['count'] ?? 0;
                    $percent = $ratingStats[$i]['percent'] ?? 0;
                    @endphp

                    <div class="rating-row">
                        <span class="rating-number">{{ $i }}</span>
                        <span class="rating-star">
                            <img src="{{ asset('assets/star.png') }}" alt="star" class="rating-star-icon">
                        </span>

                        <div class="progress">
                            <div class="progress-fill" style="width: {{ $percent }}%;"></div>
                        </div>

                        <span class="rating-count">({{ $count }} reviews)</span>
                    </div>
                    @endfor
                </div>

            </div>

        </div>

        {{-- ALL REVIEWS --}}
        <div class="review-list">
            <h3>All reviews ({{ $totalReviews }})</h3>

            <a href="{{ route('reviews.create', $akomodasi->slug) }}"
                class="write-review-btn">
                Write review
            </a>

        </div>

        @forelse ($reviews as $review)
        @php
        $user = $review->user;
        @endphp
        <div class="review-item">
            <div class="review-item-head">

                <div class="review-user">
                    <img
                            src="{{ $user->avatar }}"
                            alt="{{ $user->nama }}"
                            class="avatar"
                        >

                    <div class="review-user-meta">
                        <strong>{{ $review->user->nama ?? 'Anonymous' }}</strong>

                        <p>
                            @php
                            $tgl = $review->tanggal_ulasan ?? null;
                            @endphp

                            {{ $tgl ? \Carbon\Carbon::parse($tgl)->diffForHumans() : '-' }}
                        </p>
                    </div>
                </div>

                <div class="review-rating">
                    @php
                    $filledStars = floor($review->rating);
                    @endphp

                    @for ($i = 1; $i <= 5; $i++)
                        <img
                        src="{{ asset('assets/' . ($i <= $filledStars ? 'star.png' : 'gray-star.png')) }}"
                        alt="star"
                        class="review-rating-star-icon">
                        @endfor
                </div>

            </div>

            @if(!empty($review->komentar))
            <p class="review-text">{{ $review->komentar }}</p>
            @endif

            {{-- FOTO ULASAN --}}
            @if($review->relationLoaded('foto') && $review->foto && $review->foto->count())
            <div class="review-photos">
                @foreach($review->foto as $foto)
                <img
                    src="{{ asset('storage/' . $foto->link_foto) }}"
                    alt="Review photo"
                    class="review-photo-thumb"
                    data-full="{{ asset('storage/' . $foto->link_foto) }}">
                @endforeach
            </div>
            @endif
        </div>
        @empty
        <p class="review-empty">There's no review yet.</p>
        @endforelse
    </div>
</div>