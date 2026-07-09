@extends('layouts.main')


@section('content')
<section class="profile-page">
    <div class="container">


        <h1 class="profile-title">Profile</h1>


        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <img src="{{ Auth::user()->avatar ?? '/assets/avatar-placeholder.png' }}" alt="{{ Auth::user()->nama }}">
                </div>


                <div class="profile-info">
                    <h2>{{ Auth::user()->nama }}</h2>
                    <a href="mailto:{{ Auth::user()->email }}" class="profile-email">
                        {{ Auth::user()->email }}
                    </a>
                </div>


                <div class="profile-action">
                    <button class="btn-edit-profile">Edit Profile</button>
                </div>
            </div>


            <div class="profile-body">
                <h3>About me</h3>
                <p class="profile-about">
                    {{ Auth::user()->tentang }}
                </p>
            </div>
        </div>


    </div>
</section>

<!-- Edit Profile Modal -->
<div class="modal-overlay" id="editProfileModal">
    <div class="modal-card">

        <div class="modal-header">
            <h3>Edit Profile</h3>
            <button class="modal-close" id="closeEditProfile">&times;</button>
        </div>

        <form
            id="editProfileForm"
            class="edit-profile-form"
            enctype="multipart/form-data"
            data-action="{{ route('profile.update') }}">

            <div class="modal-body">

                <!-- Avatar -->
                <div class="edit-avatar">
                    <img src="{{ Auth::user()->avatar }}" id="avatarPreview">

                    <label class="change-avatar-btn">
                        Change photo
                        <input
                            type="file"
                            name="avatar"
                            id="avatarInput"
                            accept="image/*"
                            hidden>
                    </label>
                </div>

                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="nama" value="{{ Auth::user()->nama }}">
                </div>

                <div class="form-group">
                    <label>About me</label>
                    <textarea id="tentang" name="tentang" placeholder="Write some details about yourself" maxlength="200">{{ Auth::user()->tentang }}</textarea>
                    <div class="char-counter">
                        <span id="tentangCount">0</span> / 200
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button type="submit" class="btn-primary">Save changes</button>
            </div>

        </form>

    </div>
</div>

@endsection