
@extends('home.homelayout')
@section('content')

<section class="banner">
    <h5>About</h5>

    <p>
        <a class="text-decoration-none text-white" href="/">
            Home /
        </a>
        <span> About</span>
    </p>
</section>


<!-- About School Section -->
<section class="about-section">
    <div class="container about-container">

        <!-- First Row -->
        <div class="row align-items-start about-row">

            <div class="col-lg-6 col-md-6">
                <div class="school-image">
                    <img src="{{ asset('image/about.webp') }}"
                         alt="Cambridge International School">
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="about-content">
                    <h2>About Cambridge International School</h2>

                    <p>
                        Established in 2003, Cambridge International School is a
                        trusted educational institution affiliated to National
                        Board- Bhartiya Shiksha Board (BSB) and administered by
                        Dr. Rajendra Prasad Samagra Seva Samiti. The school
                        offers classes from Nursery to 10th, providing a strong
                        foundation for young learners in a nurturing and
                        disciplined environment.
                    </p>

                    <p>
                        With dedicated teachers, modern teaching methods,
                        and a focus on moral values, we aim to foster academic
                        excellence and holistic development. Our mission is to
                        empower students with knowledge, creativity, and life
                        skills, preparing them to excel in higher education
                        and life beyond.
                    </p>
                </div>
            </div>

        </div>

        <!-- Second Row -->
        <div class="row align-items-start about-row second-row">

            <div class="col-lg-6 col-md-6">
                <div class="school-image">
                    <img src="{{ asset('image/f3.webp') }}"
                         alt="School Campus">
                </div>
            </div>

            <div class="col-lg-6 col-md-6">

                <div class="about-content">

                    <h3>School Mission</h3>

                    <p>
                        Our mission is to nurture young minds into confident,
                        responsible, and compassionate individuals. We strive
                        to provide high-quality education that blends academic
                        excellence with moral values, creativity, and life
                        skills. Our goal is to inspire students to become
                        lifelong learners and future leaders who can make a
                        positive difference in society.
                    </p>

                    <h3>School Vision</h3>

                    <p>
                        We envision a school where every child is given equal
                        opportunity to explore their full potential in a safe,
                        supportive, and inspiring environment. Our vision is
                        to be recognized as a center of educational excellence,
                        fostering holistic development through innovative
                        teaching methods.
                    </p>

                </div>

            </div>
        </div>

    </div>
</section>

<!-- WhatsApp Button -->
<a href="https://wa.me/919876543210" class="whatsapp-btn" target="_blank">
    <i class="fa-brands fa-whatsapp"></i>
</a>

<!-- Floating Buttons -->
<div class="floating-buttons">
    <a href="tel:+919876543210" class="call-btn">
        <i class="fa-solid fa-phone"></i>
    </a>

    <a href="#" class="top-btn" onclick="window.scrollTo({top:0,behavior:'smooth'}); return false;">
        <i class="fa-solid fa-chevron-up"></i>
    </a>
</div>

@endsection