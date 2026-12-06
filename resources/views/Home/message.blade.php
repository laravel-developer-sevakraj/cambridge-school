
@extends('home.homelayout')
@section('content')

<!-- Page Banner -->
<section class="banner">
    <h5>Message</h5>

    <p>
        <a class="text-decoration-none text-white" href="/">
            Home /
        </a>
        <span> Message</span>
    </p>
</section>


<!-- Messages Section -->
<section class="messages-section">

    <div class="container message-container">

        <!-- Director Message -->
        <div class="row message-row">

            <div class="col-lg-6 col-md-6">
                <div class="message-image">
                    <img src="{{ asset('image/director.webp') }}"
                         alt="Director Message">
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="message-content">

                    <h2>Director Message</h2>

                    <p>
                        Dear Parents and Students,<br>

                        Welcome to Cambridge International School!
                        Our school is built on the belief that education
                        is not just about academics but about shaping
                        character and preparing students for the
                        challenges of life. We are committed to providing
                        a nurturing environment where children can
                        discover their talents, develop critical thinking,
                        and grow into well-rounded individuals.

                        Together, let's work towards building a brighter
                        future for every child.
                    </p>

                    <div class="signature">
                        Warm Regards,<br>
                        <strong>Anand kumar Srivastava</strong><br>
                        (Director)
                    </div>

                </div>
            </div>

        </div>


        <!-- Principal Message -->
        <div class="row message-row second-message">

            <div class="col-lg-6 col-md-6">
                <div class="message-image">
                    <img src="{{ asset('image/principal.webp') }}"
                         alt="Principal Message">
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="message-content">

                    <h2>Principal Message</h2>

                    <p>
                        Dear Students and Families,<br>

                        It gives me great pleasure to welcome you to
                        Cambridge International School. As the Principal,
                        my focus is on creating a vibrant learning
                        atmosphere where students feel motivated to excel
                        in academics, sports, arts, and other co-curricular
                        activities.

                        Our dedicated faculty members work tirelessly
                        to guide students with personalized attention
                        and modern teaching techniques.

                        We believe in fostering curiosity, creativity,
                        and confidence, ensuring that every child leaves
                        our school equipped for success in higher
                        education and beyond.
                    </p>

                    <div class="signature">
                        Sincerely,<br>
                        <strong>Principal</strong><br>
                        Cambridge International School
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

    <a href="tel:+919876543210" class="call-btn">
        <i class="fa-solid fa-phone"></i>
    </a>

    <a href="#" class="top-btn"
       onclick="window.scrollTo({top:0,behavior:'smooth'}); return false;">
        <i class="fa-solid fa-chevron-up"></i>
    </a>

</div>

@endsection