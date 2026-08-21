<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Contact Us - One-Health Hospital</title>

  <link rel="stylesheet" href="../assets/css/maicons.css">
  <link rel="stylesheet" href="../assets/css/bootstrap.css">
  <link rel="stylesheet" href="../assets/vendor/owl-carousel/css/owl.carousel.css">
  <link rel="stylesheet" href="../assets/vendor/animate/animate.css">
  <link rel="stylesheet" href="../assets/css/theme.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

  <!-- Back to top button -->
  <div class="back-to-top"></div>

  <!-- Top Header -->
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

    <!-- Navigation -->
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
                <li class="nav-item ml-lg-2 {{ Request::is('myappointment') ? 'active' : '' }}">
                  <a class="nav-link font-weight-bold px-3 py-2" style="{{ Request::is('myappointment') ? 'background-color: #00D9A5; color: #ffffff !important;' : 'border: 1.5px solid #00D9A5; color: #00D9A5 !important; background: transparent;' }} border-radius: 20px; font-size: 0.88rem;" href="{{ url('myappointment') }}">My Appointment</a>
                </li>
                <li class="nav-item ml-lg-2 {{ Request::is('mypriscription') ? 'active' : '' }}">
                  <a class="nav-link font-weight-bold px-3 py-2" style="{{ Request::is('mypriscription') ? 'background-color: #00D9A5; color: #ffffff !important;' : 'border: 1.5px solid #00D9A5; color: #00D9A5 !important; background: transparent;' }} border-radius: 20px; font-size: 0.88rem;" href="{{ url('mypriscription') }}">My Prescription</a>
                </li>
                <li class="nav-item dropdown ml-lg-3">
                  <a class="nav-link dropdown-toggle font-weight-bold text-dark d-flex align-items-center" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="mai-person-circle mr-1 text-primary" style="font-size: 1.2rem;"></i>
                    {{ Auth::user()->name }}
                  </a>
                  <div class="dropdown-menu dropdown-menu-right shadow-sm border-0" aria-labelledby="userDropdown" style="border-radius: 10px;">
                    <a class="dropdown-item py-2" href="{{ route('profile.show') }}"><i class="mai-person text-muted mr-2"></i> Profile</a>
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
  <div class="page-banner overlay-dark bg-image" style="background-image: url(../assets/img/bg_image_1.jpg); padding: 70px 0;">
    <div class="banner-section">
      <div class="container text-center wow fadeInUp">
        <nav aria-label="Breadcrumb">
          <ol class="breadcrumb breadcrumb-dark bg-transparent justify-content-center py-0 mb-2">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Contact</li>
          </ol>
        </nav>
        <h1 class="font-weight-bold text-white mb-0">Contact One-Health Hospital</h1>
      </div>
    </div>
  </div>

  <!-- Contact Info Highlights Cards -->
  <div class="page-section pb-0" style="margin-top: -40px; position: relative; z-index: 10;">
    <div class="container">
      <div class="row">
        <!-- Emergency Hotline -->
        <div class="col-12 col-md-4 mb-4 wow fadeInUp">
          <div class="card border-0 shadow-sm h-100 p-4" style="border-radius: 16px; background: #ffffff; border-top: 4px solid #ef4444 !important;">
            <div class="d-flex align-items-center mb-3">
              <div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 50px; height: 50px; background: rgba(239, 68, 68, 0.1); color: #ef4444;">
                <i class="fa-solid fa-phone-volume" style="font-size: 1.3rem;"></i>
              </div>
              <div>
                <span class="badge badge-danger text-uppercase px-2 py-1" style="font-size: 0.7rem;">24/7 Emergency</span>
                <h5 class="mb-0 font-weight-bold text-dark mt-1">Emergency Hotline</h5>
              </div>
            </div>
            <p class="text-muted mb-2" style="font-size: 0.9rem;">Ambulance service & urgent medical care.</p>
            <a href="tel:1990" class="font-weight-bold text-danger text-decoration-none" style="font-size: 1.1rem;">Dial 1990 / +94 25 224 7302</a>
          </div>
        </div>

        <!-- Location -->
        <div class="col-12 col-md-4 mb-4 wow fadeInUp" data-wow-delay="100ms">
          <div class="card border-0 shadow-sm h-100 p-4" style="border-radius: 16px; background: #ffffff; border-top: 4px solid #00D9A5 !important;">
            <div class="d-flex align-items-center mb-3">
              <div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 50px; height: 50px; background: rgba(0, 217, 165, 0.1); color: #00D9A5;">
                <i class="fa-solid fa-location-dot" style="font-size: 1.3rem;"></i>
              </div>
              <div>
                <span class="badge badge-success text-uppercase px-2 py-1" style="font-size: 0.7rem;">Main Branch</span>
                <h5 class="mb-0 font-weight-bold text-dark mt-1">Hospital Location</h5>
              </div>
            </div>
            <p class="text-muted mb-2" style="font-size: 0.9rem;">Easy access with ample patient parking.</p>
            <span class="font-weight-bold text-dark" style="font-size: 1rem;">351 Colombo Road, Nittabuwa</span>
          </div>
        </div>

        <!-- Email Inquiries -->
        <div class="col-12 col-md-4 mb-4 wow fadeInUp" data-wow-delay="200ms">
          <div class="card border-0 shadow-sm h-100 p-4" style="border-radius: 16px; background: #ffffff; border-top: 4px solid #3b82f6 !important;">
            <div class="d-flex align-items-center mb-3">
              <div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 50px; height: 50px; background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                <i class="fa-solid fa-envelope-open-text" style="font-size: 1.3rem;"></i>
              </div>
              <div>
                <span class="badge badge-primary text-uppercase px-2 py-1" style="font-size: 0.7rem;">Direct Email</span>
                <h5 class="mb-0 font-weight-bold text-dark mt-1">Patient Support</h5>
              </div>
            </div>
            <p class="text-muted mb-2" style="font-size: 0.9rem;">Queries, reports & general feedback.</p>
            <a href="mailto:onehealth.hospital@gmail.com" class="font-weight-bold text-primary text-decoration-none" style="font-size: 0.98rem;">onehealth.hospital@gmail.com</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Contact Section -->
  <div class="page-section" style="padding: 60px 0;">
    <div class="container">
      
      <!-- Feedback Alerts -->
      @if(session()->has('message'))
        <div class="row justify-content-center">
          <div class="col-12">
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 d-flex align-items-center mb-4" role="alert" style="border-radius: 12px; background-color: #d1fae5; color: #065f46;">
              <i class="mai-checkmark-circle mr-2" style="font-size: 1.4rem;"></i>
              <div class="flex-grow-1">
                <strong>Message Sent!</strong> {{ session()->get('message') }}
              </div>
              <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="color: #065f46;">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          </div>
        </div>
      @endif

      @if (isset($errors) && $errors->any())
        <div class="row justify-content-center">
          <div class="col-12">
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert" style="border-radius: 12px;">
              <strong class="d-block mb-1"><i class="mai-warning mr-1"></i> Please check the form errors below:</strong>
              <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          </div>
        </div>
      @endif

      <div class="row">
        <!-- Contact Form Column -->
        <div class="col-12 col-lg-7 mb-4 mb-lg-0">
          <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius: 20px; background: #ffffff;">
            <span class="subhead font-weight-bold d-inline-block py-1 px-3 mb-2 rounded-pill" style="color: #00D9A5; background-color: rgba(0, 217, 165, 0.12); font-size: 0.85rem; width: fit-content;">
              FEEDBACK & INQUIRIES
            </span>
            <h2 class="font-weight-bold text-dark mb-1">Send Us a Message</h2>
            <p class="text-muted mb-4">Have questions about specialist channeling, hospital services, or medical tests? Fill out the form below.</p>

            <form class="contact-form" action="{{ url('contact') }}" method="POST">
              @csrf

              <!-- Name & Email Row -->
              <div class="row">
                <div class="col-md-6 form-group mb-3">
                  <label for="fullName" class="font-weight-600 text-dark mb-1" style="font-size: 0.9rem;">
                    Full Name <span class="text-danger">*</span>
                  </label>
                  <input type="text" name="name" id="fullName" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. John Silva" value="{{ old('name', Auth::check() ? Auth::user()->name : '') }}" required style="border-radius: 10px; height: 48px; border: 1.5px solid #e2e8f0;">
                  @error('name')
                    <div class="invalid-feedback font-weight-500">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-6 form-group mb-3">
                  <label for="emailAddress" class="font-weight-600 text-dark mb-1" style="font-size: 0.9rem;">
                    Email Address <span class="text-danger">*</span>
                  </label>
                  <input type="email" name="email" id="emailAddress" class="form-control @error('email') is-invalid @enderror" placeholder="name@example.com" value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}" required style="border-radius: 10px; height: 48px; border: 1.5px solid #e2e8f0;">
                  @error('email')
                    <div class="invalid-feedback font-weight-500">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <!-- Subject -->
              <div class="form-group mb-3">
                <label for="subject" class="font-weight-600 text-dark mb-1" style="font-size: 0.9rem;">
                  Inquiry Subject <span class="text-danger">*</span>
                </label>
                <input type="text" name="subject" id="subject" class="form-control @error('subject') is-invalid @enderror" placeholder="e.g. Inquiry regarding Cardiology consultation hours" value="{{ old('subject') }}" required style="border-radius: 10px; height: 48px; border: 1.5px solid #e2e8f0;">
                @error('subject')
                  <div class="invalid-feedback font-weight-500">{{ $message }}</div>
                @enderror
              </div>

              <!-- Message Textarea -->
              <div class="form-group mb-4">
                <label for="message" class="font-weight-600 text-dark mb-1" style="font-size: 0.9rem;">
                  Your Message <span class="text-danger">*</span>
                </label>
                <textarea id="message" name="message" class="form-control @error('message') is-invalid @enderror" rows="6" placeholder="Please write your detailed inquiry or feedback here..." required style="border-radius: 10px; border: 1.5px solid #e2e8f0;">{{ old('message') }}</textarea>
                @error('message')
                  <div class="invalid-feedback font-weight-500">{{ $message }}</div>
                @enderror
              </div>

              <!-- Submit Button -->
              <button type="submit" class="btn px-4 py-3 font-weight-bold text-white shadow-sm" style="background-color: #00D9A5; border: none; border-radius: 10px; font-size: 1rem; min-width: 200px; transition: all 0.3s ease;">
                <i class="mai-paper-plane mr-1"></i> Send Message
              </button>
            </form>
          </div>
        </div>

        <!-- Hospital Info & Hours Column -->
        <div class="col-12 col-lg-5">
          <!-- Hospital Working Schedule Card -->
          <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px; background: #ffffff;">
            <div class="d-flex align-items-center mb-3">
              <div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 44px; height: 44px; background: rgba(0, 217, 165, 0.1); color: #00D9A5;">
                <i class="fa-solid fa-clock" style="font-size: 1.2rem;"></i>
              </div>
              <h5 class="mb-0 font-weight-bold text-dark">Operating Hours</h5>
            </div>

            <ul class="list-unstyled mb-0" style="font-size: 0.95rem;">
              <li class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Emergency & Trauma Care:</span>
                <span class="font-weight-bold text-success">24 Hours / 7 Days</span>
              </li>
              <li class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Outpatient Dept (OPD):</span>
                <span class="font-weight-bold text-dark">24 Hours Open</span>
              </li>
              <li class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Specialist Consultations:</span>
                <span class="font-weight-bold text-dark">8:00 AM - 9:00 PM</span>
              </li>
              <li class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Laboratory & Diagnostics:</span>
                <span class="font-weight-bold text-dark">24 Hours Open</span>
              </li>
              <li class="d-flex justify-content-between py-2">
                <span class="text-muted">Pharmacy Services:</span>
                <span class="font-weight-bold text-success">24 Hours Open</span>
              </li>
            </ul>
          </div>

          <!-- Channeling Quick Links Card -->
          <div class="card border-0 shadow-sm p-4 text-white" style="border-radius: 20px; background: linear-gradient(135deg, #00D9A5 0%, #059669 100%);">
            <h5 class="font-weight-bold mb-2">Need Immediate Appointment?</h5>
            <p style="font-size: 0.92rem; opacity: 0.95;" class="mb-4">
              Book specialist doctor sessions directly through our online appointment system without waiting.
            </p>
            <a href="{{ url('/') }}#appointment-section" class="btn btn-light font-weight-bold text-dark py-2 px-4 shadow-sm" style="border-radius: 10px; width: fit-content;">
              <i class="mai-calendar mr-1"></i> Book Appointment Now
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Google Map Container -->
  <div class="container pb-5">
    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126694.34114704879!2d80.03844611417066!3d7.143714088921868!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae31c6a2e4b3b89%3A0x6b876aaae874c7e6!2sNittabuwa!5e0!3m2!1sen!2slk!4v1700000000000!5m2!1sen!2slk" 
        width="100%" 
        height="380" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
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

  <script src="../assets/js/jquery-3.5.1.min.js"></script>
  <script src="../assets/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/vendor/owl-carousel/js/owl.carousel.min.js"></script>
  <script src="../assets/vendor/wow/wow.min.js"></script>
  <script src="../assets/js/theme.js"></script>
</body>
</html>