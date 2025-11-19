<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('title', 'Fix or Flip')</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Meta -->
    <meta name="author" content="">
    <meta name="description" content="@yield('meta_description', 'Fix or Flip - Repair or sell your device same day. Zero stress.')">
    <meta name="keywords" content="@yield('meta_keywords', 'device repair, trade-in, smartphone repair, laptop repair')">
    
    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/style.css') }}">
    
    @stack('head')
</head>

<body>
    @include('includes.homeheader')
    
    @yield('content')
    
    @include('includes.homefooter')
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>