@extends('layouts.layout')

@section('title', 'Shop | Jamkat Technology Home')

@section('description', 'Phone and laptop repairs, accessories, DStv installation and practical repair training in Ghana.')

@section('content')

        <!-- Page Hero -->
        <section class="page-hero">
             <canvas class="tech-particles" data-particles></canvas>
            <div class="container">

                <div class="breadcrumbs">
                    <a href="index.html">Home</a> / Shop
                </div>

                <span class="eyebrow">Accessories & pre-owned phones</span>

                <h1>Useful tech. Sensible choices.</h1>

                <p>
                    Browse accessories and ask about available pre-owned phones.
                </p>

            </div>
        </section>

        <!-- Shop Section -->
        <section class="section">
            <div class="container">

                <div class="two-col">

                    <!-- Phone Accessories -->
                    <article class="card shop-card">

                        <img
                            src="assets/workshop.jpg"
                            alt="Phone accessories and technology workspace"
                        >

                        <span class="eyebrow">Everyday essentials</span>

                        <h2>Phone accessories</h2>

                        <p>
                            Chargers, cables, cases, screen protectors and more.
                            Contact us to check availability and pricing.
                        </p>

                        <a class="btn btn-primary" href="contact.html">
                            Ask about accessories →
                        </a>

                    </article>

                    <!-- Pre-owned Phones -->
                    <article class="card shop-card">

                        <img
                            src="assets/technician-workshop.jpg"
                            alt="Jamkat technician in the workshop"
                        >

                        <span class="eyebrow">Second-life devices</span>

                        <h2>Pre-owned phones</h2>

                        <p>
                            Looking for a phone that has had a previous owner?
                            Ask about current models and condition before you buy.
                        </p>

                        <a class="btn btn-primary" href="contact.html">
                            Ask about stock →
                        </a>

                    </article>

                </div>

            </div>
        </section>

        <!-- Help Choosing Section -->
        <section class="section section-soft">
            <div class="container split">

                <div>

                    <span class="eyebrow">Need help choosing?</span>

                    <h2>Find an option that fits your needs.</h2>

                    <p class="intro">
                        Tell us your budget, preferred brand and what you need
                        the device for. We’ll help you check available options.
                    </p>

                    <a class="btn btn-dark" href="contact.html">
                        Talk to Jamkat →
                    </a>

                </div>

                <img
                    src="assets/workshop-training.jpg"
                    alt="Jamkat shop and repair workspace"
                >

            </div>
        </section>

   @endSection