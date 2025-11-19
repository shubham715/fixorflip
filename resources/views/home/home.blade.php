<!-- Hero -->
<section class="hero container">
 <h1>
  <span class="green-text">Repair or Sell Same Day.</span> Zero Stress.
</h1>
 <p>We pick up your device, fix it with trusted local technicians, or trade it in for instant cash — you choose what works.</p>

 <div class="d-flex flex-wrap justify-content-center gap-3 mb-4">
   <div class="feature-pill"><i class="bi bi-truck"></i> Same-day pickup & drop</div>
   <div class="feature-pill"><i class="bi bi-wallet2"></i> Pay only after approval</div>
   <div class="feature-pill"><i class="bi bi-cash-stack"></i> Best trade-in value</div>
 </div>

 <div class="d-flex justify-content-center gap-3 mb-5">
   <a href="#" class="btn btn-dark">Repair My Device</a>
   <a href="{{ route('sell.index') }}" class="btn btn-outline-dark">Cash Quote Instant</a>
 </div>
<!-- 
   <div class="row g-4 justify-content-center">
     <div class="col-md-4 col-sm-6"><div class="illustration-box"><img src="https://cdn-icons-png.flaticon.com/512/706/706164.png" width="120" alt=""></div></div>
     <div class="col-md-4 col-sm-6"><div class="illustration-box"><img src="https://cdn-icons-png.flaticon.com/512/3208/3208676.png" width="120" alt=""></div></div>
     <div class="col-md-4 col-sm-6"><div class="illustration-box"><img src="https://cdn-icons-png.flaticon.com/512/535/535234.png" width="120" alt=""></div></div>
   </div> -->
     <div class="outer-container outer-sec">
     <div class="inner-wrapper">
       <div class="row g-4">
         <div class="col-md-4 col-sm-6 col-12">
           <div class="feature-box">
             <img src="{{ asset('frontend/assets/images/mobile-rapair.png') }}" alt="Repair Tools Illustration">
           </div>
         </div>
         <div class="col-md-4 col-sm-6 col-12">
           <div class="feature-box">
             <img src="{{ asset('frontend/assets/images/bikerepair.png') }}" alt="Scooter Delivery Illustration">
           </div>
         </div>
         <div class="col-md-4 col-sm-6 col-12">
           <div class="feature-box">
             <img src="{{ asset('frontend/assets/images/mobile-secure.png') }}" alt="Mobile Security Illustration">
           </div>
         </div>
       </div>
     </div>
   </div>
</section>

<section class="choose-path">
 <h2 class="section-title text-center"><span class="green-text">Choose Your</span> Path</h2>
     <p class="section-subtitle text-center">Repair your device or trade it in for instant cash</p>
   <div class="container">
      <div class="row g-4">
       <div class="col-md-6">
         <div class="path-card h-100 p-4">
          <div class="d-flex align-items-center mb-3">
     <div class="path-icon me-3">
       <i class="bi bi-gear-fill"></i>
     </div>
     <div>
       <h3 class="path-title mb-1">Fix It</h3>
       <p class="path-subtitle mb-0 text-muted">Repair Your Device</p>
     </div>
   </div> 
           <p>We pick up your device, repair it at a trusted local shop, and drop it back. Transparent price with hold on card only after your consent.</p>
           <ul class="checklist">
             <li><i class="bi bi-check-circle-fill"></i> Same-day pickup & drop-off</li>
             <li><i class="bi bi-check-circle-fill"></i> Transparent upfront pricing</li>
             <li><i class="bi bi-check-circle-fill"></i> Certified local repair partners</li>
             <li><i class="bi bi-check-circle-fill"></i> Hold on card only after consent</li>
             <li><i class="bi bi-check-circle-fill"></i> Device returned good as new</li>
           </ul>
         </div>
       </div>

       <div class="col-md-6">
         <div class="path-card h-100">
              <div class="d-flex align-items-center mb-3">
     <div class="path-icon me-3">
       <i class="bi bi-cash-coin"></i>
     </div>
     <div>
       <h3 class="path-title mb-1">Flip It</h3>
       <p class="path-subtitle mb-0 text-muted">Trade for Cash</p>
     </div>
   </div> 
       
           <p>Trade your device for instant cash if the repair cost is too high or you simply want to sell. Get the best market value with no hassle.</p>
           <ul class="checklist">
             <li><i class="bi bi-check-circle-fill"></i> Instant cash offers</li>
             <li><i class="bi bi-check-circle-fill"></i> No hidden fees</li>
             <li><i class="bi bi-check-circle-fill"></i> Fast payment processing</li>
             <li><i class="bi bi-check-circle-fill"></i> Trade any device condition</li>
             <li><i class="bi bi-check-circle-fill"></i> Best market value guaranteed</li>
           </ul>
         </div>
       </div>
     </div>
   </div>
    <div class="text-center mt-4">
       <p class="fw-semibold mt-4 mb-0" style="color:#111;">No hidden fees. No pressure. Complete transparency.</p>
   </div>
