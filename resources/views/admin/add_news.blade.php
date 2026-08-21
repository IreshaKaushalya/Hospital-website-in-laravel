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
            <h3 class="page-title text-white"> Publish News & Articles </h3>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent p-0 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('home') }}" class="text-muted">Dashboard</a></li>
                <li class="breadcrumb-item active text-primary" aria-current="page">Add News</li>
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
                  <h4 class="card-title text-primary mb-1">News Article Details</h4>
                  <p class="card-description text-muted mb-4">Publish hospital updates, health tips, and medical advancements.</p>

                  <form action="{{ url('upload_news') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Title -->
                    <div class="form-group mb-3">
                      <label for="title" class="text-white font-weight-bold">News Title / Headline <span class="text-danger">*</span></label>
                      <input type="text" class="form-control text-white @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" placeholder="e.g. Breakthrough Cardiology Research at One-Health" required>
                      @error('title')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Category & Author Row -->
                    <div class="row">
                      <div class="col-md-6 form-group mb-3">
                        <label for="category" class="text-white font-weight-bold">Category <span class="text-danger">*</span></label>
                        <select name="category" id="category" class="form-control text-white @error('category') is-invalid @enderror" required>
                          <option value="Health Tips" {{ old('category') == 'Health Tips' ? 'selected' : '' }}>Health Tips</option>
                          <option value="Hospital Updates" {{ old('category') == 'Hospital Updates' ? 'selected' : '' }}>Hospital Updates</option>
                          <option value="Medical Technology" {{ old('category') == 'Medical Technology' ? 'selected' : '' }}>Medical Technology</option>
                          <option value="Cardiology" {{ old('category') == 'Cardiology' ? 'selected' : '' }}>Cardiology</option>
                          <option value="Pharmacy" {{ old('category') == 'Pharmacy' ? 'selected' : '' }}>Pharmacy</option>
                        </select>
                        @error('category')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>

                      <div class="col-md-6 form-group mb-3">
                        <label for="adder" class="text-white font-weight-bold">Author / Publisher <span class="text-danger">*</span></label>
                        <input type="text" class="form-control text-white @error('adder') is-invalid @enderror" id="adder" name="adder" value="{{ old('adder', Auth::user()->name ?? 'Admin') }}" placeholder="Author Name" required>
                        @error('adder')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>

                    <!-- Date -->
                    <div class="form-group mb-3">
                      <label for="date" class="text-white font-weight-bold">Publication Date <span class="text-danger">*</span></label>
                      <input type="date" class="form-control text-white @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                      @error('date')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Images Row -->
                    <div class="row">
                      <div class="col-md-6 form-group mb-4">
                        <label for="Hfile" class="text-white font-weight-bold">Header Thumbnail Image <span class="text-danger">*</span></label>
                        <input type="file" class="form-control-file text-white @error('Hfile') is-invalid @enderror" id="Hfile" name="Hfile" accept="image/*" required>
                        <small class="form-text text-muted">Thumbnail image displayed in cards.</small>
                        @error('Hfile')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>

                      <div class="col-md-6 form-group mb-4">
                        <label for="file" class="text-white font-weight-bold">Article Main Image (Optional)</label>
                        <input type="file" class="form-control-file text-white @error('file') is-invalid @enderror" id="file" name="file" accept="image/*">
                        <small class="form-text text-muted">Detailed image shown inside article.</small>
                        @error('file')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-4 pt-2">
                      <button type="submit" class="btn btn-primary mr-2 px-4 py-2 font-weight-bold">
                        <i class="mdi mdi-upload mr-1"></i> Publish News
                      </button>
                      <a href="{{ url('shownews') }}" class="btn btn-dark px-4 py-2">Cancel</a>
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