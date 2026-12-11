@extends('layouts.layout')

@section('title', 'Training | Jamkat Technology Home')

@section('description', 'Phone and laptop repairs, accessories, DStv and CCTV installation, and practical repair training in Ghana.')

@section('content')

        <!-- Page Hero -->
        <section class="page-hero">
             <canvas class="tech-particles" data-particles></canvas>
            <div class="container">

                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a> / Training
                </div>

                <span class="eyebrow">Learn a practical tech skill</span>

                <h1>Learn phone repair. Build real confidence.</h1>

                <p>
                    Interested in understanding how phones work and how faults
                    are diagnosed? Ask about practical repair training at
                    Jamkat Technology Home.
                </p>

            </div>
        </section>

        <!-- Training Section -->
        <section class="section">
            <div class="container split">

                <img
                    src="{{ asset('assets/workshop-training.jpg') }}"
                    alt="Practical electronics repair training environment"
                >

                <div>

                    <span class="eyebrow">Hands-on learning</span>

                    <h2>Build skills through practice.</h2>

                    <p class="intro">
                        Explore practical phone repair learning with guidance
                        on tools, repair basics and fault diagnosis. Contact
                        Jamkat to discuss the available training arrangement.
                    </p>

                    <ul class="checklist">
                        <li>Hands-on learning approach</li>
                        <li>Guidance on tools and repair basics</li>
                        <li>Ask about training duration and fees</li>
                    </ul>

                    <a class="btn btn-primary" href="{{ route('contact') }}">
                        Enquire about training →
                    </a>

                </div>

            </div>
        </section>

        <!-- Call to Action Section -->
        <section class="section section-soft">
            <div class="container">

                <div class="cta-band">

                    <div>
                        <h2>Ready to start learning?</h2>
                        <p>
                            Ask about training availability, duration and fees.
                        </p>
                    </div>

                    <a class="btn btn-primary" href="{{ route('contact') }}">
                        Make an enquiry →
                    </a>

                </div>

            </div>
        </section>

   @endSection
