<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description"
          content="@yield('description', 'Phone and laptop repairs, accessories, DStv and CCTV installation, pre-owned phones and technical training in Ghana.')">

    <title>@yield('title', 'Jamkat Technology Home')</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">

    @stack('styles')
</head>

<body>

    @include('partials.topbar')

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script>
        document.getElementById('year').textContent =
            new Date().getFullYear();
    </script>

    <script src="{{ asset('assets/script.js') }}" defer></script>

    @stack('scripts')

</body>
</html>
