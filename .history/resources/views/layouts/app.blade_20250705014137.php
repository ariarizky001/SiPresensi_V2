<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AdminLTE - @yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Tambahkan link CSS AdminLTE --}}
    <link rel="stylesheet" href="{{ asset('lte/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('lte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public\css\custom-admin.css') }}">
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini">
{{-- Jika ingin sidebar tertutup saat load: gunakan class 'sidebar-collapse' --}}

<div class="wrapper">
    {{-- Header --}}
    @include('layouts.partials.header')

    {{-- Sidebar --}}
    @include('layouts.partials.sidebar')

    {{-- Main Content --}}
    <div class="content-wrapper">
        <div class="content">
            @yield('content')
        </div>
    </div>

    {{-- Footer --}}
    @include('layouts.partials.footer')
</div>

{{-- Script AdminLTE --}}
<script src="{{ asset('lte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('lte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('lte/dist/js/adminlte.min.js') }}"></script>
@stack('scripts')
</body>
</html>
