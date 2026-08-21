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
            <h3 class="page-title text-white"> Edit News Article </h3>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent p-0 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('home') }}" class="text-muted">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ url('shownews') }}" class="text-muted">News</a></li>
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
                  <h4 class="card-title text-primary mb-1">Update Article #{{ $Ndata->id }}</h4>
                  <p class="card-description text-muted mb-4">Edit headline, category, author, and imagery.</p>

                  <form action="{{ url('editnews', $Ndata->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Title -->
                    <div class="form-group mb-3">
                      <label for="title" class="text-white font-weight-bold">News Title / Headline <span class="text-danger">*</span></label>
                      <input type="text" class="form-control text-white @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $Ndata->title) }}" required>
                      @error('title')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Category & Author Row -->
                    <div class="row">
                      <div class="col-md-6 form-group mb-3">
                        <label for="category" class="text-white font-weight-bold">Category <span class="text-danger">*</span></label>
                        <select name="category" id="category" class="form-control text-white @error('category') is-invalid @enderror" required>
                          <option value="Health Tips" {{ old('category', $Ndata->category) == 'Health Tips' ? 'selected' : '' }}>Health Tips</option>
                          <option value="Hospital Updates" {{ old('category', $Ndata->category) == 'Hospital Updates' ? 'selected' : '' }}>Hospital Updates</option>
                          <option value="Medical Technology" {{ old('category', $Ndata->category) == 'Medical Technology' ? 'selected' : '' }}>Medical Technology</option>
                          <option value="Cardiology" {{ old('category', $Ndata->category) == 'Cardiology' ? 'selected' : '' }}>Cardiology</option>
                          <option value="Pharmacy" {{ old('category', $Ndata->category) == 'Pharmacy' ? 'selected' : '' }}>Pharmacy</option>
                        </select>
                        @error('category')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>

                      <div class="col-md-6 form-group mb-3">
                        <label for="adder" class="text-white font-weight-bold">Author / Publisher <span class="text-danger">*</span></label>
                        <input type="text" class="form-control text-white @error('adder') is-invalid @enderror" id="adder" name="adder" value="{{ old('adder', $Ndata->adder) }}" required>
                        @error('adder')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>

                    <!-- Date -->
                    <div class="form-group mb-3">
                      <label for="date" class="text-white font-weight-bold">Publication Date <span class="text-danger">*</span></label>
                      <input type="date" class="form-control text-white @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date', $Ndata->date) }}" required>
                      @error('date')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Existing Images Previews & Upload Inputs -->
                    <div class="row mb-4">
                      <div class="col-md-6">
                        <label class="text-white font-weight-bold d-block">Current Thumbnail</label>
                        @if($Ndata->Himage)
                          <img src="newsimage/{{ $Ndata->Himage }}" alt="Thumbnail" class="rounded mb-2" style="width: 100px; height: 70px; object-fit: cover; border: 1px solid #00D9A5;">
                        @endif
                        <label for="Hfile" class="text-white font-weight-bold d-block mt-2">New Thumbnail (Optional)</label>
                        <input type="file" class="form-control-file text-white" id="Hfile" name="Hfile" accept="image/*">
                      </div>

                      <div class="col-md-6">
                        <label class="text-white font-weight-bold d-block">Current Article Image</label>
                        @if($Ndata->Aimage)
                          <img src="Anewsimage/{{ $Ndata->Aimage }}" alt="Article Image" class="rounded mb-2" style="width: 100px; height: 70px; object-fit: cover; border: 1px solid #00D9A5;">
                        @endif
                        <label for="file" class="text-white font-weight-bold d-block mt-2">New Article Image (Optional)</label>
                        <input type="file" class="form-control-file text-white" id="file" name="file" accept="image/*">
                      </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-4 pt-2">
                      <button type="submit" class="btn btn-primary mr-2 px-4 py-2 font-weight-bold">
                        <i class="mdi mdi-content-save mr-1"></i> Update News
                      </button>
                      <a href="{{ url('shownews') }}" class="btn btn-dark px-4 py-2">Back to News</a>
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