@extends('layouts.auth')

@section('content')


<div class="wave"></div>
<div class="wave"></div>
<div class="wave"></div>




<div class="container-xxl container-mb-sx">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
          <!-- Register -->
          <div class="card px-sm-6 px-0">
            <div class="card-body">
              <!-- Logo -->
              <div class="app-brand justify-content-center">
                <a href="index.html" class="app-brand-link gap-2">
                  <span class="app-brand-logo demo">
                    <span class="text-primary">
                       <img src="{{ asset('images/logo.png') }}" alt="logo" class="img-fluid">
                  </span>
                  <span class="app-brand-text demo text-heading fw-bold"></span>
                </a>
              </div>
              <!-- /Logo -->
              
              @if(session('error'))
                  <div class="alert alert-danger alert-dismissible fade show" role="alert">
                      {{ session('error') }}
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>
              @endif
              
              <h4 class="mb-1">Welcome to {{ config('app.name', 'CRM') }} 👋</h4>
              <p class="mb-6">Please sign-in to your account</p>

              <form id="formAuthentication" class="mb-6" method="POST" action="{{ route('login') }}">
              @csrf
                <div class="mb-6">
                  <label for="email" class="form-label">Email</label>
                  <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Email" autofocus>

                 @error('email')
                     <span class="invalid-feedback" role="alert">
                         <strong>{{ $message }}</strong>
                    </span>
                 @enderror

                </div>
                <div class="mb-6 form-password-toggle">
                  <label class="form-label" for="password">Password</label>
                  <div class="input-group input-group-merge">
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;">

                               
                    <span class="input-group-text cursor-pointer"><i class="icon-base bx bx-hide"></i></span>

                  </div>
                   @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                    @enderror
                </div>
                <div class="mb-8">
                  <div class="d-flex justify-content-between">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" name="remember-me" id="remember" {{ old('remember') ? 'checked' : '' }}>
                      <label class="form-check-label" for="remember-me"> Remember Me </label>
                    </div>
                    <!-- <a href="#">
                      <span>Forgot Password?</span>
                    </a> -->
                  </div>
                </div>
                <div class="mb-6">
                  <button class="btn btn-primary d-grid w-100" id="btnEmailSubmit" type="submit">Login</button>
                </div>
              </form>

            </div>
          </div>
          <!-- /Register -->
        </div>
      </div>
    </div>
<style>
  @media (max-width: 768px) {
    .container-xxl.container-mb-sx {
  background: #Ffff;
}
.container-mb-sx .card {
  box-shadow: none !important;
}

.form-control, .form-control:focus,.form-control, .form-control:active {
  background: #fff;
  color: #000;
}
.input-group-text.cursor-pointer {
  background: #fff;
}

/* Orange gradient background with animated waves */
body {
  margin: 0;
  font-family: -apple-system, BlinkMacSystemFont, sans-serif;
  overflow: hidden;
  /* soft orange → deeper orange spectrum */
  background: linear-gradient(
    315deg,
    #fff4e6 3%,
    #ffd7b0 38%,
    #fff4e6 68%,
    #ffd7b0 98%
  );
  animation: gradientShift 15s ease infinite;
  background-size: 400% 400%;
  background-attachment: fixed;
}

/* shift the background slowly to feel alive */
@keyframes gradientShift {
  0%   { background-position: 0% 0%; }
  50%  { background-position: 100% 100%; }
  100% { background-position: 0% 0%; }
}

/* translucent wave layers */
.wave {
  position: fixed;
  left: 0;
  bottom: 0;              /* anchor waves to bottom */
  width: 200%;
  height: 12em;
  border-radius: 1000% 1000% 0 0;  /* rounded only at top so it curves upward */
  background: rgba(255, 255, 255, 0.24);
  transform: translate3d(0, 0, 0);
  opacity: 0.85;
  animation: waveMove 10s -3s linear infinite;
  z-index: 0;
}

.wave:nth-of-type(2) {
  bottom: -1.25em;        /* slightly lower than first */
  background: rgba(255, 255, 255, 0.20);
  animation: waveMove 18s linear reverse infinite;
  opacity: 0.8;
}

.wave:nth-of-type(3) {
  bottom: -2.5em;         /* lowest wave */
  background: rgba(255, 255, 255, 0.18);
  animation: waveMove 20s -1s reverse infinite;
  opacity: 0.9;
}

/* horizontal wave motion */
@keyframes waveMove {
  2%   { transform: translateX(1%); }
  25%  { transform: translateX(-25%); }
  50%  { transform: translateX(-50%); }
  75%  { transform: translateX(-25%); }
  100% { transform: translateX(1%); }
}

/* Optional: make sure real page content stays above waves */
main, .app, .content {
  position: relative;
  z-index: 1;
}


.container-xxl.container-mb-sx {
  background: transparent;
}
.card.px-sm-6.px-0 {
  background: transparent;
}

  }
</style>

<script>
        document.getElementById('formAuthentication').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent the form from submitting immediately

            var btnSubmit = document.getElementById('btnEmailSubmit');
            btnSubmit.innerText = 'Processing...'; 
            btnSubmit.disabled = true;
            setTimeout(function() {
                event.target.submit(); 
            }, 2000); 
        });
    </script>


@endsection


