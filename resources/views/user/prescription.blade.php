<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <meta http-equiv="X-UA-Compatible" content="ie=edge">

  <meta name="copyright" content="MACode ID, https://macodeid.com/">

  <title>One Health - Medical Center HTML5 Template</title>

  <link rel="stylesheet" href="../assets/css/maicons.css">

  <link rel="stylesheet" href="../assets/css/bootstrap.css">

  <link rel="stylesheet" href="../assets/vendor/owl-carousel/css/owl.carousel.css">

  <link rel="stylesheet" href="../assets/vendor/animate/animate.css">

  <link rel="stylesheet" href="../assets/css/theme.css">
</head>

          
<body>

  <!-- Back to top button -->
  <div class="back-to-top"></div>

  <header>
    <div class="topbar">
      <div class="container">
        <div class="row">
          <div class="col-sm-8 text-sm">
          <div class="site-info">
              <a href="#"><span class="mai-call text-primary"></span> +94025 224 7302</a>
              <span class="divider">|</span>
              <a href="#"><span class="mai-mail text-primary"></span> honehealth@gmail.com</a>
            </div>
          </div>
          <div class="col-sm-4 text-right text-sm">
            <div class="social-mini-button">
              <a href="#"><span class="mai-logo-facebook-f"></span></a>
              <a href="#"><span class="mai-logo-twitter"></span></a>
              <a href="#"><span class="mai-logo-dribbble"></span></a>
              <a href="#"><span class="mai-logo-instagram"></span></a>
            </div>
          </div>
        </div> <!-- .row -->
      </div> <!-- .container -->
    </div> <!-- .topbar -->

    <nav class="navbar navbar-expand-lg navbar-light shadow-sm">
      <div class="container">
        <a class="navbar-brand" href="{{url('/')}}"><span class="text-primary">One</span>-Health</a>

        <form action="#">
          <div class="input-group input-navbar">
            <div class="input-group-prepend">
              <span class="input-group-text" id="icon-addon1"><span class="mai-search"></span></span>
            </div>
            <input type="text" class="form-control" placeholder="Enter keyword.." aria-label="Username" aria-describedby="icon-addon1">
          </div>
        </form>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupport" aria-controls="navbarSupport" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupport">
          <ul class="navbar-nav ml-auto">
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
              <a class="nav-link dropdown-toggle text-dark font-weight-bold" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                {{ Auth::user()->name }}
              </a>
              <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="{{ route('profile.show') }}">Profile</a>
                <div class="dropdown-divider"></div>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                  @csrf
                  <button type="submit" class="dropdown-item text-danger" style="cursor: pointer; background: none; border: none; width: 100%; text-align: left; padding: 0.25rem 1.5rem;">Logout</button>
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
        </div> <!-- .navbar-collapse -->
      </div> <!-- .container -->
    </nav>
  </header>

  

   	<div align="center" style="padding-top:100px ;">

   		<table>

   			<tr style="background-color:white ;">

   				<th style="padding:18px;">date</th>
   				<th style="padding:18px;">nic</th>
   				<th style="padding:18px;">name</th>
   				<th style="padding:18px;">age</th>
   				<th style="padding:18px;">disease</th>
   				<th style="padding:18px;">medicine</th>
   				<th style="padding:18px;">user_id</th>
   				
   				
   			</tr>

   			@foreach($prescription as $prescriptions)

   			<tr align="center"style="background-color:skyblue ;">
   				<td style="padding:10px;">{{$prescriptions->date}}</td>
   				<td style="padding:10px;">{{$prescriptions->nic}}</td>
   				<td style="padding:10px;">{{$prescriptions->name}}</td>
   				<td style="padding:10px;">{{$prescriptions->Age}}</td>
   				<td style="padding:10px;">{{$prescriptions->disease}}</td>
   				<td style="padding:10px;">{{$prescriptions->medicine}}</td>
   				<td style="padding:10px;">{{$prescriptions->user_id}}</td>
   				<td style="padding:10px;">{{$prescriptions->status}}</td>
   				
   			</tr>

   			@endforeach


   		</table>



   	</div>


   </div>

   <!-----plugins:js--------->
        
    @include('admin.script')
    <!-- End custom js for this page -->
</div>
  </body>
</html>