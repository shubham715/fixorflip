


  <section id="top-nav" class="bg-secondary">
  	<div class="container container-top-promo">
  		<div class="tn-cls-leftarea tn-noteheading">
  			<div class="tn-cls-section-left"><img class="tn-small" src="{{ asset('images/verify.svg')}}" /><b>Leading OEM Supplier</b> Of Non-Ferrous Metal Components</div>
  			<div class="tn-cls-separator"> | </div>
  			<div class="tn-cls-section-right"><img class="tn-small" src="{{ asset('images/verify2.svg')}}" /><b>Certified:</b> ISO 9001:2008</div>
  		</div>
  		<div class="tn-cls-rightarea">
        <?php /*
           <div class="tn-sociallinks">
           	  <a href="#"><img class="tn-small" src="{{ asset('images/twitter.svg')}}" /></a>
           	  <a href="#"><img class="tn-small" src="{{ asset('images/facebook.svg')}}" /></a>
           </div>
           */ ?>
  		</div>
  	</div>
  </section>

  <nav class="main-menu d-flex navbar navbar-expand-lg main-menu-tphead ">
    <div class="container container-tp">
      <div class="main-logo d-lg-none">
        <a href="{{ route('home') }}">
          <img src="{{ asset('images/logo.png') }}" alt="logo" class="img-fluid">
        </a>
      </div>

      <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="offcanvas"
        data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M3 7H21" stroke="#292D32" stroke-width="1.5" stroke-linecap="round"/>
          <path d="M3 12H11" stroke="#292D32" stroke-width="1.5" stroke-linecap="round"/>
          <path d="M3 17H16" stroke="#292D32" stroke-width="1.5" stroke-linecap="round"/>
        </svg>

      </button>

      <div class="offcanvas offcanvas-start " tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">

       

        <div class="offcanvas-body justify-content-between">
          <div class="main-logo">
            <a href="{{ route('home') }}">
              <img src="{{ asset('images/logo.png') }}" alt="logo" class="img-fluid">
            </a>
             <div class="offcanvas-header mt-3">
              <button type="button" id="btnIdCancelMk" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
          </div>
          <div class="cls-bg-withpd">
          <ul class="navbar-nav menu-list list-unstyled align-items-lg-center d-flex gap-md-3 mb-0">
            <li class="nav-item">
              <a href="{{ route('home') }}" class="nav-link mx-2 active">Home</a>
            </li>

            <li class="nav-item dropdown">
              <a class="nav-link mx-2 dropdown-toggle align-items-center clsmn-haschild" role="button" id="pages"
                data-bs-toggle="dropdown" aria-expanded="false">About us 
                 <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                 <path d="M3.05945 6.68262L7.94945 11.5726C8.52695 12.1501 9.47195 12.1501 10.0495 11.5726L14.9395 6.68262" stroke="#333333" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </a>
              <ul class="dropdown-menu" aria-labelledby="pages">
                <li><a href="{{ route('about') }}" class="dropdown-item">Samco Group</a></li>
                <li><a href="{{ route('about/milestones') }}" class="dropdown-item">Samco Milestones</a></li>
                <li><a href="{{ route('about/infrastructure') }}" class="dropdown-item">Infrastructure</a></li>
                <li><a href="{{ route('about/quality') }}" class="dropdown-item">Quality</a></li>

                <li class="cls-last-item"><a href="{{ route('contact') }}" class="dropdown-item">Contact us</a></li>
               
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link mx-2 dropdown-toggle align-items-center clsmn-haschild" role="button" id="pages"
                data-bs-toggle="dropdown" aria-expanded="false">Industries
              <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                 <path d="M3.05945 6.68262L7.94945 11.5726C8.52695 12.1501 9.47195 12.1501 10.0495 11.5726L14.9395 6.68262" stroke="#333333" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </a>
              <ul class="dropdown-menu" aria-labelledby="pages">
                <li class="cls-has-child">
                   <a href="{{ route('industries/products/all') }}" class="dropdown-item dd-withicon">Products </a>
                     <?php /*
                    <a href="#" class="dropdown-item dd-withicon">Products 
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                       <path d="M7.42578 16.5999L12.8591 11.1666C13.5008 10.5249 13.5008 9.4749 12.8591 8.83324L7.42578 3.3999" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg></a>
                    <?php /*
                    <ul class="dropdown-menu-child">
                        @foreach($categories as $category)
                            <li class="dd-mc-items cls-bb-b {{ $loop->first ? 'cls-firstle-m' : '' }}  {{ $loop->last ? 'cls-bb-b cls-last-item cm-secondm' : '' }} ">
                                <a href="{{ route('industries/products', $category->slug) }}" class="dropdown-item">
                                    {{ $category->title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    */ ?>
                    <?php /*
                    <ul class="dropdown-menu-child">
                    	<li class="dd-mc-items cls-bb-b cls-firstle-m">
                    		<a href="{{ route('industries/products','aluminium') }}" class="dropdown-item">Aluminium</a>
                    	</li>
                    	<li class="dd-mc-items cls-bb-b">
                    		<a href="{{ route('industries/products','bearning-bush') }}" class="dropdown-item">Bearning Bush</a>
                    	</li>
                    	<li class="dd-mc-items cls-bb-b">
                    		<a href="{{ route('industries/products','bearning-thrust-pad') }}" class="dropdown-item">Bearning Thrust Pad</a>
                    	</li>
                    	<li class="dd-mc-items cls-bb-b">
                    		<a href="{{ route('industries/products','bell-crank') }}" class="dropdown-item">Bell Crank</a>
                    	</li>
                    	<li class="dd-mc-items cls-bb-b">
                    		<a href="{{ route('industries/products','bell-crank') }}" class="dropdown-item">Broach</a>
                    	</li>
                    	<li class="dd-mc-items cls-bb-b">
                    		<a href="{{ route('industries/products','bell-crank') }}" class="dropdown-item">Bush Axel Housing</a>
                    	</li>
                    	<li class="dd-mc-items cls-bb-b">
                    		<a href="{{ route('industries/products','bell-crank') }}" class="dropdown-item">Cam Block</a>
                    	</li>
                    	<li class="dd-mc-items cls-bb-b">
                    		<a href="{{ route('industries/products','bell-crank') }}" class="dropdown-item">Earthmover Bushes</a>
                    	</li>
                    	<li class="dd-mc-items cls-bb-b">
                    		<a href="{{ route('industries/products','bell-crank') }}" class="dropdown-item">Engine Bush</a>
                    	</li>
                    	<li class="dd-mc-items cls-bb-b">
                    		<a href="{{ route('industries/products','bell-crank') }}" class="dropdown-item">Gun Metal Bushes</a>
                    	</li>
                    	<li class="dd-mc-items cls-bb-b">
                    		<a href="{{ route('industries/products','bell-crank') }}" class="dropdown-item">King Pin Bush</a>
                    	</li>
                    	<li class="dd-mc-items cls-bb-b">
                    		<a href="{{ route('industries/products','bell-crank') }}" class="dropdown-item">Spring Bush</a>
                    	</li>
                    	<li class="dd-mc-items cls-bb-b">
                    		<a href="{{ route('industries/products','bell-crank') }}" class="dropdown-item">Submersible Bushes</a>
                    	</li>
                    	<li class="dd-mc-items cls-bb-b cls-last-item cm-secondm">
                    		<a href="{{ route('industries/products','bell-crank') }}" class="dropdown-item">Thrust Washer</a>
                    	</li>
                    </ul>
                    */?>
                </li>
                 <li class="cls-has-child cls-last-item">
                  <a href="#" class="dropdown-item dd-withicon ">Clients 
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                       <path d="M7.42578 16.5999L12.8591 11.1666C13.5008 10.5249 13.5008 9.4749 12.8591 8.83324L7.42578 3.3999" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                    <ul class="dropdown-menu-child">
                      <li class="dd-mc-items cls-nf-b">
                        <a href="{{ route('about/clients/global-market') }}" class="dropdown-item dd-item-link">Global Market</a>
                      </li>
                    </ul>
                </li>
                <span class="cls-arrownote">
                </span>

              </ul>
            </li>


            <li class="nav-item">
              <a href="{{ route('priscon') }}" class="nav-link nvlink-wimg mx-2"><img src="{{ asset('images/priscon.svg') }}"/></a>
            </li>
          </ul>
             <a href="{{ route('contact') }}" class="nav-link ml-2 tx-contact-uso tbxm-mb" target="_blank">Contact us</a>
         </div>

          <a href="{{ route('contact') }}" class="nav-link ml-2 tx-contact-uso tbxm-dk" target="_blank">Contact us</a>


        </div>
      </div>

    </div>
    
  </nav>