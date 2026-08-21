<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
    <a class="sidebar-brand brand-logo text-white font-weight-bold text-decoration-none" href="{{ url('home') }}">
      <span class="text-primary">One</span>-Health Admin
    </a>
    <a class="sidebar-brand brand-logo-mini text-primary font-weight-bold text-decoration-none" href="{{ url('home') }}">
      OH
    </a>
  </div>
  <ul class="nav">
    <li class="nav-item profile">
      <div class="profile-desc">
        <div class="profile-pic">
          <div class="count-indicator">
            <img class="img-xs rounded-circle" src="{{ Auth::user()->profile_photo_url ?? asset('admin/assets/images/faces/face15.jpg') }}" alt="">
            <span class="count bg-success"></span>
          </div>
          <div class="profile-name">
            <h5 class="mb-0 font-weight-normal">{{ Auth::user()->name }}</h5>
            <span>Hospital Admin</span>
          </div>
        </div>
      </div>
    </li>
    <li class="nav-item nav-category">
      <span class="nav-link">Navigation</span>
    </li>
    
    <li class="nav-item menu-items {{ Request::is('home') ? 'active' : '' }}">
      <a class="nav-link" href="{{ url('home') }}">
        <span class="menu-icon">
          <i class="mdi mdi-speedometer"></i>
        </span>
        <span class="menu-title">Dashboard</span>
      </a>
    </li>

    <li class="nav-item menu-items {{ Request::is('showappointment') ? 'active' : '' }}">
      <a class="nav-link" href="{{ url('showappointment') }}">
        <span class="menu-icon">
          <i class="mdi mdi-calendar-check text-warning"></i>
        </span>
        <span class="menu-title">Appointments</span>
      </a>
    </li>

    <!-- <li class="nav-item menu-items {{ Request::is('add_doctor_view') ? 'active' : '' }}">
      <a class="nav-link" href="{{ url('add_doctor_view') }}">
        <span class="menu-icon">
          <i class="mdi mdi-account-plus text-success"></i>
        </span>
        <span class="menu-title">Add Doctor</span>
      </a>
    </li> -->

    <li class="nav-item menu-items {{ Request::is('showdoctor') ? 'active' : '' }}">
      <a class="nav-link" href="{{ url('showdoctor') }}">
        <span class="menu-icon">
          <i class="mdi mdi-account-multiple text-info"></i>
        </span>
        <span class="menu-title">All Doctors</span>
      </a>
    </li>

    <li class="nav-item menu-items {{ Request::is('add_news') ? 'active' : '' }}">
      <a class="nav-link" href="{{ url('add_news') }}">
        <span class="menu-icon">
          <i class="mdi mdi-newspaper text-danger"></i>
        </span>
        <span class="menu-title">Add News</span>
      </a>
    </li>

    <li class="nav-item menu-items {{ Request::is('shownews') ? 'active' : '' }}">
      <a class="nav-link" href="{{ url('shownews') }}">
        <span class="menu-icon">
          <i class="mdi mdi-format-list-bulleted text-primary"></i>
        </span>
        <span class="menu-title">All News</span>
      </a>
    </li>

    <li class="nav-item menu-items {{ Request::is('add_prescription_view') ? 'active' : '' }}">
      <a class="nav-link" href="{{ url('add_prescription_view') }}">
        <span class="menu-icon">
          <i class="mdi mdi-file-document-box-plus-outline text-success"></i>
        </span>
        <span class="menu-title">Add Prescription</span>
      </a>
    </li>

    <li class="nav-item menu-items {{ Request::is('showPrescription') ? 'active' : '' }}">
      <a class="nav-link" href="{{ url('showPrescription') }}">
        <span class="menu-icon">
          <i class="mdi mdi-clipboard-text text-warning"></i>
        </span>
        <span class="menu-title">All Prescriptions</span>
      </a>
    </li>

    <li class="nav-item menu-items {{ Request::is('add_pharmacy') ? 'active' : '' }}">
      <a class="nav-link" href="{{ url('add_pharmacy') }}">
        <span class="menu-icon">
          <i class="mdi mdi-pill text-info"></i>
        </span>
        <span class="menu-title">Add Pharmacy</span>
      </a>
    </li>

    <li class="nav-item menu-items {{ Request::is('showpharmacy') ? 'active' : '' }}">
      <a class="nav-link" href="{{ url('showpharmacy') }}">
        <span class="menu-icon">
          <i class="mdi mdi-store text-danger"></i>
        </span>
        <span class="menu-title">All Pharmacy</span>
      </a>
    </li>
  </ul>
</nav>