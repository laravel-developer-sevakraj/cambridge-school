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

<div class="container my-4">
    <div class="row">
        <div class="col-12">
<div class="admission-image">
                    <img src="{{ asset('image/fees.png') }}"
                         alt="fees image">
                </div>
                </div>
                </div>
                </div>
@endsection