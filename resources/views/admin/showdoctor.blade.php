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
              <h3 class="page-title text-white"> All Registered Doctors </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-0">
                  <li class="breadcrumb-item"><a href="{{ url('home') }}" class="text-muted">Dashboard</a></li>
                  <li class="breadcrumb-item active text-primary" aria-current="page">Doctors List</li>
                </ol>
              </nav>
            </div>
            <a href="{{ url('add_doctor_view') }}" class="btn btn-success">
              <i class="mdi mdi-plus mr-1"></i> Add New Doctor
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
                  <h4 class="card-title text-primary">Doctor Directory</h4>
                  <p class="card-description text-muted">Manage hospital doctors, consultation rooms, and contact numbers.</p>
                  
                  <div class="table-responsive">
                    <table class="table table-dark table-hover text-white align-middle">
                      <thead>
                        <tr class="text-muted font-weight-bold">
                          <th>#</th>
                          <th>Photo</th>
                          <th>Doctor Name</th>
                          <th>Phone</th>
                          <th>Speciality</th>
                          <th>Room</th>
                          <th class="text-center">Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($data as $index => $doctor)
                          <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                              @if($doctor->image)
                                <img src="doctorimage/{{ $doctor->image }}" alt="{{ $doctor->name }}" class="rounded-circle" style="width: 44px; height: 44px; object-fit: cover;">
                              @else
                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                  <i class="mdi mdi-account text-muted"></i>
                                </div>
                              @endif
                            </td>
                            <td class="font-weight-bold">{{ $doctor->name }}</td>
                            <td>{{ $doctor->number }}</td>
                            <td>
                              <span class="badge badge-outline-primary">{{ $doctor->speciality }}</span>
                            </td>
                            <td>{{ $doctor->room }}</td>
                            <td class="text-center">
                              <a href="{{ url('updatedoctor', $doctor->id) }}" class="btn btn-sm btn-outline-info mr-1" title="Edit Doctor">
                                <i class="mdi mdi-pencil"></i> Edit
                              </a>
                              <a href="{{ url('deletedoctor', $doctor->id) }}" onclick="return confirm('Are you sure you want to delete this doctor?')" class="btn btn-sm btn-outline-danger" title="Delete Doctor">
                                <i class="mdi mdi-delete"></i> Delete
                              </a>
                            </td>
                          </tr>
                        @empty
                          <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                              <i class="mdi mdi-account-off text-muted font-weight-normal" style="font-size: 2rem;"></i>
                              <p class="mt-2 mb-0">No doctors found in the database. Click "Add New Doctor" to get started.</p>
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