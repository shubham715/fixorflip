<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a href=" {{route('home') }}" class="logo">
   <img src="{{ asset('frontend/assets/images/fixlogo.png') }}" alt="logo">
 </a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navmenu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse justify-content-end" id="navmenu">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="#">How It Works</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Pricing</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Repair</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Trade-In</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Partner Network</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
      </ul>
      <a href="#" class="btn btn-dark ms-lg-3">Check Pricing</a>
    </div>
  </div>
</nav>
