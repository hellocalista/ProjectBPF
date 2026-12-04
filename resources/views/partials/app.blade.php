<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.head.head-meta')
    <title>Kaos Polos JOYMAKER</title>
    <link rel="stylesheet" href="{{asset('vendor/swiper/swiper-bundle') }}">
    @include('partials.head.head-links')
</head>

<body>
    <!-- Vertical Sidebar -->
    <div>
        @include('partials.sidebar-collapse')

        <!-- Main Content -->
        <div id="content" class="position-relative h-100">
            @include('partials.topbar-second')
            <!-- container -->
            @yield('content')
        </div>
    </div>

    @include('partials.scripts')
    <!-- jsvectormap -->
    {{-- Sidebar --}}
@include('partials.js')
</body>

</html>
