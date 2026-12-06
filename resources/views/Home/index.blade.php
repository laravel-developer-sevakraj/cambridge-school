@extends('home.homelayout')
@section('content')

<div id="schoolSlider" class="carousel slide school-slider"
     data-bs-ride="carousel" data-bs-interval="3000">

    <!-- Slider Indicators -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#schoolSlider"
            data-bs-slide-to="0" class="active"></button>

        <button type="button" data-bs-target="#schoolSlider"
            data-bs-slide-to="1"></button>

        <button type="button" data-bs-target="#schoolSlider"
            data-bs-slide-to="2"></button>
    </div>

    <!-- Slider Images -->
    <div class="carousel-inner">

        <!-- Slide 1 -->
        <div class="carousel-item active">
            <img src="{{ asset('image/slider1.webp') }}"
                 class="d-block w-100" alt="Classroom">
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
            <img src="{{ asset('image/slider2.webp') }}"
                 class="d-block w-100" alt="School Campus">
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">
            <img src="{{ asset('image/slider3.webp') }}"
                 class="d-block w-100" alt="School Activities">
        </div>

    </div>

    <!-- Previous Button -->
    <button class="carousel-control-prev" type="button"
        data-bs-target="#schoolSlider" data-bs-slide="prev">

        <span class="carousel-control-prev-icon"></span>
    </button>

    <!-- Next Button -->
    <button class="carousel-control-next" type="button"
        data-bs-target="#schoolSlider" data-bs-slide="next">

        <span class="carousel-control-next-icon"></span>
    </button>

</div>

<!-- Welcome Section Start -->

<section class="welcome-section">

    <div class="container">

        <!-- Heading -->
        <div class="welcome-heading">
            <h2>Welcome to Cambridge International School</h2>
        </div>

        <div class="row justify-content-center g-3">

            <!-- Director Card -->
            <div class="col-lg-4 col-md-6">

                <div class="profile-card">

                    <img src="{{ asset('image/director.webp') }}"
                         class="profile-img"
                         alt="Director">

                    <h5>Anand kumar Srivastava</h5>

                    <p>(Director)</p>

                    <a href="/director" class="read-btn">
                        Read More
                    </a>

                </div>

            </div>


            <!-- Notice Board -->
            <div class="col-lg-4 col-md-6">

                <div class="notice-card">

                    <h5 class="notice-title">Notice Board</h5>

                    <div class="notice-item">
                        <span class="notice-icon">━</span>
                        <a href="/admission">
                            Admission Open 2026 - 2027
                        </a>
                    </div>

                    <!-- Admission Poster -->
                    <div class="poster-box">

                        <img src="{{ asset('image/notice.webp') }}"
                             alt="Admission Open 2026-27"
                             class="admission-poster">

                    </div>

                    <div class="notice-item">
                        <span class="notice-icon">━</span>
                        <a href="/notice">
                            Latest School Notifications
                        </a>
                    </div>

                </div>

            </div>


            <!-- Principal Card -->
            <div class="col-lg-4 col-md-6">

                <div class="profile-card">

                    <img src="{{ asset('image/principal.webp') }}"
                         class="profile-img"
                         alt="Principal">

                    <h5>Nidhi Srivastava</h5>

                    <p>(Principal)</p>

                    <a href="/principal" class="read-btn">
                        Read More
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Welcome Section End -->

<!-- About Us Section Start -->

<section class="about-section">

    <div class="container">

        <!-- Section Heading -->
        <div class="about-heading">
            <h2>About Us</h2>
        </div>

        <div class="row align-items-start justify-content-center">

            <!-- Left Side Image -->
            <div class="col-lg-6 col-md-6">

                <div class="about-image">
                    <img src="{{ asset('image/about.webp') }}"
                         alt="Cambridge International School">
                </div>

            </div>

            <!-- Right Side Content -->
            <div class="col-lg-6 col-md-6">

                <div class="about-content">

                    <h3>About Cambridge International School</h3>

                    <p>
                        Established in 2003, Cambridge International School is a
                        trusted educational institution affiliated to a National
                        Board- Bhartiya Shiksha Board (BSB) and administered by
                        Dr. Rajendra Prasad Samagra Seva Samiti. The school offers
                        classes from Nursery to 10th, providing a strong foundation
                        for young learners in a nurturing and disciplined environment.
                    </p>

                    <p>
                        With dedicated teachers, modern teaching methods, and a
                        focus on moral values, we aim to foster academic excellence
                        and holistic development. Our mission is to empower students
                        with knowledge, creativity, and life skills, preparing them
                        to excel in higher education and life beyond.
                    </p>

                    <a href="/about" class="about-btn">
                        Read More
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- About Us Section End -->

<!-- ================= SCHOOL FACILITIES START ================= -->

