

@extends('layouts.adminapp')
@section('content')

<style>
  /* Only apply mobile improvements on smaller screens */
  @media (max-width: 767px) {
    /* Mobile app-like styling */
    .container-xxl.flex-grow-1.container-p-y {
      padding: 0;
      background-color: #fff;
    }
    
    .app-ecommerce {
      padding: 0;
    }
    
    /* Header section */
    .d-flex.flex-column.flex-md-row.justify-content-between.align-items-start.align-items-md-center.mb-6.row-gap-4 {
      position: sticky;
      top: 0;
      background: #fff;
      padding: 1rem;
      border-bottom: 1px solid #e0e0e0;
      z-index: 100;
      margin-bottom: 0 !important;
    }
    
    .d-flex.flex-column.justify-content-center h4 {
      margin: 0;
      font-size: 1.25rem;
    }
    
    .d-flex.flex-column.justify-content-center p {
      margin: 0;
      font-size: 0.875rem;
      color: #666;
    }
    
    /* Button group */
    .d-flex.align-content-center.flex-wrap.gap-4 {
      width: 100%;
      margin-top: 1rem;
    }
    
    .btn-label-secondary, .btn-primary {
      flex: 1;
      margin: 0 0.25rem;
      padding: 0.75rem;
      font-size: 1rem;
    }
    
    /* Form container */
    .row {
      padding: 1rem;
      margin: 0;
    }
    
    /* Profile section - moved to top and made smaller */
    .col-12.col-lg-4 {
      order: -1;
      margin-bottom: 1.5rem;
    }
    
    .card.mb-6 {
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      border-radius: 12px;
      border: 1px solid #e0e0e0;
    }
    
    .card-header {
      background: #f8f9fa;
      border-bottom: 1px solid #e0e0e0;
      padding: 1rem;
    }
    
    .card-header h5 {
      margin: 0;
      font-size: 1.1rem;
      font-weight: 600;
    }
    
    .card-body.text-center {
      padding: 1.5rem 1rem;
    }
    
    /* Profile image */
    #idImagePreview {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      margin: 0 auto 1rem;
      border: 2px solid #e0e0e0;
      max-height: none !important;
    }
    
    /* Form controls */
    .form-label {
      font-weight: 500;
      color: #333;
    }
    
    .form-control {
      padding: 0.75rem;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 1rem;
    }
    
    .form-control:focus {
      outline: none;
      border-color: #3b82f6;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    /* Buttons at bottom */
    .d-flex.align-content-center.flex-wrap.gap-4 {
      position: sticky;
      bottom: 0;
      background: #fff;
      padding: 1rem;
      border-top: 1px solid #e0e0e0;
      z-index: 100;
      margin: 0 -1rem 0 -1rem !important;
    }
    
    /* Error messages */
    .text-danger.error {
      font-size: 0.875rem;
      margin-top: 0.25rem;
    }
  }
  
  /* Ensure desktop layout remains unchanged */
  @media (min-width: 768px) {
    .container-xxl.flex-grow-1.container-p-y {
      /* Keep original desktop styles */
    }
    
    .d-flex.flex-column.flex-md-row.justify-content-between.align-items-start.align-items-md-center.mb-6.row-gap-4 {
      /* Keep original desktop styles */
    }
    
    .row {
      /* Keep original desktop styles */
    }
    
    .col-12.col-lg-8, .col-12.col-lg-4 {
      /* Keep original desktop styles */
    }
  }


  @media (max-width: 768px) {
    #layout-navbar {
  padding: 15px;
}
  .d-flex.flex-column.justify-content-center {
  display: flex !important;
  justify-content: space-between !important;
  width: 100% !important;
  align-items: center;
  flex-direction: initial !important;
}
.d-flex.flex-column.flex-md-row.justify-content-between.align-items-start.align-items-md-center.mb-6.row-gap-4 {
  row-gap: 5px !important;
  padding-top: 8px;
  padding-bottom: 0px;
}
.container-xxl.flex-grow-1.container-p-y {
  padding-top: 0px !important;
}
.btn.btn-label-secondary {
}
.btn.btn-label-secondary {
  /*! padding: 5px; */
}
.d-flex.align-content-center.flex-wrap.gap-4 {
  /*! width: 100% !important; */
  /*! background: red; */
  /*! display: flex !important; */
  /*! justify-content: center; */
  /*! align-items: center; */
}
.d-flex.align-content-center.flex-wrap.gap-4 .btn {
  padding: 5px !important;
  height: 40px !important;
  width: ;
  /*! row-gap: 0px; */
  position: ;
}
#idImagePreview {
  margin-top: 6px;
}
.card-body {
}
.card-body .row.mb-3 {
  padding: 0px;
}
.card-body .row.mb-3 .col {
  padding: 0px;
}
.card-body .row.mb-3 .col:first-child {
  padding-right: 8px;
}
.col-12.col-lg-4 {
  margin-bottom: 0px;
}
.col-12.col-lg-4 {
  padding: 0px;
}
.col-12.col-lg-8 {
  padding: 0px;
}
.card-body {
  padding: 15px;
  padding-top: 8px !important;
}
.card-body input, .card-body select {
  padding: 8px 15px;
}
}
</style>

