<!DOCTYPE html>
<html lang="en">
  <head>
    @include('admin.css')
  </head>
  <body>
    <div class="container-scroller">
      @include('admin.sidebar')
      @include('admin.navbar')

      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="page-header mb-4">
            <h3 class="page-title text-white"> Issue Patient Prescription </h3>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent p-0 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('home') }}" class="text-muted">Dashboard</a></li>
                <li class="breadcrumb-item active text-primary" aria-current="page">Add Prescription</li>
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

          <div class="row justify-content-center">
            <div class="col-12 col-lg-8 grid-margin stretch-card">
              <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                  <h4 class="card-title text-primary mb-1">New Prescription Record</h4>
                  <p class="card-description text-muted mb-4">Issue medical prescriptions, dosage instructions, and patient diagnosis.</p>

                  <form action="{{ url('upload_prescription') }}" method="POST">
                    @csrf

                    <!-- Date & NIC Row -->
                    <div class="row">
                      <div class="col-md-6 form-group mb-3">
                        <label for="date" class="text-white font-weight-bold">Prescription Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control text-white @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                        @error('date')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>

                      <div class="col-md-6 form-group mb-3">
                        <label for="nic" class="text-white font-weight-bold">Patient NIC Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control text-white @error('nic') is-invalid @enderror" id="nic" name="nic" value="{{ old('nic') }}" placeholder="e.g. 199512345678 or 951234567V" required>
                        @error('nic')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>

                    <!-- Patient Name & Age Row -->
                    <div class="row">
                      <div class="col-md-8 form-group mb-3">
                        <label for="name" class="text-white font-weight-bold">Patient Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control text-white @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Patient Name" required>
                        @error('name')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>

                      <div class="col-md-4 form-group mb-3">
                        <label for="Age" class="text-white font-weight-bold">Age <span class="text-danger">*</span></label>
                        <input type="number" class="form-control text-white @error('Age') is-invalid @enderror" id="Age" name="Age" value="{{ old('Age') }}" placeholder="e.g. 35" min="0" max="150" required>
                        @error('Age')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>

                    <!-- Disease / Diagnosis -->
                    <div class="form-group mb-3">
                      <label for="disease" class="text-white font-weight-bold">Diagnosed Condition / Disease <span class="text-danger">*</span></label>
                      <input type="text" class="form-control text-white @error('disease') is-invalid @enderror" id="disease" name="disease" value="{{ old('disease') }}" placeholder="e.g. Acute Bronchitis, Hypertension" required>
                      @error('disease')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Medicine & Dosage -->
                    <div class="form-group mb-4">
                      <label for="medicine" class="text-white font-weight-bold">Prescribed Medicines & Dosage Instructions <span class="text-danger">*</span></label>
                      <textarea class="form-control text-white @error('medicine') is-invalid @enderror" id="medicine" name="medicine" rows="5" placeholder="1. Amoxicillin 500mg - 1 tablet 3x daily after meals for 7 days&#10;2. Paracetamol 500mg - 2 tablets every 6 hours as needed for pain" required>{{ old('medicine') }}</textarea>
                      @error('medicine')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Actions -->
                    <div class="mt-4 pt-2">
                      <button type="submit" class="btn btn-primary mr-2 px-4 py-2 font-weight-bold">
                        <i class="mdi mdi-check mr-1"></i> Save Prescription
                      </button>
                      <a href="{{ url('showPrescription') }}" class="btn btn-dark px-4 py-2">Cancel</a>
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