<!DOCTYPE html>
<html lang="en">
  <head>
    <base href="/public">
    @include('admin.css')
  </head>
  <body>
    <div class="container-scroller">
      @include('admin.sidebar')
      @include('admin.navbar')

      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="page-header mb-4">
            <h3 class="page-title text-white"> Edit Doctor Details </h3>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent p-0 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('home') }}" class="text-muted">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ url('showdoctor') }}" class="text-muted">Doctors</a></li>
                <li class="breadcrumb-item active text-primary" aria-current="page">Update</li>
              </ol>
            </nav>
          </div>

          @if(session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong>Success!</strong> {{ session()->get('message') }}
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

          <div class="row justify-content-center">
            <div class="col-12 col-lg-8 grid-margin stretch-card">
              <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                  <h4 class="card-title text-primary mb-1">Update Doctor #{{ $data->id }}</h4>
                  <p class="card-description text-muted mb-4">Modify doctor details and save changes.</p>

                  <form action="{{ url('editdoctor', $data->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Doctor Name -->
                    <div class="form-group mb-3">
                      <label for="name" class="text-white font-weight-bold">Doctor Full Name <span class="text-danger">*</span></label>
                      <input type="text" class="form-control text-white @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $data->name) }}" required>
                      @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group mb-3">
                      <label for="number" class="text-white font-weight-bold">Phone Number <span class="text-danger">*</span></label>
                      <input type="tel" class="form-control text-white @error('number') is-invalid @enderror" id="number" name="number" value="{{ old('number', $data->number) }}" placeholder="0771234567 or +94771234567" pattern="^(?:0|\+94)?[1-9][0-9]{8}$" title="Please enter a valid 10-digit phone number (e.g., 0771234567 or +94771234567). Dummy numbers like 000000 are not permitted." maxlength="15" required>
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
                          <option value="Cardiology" {{ old('speciality', $data->speciality) == 'Cardiology' ? 'selected' : '' }}>Cardiology (Heart)</option>
                          <option value="Dermatology" {{ old('speciality', $data->speciality) == 'Dermatology' ? 'selected' : '' }}>Dermatology (Skin)</option>
                          <option value="Ophthalmology" {{ old('speciality', $data->speciality) == 'Ophthalmology' ? 'selected' : '' }}>Ophthalmology (Eye)</option>
                          <option value="ENT" {{ old('speciality', $data->speciality) == 'ENT' ? 'selected' : '' }}>ENT (Ear, Nose, Throat)</option>
                          <option value="General Medicine" {{ old('speciality', $data->speciality) == 'General Medicine' ? 'selected' : '' }}>General Medicine</option>
                          <option value="Neurology" {{ old('speciality', $data->speciality) == 'Neurology' ? 'selected' : '' }}>Neurology</option>
                          <option value="Orthopedics" {{ old('speciality', $data->speciality) == 'Orthopedics' ? 'selected' : '' }}>Orthopedics</option>
                          <option value="Pediatrics" {{ old('speciality', $data->speciality) == 'Pediatrics' ? 'selected' : '' }}>Pediatrics</option>
                        </select>
                        @error('speciality')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>

                      <div class="col-md-6 form-group mb-3">
                        <label for="room" class="text-white font-weight-bold">Room / Consultation Cabin <span class="text-danger">*</span></label>
                        <input type="text" class="form-control text-white @error('room') is-invalid @enderror" id="room" name="room" value="{{ old('room', $data->room) }}" required>
                        @error('room')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>

                    <!-- Current Image Preview & Change Image -->
                    <div class="form-group mb-4">
                      <label class="text-white font-weight-bold d-block">Current Profile Photo</label>
                      @if($data->image)
                        <img src="doctorimage/{{ $data->image }}" alt="{{ $data->name }}" class="rounded mb-2" style="width: 100px; height: 100px; object-fit: cover; border: 2px solid #00D9A5;">
                      @else
                        <p class="text-muted">No photo uploaded</p>
                      @endif

                      <label for="file" class="text-white font-weight-bold d-block mt-2">Upload New Photo (Optional)</label>
                      <input type="file" class="form-control-file text-white @error('file') is-invalid @enderror" id="file" name="file" accept="image/*">
                      <small class="form-text text-muted">Leave empty to keep existing photo.</small>
                      @error('file')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Actions -->
                    <div class="mt-4 pt-2">
                      <button type="submit" class="btn btn-primary mr-2 px-4 py-2 font-weight-bold">
                        <i class="mdi mdi-content-save mr-1"></i> Update Doctor
                      </button>
                      <a href="{{ url('showdoctor') }}" class="btn btn-dark px-4 py-2">Back to Doctors</a>
                    </div>

                  </form>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

    @include('admin.script')
  </body>
</html>