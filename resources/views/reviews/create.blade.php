@if ($errors->any())
<div style="color:red; margin-bottom:10px;">
    @foreach ($errors->all() as $error)
    <div>{{ $error }}</div>
    @endforeach
</div>
@endif

@extends('layouts.main')

@section('content')
<div class="review-form-page">

    <h1 class="review-form-title">Tell us, how was your stay?</h1>

    <div class="review-form-card">

        <form
            id="writeReviewForm"
            method="POST"
            action="{{ route('reviews.store', $akomodasi->slug) }}"
            enctype="multipart/form-data">
            @csrf
            @if(isset($review))
            @endif

            @if(isset($review))
            <input type="hidden" name="review_id" value="{{ $review->id_ulasan }}">
            <input type="hidden" name="deleted_photos" id="deletedPhotos" value="">
            @endif

            {{-- Rating --}}
            <div class="form-group">
                <label class="form-label">How would you rate your experience?</label>

                <div class="rating-input">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="star" data-value="{{ $i }}">★</span>
                        @endfor
                        <input type="hidden" name="rating" id="rating-value" value="{{ old('rating', $review->rating ?? '') }}">
                </div>
            </div>

            {{-- Review text --}}
            <div class="form-group">
                <label class="form-label">Write your review</label>
                <textarea
                    name="komentar"
                    class="form-textarea"
                    id="review-text"
                    maxlength="500"
                    placeholder="Share your experience..."
                    rows="4">{{ old('komentar', $review->komentar ?? '') }}</textarea>

                <div class="char-counter">
                    <span id="char-count">0</span>/500
                </div>

            </div>

            {{-- OLD PHOTOS (EDIT MODE) --}}
            @if(isset($review) && $review->foto->count())
            <div class="review-photo-section">

                <label class="form-label">Your uploaded photos</label>

                <div class="old-photos">
                    @foreach($review->foto as $foto)
                    <div class="photo-preview old">
                        <img src="{{ asset('storage/'.$foto->link_foto) }}">

                        {{-- tombol remove --}}
                        <button
                            type="button"
                            class="remove-photo"
                            data-id="{{ $foto->id_foto_ulasan }}">
                            ×
                        </button>
                    </div>
                    @endforeach
                </div>

            </div>
            @endif
            <div class="review-photo-upload">
                <label class="form-label">
                    Add some photos <span class="optional"> *Optional</span>
                </label>
                <div class="photo-preview" id="photoPreview"></div>

                <label class="photo-upload-box">
                    <input
                        type="file"
                        name="photos[]"
                        multiple
                        accept="image/*"
                        class="photo-input"
                        id="photoInput">

                    <div class="photo-upload-content">
                        <img
                            src="{{ asset('assets/add-image.png') }}"
                            alt="Add image"
                            class="photo-upload-icon">
                        <p>Click to add photos</p>
                    </div>
                </label>
            </div>

            {{-- Submit --}}
            <button type="submit" class="submit-review-btn" id="submitReviewBtn" disabled>
                Continue
            </button>

            @guest
            <input type="hidden" id="isGuest" value="1">
            @endguest
            @auth
            <input type="hidden" id="isGuest" value="0">
            @endauth

        </form>
    </div>

</div>
@endsection