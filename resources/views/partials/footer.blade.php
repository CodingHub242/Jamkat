<footer class="footer">

    <div class="container">

        <div class="footergrid">

            <div>
                <a class="brand" href="{{ route('home') }}">
                    <img
                        src="{{ asset('assets/jamkat-logo.png') }}"
                        alt="Jamkat logo"
                    >

                    <span>
                        <strong>JAMKAT</strong>
                        <small>TECHNOLOGY HOME</small>
                    </span>
                </a>

                <p>
                    One practical technology home for device repairs,
                    accessories, pre-owned phones, DStv installation
                    and hands-on repair training.
                </p>
            </div>

            <div>
                <h4>Explore</h4>

                <div class="footerlinks">
                    <a href="{{ route('services') }}">Our services</a>
                    <a href="{{ route('shop') }}">Shop</a>
                    <a href="{{ route('training') }}">Repair training</a>
                    <a href="{{ route('about') }}">About Jamkat</a>
                </div>
            </div>

            <div>
                <h4>Helpful links</h4>

                <div class="footerlinks">
                    <a href="{{ route('blog') }}">Tech Journal</a>
                    <a href="{{ route('contact') }}">Contact us</a>
                    <a href="{{ route('repairs') }}">Request a repair</a>
                </div>
            </div>

            <div>
                <h4>Contact</h4>

                <div class="footerlinks">
                    <a data-phone href="{{ route('contact') }}">
                        +233 XX XXX XXXX
                    </a>

                    <a data-email href="mailto:hello@jamkat.com">
                        hello@jamkat.com
                    </a>

                    <span data-location>Ghana</span>

                    <a href="#" data-whatsapp>
                        Chat on WhatsApp ↗
                    </a>
                </div>
            </div>

        </div>

        <div class="copyright">

            <span>
                © <span id="year"></span>
                Jamkat Technology Home. All rights reserved.
            </span>

            <span>LET THE BRAIN WORK.</span>

        </div>

    </div>

</footer>
