@extends('layouts.frontapp')

@section('meta_title', $meta['title'] ?? 'Home')
@section('meta_description', $meta['description'] ?? '')
@section('meta_keywords', $meta['keywords'] ?? '')


@section('content')
  

@include('includes.header2', [
    'breadcrumb' => [
        ['label' => 'Home', 'url' => '/'],
        ['label' => 'Industries', 'url'=> '/'],
        ['label' => 'Contact', 'url'=> '/', 'active'=> true]
    ],
    'title' => 'Contact us',
    'description' => 'Our passion is in making, our expertise is in engineering. We focus on product testing and design for mass production.',
    'bannerUrl' => asset('images/about/about_group.png')
])
  
  

<section class="position-relative cls-section-main-c spacing-container-first">
<div class="cls-overlayimage">
<svg width="1148" height="534" viewBox="0 0 1148 534" fill="none" xmlns="http://www.w3.org/2000/svg">
<mask id="path-1-inside-1_487_688" fill="white">
<path d="M-6.02007e-05 344.308C118.551 279.675 287.457 264.857 379.804 320.662C472.15 376.467 567.338 512.187 375.542 533.006C183.745 553.826 464.637 14.1879 1148 0.000200723"/>
</mask>
<path d="M379.804 320.662L379.287 321.518L379.804 320.662ZM0.478616 345.186C59.6176 312.944 131.341 293.117 199.798 288.318C268.275 283.518 333.356 293.762 379.287 321.518L380.321 319.806C333.905 291.757 268.36 281.507 199.659 286.323C130.939 291.14 58.9331 311.039 -0.478737 343.43L0.478616 345.186ZM379.287 321.518C402.292 335.42 425.48 354.304 444.326 375.127C463.183 395.961 477.632 418.668 483.259 440.206C488.873 461.697 485.701 481.964 469.403 498.183C453.036 514.469 423.297 526.817 375.434 532.012L375.65 534C423.685 528.786 453.971 516.361 470.813 499.601C487.724 482.772 490.946 461.718 485.194 439.701C479.455 417.731 464.779 394.744 445.809 373.785C426.829 352.814 403.489 333.807 380.321 319.806L379.287 321.518ZM375.434 532.012C351.667 534.592 335.5 528.473 326.446 516.073C317.349 503.615 315.21 484.531 320.205 460.708C330.19 413.086 368.531 347.304 434.3 280.332C565.79 146.432 806.607 8.08826 1148.02 0.999985L1147.98 -0.999584C806.03 6.09982 564.719 144.668 432.873 278.93C366.972 346.038 328.343 412.149 318.248 460.297C313.203 484.358 315.247 504.129 324.831 517.253C334.457 530.435 351.467 536.625 375.65 534L375.434 532.012Z" fill="#A3ADC1" fill-opacity="0.6" mask="url(#path-1-inside-1_487_688)"/>
</svg>
</div>
    <div class="container container-mb-space">
    <div class="cls-contact-fcontainer">
      <div class="row">
        <div class="col-sm-6">
         <div class="clp-left">
          <div class="colheading">
           <h4 class="cls-cp-heading">Let's work<span class="cls-brkword">together!</span></h4>
           <p class="cls-cp-desc">
           	If you would like to work with us or just want to get in touch, we’d love to hear from you!
           </p>
           </div>

           <div class="cls-adddressrows">
           	 <div class="cls-cp-l-addr">
           	 	<h5>ADDRESS</h5>
           	 	<p>Samco Alloys (India) Pvt. Ltd<br/>
                   Rithani, Delhi Road, MDA,<br/>
                   Meerut – 250103, UP – INDIA
               </p>
           	 </div>
           	  <div class="cls-cp-l-addr">
           	 	<h5>EMAIL</h5>
           	 	<p>info@samcoindia.com</p>
           	 </div>
           </div>

           <div class="cls-phone-theme"><a class="anc" href="tel:+918048978695">+91 8048978695</a></div>
       </div>
        </div>
        <div class="col-sm-6">
        	<div class="contact-form">
			  <h2 class="mb-4">Get in touch.</h2>
			   <form id="contactForm" action="{{ route('savecontact') }}" method="POST">
				    @csrf
				    <div class="row">
				        <div class="col-md-6 form-group-custom">
				            <input type="text" class="form-input form-input-c" name="name" id="name" placeholder=" ">
				            <label for="name" class="form-label-custom">Name</label>
				            <div class="invalid-feedback d-block" id="error-name"></div>
				        </div>
				        <div class="col-md-6 form-group-custom">
				            <input type="email" class="form-input form-input-c" name="email" id="email" placeholder=" ">
				            <label for="email" class="form-label-custom">Email address</label>
				            <div class="invalid-feedback d-block" id="error-email"></div>
				        </div>
				    </div>
				    <div class="row">
				        <div class="col-md-6 form-group-custom">
				            <input type="text" class="form-input form-input-c" name="subject" id="subject" placeholder=" ">
				            <label for="subject" class="form-label-custom">Subject</label>
				            <div class="invalid-feedback d-block" id="error-subject"></div>
				        </div>
				        <div class="col-md-6 form-group-custom">
				            <input type="text" class="form-input form-input-c" name="contact" id="contact" placeholder=" ">
				            <label for="contact" class="form-label-custom">Contact number</label>
				            <div class="invalid-feedback d-block" id="error-contact"></div>
				        </div>
				    </div>
				    <div class="form-group-custom">
				        <textarea class="form-input form-input-c" name="message" id="message" placeholder=" " rows="4"></textarea>
				        <label for="message" class="form-label-custom frm-textarea">Message</label>
				        <div class="invalid-feedback d-block" id="error-message"></div>
				    </div>
				    <button type="submit" class="btn btn-custom btn-submit">Let’s talk</button>

				    <div class="text-success mt-3 d-none" id="contactSuccess">
				        <strong>Thank you! We'll get in touch soon.</strong>
				    </div>
				</form>

			</div>
        	
        </div>
      </div>
    </div>

    <div class="row rowframe">
		<div class="col-sm-12">
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3491.9516227910444!2d77.66623469999999!3d28.929486400000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390c63f7790d5fcd%3A0x5978b5a965857899!2sSamco%20Alloys%20(India)%20Pvt.%20Ltd!5e0!3m2!1sen!2sin!4v1744799521257!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
		</div>
	</div>


    </div>

</section>





@push('scripts')
<script>
$(document).ready(function () {
    $('#contactForm').on('submit', function (e) {
        e.preventDefault();

        let form = $(this);
        let submitBtn = form.find('.btn-submit');
        let url = form.attr('action');

        // Reset errors
        form.find('.form-input').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');

        submitBtn.prop('disabled', true).text('Sending...');

        $.ajax({
            url: url,
            method: 'POST',
            data: form.serialize(),
            success: function (res) {
                if (res.success) {
                    form[0].reset();
                    $('#contactSuccess').removeClass('d-none');
                    form.find('.btn-submit').hide();
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (field, messages) {
                        form.find(`[name="${field}"]`).addClass('is-invalid');
                        $(`#error-${field}`).text(messages[0]);
                    });
                } else {
                    alert('Something went wrong. Please try again.');
                }
            },
            complete: function () {
                submitBtn.prop('disabled', false).text('Let’s talk');
            }
        });
    });
});
</script>

@endpush

@endsection