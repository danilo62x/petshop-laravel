{{-- Shared <head> contents + window.PS bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Pet Shop — Loja & Veterinária</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors petshop/react src/data + stores).
    window.PS = {
        products: @json(\App\Support\PsData::products()),
        services: @json(\App\Support\PsData::services()),
        pets: @json(\App\Support\PsData::pets()),
        tutors: @json(\App\Support\PsData::tutors()),
        orders: @json(\App\Support\PsData::orders()),
        appointments: @json(\App\Support\PsData::appointments()),
        records: @json(\App\Support\PsData::records()),
        vaccines: @json(\App\Support\PsData::vaccines()),
        salesSeries: @json(\App\Support\PsData::salesSeries()),
        user: @json(session('user')),
    };
</script>
@stack('head')
