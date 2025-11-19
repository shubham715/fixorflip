<!DOCTYPE html>
<html lang="en">
<head>
    <title>{{ config('app.name', 'CRM') }}</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Meta -->
    <meta name="author" content="">
    <meta name="description" content="@yield('meta_description', 'Samco Bushes')">
    <meta name="keywords" content="@yield('meta_keywords', 'Samco Bushes')">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('theme/icomoon/icomoon.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('theme/css/vendor.css') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.3/dist/css/splide.min.css">
    <link rel="stylesheet" href="{{ asset('theme/style.css') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Syne:wght@400..800&display=swap" rel="stylesheet">

    @stack('head')
</head>

<body>
  <div class="preloader-wrapper">
    <div class="preloader">
    </div>
  </div>

    @include('includes.nav')

    @yield('content')

    @include('includes.footer')

 
  <script src="{{ asset('theme/js/jquery-1.11.0.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
    crossorigin="anonymous"></script>
  <script src="{{ asset('theme/js/plugins.js') }}"></script>
  <script src="{{ asset('theme/js/script.js') }}"></script>
  <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>

    @stack('scripts')
    
    <script type="text/javascript">
      function setupMobileDropdowns() {
        document.querySelectorAll('.cls-has-child > a.dd-withicon').forEach(function (trigger) {
          if (!trigger.classList.contains("listener-added")) {
            trigger.classList.add("listener-added");

            trigger.addEventListener("click", function (e) {
              if (window.innerWidth < 992) {
                e.preventDefault();
                e.stopPropagation();

                const parentLi = this.parentElement;
                const submenu = this.nextElementSibling;

                // Toggle logic: if already open, close it
                const isAlreadyShown = submenu.classList.contains("shownested");

                // Reset all dropdowns
                document.querySelectorAll(".dropdown-menu-child.shownested").forEach(function (el) {
                  el.classList.remove("shownested");
                });
                document.querySelectorAll(".cls-has-child.activemenu").forEach(function (el) {
                  el.classList.remove("activemenu");
                });

                // Toggle current only if it was not already shown
                if (!isAlreadyShown) {
                  parentLi.classList.add("activemenu");
                  submenu.classList.add("shownested");
                }
              }
            });
          }
        });
      }


      function resetDropdownState() {
        document.querySelectorAll(".dropdown-menu-child").forEach(function (el) {
          el.classList.remove("shownested", "show");
        });
        document.querySelectorAll(".cls-has-child").forEach(function (el) {
          el.classList.remove("activemenu");
        });
      }

      function handleDropdownBehavior() {
        if (window.innerWidth < 992) {
          setupMobileDropdowns();
        } else {
          resetDropdownState();
        }
      }

      document.addEventListener("DOMContentLoaded", handleDropdownBehavior);
      window.addEventListener("resize", handleDropdownBehavior);

    </script>

</body>
</html>