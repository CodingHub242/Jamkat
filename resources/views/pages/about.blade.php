@extends('layouts.layout')

@section('title', 'About | Jamkat Technology Home')

@section('description', 'Phone and laptop repairs, accessories, DStv and CCTV installation, and practical repair training in Ghana.')

@section('content')
        <!-- Page Hero -->
        <section class="page-hero">
             <canvas class="tech-particles" data-particles></canvas>
            <div class="container">

                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a> / About
                </div>

                <span class="eyebrow">About Jamkat</span>

                <h1>A place where technology gets practical.</h1>

                <p>
                    Jamkat Technology Home brings useful technology services
                    together in one place.
                </p>

            </div>
        </section>

        <!-- About Section -->
        <section class="section">
            <div class="container split">

                <img
                    src="{{ asset('assets/technician-portrait.jpg') }}"
                    alt="Jamkat technician"
                >

                <div>

                    <h2>Let the brain work.</h2>

                    <p class="intro">
                        Jamkat Technology Home brings a range of technology
                        services together — device repairs, accessories,
                        pre-owned phones, DStv and CCTV installation, and
                        practical repair training. Our aim is to make getting
                        help with technology simpler and more accessible.
                    </p>

                    <p class="intro" style="margin-top:16px">
                        From solving a device problem to finding a useful
                        accessory or learning a practical skill, we want
                        customers to have a clear place to start.
                    </p>

                    <a class="btn btn-primary" href="{{ route('contact') }}">
                        Talk to Jamkat →
                    </a>

                </div>

            </div>
        </section>

        <!-- Our Approach Section -->
        <section class="section section-soft">
            <div class="container">

                <div class="cta-band">

                    <div>

                        <span class="eyebrow">Our approach</span>

                        <h2>LET THE BRAIN WORK.</h2>

                        <p>
                            Practical problem-solving, useful technology
                            and learning by doing.
                        </p>

                    </div>

                    <img
                        src="{{ asset('assets/jamkat-logo.png') }}"
                        alt="Jamkat Technology Home logo"
                        style="width:135px;height:135px;object-fit:contain"
                    >

                </div>

            </div>
        </section>

    
@endSection
