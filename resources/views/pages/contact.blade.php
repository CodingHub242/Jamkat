@extends('layouts.layout')

@section('title', 'Contact | Jamkat Technology Home')

@section('description', 'Phone and laptop repairs, accessories, DStv and CCTV installation, and practical repair training in Ghana.')

@section('content')

        <!-- Page Hero -->
        <section class="page-hero">
             <canvas class="tech-particles" data-particles></canvas>
            <div class="container">

                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a> / Contact
                </div>

                <span class="eyebrow">Let’s get your tech sorted</span>

                <h1>
                    Tell us what you need.<br>
                    We’ll help with the next step.
                </h1>

                <p>
                    For repairs, accessories, pre-owned phones, DStv or CCTV
                    installation, and training enquiries, contact Jamkat Technology Home.
                </p>

            </div>
        </section>

        <!-- Contact Section -->
        <section class="section section-soft">
            <div class="container form-wrap">

                <!-- Contact Information -->
                <aside class="contact-info">

                    <h2>Talk to Jamkat.</h2>

                    <p>
                        Choose the easiest way to reach us. Update the contact
                        details in <b>script.js</b> before publishing.
                    </p>

                    <p>
                        <b>Call / WhatsApp</b><br>
                        <a data-phone href="#">+233 XX XXX XXXX</a>
                    </p>

                    <p>
                        <b>Email</b><br>
                        <a data-email href="mailto:hello@jamkat.com">
                            hello@jamkat.com
                        </a>
                    </p>

                    <p>
                        <b>Location</b><br>
                        <span data-location>Add shop address / area, Ghana</span>
                    </p>

                    <a class="btn btn-primary" href="#" data-whatsapp>
                        Chat on WhatsApp ↗
                    </a>

                </aside>

                <!-- Enquiry Form -->
                <form id="enquiry-form">

                    <h2>Send an enquiry</h2>

                    <p class="intro" style="margin-bottom:22px">
                        Fill in the details below. Your message will open in
                        WhatsApp so you can send it to our team.
                    </p>

                    <div class="formgrid">

                        <div class="field">
                            <label for="name">Your name</label>
                            <input
                                id="name"
                                name="name"
                                placeholder="Your name"
                                required
                            >
                        </div>

                        <div class="field">
                            <label for="phone">Phone / WhatsApp</label>
                            <input
                                id="phone"
                                name="phone"
                                placeholder="Your number"
                                required
                            >
                        </div>

                        <div class="field full">
                            <label for="type">What do you need?</label>

                            <select id="type" name="type" required>
                                <option value="">Choose an enquiry type</option>
                                <option>Phone repair</option>
                                <option>Laptop repair</option>
                                <option>Phone accessories</option>
                                <option>Pre-owned phone</option>
                                <option>DStv installation</option>
                                <option>CCTV installation</option>
                                <option>Repair training</option>
                                <option>Other</option>
                            </select>
                        </div>

                        <div class="field full">
                            <label for="details">Tell us more</label>

                            <textarea
                                id="details"
                                name="details"
                                placeholder="Device model, issue or question"
                            ></textarea>
                        </div>

                    </div>

                    <button class="btn btn-primary" type="submit">
                        Send enquiry&nbsp; →
                    </button>

                    <p class="notice">
                        This form uses WhatsApp to send your enquiry.
                        It does not store submissions on this website.
                    </p>

                </form>

            </div>
        </section>

   @endSection
