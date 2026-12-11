@extends('layouts.layout')

@section('title', 'Blog | Jamkat Technology Home')

@section('description', 'Phone and laptop repairs, accessories, DStv and CCTV installation, and practical repair training in Ghana.')

@section('content')


        <!-- Page Hero -->
        <section class="page-hero">
             <canvas class="tech-particles" data-particles></canvas>
            <div class="container">

                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a> / Blog
                </div>

                <span class="eyebrow">Device care & everyday tech</span>

                <h1>The Jamkat Tech Journal</h1>

                <p>
                    Helpful reads for your devices, accessories and everyday
                    tech decisions.
                </p>

            </div>
        </section>

        <!-- Blog Articles -->
        <section class="section">
            <div class="container">

                <div class="blog-grid">

                    <!-- Article 1 -->
                    <article class="card blog-card">

                        <img
                            src="{{ asset('assets/technician-portrait.jpg') }}"
                            alt="Phone repair technician"
                        >

                        <span class="category">DEVICE CARE</span>

                        <h3>
                            5 simple habits that can help your phone last longer
                        </h3>

                        <p>
                            A practical guide to everyday phone care and
                            keeping your device in good condition.
                        </p>

                        <a class="textlink" href="{{ route('contact') }}">
                            Ask us about phone care →
                        </a>

                    </article>

                    <!-- Article 2 -->
                    <article class="card blog-card">

                        <img
                            src="{{ asset('assets/technician-workshop.jpg') }}"
                            alt="Phone repair tools"
                        >

                        <span class="category">PHONE BATTERIES</span>

                        <h3>How to spot a failing phone battery</h3>

                        <p>
                            Common signs to look out for before your phone
                            stops cooperating.
                        </p>

                        <a class="textlink" href="{{ route('contact') }}">
                            Ask about battery service →
                        </a>

                    </article>

                    <!-- Article 3 -->
                    <article class="card blog-card">

                        <img
                            src="{{ asset('assets/workshop.jpg') }}"
                            alt="Technology shop"
                        >

                        <span class="category">BUYING GUIDE</span>

                        <h3>
                            What to check before buying a pre-owned phone
                        </h3>

                        <p>
                            A buyer’s checklist for making a more informed
                            choice.
                        </p>

                        <a class="textlink" href="{{ route('shop') }}">
                            Browse available phones →
                        </a>

                    </article>

                    <!-- Article 4 -->
                    <article class="card blog-card">

                        <img
                            src="{{ asset('assets/workshop-training.jpg') }}"
                            alt="Repair workshop"
                        >

                        <span class="category">DSTV SUPPORT</span>

                        <h3>Why your DStv signal may keep dropping</h3>

                        <p>
                            A quick look at common causes and when to request
                            help.
                        </p>

                        <a class="textlink" href="{{ route('contact') }}">
                            Ask Jamkat →
                        </a>

                    </article>

                </div>

            </div>
        </section>

   @endSection
