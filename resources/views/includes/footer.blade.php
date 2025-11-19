<!-- Footer Start -->
<footer class="footer-cls bg-light text-dark pt-5 pb-3 ">
  <div class="container text-center text-md-start">
    <!-- Top CTA -->
    <div class="cls-fs-1 text-center">
      <h5 class="fw-bold">Have a question?<div class="cls-sp-heading">Our team is happy to assist you</div></h5>
      <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="#" class="btn btn-custom-1">Schedule A Call</a>
        <a href="#" class="btn btn-custom-2" id="idFooterRequestQ" data-bs-toggle="modal" data-bs-target="#quoteModal">Request A Quote</a>
      </div>
    </div>

    <hr class="cls-fs-2"/>

    <div class="cls-fs-3 row gy-4">
      <!-- Left Info -->
      <div class="cls-fs-3-1 col-md-4">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mb-x-c-2">
        <p class="cls-fs-3-1-2 text-muted small lg-hidden md-hidden">Discover how the current technologies can revolutionize your enterprise, spur creativity and ensure success in today’s dynamic economy.</p>
      </div>

      <!-- Navigation -->
      <div class="cls-fs-3-2 col-md-8">
        <div class="row cls-fs-3-2-row">
          <div class="col-sm-2-custom">
            <h6 class="fw-semibold"><a href="{{ route('about') }}">About us</a></h6>
            <ul class="cls-fs-3-2-2 list-unstyled">
              <li><a href="#" class="text-muted text-decoration-none">Our Story</a></li>
              <li><a href="#" class="text-muted text-decoration-none">Team</a></li>
            </ul>
          </div>
          <div class="col-sm-2-custom">
            <h6 class="fw-semibold">Product range</h6>
            <ul class="cls-fs-3-2-2 list-unstyled">
              <li><a href="#" class="text-muted text-decoration-none">Products</a></li>
              <li><a href="#" class="text-muted text-decoration-none">Applications</a></li>
            </ul>
          </div>
          <div class="col-sm-2-custom">
            <h6 class="fw-semibold"><a href="{{ route('about/quality') }}">Quality assurance</a></h6>
            <ul class="cls-fs-3-2-2 list-unstyled">
              <li><a href="#" class="text-muted text-decoration-none">Certifications</a></li>
              <li><a href="#" class="text-muted text-decoration-none">Testing</a></li>
            </ul>
          </div>
          <div class="col-sm-2-custom">
            <h6 class="fw-semibold"><a href="{{ route('about/clients/global-market') }}">Clients</a></h6>
          </div>
          <div class="col-sm-2-custom">
            <h6 class="fw-semibold"><a href="{{ route('news/all') }}">News</a></h6>
          </div>
          <div class="col-sm-2-custom">
            <h6 class="fw-semibold"><a href="{{ route('contact') }}">Contact us</a></h6>
          </div>
        </div>

        
        <hr class="cls-fs-2-35 hide-desktop "/>

        <div class="row cls-fs-3-3-row">
          <div class="col-sm-12">
            <div class="d-flex justify-content-end align-right-c">
                <div class="cls-fs-3-2-end px-4">
                  <h6 class="fw-semibold"><img class="smicons" src="{{ asset('images/email-p.svg') }}">Email</h6>
                  <p class="mb-2 text-muted small"><a href="mailto:sales@samcoindia.com">sales@samcoindia.com</a></p>
                </div>
                <div class="cls-fs-3-2-end">
                  <h6 class="fw-semibold"><img class="smicons" src="{{ asset('images/phone.svg') }}">Mobile</h6>
                  <p class="mb-0 text-muted small"><a href="tel:+918048978695"> +91 804 8978695</a></p>
                </div>

            </div>
          </div>
        </div>
      </div>

    </div>

    
    <hr class="cls-fs-2 cls-fs-4"/>

    <!-- Bottom -->
    <div class="cls-fs-5 d-flex flex-column flex-md-row justify-content-between align-items-center">
      <p class="mb-2 mb-md-0 text-muted small">© <?= date('Y') ?> Samco Alloys (India) Pvt. Ltd. Designed with <span class="text-danger">❤️</span></p>
      <div>
        <?php /*
        <a href="#" class="text-muted me-3"><img class="smicons-social" src="{{ asset('images/x.svg') }}"></a>
        <a href="#" class="text-muted me-3"><img class="smicons-social" src="{{ asset('images/facebookf.svg') }}"></a>
        <a href="#" class="text-muted me-3"><img class="smicons-social" src="{{ asset('images/linkedin.svg') }}"></a>
        <a href="#" class="text-muted me-3"><img class="smicons-social" src="{{ asset('images/instagram.svg') }}"></a>
        <a href="#" class="text-muted"><img class="smicons-social" src="{{ asset('images/youtube.svg') }}"></a>
        */ ?>
      </div>
    </div>
  </div>
