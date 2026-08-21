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
            <h3 class="page-title text-white"> Send Patient Email Notification </h3>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent p-0 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('home') }}" class="text-muted">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ url('showappointment') }}" class="text-muted">Appointments</a></li>
                <li class="breadcrumb-item active text-primary" aria-current="page">Send Email</li>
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
                  <h4 class="card-title text-primary mb-1">Compose Email to {{ $data->name }}</h4>
                  <p class="card-description text-muted mb-4">Recipient: <strong class="text-white">{{ $data->email }}</strong> (Phone: {{ $data->phone }})</p>

                  <form action="{{ url('sendemail', $data->id) }}" method="POST">
                    @csrf

                    <!-- Greeting -->
                    <div class="form-group mb-3">
                      <label for="greeting" class="text-white font-weight-bold">Greeting / Salutation <span class="text-danger">*</span></label>
                      <input type="text" class="form-control text-white @error('greeting') is-invalid @enderror" id="greeting" name="greeting" value="{{ old('greeting', 'Dear ' . $data->name . ',') }}" placeholder="Dear Patient," required>
                      @error('greeting')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Email Body -->
                    <div class="form-group mb-3">
                      <label for="body" class="text-white font-weight-bold">Email Message Body <span class="text-danger">*</span></label>
                      <textarea class="form-control text-white @error('body') is-invalid @enderror" id="body" name="body" rows="5" placeholder="Write the email content here..." required>{{ old('body', 'Your appointment with Dr. ' . $data->doctor . ' scheduled on ' . $data->date . ' has been approved. Please arrive 15 minutes before your time slot.') }}</textarea>
                      @error('body')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Action Button Text & URL Row -->
                    <div class="row">
                      <div class="col-md-6 form-group mb-3">
                        <label for="actiontext" class="text-white font-weight-bold">Action Button Text <span class="text-danger">*</span></label>
                        <input type="text" class="form-control text-white @error('actiontext') is-invalid @enderror" id="actiontext" name="actiontext" value="{{ old('actiontext', 'View Appointment Details') }}" placeholder="e.g. View Details" required>
                        @error('actiontext')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>

                      <div class="col-md-6 form-group mb-3">
                        <label for="actionurl" class="text-white font-weight-bold">Action Button URL <span class="text-danger">*</span></label>
                        <input type="url" class="form-control text-white @error('actionurl') is-invalid @enderror" id="actionurl" name="actionurl" value="{{ old('actionurl', url('myappointment')) }}" placeholder="https://..." required>
                        @error('actionurl')
                          <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>

                    <!-- Closing / Sign-off -->
                    <div class="form-group mb-4">
                      <label for="endpart" class="text-white font-weight-bold">Closing Sign-off <span class="text-danger">*</span></label>
                      <input type="text" class="form-control text-white @error('endpart') is-invalid @enderror" id="endpart" name="endpart" value="{{ old('endpart', 'Thank you for choosing One-Health Hospital.') }}" placeholder="Warm regards, Hospital Team" required>
                      @error('endpart')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <!-- Actions -->
                    <div class="mt-4 pt-2">
                      <button type="submit" class="btn btn-primary mr-2 px-4 py-2 font-weight-bold">
                        <i class="mdi mdi-email-send mr-1"></i> Send Email
                      </button>
                      <a href="{{ url('showappointment') }}" class="btn btn-dark px-4 py-2">Back to Appointments</a>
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