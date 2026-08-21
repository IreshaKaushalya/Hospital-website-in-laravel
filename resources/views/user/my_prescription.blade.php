<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>My Prescriptions - One-Health Hospital</title>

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

  <!-- Header -->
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
            <li class="breadcrumb-item active" aria-current="page">My Prescriptions</li>
          </ol>
        </nav>
        <h1 class="font-weight-bold text-white mb-0">My Prescriptions & Medications</h1>
      </div>
    </div>
  </div>

  <!-- Prescriptions Content Section -->
  <div class="page-section" style="background-color: #f8fbfb; min-height: 550px; padding: 60px 0;">
    <div class="container">

      <!-- Top Summary Header Card -->
      <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; background: #ffffff;">
        <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between">
          <div class="mb-3 mb-md-0">
            <h4 class="font-weight-bold text-dark mb-1">
              <i class="fa-solid fa-file-prescription text-primary mr-2"></i> Patient Prescription History
            </h4>
            <p class="text-muted mb-0 font-size-sm">
              Medical records associated with NIC: <strong class="text-dark">{{ Auth::user()->nic ?? 'N/A' }}</strong>
            </p>
          </div>
          <div>
            <a href="{{ url('/') }}#appointment-section" class="btn btn-outline-primary px-4 py-2 font-weight-bold" style="border-radius: 10px;">
              <i class="mai-calendar mr-1"></i> Book New Doctor Visit
            </a>
          </div>
        </div>
      </div>

      <!-- Main Prescriptions Table Card -->
      <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden; background: #ffffff; box-shadow: 0 10px 30px rgba(0,0,0,0.04) !important;">
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
              <thead style="background-color: #f1f5f9; border-bottom: 2px solid #e2e8f0;">
                <tr class="text-secondary" style="font-size: 0.88rem; letter-spacing: 0.5px; text-transform: uppercase;">
                  <th class="py-3 px-4">#</th>
                  <th class="py-3 px-4">Prescription Date</th>
                  <th class="py-3 px-4">Patient Name</th>
                  <th class="py-3 px-4">Age</th>
                  <th class="py-3 px-4">Diagnosed Illness</th>
                  <th class="py-3 px-4">Prescribed Medicines & Dosage</th>
                </tr>
              </thead>
              <tbody style="font-size: 0.95rem;">
                @if(isset($prescription) && count($prescription) > 0)
                  @foreach($prescription as $index => $item)
                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s ease;">
                      <!-- Number -->
                      <td class="py-3 px-4 text-muted font-weight-600">{{ $index + 1 }}</td>

                      <!-- Date -->
                      <td class="py-3 px-4">
                        <span class="badge badge-light px-3 py-2 font-weight-bold" style="font-size: 0.9rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                          <i class="fa-regular fa-calendar mr-1 text-primary"></i> {{ $item->date }}
                        </span>
                      </td>

                      <!-- Patient Name -->
                      <td class="py-3 px-4 font-weight-bold text-dark">{{ $item->name }}</td>

                      <!-- Age -->
                      <td class="py-3 px-4 text-muted">{{ $item->Age }} yrs</td>

                      <!-- Disease -->
                      <td class="py-3 px-4">
                        <span class="badge px-3 py-2 font-weight-bold" style="background-color: #e0f2fe; color: #0369a1; border-radius: 20px; font-size: 0.85rem;">
                          <i class="fa-solid fa-notes-medical mr-1"></i> {{ $item->disease }}
                        </span>
                      </td>

                      <!-- Medicines & Dosage -->
                      <td class="py-3 px-4" style="max-width: 320px; white-space: pre-line;">
                        <div class="p-2 rounded" style="background-color: #f8fafc; border-left: 3px solid #00D9A5; font-size: 0.9rem;">
                          {{ $item->medicine }}
                        </div>
                      </td>
                    </tr>
                  @endforeach
                @else
                  <tr>
                    <td colspan="6" class="text-center py-5">
                      <div class="py-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background-color: rgba(0, 217, 165, 0.1); color: #00D9A5;">
                          <i class="fa-solid fa-file-circle-xmark" style="font-size: 2rem;"></i>
                        </div>
                        <h5 class="font-weight-bold text-dark mb-1">No Prescriptions Found</h5>
                        <p class="text-muted mb-4 mx-auto" style="max-width: 450px;">
                          You do not have any issued medical prescriptions on record under your NIC yet.
                        </p>
                        <a href="{{ url('/') }}#appointment-section" class="btn btn-primary px-4 py-2 font-weight-bold" style="background-color: #00D9A5; border: none; border-radius: 10px;">
                          <i class="mai-calendar mr-1"></i> Book a Consultation
                        </a>
                      </div>
                    </td>
                  </tr>
                @endif
              </tbody>
            </table>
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

  <script src="../assets/js/jquery-3.5.1.min.js"></script>
  <script src="../assets/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/vendor/owl-carousel/js/owl.carousel.min.js"></script>
  <script src="../assets/vendor/wow/wow.min.js"></script>
  <script src="../assets/js/theme.js"></script>
</body>
</html>