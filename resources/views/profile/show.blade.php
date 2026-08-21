<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>User Profile - One-Health Hospital</title>

  <link rel="stylesheet" href="{{ asset('assets/css/maicons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/owl-carousel/css/owl.carousel.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/animate/animate.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Livewire Styles & Tailwind Support for Livewire components -->
  @livewireStyles
  <style>
    .profile-card {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
      border: 1px solid #f1f5f9;
      overflow: hidden;
    }
    .profile-avatar-circle {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      background: linear-gradient(135deg, #00D9A5 0%, #059669 100%);
      color: #ffffff;
      font-size: 2.2rem;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 4px solid #ffffff;
      box-shadow: 0 8px 20px rgba(0, 217, 165, 0.25);
    }
    .nav-pills .nav-link {
      color: #4b5563;
      font-weight: 600;
      border-radius: 12px;
      padding: 12px 20px;
      transition: all 0.2s ease;
      margin-bottom: 8px;
      border: 1px solid transparent;
    }
    .nav-pills .nav-link:hover {
      background-color: #f1f5f9;
      color: #111827;
    }
    .nav-pills .nav-link.active {
      background-color: #00D9A5 !important;
      color: #ffffff !important;
      box-shadow: 0 4px 12px rgba(0, 217, 165, 0.3);
    }
    /* Style Livewire nested inputs seamlessly */
    .form-section-wrapper {
      background: #ffffff;
      border-radius: 16px;
      padding: 28px;
      border: 1px solid #e2e8f0;
      margin-bottom: 24px;
    }
  </style>
</head>
<body style="background-color: #f8fbfb;">

  <!-- Back to top button -->
  <div class="back-to-top"></div>

  <!-- Header Topbar -->
  <header>
    <div class="topbar">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-sm-8 text-sm">
            <div class="site-info">
              <a href="tel:+94252247302"><span class="mai-call text-primary"></span> +94 25 224 7302</a>
              <span class="divider">|</span>
              <a href="mailto:onehealth.hospital@gmail.com"><span class="mai-mail text-primary"></span> onehealth.hospital@gmail.com</a>
            </div>
          </div>
          <div class="col-sm-4 text-right text-sm">
            <div class="social-mini-button">
              <a href="#"><span class="mai-logo-facebook-f"></span></a>
              <a href="#"><span class="mai-logo-twitter"></span></a>
              <a href="#"><span class="mai-logo-instagram"></span></a>
              <a href="#"><span class="mai-logo-linkedin"></span></a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light shadow-sm bg-white">
      <div class="container">
        <a class="navbar-brand font-weight-bold" href="{{ url('/') }}"><span class="text-primary">One</span>-Health</a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupport" aria-controls="navbarSupport" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupport">
          <ul class="navbar-nav ml-auto align-items-center">
            <li class="nav-item {{ (Request::is('/') || Request::is('home')) ? 'active' : '' }}">
              <a class="nav-link" href="{{ url('/') }}">Home</a>
            </li>
            <li class="nav-item {{ Request::is('about') ? 'active' : '' }}">
              <a class="nav-link" href="{{ url('about') }}">About Us</a>
            </li>
            <li class="nav-item {{ (Request::is('doctor_details') || Request::is('doctor')) ? 'active' : '' }}">
              <a class="nav-link" href="{{ url('doctor_details') }}">Doctors</a>
            </li>
            <li class="nav-item {{ (Request::is('news') || Request::is('news_details')) ? 'active' : '' }}">
              <a class="nav-link" href="{{ url('news') }}">News</a>
            </li>
            <li class="nav-item {{ Request::is('contact') ? 'active' : '' }}">
              <a class="nav-link" href="{{ url('contact') }}">Contact</a>
            </li>

            @if(Route::has('login'))
              @auth
                @if(Auth::user()->usertype == '0')
                  <li class="nav-item ml-lg-2 {{ Request::is('myappointment') ? 'active' : '' }}">
                    <a class="nav-link font-weight-bold px-3 py-2" style="{{ Request::is('myappointment') ? 'background-color: #00D9A5; color: #ffffff !important;' : 'border: 1.5px solid #00D9A5; color: #00D9A5 !important; background: transparent;' }} border-radius: 20px; font-size: 0.88rem;" href="{{ url('myappointment') }}">My Appointment</a>
                  </li>
                  <li class="nav-item ml-lg-2 {{ Request::is('mypriscription') ? 'active' : '' }}">
                    <a class="nav-link font-weight-bold px-3 py-2" style="{{ Request::is('mypriscription') ? 'background-color: #00D9A5; color: #ffffff !important;' : 'border: 1.5px solid #00D9A5; color: #00D9A5 !important; background: transparent;' }} border-radius: 20px; font-size: 0.88rem;" href="{{ url('mypriscription') }}">My Prescription</a>
                  </li>
                @else
                  <li class="nav-item ml-lg-2">
                    <a class="nav-link text-white font-weight-bold px-3 py-2" style="background-color: #3b82f6; border-radius: 20px; font-size: 0.88rem;" href="{{ url('home') }}">
                      <i class="fa-solid fa-gauge mr-1"></i> Admin Dashboard
                    </a>
                  </li>
                @endif

                <li class="nav-item dropdown ml-lg-3">
                  <a class="nav-link dropdown-toggle font-weight-bold text-dark d-flex align-items-center" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="mai-person-circle mr-1 text-primary" style="font-size: 1.2rem;"></i>
                    {{ Auth::user()->name }}
                  </a>
                  <div class="dropdown-menu dropdown-menu-right shadow-sm border-0" aria-labelledby="userDropdown" style="border-radius: 10px;">
                    <a class="dropdown-item py-2 active" href="{{ route('profile.show') }}"><i class="mai-person text-primary mr-2"></i> Profile</a>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                      @csrf
                      <button type="submit" class="dropdown-item text-danger py-2" style="cursor: pointer; background: none; border: none; width: 100%; text-align: left;">
                        <i class="mai-log-out text-danger mr-2"></i> Logout
                      </button>
                    </form>
                  </div>
                </li>
              @else
                <li class="nav-item">
                  <a class="btn btn-primary ml-lg-3" href="{{route('login')}}">Login</a>
                </li>

                <li class="nav-item">
                  <a class="btn btn-primary ml-lg-3" href="{{route('register')}}">Register</a>
                </li>
              @endauth
            @endif
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <!-- Page Banner -->
  <div class="page-banner overlay-dark bg-image" style="background-image: url({{ asset('assets/img/bg_image_1.jpg') }}); padding: 60px 0;">
    <div class="banner-section">
      <div class="container text-center wow fadeInUp">
        <nav aria-label="Breadcrumb">
          <ol class="breadcrumb breadcrumb-dark bg-transparent justify-content-center py-0 mb-2">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">User Profile</li>
          </ol>
        </nav>
        <h1 class="font-weight-bold text-white mb-0">Account & Profile Settings</h1>
      </div>
    </div>
  </div>

  <!-- Profile Content Section -->
  <div class="page-section py-5">
    <div class="container">

      <!-- User Info Overview Card -->
      <div class="profile-card p-4 p-md-5 mb-4 position-relative" style="background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);">
        <div class="row align-items-center">
          <div class="col-12 col-md-auto text-center mb-3 mb-md-0">
            @if(Auth::user()->profile_photo_url && !str_contains(Auth::user()->profile_photo_url, 'ui-avatars'))
              <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" class="profile-avatar-circle mx-auto object-cover">
            @else
              <div class="profile-avatar-circle mx-auto">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
              </div>
            @endif
          </div>
          <div class="col-12 col-md text-center text-md-left">
            <div class="d-flex flex-column flex-md-row align-items-center mb-1">
              <h3 class="font-weight-bold text-dark mb-1 mb-md-0 mr-md-3">{{ Auth::user()->name }}</h3>
              @if(Auth::user()->usertype == '1')
                <span class="badge badge-primary px-3 py-1 font-weight-bold" style="border-radius: 20px; font-size: 0.8rem;">
                  <i class="fa-solid fa-shield-halved mr-1"></i> Hospital Administrator
                </span>
              @else
                <span class="badge badge-success px-3 py-1 font-weight-bold" style="background-color: #d1fae5; color: #065f46; border-radius: 20px; font-size: 0.8rem;">
                  <i class="fa-solid fa-user-check mr-1"></i> Registered Patient
                </span>
              @endif
            </div>

            <div class="d-flex flex-wrap justify-content-center justify-content-md-start text-muted mt-2" style="font-size: 0.9rem; gap: 18px;">
              <span><i class="fa-solid fa-envelope text-primary mr-1"></i> {{ Auth::user()->email }}</span>
              @if(Auth::user()->phone)
                <span><i class="fa-solid fa-phone text-primary mr-1"></i> {{ Auth::user()->phone }}</span>
              @endif
              @if(Auth::user()->nic)
                <span><i class="fa-solid fa-id-card text-primary mr-1"></i> NIC: {{ Auth::user()->nic }}</span>
              @endif
              <span><i class="fa-solid fa-calendar-days text-primary mr-1"></i> Member Since {{ Auth::user()->created_at ? Auth::user()->created_at->format('M Y') : '2024' }}</span>
            </div>
          </div>
          <div class="col-12 col-md-auto text-center text-md-right mt-3 mt-md-0">
            @if(Auth::user()->usertype == '0')
              <a href="{{ url('myappointment') }}" class="btn btn-outline-primary font-weight-bold px-3 py-2 mr-2" style="border-radius: 10px; font-size: 0.88rem;">
                <i class="fa-solid fa-calendar-check mr-1"></i> My Appointments
              </a>
              <a href="{{ url('mypriscription') }}" class="btn btn-primary font-weight-bold px-3 py-2 text-white" style="background-color: #00D9A5; border: none; border-radius: 10px; font-size: 0.88rem;">
                <i class="fa-solid fa-prescription mr-1"></i> Prescriptions
              </a>
            @else
              <a href="{{ url('home') }}" class="btn btn-primary font-weight-bold px-3 py-2" style="border-radius: 10px; font-size: 0.88rem;">
                <i class="fa-solid fa-hospital mr-1"></i> Admin Panel
              </a>
            @endif
          </div>
        </div>
      </div>

      <!-- Settings Layout (Left Nav Tabs & Right Content Forms) -->
      <div class="row">
        <!-- Left Tab Navigation -->
        <div class="col-12 col-lg-3 mb-4">
          <div class="profile-card p-3">
            <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
              <a class="nav-link active d-flex align-items-center" id="v-pills-profile-tab" data-toggle="pill" href="#v-pills-profile" role="tab" aria-controls="v-pills-profile" aria-selected="true">
                <i class="fa-solid fa-user-pen mr-3" style="width: 20px;"></i> Personal Details
              </a>
              <a class="nav-link d-flex align-items-center" id="v-pills-password-tab" data-toggle="pill" href="#v-pills-password" role="tab" aria-controls="v-pills-password" aria-selected="false">
                <i class="fa-solid fa-lock mr-3" style="width: 20px;"></i> Change Password
              </a>
              @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                <a class="nav-link d-flex align-items-center" id="v-pills-twofactor-tab" data-toggle="pill" href="#v-pills-twofactor" role="tab" aria-controls="v-pills-twofactor" aria-selected="false">
                  <i class="fa-solid fa-shield-halved mr-3" style="width: 20px;"></i> Two-Factor Auth
                </a>
              @endif
              @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                <a class="nav-link d-flex align-items-center text-danger" id="v-pills-delete-tab" data-toggle="pill" href="#v-pills-delete" role="tab" aria-controls="v-pills-delete" aria-selected="false">
                  <i class="fa-solid fa-trash-can mr-3" style="width: 20px;"></i> Delete Account
                </a>
              @endif
            </div>
          </div>
        </div>

        <!-- Right Content Forms Container -->
        <div class="col-12 col-lg-9">
          <div class="tab-content" id="v-pills-tabContent">

            <!-- 1. Profile Information Tab -->
            <div class="tab-pane fade show active" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
              <div class="profile-card p-4 p-md-5">
                <div class="border-bottom pb-3 mb-4">
                  <h4 class="font-weight-bold text-dark mb-1">
                    <i class="fa-solid fa-id-badge text-primary mr-2"></i> Profile Information
                  </h4>
                  <p class="text-muted mb-0" style="font-size: 0.92rem;">
                    Update your account identification, contact phone, residential address, and email credentials.
                  </p>
                </div>
                @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                  @livewire('profile.update-profile-information-form')
                @endif
              </div>
            </div>

            <!-- 2. Update Password Tab -->
            <div class="tab-pane fade" id="v-pills-password" role="tabpanel" aria-labelledby="v-pills-password-tab">
              <div class="profile-card p-4 p-md-5">
                <div class="border-bottom pb-3 mb-4">
                  <h4 class="font-weight-bold text-dark mb-1">
                    <i class="fa-solid fa-key text-primary mr-2"></i> Update Account Password
                  </h4>
                  <p class="text-muted mb-0" style="font-size: 0.92rem;">
                    Ensure your account is using a strong, unique password to stay secure.
                  </p>
                </div>
                @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                  @livewire('profile.update-password-form')
                @endif
              </div>
            </div>

            <!-- 3. Two-Factor Authentication Tab -->
            @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
              <div class="tab-pane fade" id="v-pills-twofactor" role="tabpanel" aria-labelledby="v-pills-twofactor-tab">
                <div class="profile-card p-4 p-md-5">
                  <div class="border-bottom pb-3 mb-4">
                    <h4 class="font-weight-bold text-dark mb-1">
                      <i class="fa-solid fa-shield-halved text-primary mr-2"></i> Two-Factor Authentication
                    </h4>
                    <p class="text-muted mb-0" style="font-size: 0.92rem;">
                      Add additional security to your account using two factor authentication.
                    </p>
                  </div>
                  @livewire('profile.two-factor-authentication-form')
                </div>
              </div>
            @endif

            <!-- 4. Delete Account Tab -->
            @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
              <div class="tab-pane fade" id="v-pills-delete" role="tabpanel" aria-labelledby="v-pills-delete-tab">
                <div class="profile-card p-4 p-md-5" style="border-left: 4px solid #ef4444;">
                  <div class="border-bottom pb-3 mb-4">
                    <h4 class="font-weight-bold text-danger mb-1">
                      <i class="fa-solid fa-triangle-exclamation mr-2"></i> Delete Account
                    </h4>
                    <p class="text-muted mb-0" style="font-size: 0.92rem;">
                      Permanently remove your account and all associated hospital appointment records.
                    </p>
                  </div>
                  @livewire('profile.delete-user-form')
                </div>
              </div>
            @endif

          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Footer -->
  <footer class="page-footer">
    <div class="container">
      <div class="row px-md-3">
        <div class="col-sm-6 col-lg-3 py-3">
          <h5>About One-Health</h5>
          <ul class="footer-menu">
            <li><a href="{{ url('about') }}">About Us</a></li>
            <li><a href="{{ url('doctor_details') }}">Specialist Doctors</a></li>
            <li><a href="{{ url('news') }}">Health News</a></li>
            <li><a href="{{ url('contact') }}">Contact Us</a></li>
          </ul>
        </div>
        <div class="col-sm-6 col-lg-3 py-3">
          <h5>Patient Care</h5>
          <ul class="footer-menu">
            <li><a href="{{ url('/') }}#appointment-section">Book Appointment</a></li>
            <li><a href="{{ url('myappointment') }}">My Appointments</a></li>
            <li><a href="{{ url('mypriscription') }}">My Prescriptions</a></li>
            <li><a href="{{ url('contact') }}">Emergency Support</a></li>
          </ul>
        </div>
        <div class="col-sm-6 col-lg-3 py-3">
          <h5>Contact Information</h5>
          <p class="footer-link mt-2 mb-1">351 Colombo Road, Nittabuwa, Sri Lanka</p>
          <a href="tel:+94252247302" class="footer-link d-block mb-1">+94 25 224 7302</a>
          <a href="mailto:onehealth.hospital@gmail.com" class="footer-link d-block">onehealth.hospital@gmail.com</a>
        </div>
        <div class="col-sm-6 col-lg-3 py-3">
          <h5>Emergency Hotline</h5>
          <h4 class="text-primary font-weight-bold mb-3">1990 / +94 25 224 7302</h4>
          <h5>Connect With Us</h5>
          <div class="footer-sosmed mt-2">
            <a href="#" target="_blank"><span class="mai-logo-facebook-f"></span></a>
            <a href="#" target="_blank"><span class="mai-logo-twitter"></span></a>
            <a href="#" target="_blank"><span class="mai-logo-instagram"></span></a>
            <a href="#" target="_blank"><span class="mai-logo-linkedin"></span></a>
          </div>
        </div>
      </div>

      <hr>

      <p id="copyright" class="text-center mb-0">Copyright &copy; {{ date('Y') }} One-Health Hospital. All rights reserved.</p>
    </div>
  </footer>

  <script src="{{ asset('assets/js/jquery-3.5.1.min.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/owl-carousel/js/owl.carousel.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/wow/wow.min.js') }}"></script>
  <script src="{{ asset('assets/js/theme.js') }}"></script>

  @stack('modals')
  @livewireScripts
</body>
</html>
