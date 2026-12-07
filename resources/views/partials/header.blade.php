@php
    $navigation = [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'Services', 'route' => 'services'],
        ['label' => 'Shop', 'route' => 'shop'],
        ['label' => 'Training', 'route' => 'training'],
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'Blog', 'route' => 'blog'],
        ['label' => 'Contact', 'route' => 'contact'],
    ];
@endphp

<header class="site-header">

    <div class="container nav">

        {{-- BRAND --}}
        <a class="brand" href="{{ route('home') }}">

            <img
                src="{{ asset('assets/jamkat-logo.png') }}"
                alt="Jamkat Technology Home logo"
            >

            <span>
                <strong>JAMKAT</strong>
                <small>TECHNOLOGY HOME</small>
            </span>

        </a>


        {{-- DESKTOP NAVIGATION --}}
        <nav class="navlinks">

            @foreach($navigation as $item)

                <a
                    href="{{ route($item['route']) }}"
                    class="{{ request()->routeIs($item['route']) ? 'active' : '' }}"
                >
                    {{ $item['label'] }}
                </a>

            @endforeach

        </nav>


        {{-- CART ICON --}}
        <a class="cart-link" href="{{ route('cart.index') }}" aria-label="Shopping Cart">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="9" cy="21" r="1"/>
                <circle cx="20" cy="21" r="1"/>
                <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/>
            </svg>
            <span class="cart-count" style="display:none;">0</span>
        </a>


        {{-- CONTACT BUTTON --}}
        <a class="btn btn-primary"
           href="{{ route('contact') }}">
            Get in touch&nbsp; ↗
        </a>


        {{-- MOBILE TOGGLE --}}
        <button
            class="mobile-toggle"
            aria-label="Open menu"
            aria-expanded="false"
            aria-controls="mobileMenu"
            type="button"
        >
            ☰
        </button>

    </div>


    {{-- MOBILE NAVIGATION --}}
    <nav class="mobile-menu" id="mobileMenu">

        @foreach($navigation as $item)

            <a
                href="{{ route($item['route']) }}"
                class="{{ request()->routeIs($item['route']) ? 'active' : '' }}"
            >
                {{ $item['label'] }}
            </a>

        @endforeach

        <a class="cart-link" href="{{ route('cart.index') }}" aria-label="Shopping Cart" style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-top:1px solid rgba(255,255,255,.08);">
            <span>Cart</span>
            <span class="cart-count" style="display:none;">0</span>
        </a>

        <a class="btn btn-primary"
           href="{{ route('contact') }}">
            Get in touch ↗
        </a>

    </nav>

</header>
