@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ? $title.' — ' : '' }}{{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-5.3.8/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/premium-dashboard.css') }}">
</head>
<body>
    @auth
        <x-layouts.sidebar />
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
        <x-layouts.header />

        <main class="app-main" role="main">
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            {{ $slot }}
        </main>
    @else
        {{ $slot }}
    @endauth

    <script src="{{ asset('assets/bootstrap-5.3.8/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/premium-dashboard.js') }}"></script>
    @auth
        <x-layouts.delete-modal />
    @endauth
</body>
</html>