</footer>

<div class="modal fade" id="quoteModal" tabindex="-1" aria-labelledby="quoteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4 shadow">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold" id="quoteModalLabel">Request for quote</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body px-4 pb-4">

       <form id="quoteForm" action="{{ route('request-quote.submit') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6 form-floating">
                <input type="text" class="form-control" name="name" id="floatingName" placeholder="Enter your name">
                <label for="floatingName">Enter your name</label>

                <div class="invalid-feedback" id="error-name"></div>
            </div>
            <div class="col-md-6 form-floating">
                <input type="email" class="form-control" name="email" id="floatingEmail" placeholder="Enter your email address">
                <label for="floatingEmail">Enter your email address</label>
                 <div class="invalid-feedback" id="error-email"></div>
            </div>
            <div class="col-md-6 form-floating">
                <input type="tel" class="form-control" name="mobile" id="floatingPhone" placeholder="Enter your mobile number">
                <label for="floatingPhone">Enter your mobile number</label>
                 <div class="invalid-feedback" id="error-mobile"></div>
            </div>
            <div class="col-md-6 form-floating">
                <input type="text" class="form-control" name="city" id="floatingCity" placeholder="Enter your city">
                <label for="floatingCity">Enter your city</label>
                 <div class="invalid-feedback" id="error-city"></div>
            </div>
            <div class="col-12 form-floating">
                <textarea class="form-control" name="message" id="floatingMessage" placeholder="Enter your message" style="height: 100px"></textarea>
                <label for="floatingMessage">Enter your message (optional)</label>
                 <div class="invalid-feedback" id="error-message"></div>
            </div>
        </div>
        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary btn-custom-theme btn-modal-submit">Submit</button>
        </div>
    </form>
    <div id="quoteSuccess" class="text-center mt-4 d-none">
        <div class="display-1 text-success mb-3">✔️</div>
        <h5>Thank you! Your request has been submitted successfully.</h5>
    </div>

        <!-- <form>
          <div class="row g-3">
            <div class="col-md-6 form-floating">
              <input type="text" class="form-control" id="floatingName" placeholder="Enter your name">
              <label for="floatingName">Enter your name</label>
            </div>
            <div class="col-md-6 form-floating">
              <input type="email" class="form-control" id="floatingEmail" placeholder="Enter your email address">
              <label for="floatingEmail">Enter your email address</label>
            </div>
            <div class="col-md-6 form-floating">
              <input type="tel" class="form-control" id="floatingPhone" placeholder="Enter your mobile number">
              <label for="floatingPhone">Enter your mobile number</label>
            </div>
            <div class="col-md-6 form-floating">
              <input type="text" class="form-control" id="floatingCity" placeholder="Enter your city">
              <label for="floatingCity">Enter your city</label>
            </div>
            <div class="col-12 form-floating">
              <textarea class="form-control" placeholder="Enter your message" id="floatingMessage" style="height: 100px"></textarea>
              <label for="floatingMessage">Enter your message (optional)</label>
            </div>
          </div>
          <div class="text-center mt-4">
            <button type="button" class="btn btn-primary btn-custom-theme btn-modal-submit">Submit</button>
          </div>
        </form> -->
      </div>
    </div>
  </div>
</div>
<!-- Footer End -->

@push('scripts')

<script>
$(document).ready(function () {
    $('#quoteForm').on('submit', function (e) {
        e.preventDefault();

        const form = $(this);
        const submitBtn = form.find('.btn-modal-submit');
        const url = form.attr('action');

        // Clear previous errors
        form.find('.form-control').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');

        submitBtn.prop('disabled', true).text('Sending...');

        $.ajax({
            url: url,
            method: 'POST',
            data: form.serialize(),
            success: function (res) {
                if (res.success) {
                    form.addClass('d-none');
                    $('#quoteSuccess').removeClass('d-none');
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (field, messages) {
                        const input = form.find(`[name="${field}"]`);
                        input.addClass('is-invalid');
                        $(`#error-${field}`).text(messages[0]);
                    });
                } else {
                    alert('Something went wrong. Please try again.');
                }
            },
            complete: function () {
                submitBtn.prop('disabled', false).text('Submit');
            }
        });
    });
});
</script>



@endpush