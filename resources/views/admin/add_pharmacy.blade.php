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
            <h3 class="page-title text-white"> Add Pharmacy / Medicine </h3>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent p-0 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('home') }}" class="text-muted">Dashboard</a></li>
                <li class="breadcrumb-item active text-primary" aria-current="page">Add Pharmacy</li>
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
                  <h4 class="card-title text-primary mb-1">Pharmacy / Drug Details</h4>
                  <p class="card-description text-muted mb-4">Register new pharmacy branch, medicine stock, or supply contact.</p>

                  <form action="{{ url('upload_pharmacy') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Pharmacy Name -->
                    <div class="form-group mb-3">
                      <label for="name" class="text-white font-weight-bold">Pharmacy / Drug Name <span class="text-danger">*</span></label>
                      <input type="text" class="form-control text-white @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. One-Health Pharmacy Main Branch" required>
                      @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group mb-3">
                      <label for="phone" class="text-white font-weight-bold">Contact Phone Number <span class="text-danger">*</span></label>
                      <input type="text" class="form-control text-white @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+94 25 224 7302" required>
                      @error('phone')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Address -->
                    <div class="form-group mb-3">
                      <label for="address" class="text-white font-weight-bold">Branch Location / Address <span class="text-danger">*</span></label>
                      <input type="text" class="form-control text-white @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address') }}" placeholder="351 Colombo Road, Nittabuwa" required>
                      @error('address')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Image -->
                    <div class="form-group mb-4">
                      <label for="file" class="text-white font-weight-bold">Photo / Image <span class="text-danger">*</span></label>
                      <input type="file" class="form-control-file text-white @error('file') is-invalid @enderror" id="file" name="file" accept="image/*" required>
                      <small class="form-text text-muted">Upload store or product image. Max 2MB.</small>
                      @error('file')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Actions -->
                    <div class="mt-4 pt-2">
                      <button type="submit" class="btn btn-primary mr-2 px-4 py-2 font-weight-bold">
                        <i class="mdi mdi-check mr-1"></i> Add Pharmacy Item
                      </button>
                      <a href="{{ url('showpharmacy') }}" class="btn btn-dark px-4 py-2">Cancel</a>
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