</section>

<!-- Services -->
<section class="service-section py-5">
 <div class="container text-center">

   <h2 class="section-title mb-2 fw-bold text-dark"><span class="green-text">We Service</span> Everything</h2>
   <p class="section-subtitle mb-5 text-muted">
     From smartphones to gaming consoles, our certified technicians handle it all
   </p>

   <div class="service-wrapper p-4 p-md-5">
     <div class="row g-4 justify-content-center">
       <!-- Phones -->
       <div class="col-12 col-sm-6 col-lg-3">
         <div class="service-card h-100">
           <img src="{{ asset('frontend/assets/images/phone.png') }}"
             class="service-img" alt="Phones">
           <div class="p-4">
             <h4 class="fw-bold mb-3 text-dark">Phones</h4>
             <ul class="list-unstyled text-start small text-muted mb-4">
               <li>• Apple</li>
               <li>• Samsung</li>
               <li>• Google</li>
               <li>• OnePlus</li>
             </ul>
             <a href="{{ route('sell.index') }}" class="btn btn-dark w-100 rounded-3 d-block text-center text-decoration-none">Check Pricing <i class="bi bi-arrow-right ms-1"></i></a>
           </div>
         </div>
       </div>

       <!-- Tablets -->
       <div class="col-12 col-sm-6 col-lg-3">
         <div class="service-card h-100">
           <img src="{{ asset('frontend/assets/images/tablet.png') }}"
             class="service-img" alt="Tablets">
           <div class="p-4">
             <h4 class="fw-bold mb-3 text-dark">Tablets</h4>
             <ul class="list-unstyled text-start small text-muted mb-4">
               <li>• iPad</li>
               <li>• Galaxy Tab</li>
               <li>• Surface</li>
               <li>• Kindle</li>
             </ul>
             <a href="{{ route('sell.index') }}" class="btn btn-dark w-100 rounded-3 d-block text-center text-decoration-none">Check Pricing <i class="bi bi-arrow-right ms-1"></i></a>
           </div>
         </div>
       </div>

       <!-- Laptops -->
       <div class="col-12 col-sm-6 col-lg-3">
         <div class="service-card h-100">
           <img src="{{ asset('frontend/assets/images/laptop.png') }}"
             class="service-img" alt="Laptops">
           <div class="p-4">
             <h4 class="fw-bold mb-3 text-dark">Laptops</h4>
             <ul class="list-unstyled text-start small text-muted mb-4">
               <li>• MacBook</li>
               <li>• Dell</li>
               <li>• HP</li>
               <li>• Lenovo</li>
             </ul>
             <a href="{{ route('sell.index') }}" class="btn btn-dark w-100 rounded-3 d-block text-center text-decoration-none">Check Pricing <i class="bi bi-arrow-right ms-1"></i></a>
           </div>
         </div>
       </div>

       <!-- Game Consoles -->
       <div class="col-12 col-sm-6 col-lg-3">
         <div class="service-card h-100">
           <img src="{{ asset('frontend/assets/images/games.png') }}"
             class="service-img" alt="Game Consoles">
           <div class="p-4">
             <h4 class="fw-bold mb-3 text-dark">Game Consoles</h4>
             <ul class="list-unstyled text-start small text-muted mb-4">
               <li>• PlayStation</li>
               <li>• Xbox</li>
               <li>• Switch</li>
               <li>• Steam Deck</li>
             </ul>
             <a href="{{ route('sell.index') }}" class="btn btn-dark w-100 rounded-3 d-block text-center text-decoration-none">Check Pricing <i class="bi bi-arrow-right ms-1"></i></a>
           </div>
         </div>
       </div>
     </div>
   </div>
 </div>
