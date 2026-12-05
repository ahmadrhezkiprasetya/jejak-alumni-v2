{{-- //layout //komponen bagian head bersama untuk Google Fonts Plus Jakarta Sans dan aset Vite --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Jejak Alumni') — Jejak Alumni {{ config('app.school_name') }}</title>
<meta name="description" content="@yield('meta_description', 'Buku tahunan digital, pendataan tracer study, dan jejaring resmi alumni ' . config('app.school_name') . '.')">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

{{-- //x-cloak --}}
<style>[x-cloak] { display: none !important; }</style>

@vite(['resources/css/app.css', 'resources/js/app.js'])
@stack('styles')
