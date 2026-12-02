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

        <a class="btn btn-primary"
           href="{{ route('contact') }}">
            Get in touch ↗
        </a>

    </nav>

</header>
