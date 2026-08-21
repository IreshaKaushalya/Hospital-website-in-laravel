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
          
          <div class="page-header d-flex justify-content-between align-items-center mb-4">
            <div>
              <h3 class="page-title text-white"> Patient Prescriptions </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-0">
                  <li class="breadcrumb-item"><a href="{{ url('home') }}" class="text-muted">Dashboard</a></li>
                  <li class="breadcrumb-item active text-primary" aria-current="page">Prescriptions List</li>
                </ol>
              </nav>
            </div>
            <a href="{{ url('add_prescription_view') }}" class="btn btn-success">
              <i class="mdi mdi-plus mr-1"></i> Add New Prescription
            </a>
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
                  <h4 class="card-title text-primary">Prescription History</h4>
                  <p class="card-description text-muted">All issued patient prescriptions, medications, and diagnosis records.</p>
                  
                  <div class="table-responsive">
                    <table class="table table-dark table-hover text-white align-middle">
                      <thead>
                        <tr class="text-muted font-weight-bold">
                          <th>#</th>
                          <th>Date</th>
                          <th>NIC</th>
                          <th>Patient Name</th>
                          <th>Age</th>
                          <th>Disease</th>
                          <th>Prescribed Medicine</th>
                          <th class="text-center">Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($data as $index => $prescription)
                          <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $prescription->date }}</td>
                            <td><span class="badge badge-outline-secondary">{{ $prescription->nic }}</span></td>
                            <td class="font-weight-bold">{{ $prescription->name }}</td>
                            <td>{{ $prescription->Age }} yrs</td>
                            <td><span class="badge badge-outline-warning">{{ $prescription->disease }}</span></td>
                            <td style="max-width: 250px; white-space: pre-line;">{{ $prescription->medicine }}</td>
                            <td class="text-center">
                              <a href="{{ url('updatePrescription', $prescription->id) }}" class="btn btn-sm btn-outline-info" title="Edit Prescription">
                                <i class="mdi mdi-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                        @empty
                          <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                              <i class="mdi mdi-file-document-box-remove text-muted font-weight-normal" style="font-size: 2rem;"></i>
                              <p class="mt-2 mb-0">No prescription records found.</p>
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