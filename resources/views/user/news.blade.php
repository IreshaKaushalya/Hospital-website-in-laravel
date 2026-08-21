<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Hospital News & Health Articles - One-Health</title>

  <link rel="stylesheet" href="../assets/css/maicons.css">
  <link rel="stylesheet" href="../assets/css/bootstrap.css">
  <link rel="stylesheet" href="../assets/vendor/owl-carousel/css/owl.carousel.css">
  <link rel="stylesheet" href="../assets/vendor/animate/animate.css">
  <link rel="stylesheet" href="../assets/css/theme.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    .card-blog-creative {
      background: #ffffff;
      border-radius: 18px;
      border: 1px solid #f1f5f9;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
      overflow: hidden;
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
      height: 100%;
    }
    .card-blog-creative:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 36px rgba(0, 217, 165, 0.12);
      border-color: rgba(0, 217, 165, 0.3);
    }
    .blog-thumb-wrapper {
      position: relative;
      height: 220px;
      overflow: hidden;
      background-color: #f1f5f9;
    }
    .blog-thumb-wrapper img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
    }
    .card-blog-creative:hover .blog-thumb-wrapper img {
      transform: scale(1.06);
    }
    .category-badge-floating {
      position: absolute;
      top: 14px;
      left: 14px;
      background: rgba(255, 255, 255, 0.95);
      color: #00D9A5;
      font-weight: 700;
      font-size: 0.78rem;
      padding: 5px 14px;
      border-radius: 20px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      backdrop-filter: blur(4px);
    }
    .sidebar-block-card {
      background: #ffffff;
      border-radius: 18px;
      padding: 24px;
      border: 1px solid #f1f5f9;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
      margin-bottom: 24px;
    }
    .sidebar-title-creative {
      font-size: 1.15rem;
      font-weight: 700;
      color: #1e293b;
      position: relative;
      padding-bottom: 12px;
      margin-bottom: 18px;
      border-bottom: 2px solid #f1f5f9;
    }
    .sidebar-title-creative::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      width: 40px;
      height: 2px;
      background: #00D9A5;
    }
    .category-link-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 12px;
      border-radius: 10px;
      color: #475569;
      font-weight: 500;
      text-decoration: none !important;
      transition: all 0.2s ease;
      margin-bottom: 4px;
    }
    .category-link-item:hover {
      background-color: rgba(0, 217, 165, 0.08);
      color: #00D9A5;
      transform: translateX(4px);
    }
    .topic-pill-badge {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 7px 15px;
      background: #ffffff;
      color: #334155;
      font-size: 0.84rem;
      font-weight: 600;
      border: 1.5px solid #e2e8f0;
      border-radius: 30px;
      text-decoration: none !important;
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
    }
    .topic-pill-badge:hover {
      background: #ffffff;
      color: #00D9A5 !important;
      border-color: #00D9A5;
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0, 217, 165, 0.2);
    }
    .topic-pill-badge i {
      font-size: 0.9rem;
      transition: transform 0.25s ease;
    }
    .topic-pill-badge:hover i {
      transform: scale(1.2);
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

    <!-- Navigation Bar -->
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
              <a class="nav-link font-weight-bold text-primary" href="{{ url('news') }}">News</a>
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
            <li class="breadcrumb-item active" aria-current="page">Health News</li>
          </ol>
        </nav>
        <h1 class="font-weight-bold text-white mb-0">Hospital News & Health Articles</h1>
      </div>
    </div>
  </div>

  <!-- Main News Content Section -->
  <div class="page-section" style="padding: 60px 0;">
    <div class="container">
      <div class="row">

        <!-- News Articles Left Column -->
        <div class="col-lg-8">
          <div class="row">
            @if(isset($news) && count($news) > 0)
              @foreach($news as $item)
                <div class="col-md-6 mb-4 wow fadeInUp">
                  <div class="card-blog-creative">
                    <div class="blog-thumb-wrapper">
                      <span class="category-badge-floating">
                        <i class="fa-solid fa-notes-medical mr-1"></i> {{ $item->category }}
                      </span>
                      <a href="{{ url('news_details') }}">
                        @if($item->Himage)
                          <img src="newsimage/{{ $item->Himage }}" alt="{{ $item->title }}">
                        @else
                          <img src="../assets/img/blog/blog_1.jpg" alt="{{ $item->title }}">
                        @endif
                      </a>
                    </div>

                    <div class="p-4 d-flex flex-column flex-grow-1">
                      <div class="d-flex align-items-center text-muted mb-2" style="font-size: 0.84rem;">
                        <span class="mr-3"><i class="fa-regular fa-calendar text-primary mr-1"></i> {{ $item->date }}</span>
                        <span><i class="fa-regular fa-user text-primary mr-1"></i> {{ $item->adder ?? 'Medical Staff' }}</span>
                      </div>

                      <h5 class="font-weight-bold text-dark mb-3" style="font-size: 1.1rem; line-height: 1.4;">
                        <a href="{{ url('news_details') }}" class="text-dark text-decoration-none" style="transition: color 0.2s;">
                          {{ $item->title }}
                        </a>
                      </h5>

                      <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                          @if($item->Aimage)
                            <img src="Anewsimage/{{ $item->Aimage }}" alt="{{ $item->adder }}" class="rounded-circle mr-2" style="width: 32px; height: 32px; object-fit: cover;">
                          @else
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mr-2 text-primary" style="width: 32px; height: 32px; font-size: 0.85rem;">
                              <i class="fa-solid fa-user-doctor"></i>
                            </div>
                          @endif
                          <span class="font-weight-bold text-dark" style="font-size: 0.85rem;">{{ $item->adder ?? 'Editorial Team' }}</span>
                        </div>

                        <a href="{{ url('news_details') }}" class="font-weight-bold text-primary text-decoration-none" style="font-size: 0.88rem;">
                          Read More <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            @else
              <div class="col-12 text-center py-5">
                <div class="card-blog-creative p-5 text-center">
                  <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background-color: rgba(0, 217, 165, 0.1); color: #00D9A5;">
                    <i class="fa-solid fa-newspaper" style="font-size: 2rem;"></i>
                  </div>
                  <h4 class="font-weight-bold text-dark">No News Articles Available</h4>
                  <p class="text-muted">Stay tuned for new medical updates, hospital breakthroughs, and health tips.</p>
                </div>
              </div>
            @endif
          </div>
        </div>

        <!-- Sidebar Right Column -->
        <div class="col-lg-4">
          <div class="sidebar-wrapper">

            <!-- Search Widget Card -->
            <div class="sidebar-block-card">
              <h3 class="sidebar-title-creative">Search Articles</h3>
              <form action="#" class="search-form">
                <div class="input-group">
                  <input type="text" class="form-control" placeholder="Keywords (e.g. Heart, Diet)..." style="border-radius: 10px 0 0 10px; height: 46px; border-color: #e2e8f0;">
                  <div class="input-group-append">
                    <button class="btn btn-primary px-3" type="button" style="border-radius: 0 10px 10px 0; background-color: #00D9A5; border: none;">
                      <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                  </div>
                </div>
              </form>
            </div>

            <!-- Medical Categories Card -->
            <div class="sidebar-block-card">
              <h3 class="sidebar-title-creative">Medical Categories</h3>
              <div class="categories-list">
                <a href="#" class="category-link-item">
                  <span><i class="fa-solid fa-heart-pulse text-danger mr-2"></i> Cardiology & Heart Care</span>
                  <span class="badge badge-light px-2 py-1 font-weight-bold">14</span>
                </a>
                <a href="#" class="category-link-item">
                  <span><i class="fa-solid fa-brain text-primary mr-2"></i> Neurology & Brain Care</span>
                  <span class="badge badge-light px-2 py-1 font-weight-bold">8</span>
                </a>
                <a href="#" class="category-link-item">
                  <span><i class="fa-solid fa-child text-warning mr-2"></i> Pediatrics & Child Wellness</span>
                  <span class="badge badge-light px-2 py-1 font-weight-bold">19</span>
                </a>
                <a href="#" class="category-link-item">
                  <span><i class="fa-solid fa-bone text-info mr-2"></i> Orthopedics & Joint Care</span>
                  <span class="badge badge-light px-2 py-1 font-weight-bold">12</span>
                </a>
                <a href="#" class="category-link-item">
                  <span><i class="fa-solid fa-stethoscope text-success mr-2"></i> General Medicine & Prevention</span>
                  <span class="badge badge-light px-2 py-1 font-weight-bold">25</span>
                </a>
                <a href="#" class="category-link-item">
                  <span><i class="fa-solid fa-pills mr-2" style="color: #8b5cf6;"></i> Pharmacy & Medication</span>
                  <span class="badge badge-light px-2 py-1 font-weight-bold">18</span>
                </a>
                <a href="#" class="category-link-item">
                  <span><i class="fa-solid fa-truck-medical text-danger mr-2"></i> Emergency & Critical Care</span>
                  <span class="badge badge-light px-2 py-1 font-weight-bold">6</span>
                </a>
              </div>
            </div>

            <!-- Recent Health Articles Card -->
            <div class="sidebar-block-card">
              <h3 class="sidebar-title-creative">Featured Health Insights</h3>
              
              <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                <img src="../assets/img/blog/blog_1.jpg" alt="Heart Care" class="rounded mr-3" style="width: 65px; height: 65px; object-fit: cover;">
                <div>
                  <h6 class="mb-1 font-weight-bold" style="font-size: 0.92rem;">
                    <a href="{{ url('news_details') }}" class="text-dark text-decoration-none">
                      Preventing Cardiovascular Risks: Key Recommendations
                    </a>
                  </h6>
                  <small class="text-muted"><i class="fa-regular fa-calendar mr-1"></i> May 15, 2024</small>
                </div>
              </div>

              <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                <img src="../assets/img/blog/blog_2.jpg" alt="Child Health" class="rounded mr-3" style="width: 65px; height: 65px; object-fit: cover;">
                <div>
                  <h6 class="mb-1 font-weight-bold" style="font-size: 0.92rem;">
                    <a href="{{ url('news_details') }}" class="text-dark text-decoration-none">
                      Child Wellness & Essential Immunization Schedules
                    </a>
                  </h6>
                  <small class="text-muted"><i class="fa-regular fa-calendar mr-1"></i> Apr 28, 2024</small>
                </div>
              </div>

              <div class="d-flex align-items-center">
                <img src="../assets/img/blog/blog_3.jpg" alt="Immunity" class="rounded mr-3" style="width: 65px; height: 65px; object-fit: cover;">
                <div>
                  <h6 class="mb-1 font-weight-bold" style="font-size: 0.92rem;">
                    <a href="{{ url('news_details') }}" class="text-dark text-decoration-none">
                      Nutrition & Exercise: Building Lifelong Immunity
                    </a>
                  </h6>
                  <small class="text-muted"><i class="fa-regular fa-calendar mr-1"></i> Mar 10, 2024</small>
                </div>
              </div>
            </div>

            <!-- Health Topics / Tag Cloud -->
            <div class="sidebar-block-card">
              <h3 class="sidebar-title-creative">
                <i class="fa-solid fa-tags text-primary mr-1"></i> Healthcare Topics
              </h3>
              <div class="d-flex flex-wrap" style="gap: 8px;">
                <a href="#" class="topic-pill-badge">
                  <i class="fa-solid fa-heart-pulse text-danger"></i> Cardiology
                </a>
                <a href="#" class="topic-pill-badge">
                  <i class="fa-solid fa-brain text-primary"></i> Neurology
                </a>
                <a href="#" class="topic-pill-badge">
                  <i class="fa-solid fa-child text-warning"></i> Pediatrics
                </a>
                <a href="#" class="topic-pill-badge">
                  <i class="fa-solid fa-bone text-info"></i> Orthopedics
                </a>
                <a href="#" class="topic-pill-badge">
                  <i class="fa-solid fa-pills" style="color: #8b5cf6;"></i> Pharmacy
                </a>
                <a href="#" class="topic-pill-badge">
                  <i class="fa-solid fa-syringe text-success"></i> Vaccination
                </a>
                <a href="#" class="topic-pill-badge">
                  <i class="fa-solid fa-microscope text-primary"></i> Diagnostics
                </a>
                <a href="#" class="topic-pill-badge">
                  <i class="fa-solid fa-kit-medical text-danger"></i> First Aid
                </a>
                <a href="#" class="topic-pill-badge">
                  <i class="fa-solid fa-apple-whole text-success"></i> Nutrition
                </a>
                <a href="#" class="topic-pill-badge">
                  <i class="fa-solid fa-spa" style="color: #06b6d4;"></i> Mental Health
                </a>
                <a href="#" class="topic-pill-badge">
                  <i class="fa-solid fa-tooth text-info"></i> Dental Care
                </a>
                <a href="#" class="topic-pill-badge">
                  <i class="fa-solid fa-eye text-primary"></i> Ophthalmology
                </a>
              </div>
            </div>

            <!-- 24/7 Medical Advisory Callout Card -->
            <div class="sidebar-block-card text-white p-4" style="background: linear-gradient(135deg, #00D9A5 0%, #059669 100%); border: none;">
              <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center mr-3 bg-white text-success" style="width: 44px; height: 44px; font-size: 1.2rem;">
                  <i class="fa-solid fa-headset"></i>
                </div>
                <h5 class="mb-0 font-weight-bold">24/7 Medical Support</h5>
              </div>
              <p style="font-size: 0.9rem; opacity: 0.95;" class="mb-3">
                Need immediate medical guidance or emergency ambulance assistance? Our hospital hotline is active 24 hours a day.
              </p>
              <a href="tel:1990" class="btn btn-light font-weight-bold text-dark px-3 py-2" style="border-radius: 10px; font-size: 0.9rem;">
                <i class="fa-solid fa-phone text-danger mr-1"></i> Dial Emergency: 1990
              </a>
            </div>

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