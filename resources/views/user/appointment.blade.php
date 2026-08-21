<div class="page-section" id="appointment-section" style="background: linear-gradient(180deg, #f8fbfb 0%, #f1f5f9 100%); padding: 90px 0;">
  <div class="container">
    
    <!-- Section Header -->
    <div class="text-center mb-5 wow fadeInUp">
      <span class="subhead font-weight-bold d-inline-block py-1 px-3 mb-2 rounded-pill" style="color: #00D9A5; background-color: rgba(0, 217, 165, 0.12); font-size: 0.85rem; letter-spacing: 1.5px;">
        <i class="fa-solid fa-calendar-check mr-1"></i> ONLINE CHANNELING
      </span>
      <h1 class="text-center font-weight-bold mb-2" style="color: #0f172a; font-size: 2.4rem;">Book Your Specialist Doctor</h1>
      <p class="text-muted mx-auto" style="max-width: 650px; font-size: 1.05rem;">
        Fast, hassle-free doctor channeling. Select your specialist, choose your preferred date, and receive instant appointment confirmation.
      </p>
    </div>

    <!-- Alert Notifications -->
    @if(session()->has('message'))
      <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
          <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 d-flex align-items-center mb-4" role="alert" style="border-radius: 14px; background-color: #d1fae5; color: #065f46; padding: 18px 24px;">
            <i class="fa-solid fa-circle-check mr-3 text-success" style="font-size: 1.8rem;"></i>
            <div class="flex-grow-1">
              <strong class="d-block" style="font-size: 1.05rem;">Appointment Reserved Successfully!</strong>
              <span>{{ session()->get('message') }} You can check status in <a href="{{ url('myappointment') }}" class="font-weight-bold text-success text-decoration-underline">My Appointments</a>.</span>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="color: #065f46;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        </div>
      </div>
    @endif

    @if(session()->has('error'))
      <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
          <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 d-flex align-items-center mb-4" role="alert" style="border-radius: 14px; padding: 18px 24px;">
            <i class="fa-solid fa-circle-xmark mr-3 text-danger" style="font-size: 1.8rem;"></i>
            <div class="flex-grow-1">
              <strong class="d-block" style="font-size: 1.05rem;">Booking Notice</strong>
              <span>{{ session()->get('error') }}</span>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        </div>
      </div>
    @endif

    @if (isset($errors) && $errors->any())
      <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
          <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert" style="border-radius: 14px; padding: 18px 24px;">
            <strong class="d-flex align-items-center mb-2" style="font-size: 1.05rem;">
              <i class="fa-solid fa-triangle-exclamation mr-2 text-danger"></i> Please correct the highlighted errors:
            </strong>
            <ul class="mb-0 pl-3">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        </div>
      </div>
    @endif

    <!-- Channeling Process Steps -->
    <div class="row justify-content-center mb-4">
      <div class="col-12 col-lg-10">
        <div class="row text-center">
          <div class="col-md-4 mb-3 mb-md-0">
            <div class="p-3 bg-white shadow-sm d-flex align-items-center" style="border-radius: 14px; border: 1px solid #e2e8f0;">
              <div class="rounded-circle d-flex align-items-center justify-content-center mr-3 text-white font-weight-bold" style="width: 38px; height: 38px; background-color: #00D9A5; flex-shrink: 0;">
                1
              </div>
              <div class="text-left">
                <h6 class="mb-0 font-weight-bold text-dark" style="font-size: 0.92rem;">Patient Details</h6>
                <small class="text-muted">Enter NIC & contact info</small>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-3 mb-md-0">
            <div class="p-3 bg-white shadow-sm d-flex align-items-center" style="border-radius: 14px; border: 1px solid #e2e8f0;">
              <div class="rounded-circle d-flex align-items-center justify-content-center mr-3 text-white font-weight-bold" style="width: 38px; height: 38px; background-color: #00D9A5; flex-shrink: 0;">
                2
              </div>
              <div class="text-left">
                <h6 class="mb-0 font-weight-bold text-dark" style="font-size: 0.92rem;">Select Doctor & Date</h6>
                <small class="text-muted">Choose your specialist</small>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="p-3 bg-white shadow-sm d-flex align-items-center" style="border-radius: 14px; border: 1px solid #e2e8f0;">
              <div class="rounded-circle d-flex align-items-center justify-content-center mr-3 text-white font-weight-bold" style="width: 38px; height: 38px; background-color: #00D9A5; flex-shrink: 0;">
                3
              </div>
              <div class="text-left">
                <h6 class="mb-0 font-weight-bold text-dark" style="font-size: 0.92rem;">Confirmation</h6>
                <small class="text-muted">Track in your dashboard</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Appointment Form Main Card -->
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10">
        <div class="card border-0 shadow-lg position-relative" style="border-radius: 24px; overflow: hidden; background: #ffffff; box-shadow: 0 20px 45px rgba(0, 0, 0, 0.06) !important;">
          
          <!-- Top Accent Stripe -->
          <div style="height: 6px; background: linear-gradient(90deg, #00D9A5 0%, #059669 100%);"></div>

          <div class="card-body p-4 p-md-5">

            <form class="main-form" action="{{ url('appointment') }}" method="POST">
              @csrf

              <div class="row">
                <!-- Patient Name -->
                <div class="col-12 col-md-6 form-group mb-3">
                  <label for="name" class="font-weight-600 text-dark mb-1" style="font-size: 0.88rem;">
                    Full Name <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text bg-light border-right-0" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                        <i class="fa-solid fa-user text-muted"></i>
                      </span>
                    </div>
                    <input type="text" id="name" name="name" class="form-control border-left-0 @error('name') is-invalid @enderror" placeholder="e.g. Kamal Perera" value="{{ old('name', Auth::check() ? Auth::user()->name : '') }}" required style="border-radius: 0 10px 10px 0; height: 48px; border-color: #e2e8f0; font-size: 0.92rem;">
                  </div>
                  @error('name')
                    <div class="text-danger mt-1 font-weight-500" style="font-size: 0.82rem;"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                  @enderror
                </div>

                <!-- Patient NIC -->
                <div class="col-12 col-md-6 form-group mb-3">
                  <label for="nic" class="font-weight-600 text-dark mb-1" style="font-size: 0.88rem;">
                    National Identity Card (NIC) <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text bg-light border-right-0" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                        <i class="fa-solid fa-id-card text-muted"></i>
                      </span>
                    </div>
                    <input type="text" id="nic" name="nic" class="form-control border-left-0 @error('nic') is-invalid @enderror" placeholder="951234567V or 199512345678" value="{{ old('nic', Auth::check() ? Auth::user()->nic : '') }}" pattern="^(?:[0-9]{9}[vVxX]|[0-9]{12})$" title="Enter a valid 10-character (e.g. 951234567V) or 12-digit NIC number" required style="border-radius: 0 10px 10px 0; height: 48px; border-color: #e2e8f0; font-size: 0.92rem;">
                  </div>
                  @error('nic')
                    <div class="text-danger mt-1 font-weight-500" style="font-size: 0.82rem;"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                  @enderror
                </div>

                <!-- Email Address -->
                <div class="col-12 col-md-6 form-group mb-3">
                  <label for="email" class="font-weight-600 text-dark mb-1" style="font-size: 0.88rem;">
                    Email Address <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text bg-light border-right-0" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                        <i class="fa-solid fa-envelope text-muted"></i>
                      </span>
                    </div>
                    <input type="email" id="email" name="email" class="form-control border-left-0 @error('email') is-invalid @enderror" placeholder="name@example.com" value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}" required style="border-radius: 0 10px 10px 0; height: 48px; border-color: #e2e8f0; font-size: 0.92rem;">
                  </div>
                  @error('email')
                    <div class="text-danger mt-1 font-weight-500" style="font-size: 0.82rem;"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                  @enderror
                </div>

                <!-- Phone Number -->
                <div class="col-12 col-md-6 form-group mb-3">
                  <label for="number" class="font-weight-600 text-dark mb-1" style="font-size: 0.88rem;">
                    Phone Number <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text bg-light border-right-0" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                        <i class="fa-solid fa-phone text-muted"></i>
                      </span>
                    </div>
                    <input type="tel" id="number" name="number" class="form-control border-left-0 @error('number') is-invalid @enderror" placeholder="0771234567 or +94771234567" value="{{ old('number', Auth::check() ? Auth::user()->phone : '') }}" pattern="^(?:0|\+94)?[1-9][0-9]{8}$" title="Enter a valid phone number (e.g., 0771234567). Numbers like 000000 are not permitted." maxlength="15" required style="border-radius: 0 10px 10px 0; height: 48px; border-color: #e2e8f0; font-size: 0.92rem;">
                  </div>
                  @error('number')
                    <div class="text-danger mt-1 font-weight-500" style="font-size: 0.82rem;"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                  @enderror
                </div>

                <!-- Appointment Date -->
                <div class="col-12 col-md-6 form-group mb-3">
                  <label for="date" class="font-weight-600 text-dark mb-1" style="font-size: 0.88rem;">
                    Preferred Appointment Date <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text bg-light border-right-0" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                        <i class="fa-solid fa-calendar-days text-muted"></i>
                      </span>
                    </div>
                    <input type="date" id="date" name="date" class="form-control border-left-0 @error('date') is-invalid @enderror" min="{{ date('Y-m-d') }}" value="{{ old('date', date('Y-m-d')) }}" required style="border-radius: 0 10px 10px 0; height: 48px; border-color: #e2e8f0; font-size: 0.92rem;">
                  </div>
                  @error('date')
                    <div class="text-danger mt-1 font-weight-500" style="font-size: 0.82rem;"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                  @enderror
                </div>

                <!-- Specialist Doctor -->
                <div class="col-12 col-md-6 form-group mb-3">
                  <label for="departement" class="font-weight-600 text-dark mb-1" style="font-size: 0.88rem;">
                    Specialist Doctor & Department <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text bg-light border-right-0" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                        <i class="fa-solid fa-user-doctor text-muted"></i>
                      </span>
                    </div>
                    <select name="doctor" id="departement" class="form-control custom-select border-left-0 @error('doctor') is-invalid @enderror" required style="border-radius: 0 10px 10px 0; height: 48px; border-color: #e2e8f0; font-size: 0.92rem;">
                      <option value="">----- Select Specialist Doctor -----</option>
                      @if(isset($doctor))
                        @foreach($doctor as $doctors)
                          <option value="{{ $doctors->name }}" {{ old('doctor') == $doctors->name ? 'selected' : '' }}>
                            {{ $doctors->name }} &bull; {{ $doctors->speciality }} ({{ $doctors->room }})
                          </option>
                        @endforeach
                      @endif
                    </select>
                  </div>
                  @error('doctor')
                    <div class="text-danger mt-1 font-weight-500" style="font-size: 0.82rem;"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                  @enderror
                </div>

                <!-- Medical Symptoms / Reason for Visit -->
                <div class="col-12 form-group mb-4">
                  <label for="message" class="font-weight-600 text-dark mb-1" style="font-size: 0.88rem;">
                    Health Symptoms / Reason for Consultation <span class="text-muted font-weight-normal">(Optional)</span>
                  </label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text bg-light border-right-0 align-items-start pt-2" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                        <i class="fa-solid fa-notes-medical text-muted"></i>
                      </span>
                    </div>
                    <textarea name="message" id="message" class="form-control border-left-0 @error('message') is-invalid @enderror" rows="3" placeholder="Describe symptoms, relevant medical background, or specific requests for the specialist..." style="border-radius: 0 10px 10px 0; border-color: #e2e8f0; font-size: 0.92rem;">{{ old('message') }}</textarea>
                  </div>
                  @error('message')
                    <div class="text-danger mt-1 font-weight-500" style="font-size: 0.82rem;"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                  @enderror
                </div>
              </div>

              <!-- Submit Button & Guarantee Note -->
              <div class="d-flex flex-column flex-md-row align-items-center justify-content-between pt-3 border-top">
                <button type="submit" class="btn px-5 py-3 font-weight-bold text-white shadow mb-3 mb-md-0" style="background-color: #00D9A5; border: none; border-radius: 30px; font-size: 1.05rem; letter-spacing: 0.5px; min-width: 240px; transition: all 0.3s ease;">
                  <i class="fa-solid fa-calendar-plus mr-2"></i> Confirm Channeling
                </button>
                <div class="text-muted d-flex align-items-center" style="font-size: 0.88rem;">
                  <i class="fa-solid fa-shield-halved mr-2 text-success" style="font-size: 1.2rem;"></i>
                  <span>Encrypted Patient Data &bull; 100% Confidential</span>
                </div>
              </div>

            </form>

          </div>
        </div>
      </div>
    </div>

  </div>
</div>