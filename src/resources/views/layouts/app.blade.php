<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Niken Portfolio</title>

    {{-- TAILWIND CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- CUSTOM CSS --}}
    <link rel="stylesheet" href="{{ asset('front/css/style.css') }}">

    @livewireStyles

</head>

<body class="bg-[#fff7fa] scroll-smooth">

    {{-- NAVBAR --}}
    <x-navbar />

    {{-- CONTENT --}}
    {{ $slot }}

    @livewireScripts

    {{-- CUSTOM JS --}}
    <script src="{{ asset('front/js/script.js') }}"></script>

</body>

</html>