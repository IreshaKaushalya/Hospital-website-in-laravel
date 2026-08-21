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
            <h3 class="page-title text-white"> Edit Pharmacy Record </h3>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent p-0 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('home') }}" class="text-muted">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ url('showpharmacy') }}" class="text-muted">Pharmacy</a></li>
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
                  <h4 class="card-title text-primary mb-1">Update Pharmacy #{{ $data->id }}</h4>
                  <p class="card-description text-muted mb-4">Modify name, contact number, and branch address.</p>

                  <form action="{{ url('editPharmacy', $data->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Pharmacy Name -->
                    <div class="form-group mb-3">
                      <label for="name" class="text-white font-weight-bold">Pharmacy / Drug Name <span class="text-danger">*</span></label>
                      <input type="text" class="form-control text-white @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $data->name) }}" required>
                      @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group mb-3">
                      <label for="phone" class="text-white font-weight-bold">Contact Phone Number <span class="text-danger">*</span></label>
                      <input type="text" class="form-control text-white @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $data->phone) }}" required>
                      @error('phone')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Address -->
                    <div class="form-group mb-3">
                      <label for="address" class="text-white font-weight-bold">Branch Location / Address <span class="text-danger">*</span></label>
                      <input type="text" class="form-control text-white @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $data->address) }}" required>
                      @error('address')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Image Preview & Upload -->
                    <div class="form-group mb-4">
                      <label class="text-white font-weight-bold d-block">Current Image</label>
                      @if($data->image)
                        <img src="pharmacyimage/{{ $data->image }}" alt="{{ $data->name }}" class="rounded mb-2" style="width: 100px; height: 75px; object-fit: cover; border: 1px solid #00D9A5;">
                      @endif
                      <label for="file" class="text-white font-weight-bold d-block mt-2">New Photo (Optional)</label>
                      <input type="file" class="form-control-file text-white" id="file" name="file" accept="image/*">
                    </div>

                    <!-- Actions -->
                    <div class="mt-4 pt-2">
                      <button type="submit" class="btn btn-primary mr-2 px-4 py-2 font-weight-bold">
                        <i class="mdi mdi-content-save mr-1"></i> Update Record
                      </button>
                      <a href="{{ url('showpharmacy') }}" class="btn btn-dark px-4 py-2">Back to Pharmacy</a>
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