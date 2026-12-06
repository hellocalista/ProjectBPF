<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head.head-meta')
    <title>@yield('title', auth()->user()->role === 'pabrik' ? 'Dashboard Pabrik - Joymaker' : 'Dashboard Penjual - Joymaker')</title>
    @include('partials.head.head-links')
    <link rel="stylesheet" href="{{ asset('assets/css/joymaker-workspace-ui.css') }}">
</head>
<body class="joymaker-workspace joymaker-role-{{ auth()->user()->role ?? 'guest' }}" data-bs-theme="light">
    @include('partials.sidebar-collapse')
    <div id="content" class="position-relative h-100">
        @include('partials.topbar-second')
        @yield('content')
    </div>
    @include('partials.scripts')
    @include('partials.js')
</body>
</html>
