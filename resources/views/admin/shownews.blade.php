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
              <h3 class="page-title text-white"> Hospital News & Articles </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-0">
                  <li class="breadcrumb-item"><a href="{{ url('home') }}" class="text-muted">Dashboard</a></li>
                  <li class="breadcrumb-item active text-primary" aria-current="page">News List</li>
                </ol>
              </nav>
            </div>
            <a href="{{ url('add_news') }}" class="btn btn-success">
              <i class="mdi mdi-plus mr-1"></i> Add New Article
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
                  <h4 class="card-title text-primary">All Published News</h4>
                  <p class="card-description text-muted">Manage published blog posts, medical news, and patient guidance articles.</p>
                  
                  <div class="table-responsive">
                    <table class="table table-dark table-hover text-white align-middle">
                      <thead>
                        <tr class="text-muted font-weight-bold">
                          <th>#</th>
                          <th>Thumbnail</th>
                          <th>Title</th>
                          <th>Category</th>
                          <th>Author</th>
                          <th>Date</th>
                          <th class="text-center">Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($Ndata as $index => $news)
                          <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                              @if($news->Himage)
                                <img src="newsimage/{{ $news->Himage }}" alt="{{ $news->title }}" class="rounded" style="width: 50px; height: 38px; object-fit: cover;">
                              @else
                                <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 38px;">
                                  <i class="mdi mdi-image text-muted"></i>
                                </div>
                              @endif
                            </td>
                            <td class="font-weight-bold" style="max-width: 250px; white-space: normal;">{{ $news->title }}</td>
                            <td>
                              <span class="badge badge-outline-success">{{ $news->category }}</span>
                            </td>
                            <td>{{ $news->adder }}</td>
                            <td>{{ $news->date }}</td>
                            <td class="text-center">
                              <a href="{{ url('updatenews', $news->id) }}" class="btn btn-sm btn-outline-info mr-1" title="Edit Article">
                                <i class="mdi mdi-pencil"></i> Edit
                              </a>
                              <a href="{{ url('deletenews', $news->id) }}" onclick="return confirm('Are you sure you want to delete this article?')" class="btn btn-sm btn-outline-danger" title="Delete Article">
                                <i class="mdi mdi-delete"></i> Delete
                              </a>
                            </td>
                          </tr>
                        @empty
                          <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                              <i class="mdi mdi-newspaper text-muted font-weight-normal" style="font-size: 2rem;"></i>
                              <p class="mt-2 mb-0">No news articles found. Click "Add New Article" to publish.</p>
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