</section>

<!-- How It Works -->
<section class="how-it-works py-5">
 <div class="container text-center">
   <h2 class="fw-bold text-dark mb-2"><span class="green-text">How It</span>  Works</h2>
   <p class="text-muted mb-5">Simple, transparent process from start to finish</p>

   <div class="position-relative workflow d-flex justify-content-between align-items-center flex-wrap">
     <!-- Curved line behind icons -->
    <!--  <svg class="workflow-line" viewBox="0 0 1000 200" preserveAspectRatio="none">
       <path d="M0,100 C150,0 350,200 500,100 S850,0 1000,100" stroke="#d9d9d9" stroke-width="2" fill="none" stroke-dasharray="6,6"/>
     </svg> -->

     <!-- Step 1 -->
     <div class="step text-center">
       <div class="icon-circle">
         <i class="bi bi-send"></i>
       </div>
       <h5 class="fw-bold text-dark mt-3">Submit Device</h5>
       <p class="text-muted small">Choose your device and get instant pricing</p>
     </div>

     <!-- Step 2 -->
     <div class="step text-center">
       <div class="icon-circle">
         <i class="bi bi-truck"></i>
       </div>
       <h5 class="fw-bold text-dark mt-3">Courier Pickup</h5>
       <p class="text-muted small">Free same-day pickup from your location</p>
     </div>

     <!-- Step 3 -->
     <div class="step text-center">
       <div class="icon-circle">
         <i class="bi bi-wrench"></i>
       </div>
       <h5 class="fw-bold text-dark mt-3">Expert Repair</h5>
       <p class="text-muted small">Certified technicians fix your device</p>
     </div>

     <!-- Step 4 -->
     <div class="step text-center">
       <div class="icon-circle">
         <i class="bi bi-house-door"></i>
       </div>
       <h5 class="fw-bold text-dark mt-3">Delivery</h5>
       <p class="text-muted small">Device returned or payment processed</p>
     </div>
   </div>

   <!-- Bottom Info Card -->
   <div class="cutoff-card mx-auto mt-5 p-4 p-md-5">
     <h5 class="fw-bold text-dark mb-2">2PM Cut-off for Same-Day Return</h5>
     <p class="text-muted small mb-0">
       Submit your device before 2PM and get it back the same day. Our courier service ensures lightning-fast turnaround times without compromising quality.
     </p>
   </div>
 </div>
</section>

