@extends('layouts.layout')

@section('title', 'Home | Jamkat Technology Home')

@section('description', 'Phone and laptop repairs, accessories, DStv and CCTV installation, and practical repair training in Ghana.')

@section('content')

        <!-- Hero Section -->
        <section class="hero parallax-hero" data-parallax-section>
            <div class="hero-background"></div>
            <div class="hero-overlay"></div>
            <canvas class="tech-particles" data-particles></canvas>
            <div class="container hero-grid">

                <div>
                    <span class="eyebrow">
                        Your local tech support
                    </span>

                    <h1>
                        Technology problems?<br>
                        <span style="color: var(--orange2)">
                            Let’s get them sorted.
                        </span>
                    </h1>

                    <p>
                        Phone and laptop repairs, quality accessories,
                        pre-owned phones, DStv and CCTV installation, and
                        practical repair training — all in one place.
                    </p>

                    <div class="hero-actions">
                        <a class="btn btn-primary" href="{{ route('repairs') }}">
                            Book a repair&nbsp; →
                        </a>

                        <a class="btn btn-outline" href="{{ route('services') }}">
                            Explore services
                        </a>
                    </div>
                </div>


                <!-- Hero Image -->
                <div class="hero-photo" data-tilt>

                    <img
                        src="{{ asset('assets/technician-portrait.jpg') }}"
                        alt="Jamkat technician in the electronics repair workshop"
                    >

                    <div class="photo-tag">
                        Hands-on repairs
                        <span>
                            Practical solutions, all in one place
                        </span>
                    </div>

                </div>

            </div>

        </section>


        <!-- Trust Bar -->
        <section class="trustbar" data-parallax-band>

            <div class="container trustgrid">

                <div class="trustitem" data-reveal>
                    <span class="trusticon">⌁</span>

                    <div>
                        <b>Device repairs</b>
                        <small>Phones & laptops</small>
                    </div>
                </div>


                <div class="trustitem" data-reveal>
                    <span class="trusticon">▣</span>

                    <div>
                        <b>Tech essentials</b>
                        <small>Accessories & used phones</small>
                    </div>
                </div>


                <div class="trustitem" data-reveal>
                    <span class="trusticon">⌖</span>

                    <div>
                        <b>DStv support</b>
                        <small>Installation & checks</small>
                    </div>
                </div>


                <div class="trustitem" data-reveal>
                    <span class="trusticon">◉</span>

                    <div>
                        <b>CCTV security</b>
                        <small>Camera installation & setup</small>
                    </div>
                </div>


                <div class="trustitem" data-reveal>
                    <span class="trusticon">⚙</span>

                    <div>
                        <b>Practical learning</b>
                        <small>Phone repair training</small>
                    </div>
                </div>

            </div>

        </section>


        <!-- Services Section -->
        <section class="section">

            <div class="container">

                <div class="section-head">
                    <span class="eyebrow">What we do</span>

                    <h2>
                        One technology home.<br>
                        Many solutions.
                    </h2>

                    <p>
                        Tell us what you need and we’ll help you take
                        the next step.
                    </p>
                </div>


                <!-- Service Cards -->
                <div class="cards">

                    <article class="card">
                        <div class="card-icon">⌕</div>

                        <h3>Phone repairs</h3>

                        <p>
                            Screen, charging, battery and other phone
                            faults. Tell us your model and issue.
                        </p>

                        <a class="textlink" href="{{ route('repairs') }}">
                            Explore repairs →
                        </a>
                    </article>


                    <article class="card">
                        <div class="card-icon">▣</div>

                        <h3>Laptop repairs</h3>

                        <p>
                            Diagnosis and repair support for common
                            laptop hardware and software issues.
                        </p>

                        <a class="textlink" href="{{ route('repairs') }}">
                            Explore repairs →
                        </a>
                    </article>


                    <article class="card">
                        <div class="card-icon">◉</div>

                        <h3>DStv installation</h3>

                        <p>
                            Dish installation, signal checks and
                            troubleshooting for your setup.
                        </p>

                        <a class="textlink" href="{{ route('services') }}">
                            Learn more →
                        </a>
                    </article>


                    <article class="card">
                        <div class="card-icon">◉</div>

                        <h3>CCTV installation</h3>

                        <p>
                            Get security cameras installed and set up for
                            your home or business.
                        </p>

                        <a class="textlink" href="{{ route('contact') }}">
                            Ask about CCTV installation →
                        </a>
                    </article>


                    <article class="card">
                        <div class="card-icon">⌁</div>

                        <h3>Phone accessories</h3>

                        <p>
                            Chargers, cables, cases, screen protectors
                            and everyday essentials.
                        </p>

                        <a class="textlink" href="{{ route('shop') }}">
                            Browse shop →
                        </a>
                    </article>


                    <article class="card">
                        <div class="card-icon">▤</div>

                        <h3>Pre-owned phones</h3>

                        <p>
                            Explore carefully checked, non-brand-new
                            phones. Ask about available models.
                        </p>

                        <a class="textlink" href="{{ route('shop') }}">
                            Ask about stock →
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
                            Explore training →
                        </a>
                    </article>

                </div>

            </div>

        </section>


        <!-- About / Approach Section -->
        <section class="section section-soft" data-parallax-section>

            <div class="container split">

                <img
                    src="{{ asset('assets/workshop.jpg') }}"
                    alt="Jamkat Technology Home repair workshop"
                    data-image-parallax
                    data-reveal
                >

                <div>

                    <span class="eyebrow">
                        The Jamkat approach
                    </span>

                    <h2>
                        Practical help.<br>
                        Clear next steps.
                    </h2>

                    <p class="intro">
                        Whether your device needs attention, you’re looking
                        for an accessory, or you want to learn a new
                        technical skill, Jamkat brings useful services
                        together under one roof.
                    </p>

                    <ul class="checklist">
                        <li>
                            Talk to us about the device or service you need.
                        </li>

                        <li>
                            Share the model, fault or product you’re
                            interested in.
                        </li>

                        <li>
                            Get guidance on the next step and availability.
                        </li>
                    </ul>

                    <a class="btn btn-dark" href="{{ route('about') }}">
                        Get to know Jamkat&nbsp; →
                    </a>

                </div>

            </div>

        </section>


        <!-- Call To Action -->
        <section class="section">

            <div class="container">

                <div class="cta-band" data-parallax-section>
                    <canvas class="tech-particles" data-particles></canvas>
                    <div>
                        <span class="eyebrow">Need a hand?</span>

                        <h2>
                            Let’s get your tech sorted.
                        </h2>

                        <p>
                            Tell us what you need. We’ll help with the
                            next step.
                        </p>
                    </div>

                    <a class="btn btn-primary" href="{{ route('contact') }}">
                        Contact Jamkat&nbsp; →
                    </a>

                </div>

            </div>

        </section>

@endsection