<div class="container-xxl flex-grow-1 container-p-y">
  <div class="app-ecommerce">
    <form id="add-accessor-form" action="{{ route('admin.profile.updatepassword') }}" method="POST" enctype="multipart/form-data">
     @csrf
     @method('PATCH')
    <!-- Add Product -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
      <div class="d-flex flex-column justify-content-center">
        <h4 class="mb-1">Edit Profile</h4>
        <p class="mb-0">Enter details to update profile</p>
      </div>
      <div class="d-flex align-content-center flex-wrap gap-4">
        <a class="btn btn-label-secondary" href="{{ route('admin/dashboard') }}">Discard</a>
        <button type="submit" form="add-accessor-form" class="btn btn-primary">Save</button>
      </div>
    </div>

<div>
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif
</div>

    <div class="row">
     
      <!-- First column-->
      <div class="col-12 col-lg-8">
        <!-- Product Information -->
        <div class="card mb-6">
          <div class="card-header">
            <h5 class="card-title mb-0">Profile Details</h5>
          </div>
          <div class="card-body">

            <!-- resources/views/components/alerts.blade.php -->


        
              <!-- Name -->
              <div class="mb-6">
                <label class="form-label" for="name">Name</label>
                <input type="text" class="form-control" id="name" placeholder="Enter Name" name="name"  value="{{ $user->name }}"  disabled>
                @error('name')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>

              <!-- Email and Phone -->
              <div class="row mb-6">
                <div class="col">
                  <label class="form-label" for="email">Email</label>
                  <input type="email" class="form-control" id="email" placeholder="Enter Email" name="email"  value="{{ $user->email }}" disabled>
                  @error('email')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col">
                  <label class="form-label" for="phone">Mobile Number</label>
                  <input type="text" class="form-control" id="mobile_no" placeholder="Enter Phone" name="phone_no" value="{{ $user->mobile_number }}" disabled>
                  
                  @error('phone_no')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>
              </div>

            
          </div>
        </div>

        <div class="card mb-6">
          <div class="card-header">
            <h5 class="card-title mb-0">Change Password</h5>
          </div>
          <div class="card-body">
          
            

              <!-- Name -->
              <div class="mb-6">
                <label class="form-label" for="name">Current Password</label>
                <input type="password" class="form-control" id="old_password" placeholder="Enter Current Password" name="old_password"  value="" >
                @error('old_password')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-6">
                <label class="form-label" for="name">New Password</label>
                <input type="password" class="form-control" id="password" placeholder="Enter New Password" name="password"  value="" >
                @error('password')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-6">
                <label class="form-label" for="name">Confirm Password</label>
                <input type="text" class="form-control" id="password_confirmation" placeholder="Enter Confirm Password" name="password_confirmation"  value="" >
                @error('password_confirmation')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-6">
                  <button type="submit" form="add-accessor-form" class="btn btn-primary mr-2">Update</button>&nbsp;
                  <a class="btn btn-label-secondary" href="{{ route('admin/dashboard') }}">Discard</a>

              </div>     

            
          </div>
        </div>
      </div>

       <div class="col-12 col-lg-4">
          <!-- Profile Picture -->
              <div class="card mb-6">
                <div class="card-header">
                  <h5 class="card-title mb-0">Profile Picture</h5>
                </div>
                <div class="card-body">
                <div class="mb-6 text-center">
                     <img src="{{ $user->profile_picture ? asset($user->profile_picture) : asset('img/default.webp') }}" class="img-responsive img-fl" id="idImagePreview" style="height:100px" />
                </div>

                  <div class="mb-6">
                    <label class="form-label" for="profile_picture">Change Profile (PNG, JPG, WEBP, max 4MB)</label>
                    <input type="file" class="form-control" id="profile_picture" name="profile_picture" accept=".png,.jpg,.jpeg,.webp" >
                    @error('profile_picture')
                      <div class="text-danger">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>

       </div>
      <!-- /First column -->
    </div>

      
   </form>

  </div>
</div>

<script type="text/javascript">
    document.getElementById('profile_picture').addEventListener('change', function(event) {
      const [file] = event.target.files;
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('idImagePreview').src = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    });
</script>
@endsection
