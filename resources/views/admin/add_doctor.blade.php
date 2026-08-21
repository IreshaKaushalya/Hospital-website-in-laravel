<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    @include('admin.css')
  </head>
  <body>
    <div class="container-scroller">
      <!-- Sidebar -->
      @include('admin.sidebar')

      <!-- Navbar -->
      @include('admin.navbar')

      <!-- Main Panel -->
      <div class="main-panel">
        <div class="content-wrapper">
          
          <!-- Page Header -->
          <div class="page-header mb-4">
            <h3 class="page-title text-white"> Add New Doctor </h3>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent p-0 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('home') }}" class="text-muted">Dashboard</a></li>
                <li class="breadcrumb-item active text-primary" aria-current="page">Add Doctor</li>
              </ol>
            </nav>
          </div>

          <!-- Alert Messages -->
          @if(session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong>Success!</strong> {{ session()->get('message') }}
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif

          @if(session()->has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <strong>Error!</strong> {{ session()->get('error') }}
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif

          @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <strong>Please check the form for errors:</strong>
              <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif

          <!-- Form Card -->
          <div class="row justify-content-center">
            <div class="col-12 col-lg-8 grid-margin stretch-card">
              <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                  <h4 class="card-title text-primary mb-1">Doctor Information</h4>
                  <p class="card-description text-muted mb-4">Enter doctor details and specialization to register in the portal.</p>

                  <form action="{{ url('upload_doctor') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Doctor Name -->
                    <div class="form-group mb-3">
                      <label for="name" class="text-white font-weight-bold">Doctor Full Name <span class="text-danger">*</span></label>
                      <input type="text" class="form-control text-white @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Dr. John Doe" required>
                      @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group mb-3">
                      <label for="number" class="text-white font-weight-bold">Phone Number <span class="text-danger">*</span></label>
                      <input type="tel" class="form-control text-white @error('number') is-invalid @enderror" id="number" name="number" value="{{ old('number') }}" placeholder="0771234567 or +94771234567" pattern="^(?:0|\+94)?[1-9][0-9]{8}$" title="Please enter a valid 10-digit phone number (e.g., 0771234567 or +94771234567). Dummy numbers like 000000 are not permitted." maxlength="15" required>
                      <small class="form-text text-muted">Format: 0771234567 or +94771234567</small>
                      @error('number')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Speciality & Room No Row -->
                    <div class="row">
                      <div class="col-md-6 form-group mb-3">
                        <label for="speciality" class="text-white font-weight-bold">Speciality <span class="text-danger">*</span></label>
                        <select name="speciality" id="speciality" class="form-control text-white @error('speciality') is-invalid @enderror" required>
                          <option value="-----Select-----">----- Select Speciality -----</option>
                          <option value="Cardiology" {{ old('speciality') == 'Cardiology' ? 'selected' : '' }}>Cardiology (Heart)</option>
                          <option value="Dermatology" {{ old('speciality') == 'Dermatology' ? 'selected' : '' }}>Dermatology (Skin)</option>
                          <option value="Ophthalmology" {{ old('speciality') == 'Ophthalmology' ? 'selected' : '' }}>Ophthalmology (Eye)</option>
                          <option value="ENT" {{ old('speciality') == 'ENT' ? 'selected' : '' }}>ENT (Ear, Nose, Throat)</option>
                          <option value="General Medicine" {{ old('speciality') == 'General Medicine' ? 'selected' : '' }}>General Medicine</option>
                          <option value="Neurology" {{ old('speciality') == 'Neurology' ? 'selected' : '' }}>Neurology</option>
                          <option value="Orthopedics" {{ old('speciality') == 'Orthopedics' ? 'selected' : '' }}>Orthopedics</option>
                          <option value="Pediatrics" {{ old('speciality') == 'Pediatrics' ? 'selected' : '' }}>Pediatrics</option>
                        </select>
                        @error('speciality')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>

                      <div class="col-md-6 form-group mb-3">
                        <label for="room" class="text-white font-weight-bold">Room / Consultation Cabin <span class="text-danger">*</span></label>
                        <input type="text" class="form-control text-white @error('room') is-invalid @enderror" id="room" name="room" value="{{ old('room') }}" placeholder="e.g. Room 104, 1st Floor" required>
                        @error('room')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>

                    <!-- Doctor Image -->
                    <div class="form-group mb-4">
                      <label for="file" class="text-white font-weight-bold">Doctor Profile Photo <span class="text-danger">*</span></label>
                      <input type="file" class="form-control-file text-white @error('file') is-invalid @enderror" id="file" name="file" accept="image/*" required>
                      <small class="form-text text-muted">Supported formats: JPG, PNG, WEBP. Max size: 2MB.</small>
                      @error('file')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Actions -->
                    <div class="mt-4 pt-2">
                      <button type="submit" class="btn btn-primary mr-2 px-4 py-2 font-weight-bold">
                        <i class="mdi mdi-check mr-1"></i> Add Doctor
                      </button>
                      <a href="{{ url('showdoctor') }}" class="btn btn-dark px-4 py-2">Cancel</a>
                    </div>

                  </form>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Scripts -->
    @include('admin.script')
  </body>
</html>