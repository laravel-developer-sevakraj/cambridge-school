@extends('home.homelayout')
@section('content')


<!-- Page Banner -->
<section class="banner">
    <h5>Facilities</h5>

    <p>
        <a class="text-decoration-none text-white" href="/">
            Home /
        </a>
        <span>Facilities</span>
    </p>
</section>


<!-- School Facilities -->
<section class="facilities-section">

    <div class="container">

        <div class="section-heading">
            <h2>School Facilities</h2>
            <div class="heading-line"></div>

            <p>
                Smart class, Projector, Composite Science Lab, Library,
                A.C Playroom for kids. The school campus provides a huge
                infrastructure, a vibrant atmosphere, well maintained
                play grounds, spacious and well ventilated class rooms
                and activity rooms.
            </p>
        </div>


        <!-- Facilities Cards -->
        <div class="row g-3">

            <!-- Sports -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="facility-card">

                    <img src="{{ asset('image/GROUND.webp') }}"
                         alt="Sports">

                    <div class="card-content">
                        <h3>Sports</h3>

                        <p>
                            Sports sessions are kept short, safe, and
                            engaging, using colorful and child-friendly
                            equipment.
                        </p>
                    </div>

                </div>
            </div>


            <!-- Computer Lab -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="facility-card">

                    <img src="{{ asset('image/lab.WEBP') }}"
                         alt="Computer Lab">

                    <div class="card-content">
                        <h3>Computer Lab</h3>

                        <p>
                            Computer Education forms an integral part
                            of the syllabus for all the classes and
                            it is an optional subject for students.
                        </p>
                    </div>

                </div>
            </div>


            <!-- Transport -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="facility-card">

                    <img src="{{ asset('image/f3.webp') }}"
                         alt="Transport">

                    <div class="card-content">
                        <h3>Transport</h3>

                        <p>
                            Student transport is the transporting of
                            children and teenagers to and from schools
                            and school events.
                        </p>
                    </div>

                </div>
            </div>


            <!-- Activities -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="facility-card">

                    <img src="{{ asset('image/activities.webp') }}"
                         alt="Activities">

                    <div class="card-content">
                        <h3>Activities</h3>

                        <p>
                            School activities encompass a wide range
                            of extracurricular pursuits that enhance
                            students' creativity and confidence.
                        </p>
                    </div>

                </div>
            </div>


            <!-- Smart Class -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="facility-card">

                    <img src="{{ asset('image/smart.webp') }}"
                         alt="Smart Class">

                    <div class="card-content">
                        <h3>Smart Class</h3>

                        <p>
                            Smart classrooms provide interactive
                            learning experiences with modern
                            digital technology.
                        </p>
                    </div>

                </div>
            </div>


            <!-- Library -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="facility-card">

                    <img src="{{ asset('image/library.webp') }}"
                         alt="Library">

                    <div class="card-content">
                        <h3>Library</h3>

                        <p>
                            Our library provides a peaceful environment
                            where students can read books and improve
                            their knowledge.
                        </p>
                    </div>

                </div>
            </div>


            <!-- Classroom -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="facility-card">

                    <img src="{{ asset('image/classroom.webp') }}"
                         alt="Classroom">

                    <div class="card-content">
                        <h3>Classroom</h3>

                        <p>
                            Spacious and well-ventilated classrooms
                            provide a comfortable learning environment
                            for every student.
                        </p>
                    </div>

                </div>
            </div>


            <!-- Cultural Activities -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="facility-card">

                    <img src="{{ asset('image/cultural.webp') }}"
                         alt="Cultural Activities">

                    <div class="card-content">
                        <h3>Cultural Activities</h3>

                        <p>
                            Cultural programs help students develop
                            confidence, creativity and teamwork.
                        </p>
                    </div>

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