<section class="facilities-section">

    <div class="container">

        <!-- Heading -->
        <div class="section-heading">
            <h2>School Facilities</h2>
        </div>

        <div class="facilities-description">
            <p>
                Smart class, Composite Science Lab, Projector, Library,
                A.C Playroom for kids, Computer lab.
                <br>
                The school campus provides a huge infrastructure, a vibrant
                atmosphere, well maintained play ground, spacious and
                ventilated class rooms and activity rooms.
            </p>
        </div>

        <!-- Facilities Cards -->
        <div class="row g-3">

            <!-- Sports -->
            <div class="col-lg-3 col-md-6 col-sm-6">

                <div class="facility-card">

                    <img src="{{ asset('image/f1.webp') }}"
                         alt="Sports">

                    <h3>Sports</h3>

                    <p>
                        Sports sessions are kept short, safe, and engaging,
                        using colorful and child-friendly equipment.
                    </p>

                </div>

            </div>

            <!-- Computer Lab -->
            <div class="col-lg-3 col-md-6 col-sm-6">

                <div class="facility-card">

                    <img src="{{ asset('image/f2.webp') }}"
                         alt="Computer Lab">

                    <h3>Computer Lab</h3>

                    <p>
                        Computer Education forms an integral part of the
                        syllabus for all the classes and it is an optional
                        subject for students.
                    </p>

                </div>

            </div>

            <!-- Transport -->
            <div class="col-lg-3 col-md-6 col-sm-6">

                <div class="facility-card">

                    <img src="{{ asset('image/f3.webp') }}"
                         alt="Transport">

                    <h3>Transport</h3>

                    <p>
                        The school provides clean buses to and fro
                        with well behaved and experienced drivers.
                    </p>

                </div>

            </div>

            <!-- Activities -->
            <div class="col-lg-3 col-md-6 col-sm-6">

                <div class="facility-card">

                    <img src="{{ asset('image/f4.webp') }}"
                         alt="Activities">

                    <h3>Activities</h3>

                    <p>
                        School activities encompass a wide range of
                        extracurricular pursuits that enhance students.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= SCHOOL FACILITIES END ================= -->


<!-- ================= PHOTO GALLERY START ================= -->

<section class="gallery-section">

    <div class="container">

        <!-- Gallery Heading -->
        <div class="section-heading gallery-heading">
            <h2>Photo Gallery</h2>
        </div>

        <!-- Gallery Images -->
        <div class="row g-2">

            <div class="col-lg-3 col-md-6 col-6">
                <div class="gallery-item">
                    <img src="{{ asset('image/f1.webp') }}"
                         alt="Student Achievement">
                    <p>2 Rank (Ray talent hunt)</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <div class="gallery-item">
                    <img src="{{ asset('image/f2.webp') }}"
                         alt="Student Award">
                    <p>3 Rank (Ray talent hunt)</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <div class="gallery-item">
                    <img src="{{ asset('image/f3.webp') }}"
                         alt="School Students">
                    <p>Students Achievement</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <div class="gallery-item">
                    <img src="{{ asset('image/f4.webp') }}"
                         alt="School Campus">
                    <p>School Campus</p>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- ================= PHOTO GALLERY END ================= -->



<!-- ================= Contacts  START ================= -->


<section>
    <div class="container my-4">
    <div class="school-contact-card">

     <!-- contact Heading -->
        <div class="section-heading gallery-heading">
            <h2>Contacts </h2>
        </div>

        <div class="row align-items-center">

            <div class="col-lg-6">

                <h3 class="school-title">
                    Cambridge International School
                </h3>

                <p>
                    <i class="bi bi-envelope-fill"></i>
                    <a href="mailto:cambridgeschoolvns@gmail.com">
                        cambridgeschoolvns@gmail.com
                    </a>
                </p>

                <p>
                    <i class="bi bi-telephone-fill"></i>
                    <a href="tel:9935782181">
                        9935782181, 9198254168
                    </a>
                </p>

                <p>
                    <i class="bi bi-geo-alt-fill"></i>
                    SH-16/114-8-K, KH Kadipur, Shivpur,
                    Varanasi -221003
                </p>

                <div class="row mt-4">

                    <div class="col-md-3 col-6">
                        <a href="tel:9935782181"
                           class="btn contact-btn w-100">
                            Call Now
                        </a>
                    </div>

                    <div class="col-md-3 col-6">
                        <a href="https://wa.me/919935782181"
                           class="btn contact-btn w-100">
                            WhatsApp
                        </a>
                    </div>

                </div>

            </div>
            <div class="col-lg-6">

            
            @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
    
        <form action="{{ route('home.contact.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter Name">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter Email">
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" placeholder="Enter Phone">
            </div>

            <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea name="message" class="form-control" rows="4" placeholder="Enter Message"></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">
                Submit
            </button>

        </form>

        
            </div>

        </div>

    </div>
</section>

@endsection
