
@extends('home.homelayout')
@section('content')

<!-- Page Banner -->
<section class="banner">
    <h5>Topper</h5>

    <p>
        <a class="text-decoration-none text-white" href="/">
            Home /
        </a>
        <span> Topper</span>
    </p>
</section>


<!-- Topper Students Section -->
<section class="topper-section">

    <div class="container topper-container">

        <div class="row g-3">

            <!-- Student 1 -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                <div class="topper-card">

                    <img src="{{ asset('image/t1.webp') }}"
                         alt="Anshika Pal">

                    <h3>Anshika Pal 8th Class (2024-25)</h3>

                </div>
            </div>


            <!-- Student 2 -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                <div class="topper-card">

                    <img src="{{ asset('image/t2.webp') }}"
                         alt="Aliya Ansari">

                    <h3>Aliya Ansari Class 1st (2025-26)</h3>

                </div>
            </div>


            <!-- Student 3 -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                <div class="topper-card">

                    <img src="{{ asset('image/t3.webp') }}"
                         alt="Pranjal Yadav">

                    <h3>Pranjal Yadav 4th Class (2024-25)</h3>

                </div>
            </div>


            <!-- Student 4 -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                <div class="topper-card">

                    <img src="{{ asset('image/t4.webp') }}"
                         alt="Kritika">

                    <h3>Kritika Class LKG (2024-25)</h3>

                </div>
            </div>

        </div>


        <!-- Add More Students Here -->
        <div class="row g-3 mt-2">

            <!-- Student 5 -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                <div class="topper-card">

                    <img src="{{ asset('image/t1.webp') }}"
                         alt="Student">

                    <h3>Topper Student</h3>

                </div>
            </div>

            <!-- Student 6 -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                <div class="topper-card">

                    <img src="{{ asset('image/t2.webp') }}"
                         alt="Student">

                    <h3>Topper Student</h3>

                </div>
            </div>

            <!-- Student 7 -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                <div class="topper-card">

                    <img src="{{ asset('image/t4.webp') }}"
                         alt="Student">

                    <h3>Topper Student</h3>

                </div>
            </div>

            <!-- Student 8 -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                <div class="topper-card">

                    <img src="{{ asset('image/t3.webp') }}"
                         alt="Student">

                    <h3>Topper Student</h3>

                </div>
            </div>

        </div>

    </div>

</section>


<!-- WhatsApp Button -->
<a href="https://wa.me/919876543210"
   class="whatsapp-btn" target="_blank">

    <i class="fa-brands fa-whatsapp"></i>

</a>


<!-- Floating Buttons -->
<div class="floating-buttons">

    <a href="tel:+919876543210">
        <i class="fa-solid fa-phone"></i>
    </a>

    <a href="#"
       onclick="window.scrollTo({top:0,behavior:'smooth'}); return false;">

        <i class="fa-solid fa-chevron-up"></i>

    </a>

</div>


@endsection
