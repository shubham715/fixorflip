<section class="cls-section-slider cls-ls-section">

    <div class="container">
        <div class="row align-items-center clients-header">
            <div class="col-sm-12">
               <div class="cls-highlight-title cls-bord-right">OUR CLIENTS</div>
            </div>
            <div class="col-sm-12">
                <p class="clients-subtitle">More than 100+ companies trusted us worldwide.</p>
            </div>
        </div>

        <div class="splide clients-slider" id="clients-slider">
            <div class="splide__track">
                <ul class="splide__list">
                  <li class="splide__slide cls-img-part2">
		            <img src="{{ asset('images/partners/eicher-volvo1.png') }}" alt="Eicher Volvo" class="cls-client-logo">
		          </li>
		          <li class="splide__slide cls-img-part2">
		            <img src="{{ asset('images/partners/mahindra1.png') }}" alt="Mahindra" class="cls-client-logo">
		          </li>
		          <li class="splide__slide cls-img-part2">
		            <img src="{{ asset('images/partners/tata1.png') }}" alt="Tata" class="cls-client-logo">
		          </li>
		          <li class="splide__slide cls-img-part2">
		            <img src="{{ asset('images/partners/tafe12.png') }}" alt="Tafe" class="cls-client-logo">
		          </li>
                   
                </ul>
            </div>
        </div>
    </div>
</section>


<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.3/dist/js/splide.min.js"></script>
<script type="text/javascript">

    document.addEventListener('DOMContentLoaded', function () {
        new Splide('#clients-slider', {
            type   : 'loop',
            perPage: 5,
            autoplay: true,
            interval: 2000,
            pauseOnHover: false,
            arrows: false,
            pagination: false,
            breakpoints: {
                992: {
                    perPage: 4,
                },
                768: {
                    perPage: 3,
                },
                576: {
                    perPage: 2,
                }
            }
        }).mount();
    });

</script>
