


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Cambridge International School')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- icon links -->
    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<!-- TOP HEADER -->
<div class="top-bar">
    <div class="container-fluid px-lg-5">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span><i class="fa fa-phone"></i> +91-9935782181</span>
                <span><i class="fa fa-envelope"></i> cambridgeschoolvns@gmail.com</span>
            </div>

            <div class="col-lg-5 text-lg-end">
                <i class="fa fa-map-marker-alt"></i>
                SH-16/114K,-8K, KH Kadipur Shivpur, Varanasi
            </div>
        </div>
    </div>
</div>

<!-- SCHOOL HEADER -->
<div class="school-header">
    <div class="container-fluid px-lg-5">
        <div class="row align-items-center text-center">

           
            <div class="col-lg-12">
             <img src="{{ asset('image/logo2.webp') }}"
                     class="logo img-fluid" alt=" Open">
            </div>

        </div>
    </div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg school-navbar">
    <div class="container-fluid px-lg-5">

        <button class="navbar-toggler bg-light" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#schoolMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="schoolMenu">

            <ul class="navbar-nav w-100 justify-content-between">

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">Home</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#"
                       data-bs-toggle="dropdown">About Us</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ url('/about') }}">About School</a></li>
                       
                        <li><a class="dropdown-item" href="/message">Messages</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/facilities">Facilities</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#"
                       data-bs-toggle="dropdown">Admission Process</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/admission">Admission Procedure</a></li>
                        <li><a class="dropdown-item" href="/fees">Fee Structure</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/topper">Topper Students</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#"
                       data-bs-toggle="dropdown">Gallery</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/gallery">Photo Gallery</a></li>
                        <li><a class="dropdown-item" href="#">Video Gallery</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#"
                       data-bs-toggle="dropdown">Academic</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Academic Calendar</a></li>
                        <li><a class="dropdown-item" href="/booklist">Book List</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/publicdisclosure">Public Disclosure</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/transfercertificate">Transfer Certificate</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/contact">Contact</a>
                </li>

            </ul>
        </div>
    </div>
</nav>


<!-- PAGE CONTENT -->
<main>
    @yield('content')
</main>


<!-- FOOTER -->
<footer class="school-footer">
    <div class="container-fluid px-lg-5">
        <div class="row g-4">

            <div class="col-lg-3 col-md-6">
                <h5>A Great Place For Education</h5>

                <p>
                    Committed to educating and nurturing all
                    Cambridge International School students so
                    they may grow towards responsible global
                    citizenship.
                </p>

                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5>Quick Links</h5>

                <ul>
                    <li><a href="/">Home</a></li>
                    <li><a href="/about">About Us</a></li>
                    <li><a href="/fees">Fee Structure</a></li>
                    <li><a href="/booklist">Book List</a></li>
                    <li><a href="/transfercertificate">Transfer Certificate</a></li>
                    <li><a href="/publicdisclosure">Public Disclosure</a></li>
                    <li><a href="/gallery">Photo Gallery</a></li>
                    <li><a href="/videogallery">Video Gallery</a></li>
                    <li><a href="/contact">Enquiry</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5>Facilities</h5>

                <ul>
                    <li><a href="/facilities">Computer Lab</a></li>
                    <li><a href="/facilities">Composite Science Lab</a></li>
                    <li><a href="/facilities">Smart Class</a></li>
                    <li><a href="/facilities">Projector</a></li>
                    <li><a href="/facilities">Activities</a></li>
                    <li><a href="/facilities">Library</a></li>
                    <li><a href="/facilities">Transport</a></li>
                    <li><a href="/facilities">Music & Dance</a></li>
                    <li><a href="/facilities">Sports</a></li>
                    <li><a href="/facilities">Trained & Dedicated Teachers</a></li>
                    <li><a href="/facilities">AC Playroom for Kids</a></li>
                    <li><a href="/facilities">Eco Friendly Environment</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5>Contact Us</h5>

                <p>Cambridge International School</p>

                <p>
                    <i class="fa fa-envelope"></i>
                    cambridgeschoolvns@gmail.com
                </p>

                <p>
                    <i class="fa fa-phone"></i>
                    9935782181, 9198254168
                </p>

                <p>
                    <i class="fa fa-map-marker-alt"></i>
                    SH-16/114-8K, KH Kadipur Shivpur, Varanasi
                </p>
            </div>

        </div>
    </div>
</footer>

<!-- WHATSAPP BUTTON -->
<a href="https://wa.me/919935782181" class="whatsapp-float" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- CALL BUTTON -->
<a href="tel:9935782181" class="call-float">
    <i class="fa fa-phone"></i>
</a>

<!-- SCROLL TOP -->
<button class="top-float"
        onclick="window.scrollTo({top:0,behavior:'smooth'})">
    <i class="fa fa-chevron-up"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
