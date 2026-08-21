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
            <h3 class="page-title text-white"> Patient Appointments </h3>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent p-0 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('home') }}" class="text-muted">Dashboard</a></li>
                <li class="breadcrumb-item active text-primary" aria-current="page">Appointments List</li>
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

          <div class="row">
            <div class="col-12 grid-margin stretch-card">
              <div class="card shadow-sm border-0">
                <div class="card-body">
                  <h4 class="card-title text-primary">All Booked Appointments</h4>
                  <p class="card-description text-muted">Review, approve, or cancel patient bookings and send direct email updates.</p>
                  
                  <div class="table-responsive">
                    <table class="table table-dark table-hover text-white align-middle">
                      <thead>
                        <tr class="text-muted font-weight-bold">
                          <th>#</th>
                          <th>Patient Name</th>
                          <th>Email</th>
                          <th>Phone</th>
                          <th>Doctor</th>
                          <th>Date</th>
                          <th>Message</th>
                          <th>Status</th>
                          <th class="text-center">Manage</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($data as $index => $appoint)
                          <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="font-weight-bold">{{ $appoint->name }}</td>
                            <td>{{ $appoint->email }}</td>
                            <td>{{ $appoint->phone }}</td>
                            <td>
                              <span class="badge badge-outline-info">{{ $appoint->doctor }}</span>
                            </td>
                            <td>{{ $appoint->date }}</td>
                            <td style="max-width: 200px; white-space: normal;">{{ $appoint->message ?? 'No note provided' }}</td>
                            <td>
                              @if($appoint->status == 'approved')
                                <span class="badge badge-success">Approved</span>
                              @elseif($appoint->status == 'canceled')
                                <span class="badge badge-danger">Canceled</span>
                              @else
                                <span class="badge badge-warning">In Progress</span>
                              @endif
                            </td>
                            <td class="text-center">
                              <div class="btn-group" role="group">
                                @if($appoint->status !== 'approved')
                                  <a class="btn btn-sm btn-outline-success" href="{{ url('approved', $appoint->id) }}" title="Approve Appointment">
                                    <i class="mdi mdi-check"></i> Approve
                                  </a>
                                @endif

                                @if($appoint->status !== 'canceled')
                                  <a class="btn btn-sm btn-outline-danger" href="{{ url('canceled', $appoint->id) }}" onclick="return confirm('Cancel this appointment?')" title="Cancel Appointment">
                                    <i class="mdi mdi-close"></i> Cancel
                                  </a>
                                @endif

                                <a class="btn btn-sm btn-outline-primary" href="{{ url('emailview', $appoint->id) }}" title="Send Email Notification">
                                  <i class="mdi mdi-email-send"></i> Email
                                </a>
                              </div>
                            </td>
                          </tr>
                        @empty
                          <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                              <i class="mdi mdi-calendar-blank text-muted font-weight-normal" style="font-size: 2rem;"></i>
                              <p class="mt-2 mb-0">No appointment requests found.</p>
                            </td>
                          </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>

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