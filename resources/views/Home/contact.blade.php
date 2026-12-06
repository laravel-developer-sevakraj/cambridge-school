@extends('home.homelayout')
@section('content')
<section class="banner">
    <h5>Contact</h5>

    <p>
        <a class="text-decoration-none text-white" href="/">
            Home /
        </a>
        <span> Contact</span>
    </p>
</section>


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