<!-- Why Trust Us -->
<section class="container my-5 why-trust">
 <h3 class="text-center mb-2 fw-bold text-dark"><span class="green-text">Why Trust</span> Us?</h3>
 <p class="text-center text-muted mb-5">We stand for transparency, verified service, and secure payments.</p>
 <div class="row g-4">
   <div class="col-md-3 col-6">
     <div class="why-card">
       <img src="">
       <i class="bi bi-patch-check-fill"></i>
       <div class="icon-divider"></div>
       <h6 class="mt-3 fw-semibold text-dark">Price Transparency</h6>
       <p class="small text-muted mb-0">No hidden fees.</p>
     </div>
   </div>
   <div class="col-md-3 col-6">
     <div class="why-card">
       <i class="bi bi-person-check"></i>
       <div class="icon-divider"></div>
       <h6 class="mt-3 fw-semibold text-dark">Verified Partners</h6>
       <p class="small text-muted mb-0">Certified techs only.</p>
     </div>
   </div>
   <div class="col-md-3 col-6">
     <div class="why-card">
       <i class="bi bi-shield-lock"></i>
       <div class="icon-divider"></div>
       <h6 class="mt-3 fw-semibold text-dark">Secure Payment</h6>
       <p class="small text-muted mb-0">Pay after completion.</p>
     </div>
   </div>
   <div class="col-md-3 col-6">
     <div class="why-card">
       <i class="bi bi-star"></i>
       <div class="icon-divider"></div>
       <h6 class="mt-3 fw-semibold text-dark">4.9 Rating</h6>
       <p class="small text-muted mb-0">10,000+ reviews.</p>
     </div>
   </div>
 </div>
</section>

<!-- Testimonials -->
<section class="real-stories py-5">
 <div class="container text-center">
   <h2 class="fw-bold mb-2 text-dark"><span class="green-text">Real Stories,</span> Real Savings</h2>
   <p class="text-muted mb-5">See how we've helped thousands save money and time</p>

   <div class="row justify-content-center g-4 align-items-stretch">
     <!-- LEFT CARD -->
     <div class="col-lg-6 col-md-10">
       <div class="story-card h-100 text-start p-4 d-flex flex-column justify-content-between">
         <div>
           <div class="d-flex align-items-center mb-3">
             <img src="{{ asset('frontend/assets/images/user.png') }}"
                  class="me-3 user-photo" alt="User" width="70" height="70">
             <div>
               <h6 class="mb-0 fw-semibold">Marcus Chen</h6>
               <p class="text-muted small mb-0">Content Creator</p>
             </div>
           </div>

           <p class="text-dark small mb-4">
             "I had been searching for the right place to sell my old phone, and I'm so glad I found this! 
             The trade-in process was incredibly easy and quick. They gave me instant cash without any delay. 
             Most importantly, the pricing was far better compared to other platforms I checked. 
             Highly recommended for anyone looking to sell their device!"
           </p>
         </div>

         <div class="d-flex flex-wrap gap-3 mt-4">
           <div class="info-tag">
             <span class="label">Device</span><br>
             <strong>Samsung Galaxy S23</strong>
           </div>
           <div class="info-tag">
             <span class="label">Saved</span><br>
             <strong>$320</strong>
           </div>
           <div class="info-tag">
             <span class="label">Turnaround</span><br>
             <strong>Same Day</strong>
           </div>
         </div>
       </div>
     </div>

     <!-- RIGHT CARD -->
     <div class="col-lg-6 col-md-10">
       <div class="story-card h-100 text-center p-4 d-flex flex-column justify-content-center">
         <div class="d-flex justify-content-center align-items-center flex-wrap">
           <!-- BEFORE -->
           <div class="text-center me-lg-4 me-3 mb-3 mb-lg-0">
             <h6 class="fw-semibold text-dark mb-2">BEFORE</h6>
             <img src="{{ asset('frontend/assets/images/crackmobile.png') }}"
                  class="phone-img img-fluid rounded shadow-sm" alt="Before">
             <p class="fw-semibold mt-2 small text-dark">Cracked Screen</p>
           </div>

           <!-- Arrow -->
           <div class="arrow mx-2 d-none d-lg-block">
             <i class="bi bi-arrow-right"></i>
           </div>

           <!-- AFTER -->
           <div class="text-center ms-lg-4 ms-3">
             <h6 class="fw-semibold text-dark mb-2">AFTER</h6>
             <img src="{{ asset('frontend/assets/images/newmobile.png') }}"
                  class="phone-img img-fluid rounded shadow-sm" alt="After">
             <p class="fw-semibold mt-2 small text-dark">Like New</p>
           </div>
         </div>
       </div>
     </div>
   </div>
 </div>
</section>
