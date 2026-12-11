@extends('layouts.layout')

@section('title', 'Services | Jamkat Technology Home')

@section('description', 'Phone and laptop repairs, accessories, DStv and CCTV installation, and practical repair training in Ghana.')

@section('content')

        <!-- Page Hero -->
        <section class="page-hero">
             <canvas class="tech-particles" data-particles></canvas>
            <div class="container">

                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a> / Services
                </div>

                <span class="eyebrow">Our services</span>

                <h1>One technology home. Many solutions.</h1>

                <p>
                    Choose the service you need and talk to our team about the next step.
                </p>

            </div>
        </section>

        <!-- Services Section -->
        <section class="section">
            <div class="container">

                <div class="cards">

                    <article class="card">
                        <div class="card-icon">⌕</div>
                        <h3>Phone repairs</h3>
                        <p>
                            Screen, charging, battery and other phone faults.
                            Tell us the model and issue.
                        </p>
                        <a class="textlink" href="{{ route('repairs') }}">
                            Request phone repair →
                        </a>
                    </article>

                    <article class="card">
                        <div class="card-icon">▣</div>
                        <h3>Laptop repairs</h3>
                        <p>
                            Diagnosis and repair support for common laptop
                            hardware and software issues.
                        </p>
                        <a class="textlink" href="{{ route('repairs') }}">
                            Request laptop repair →
                        </a>
                    </article>

                    <article class="card">
                        <div class="card-icon">◉</div>
                        <h3>DStv installation</h3>
                        <p>
                            Dish installation, signal checks and
                            troubleshooting for your setup.
                        </p>
                        <a class="textlink" href="{{ route('contact') }}">
                            Ask about installation →
                        </a>
                    </article>

                    <article class="card">
                        <div class="card-icon">◉</div>
                        <h3>CCTV installation</h3>
                        <p>
                            Security camera installation and setup for
                            homes and businesses.
                        </p>
                        <a class="textlink" href="{{ route('contact') }}">
                            Ask about CCTV installation →
                        </a>
                    </article>

                    <article class="card">
                        <div class="card-icon">⌁</div>
                        <h3>Accessories</h3>
                        <p>
                            Chargers, cables, cases, screen protectors
                            and everyday essentials.
                        </p>
                        <a class="textlink" href="{{ route('shop') }}">
                            Ask about accessories →
                        </a>
                    </article>

                    <article class="card">
                        <div class="card-icon">▤</div>
                        <h3>Pre-owned phones</h3>
                        <p>
                            Explore carefully checked, non-brand-new phones.
                            Ask about available models.
                        </p>
                        <a class="textlink" href="{{ route('shop') }}">
                            Ask about available phones →
                        </a>
                    </article>

                    <article class="card">
                        <div class="card-icon">⚒</div>
                        <h3>Repair training</h3>
                        <p>
                            Build practical skills through hands-on
                            phone repair training.
                        </p>
                        <a class="textlink" href="{{ route('training') }}">
                            Enquire about training →
                        </a>
                    </article>

                </div>
            </div>
        </section>

        <!-- Start Here Section -->
        <section class="section section-soft">
            <div class="container split">

                <img
                    src="{{ asset('assets/technician-workshop.jpg') }}"
                    alt="Technician working with phone repair equipment"
                >

                <div>
                    <span class="eyebrow">Start here</span>

                    <h2>Not sure which service you need?</h2>

                    <p class="intro">
                        Send us a short description of your issue or what
                        you’re looking for. Include your device model where
                        relevant so we can guide you.
                    </p>

                    <a class="btn btn-primary" href="{{ route('contact') }}">
                        Send an enquiry →
                    </a>
                </div>

            </div>
        </section>

@endSection

 
