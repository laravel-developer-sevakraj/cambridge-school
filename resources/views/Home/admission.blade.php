@extends('home.homelayout')
@section('content')


<section class="banner">
    <h5>Admission</h5>

    <p>
        <a class="text-decoration-none text-white" href="/">
            Home /
        </a>
        <span> Admission</span>
    </p>
</section>


<!-- Admission Section -->
<section class="admission-section">

    <div class="container admission-container">

        <div class="row">

            <!-- Left Side -->
            <div class="col-lg-6 col-md-8">

                <div class="admission-image">
                    <img src="{{ asset('image/adm.webp') }}"
                         alt="School Building">
                </div>

                <!-- Admission Steps -->
                <div class="admission-content">

                    <ol>
                        <li>
                            <strong>Enquiry & Counseling:</strong>
                            Parents can visit the school office or contact
                            us online for admission details.
                        </li>

                        <li>
                            <strong>Application Form:</strong>
                            Fill out the admission form available at the
                            school office or on our website.
                        </li>

                        <li>
                            <strong>Document Submission:</strong>
                            Submit required documents (birth certificate,
                            transfer certificate, previous report card, etc.).
                        </li>

                        <li>
                            <strong>Entrance Test/Interview:</strong>
                            Students may be required to appear for an
                            entrance test or interview.
                        </li>

                        <li>
                            <strong>Admission Confirmation:</strong>
                            After successful verification, admission
                            will be confirmed by the school.
                        </li>

                        <li>
                            <strong>Fee Submission:</strong>
                            Complete the admission process by submitting
                            the required school fees.
                        </li>
                    </ol>

                </div>

            </div>

            <!-- Right Side -->
            <div class="col-lg-6 col-md-4">
                <!-- Additional content can be added here -->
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
