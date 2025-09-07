<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>


    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" /> 
    <link rel="stylesheet" href="{{ asset('css/front.css') }}">
    

</head>
<body>

    
    @yield('navbar')
    

    <div class="container">
        @yield('content')
    </div>

    @yield('fotter')
    @stack('scripts')



<script src="{{ asset('js/test.js') }}" defer></script>
</body>
</html>