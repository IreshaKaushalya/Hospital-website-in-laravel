<div class="main-panel">
  <div class="content-wrapper">
    
    <!-- Welcome Header Banner -->
    <div class="row mb-4">
      <div class="col-12 grid-margin stretch-card">
        <div class="card bg-gradient-dark border-0 shadow-sm">
          <div class="card-body py-4 px-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between">
              <div>
                <h3 class="mb-1 text-white font-weight-bold">
                  Welcome back, {{ Auth::user()->name }}! 👋
                </h3>
                <p class="mb-0 text-muted">
                  Here is the latest summary of your hospital operations and patient activities today.
                </p>
              </div>
              <div class="mt-3 mt-md-0">
                <a href="{{ url('add_doctor_view') }}" class="btn btn-success mr-2">
                  <i class="mdi mdi-account-plus mr-1"></i> Add Doctor
                </a>
                <a href="{{ url('showappointment') }}" class="btn btn-primary">
                  <i class="mdi mdi-calendar-check mr-1"></i> Appointments
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 4 Statistic Overview Cards -->
    <div class="row">
      <!-- Total Doctors -->
      <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <div class="row">
              <div class="col-9">
                <div class="d-flex align-items-center align-self-start">
                  <h3 class="mb-0 text-white font-weight-bold">{{ $totalDoctors ?? 0 }}</h3>
                </div>
              </div>
              <div class="col-3">
                <div class="icon icon-box-success">
                  <span class="mdi mdi-doctor icon-item"></span>
                </div>
              </div>
            </div>
            <h6 class="text-muted font-weight-normal mt-2 mb-0">Total Doctors</h6>
          </div>
        </div>
      </div>

      <!-- Total Appointments -->
      <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <div class="row">
              <div class="col-9">
                <div class="d-flex align-items-center align-self-start">
                  <h3 class="mb-0 text-white font-weight-bold">{{ $totalAppointments ?? 0 }}</h3>
                </div>
              </div>
              <div class="col-3">
                <div class="icon icon-box-info">
                  <span class="mdi mdi-calendar-check icon-item"></span>
                </div>
              </div>
            </div>
            <h6 class="text-muted font-weight-normal mt-2 mb-0">Total Appointments</h6>
          </div>
        </div>
      </div>

      <!-- Pending Appointments -->
      <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <div class="row">
              <div class="col-9">
                <div class="d-flex align-items-center align-self-start">
                  <h3 class="mb-0 text-white font-weight-bold">{{ $pendingAppointments ?? 0 }}</h3>
                </div>
              </div>
              <div class="col-3">
                <div class="icon icon-box-warning">
                  <span class="mdi mdi-clock-outline icon-item"></span>
                </div>
              </div>
            </div>
            <h6 class="text-muted font-weight-normal mt-2 mb-0">Pending Appointments</h6>
          </div>
        </div>
      </div>

      <!-- Total Prescriptions -->
      <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <div class="row">
              <div class="col-9">
                <div class="d-flex align-items-center align-self-start">
                  <h3 class="mb-0 text-white font-weight-bold">{{ $totalPrescriptions ?? 0 }}</h3>
                </div>
              </div>
              <div class="col-3">
                <div class="icon icon-box-danger">
                  <span class="mdi mdi-file-document-box icon-item"></span>
                </div>
              </div>
            </div>
            <h6 class="text-muted font-weight-normal mt-2 mb-0">Issued Prescriptions</h6>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Appointments & Doctors Row -->
    <div class="row">
      <!-- Recent Appointments -->
      <div class="col-12 col-xl-8 grid-margin stretch-card">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h4 class="card-title text-primary mb-0">Recent Appointment Bookings</h4>
              <a href="{{ url('showappointment') }}" class="text-muted text-small">View All</a>
            </div>
            
            <div class="table-responsive">
              <table class="table table-dark table-hover text-white align-middle">
                <thead>
                  <tr class="text-muted">
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-center">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @if(isset($recentAppointments) && count($recentAppointments) > 0)
                    @foreach($recentAppointments as $app)
                      <tr>
                        <td>
                          <div class="font-weight-bold">{{ $app->name }}</div>
                          <small class="text-muted">{{ $app->phone }}</small>
                        </td>
                        <td>
                          <span class="badge badge-outline-info">{{ $app->doctor }}</span>
                        </td>
                        <td>{{ $app->date }}</td>
                        <td>
                          @if($app->status == 'approved')
                            <span class="badge badge-success">Approved</span>
                          @elseif($app->status == 'canceled')
                            <span class="badge badge-danger">Canceled</span>
                          @else
                            <span class="badge badge-warning">In Progress</span>
                          @endif
                        </td>
                        <td class="text-center">
                          @if($app->status !== 'approved')
                            <a href="{{ url('approved', $app->id) }}" class="btn btn-sm btn-outline-success mr-1" title="Approve">
                              <i class="mdi mdi-check"></i>
                            </a>
                          @endif
                          @if($app->status !== 'canceled')
                            <a href="{{ url('canceled', $app->id) }}" onclick="return confirm('Cancel appointment?')" class="btn btn-sm btn-outline-danger" title="Cancel">
                              <i class="mdi mdi-close"></i>
                            </a>
                          @endif
                        </td>
                      </tr>
                    @endforeach
                  @else
                    <tr>
                      <td colspan="5" class="text-center py-4 text-muted">
                        No appointments booked yet.
                      </td>
                    </tr>
                  @endif
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Doctors -->
      <div class="col-12 col-xl-4 grid-margin stretch-card">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h4 class="card-title text-primary mb-0">Active Doctors</h4>
              <a href="{{ url('showdoctor') }}" class="text-muted text-small">View All</a>
            </div>

            @if(isset($doctors) && count($doctors) > 0)
              <div class="preview-list">
                @foreach($doctors as $doc)
                  <div class="preview-item border-bottom border-secondary py-3">
                    <div class="preview-thumbnail">
                      @if($doc->image)
                        <img src="doctorimage/{{ $doc->image }}" alt="{{ $doc->name }}" class="rounded-circle" style="width: 42px; height: 42px; object-fit: cover;">
                      @else
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                          <i class="mdi mdi-account text-muted"></i>
                        </div>
                      @endif
                    </div>
                    <div class="preview-item-content d-sm-flex flex-grow">
                      <div class="flex-grow">
                        <h6 class="preview-subject text-white mb-1">{{ $doc->name }}</h6>
                        <p class="text-muted mb-0 text-small">{{ $doc->speciality }} &bull; {{ $doc->room }}</p>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            @else
              <p class="text-muted text-center py-4">No doctors registered yet.</p>
            @endif
          </div>
        </div>
      </div>
    </div>

  </div>
  
  <!-- Footer -->
  <footer class="footer">
    <div class="d-sm-flex justify-content-center justify-content-sm-between">
      <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">&copy; {{ date('Y') }} One-Health Hospital. All rights reserved.</span>
    </div>
  </footer>
</div>