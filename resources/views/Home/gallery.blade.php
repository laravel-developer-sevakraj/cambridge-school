
@extends('home.homelayout')
@section('content')

<section class="banner">
    <h5>Gallery</h5>

    <p>
        <a class="text-decoration-none text-white" href="/">
            Home /
        </a>
        <span> Gallery</span>
    </p>
</section>

<!-- Photo Gallery -->
<section class="gallery-section">

    <div class="gallery-grid">

        <div class="gallery-item tall">
            <img src="{{ asset('image/director.webp') }}"
                 alt="School Director"
                 onclick="openGallery(this)">
        </div>

        <div class="gallery-item">
            <img src="{{ asset('image/director.webp') }}"
                 alt="School Classroom"
                 onclick="openGallery(this)">
        </div>

        <div class="gallery-item">
            <img src="{{ asset('image/director.webp') }}"
                 alt="School Activities"
                 onclick="openGallery(this)">
        </div>

        <div class="gallery-item">
            <img src="{{ asset('image/director.webp') }}"
                 alt="School Playground"
                 onclick="openGallery(this)">
        </div>

        <div class="gallery-item">
            <img src="{{ asset('image/director.webp') }}"
                 alt="School Building"
                 onclick="openGallery(this)">
        </div>

        <div class="gallery-item tall">
            <img src="{{ asset('image/director.webp') }}"
                 alt="School Teachers"
                 onclick="openGallery(this)">
        </div>

        <div class="gallery-item">
            <img src="{{ asset('image/director.webp') }}"
                 alt="School Children"
                 onclick="openGallery(this)">
        </div>

        <div class="gallery-item">
            <img src="{{ asset('image/director.webp') }}"
                 alt="Kids Classroom"
                 onclick="openGallery(this)">
        </div>

        <div class="gallery-item">
            <img src="{{ asset('image/director.webp') }}"
                 alt="Sports Activities"
                 onclick="openGallery(this)">
        </div>

        <div class="gallery-item">
            <img src="{{ asset('image/director.webp') }}"
                 alt="School Function"
                 onclick="openGallery(this)">
        </div>

        <div class="gallery-item">
            <img src="{{ asset('image/director.webp') }}"
                 alt="School Event"
                 onclick="openGallery(this)">
        </div>

        <div class="gallery-item">
            <img src="{{ asset('image/director.webp') }}"
                 alt="School Activity"
                 onclick="openGallery(this)">
        </div>

    </div>

</section>

<!-- Image Preview Modal -->
<div class="gallery-modal" id="galleryModal"
     onclick="closeGallery()">

    <span class="close-btn">&times;</span>

    <img id="previewImage" src="" alt="Gallery Preview">

</div>
@endsection