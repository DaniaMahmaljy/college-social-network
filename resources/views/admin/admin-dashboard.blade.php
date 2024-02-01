<x-layouts.admin>

<div class="main-content-container container-fluid px-4">
            <!-- Page Header -->
            <div class="page-header row no-gutters py-4">
              <div class="col-12 col-sm-4 text-center text-sm-left mb-0">
              </div>
            </div>
            <!-- End Page Header -->
            <!-- Default Light Table -->
            @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
         @endif
            <div class="row">
              <div class="col">
                <div class="card card-small mb-4">
                  <div class="card-header border-bottom">
                    <h6 class="m-0">Latest Posts</h6>
                  </div>
                  <div class="card-body p-0 pb-3 text-center">
                    <table class="table mb-0">
                      <thead class="bg-light">
                        <tr>
                        <th scope="col" class="border-0">Student Name</th>
                          <th scope="col" class="border-0">Title</th>
                          <th scope="col" class="border-0">Major</th>
                          <th scope="col" class="border-0">Posted at</th>
                          <th scope="col" class="border-0"></th>
                          <th scope="col" class="border-0"></th>

                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($posts as $post)
                        <tr>
                          <td>{{$post->user->name }}</td>
                          <td>{{ $post->title }}</td>
                          <td>{{ $post->major->name }}</td>
                          <td>{{ $post->created_at->toDateString() }}</td>
                           <td><a href="{{ route('posts.show', $post) }}"><button type="button" class="btn btn-sm btn-outline-primary mr-1">View</button></a></td>
                           <form action="{{ route('posts.destroy', $post->id) }}" method="post">
                             @csrf
                            @method('DELETE')
                           <td><a href=""><button type="submit" class="mb-2 btn btn-sm btn-outline-danger mr-1">Delete</button></a></td>
                           </form>
                        </tr>
                        @endforeach
                      </tbody>
                    </table>&nbsp
                    <div class="container">
    <div class="row">
        <div class="col-md-2 mx-auto">
                    <div class="d-felx justify-content-center">
                {{ $posts->links('pagination::bootstrap-4')}}
                 </div>
</div>
</div>
</div>


                  </div>
                </div>
              </div>
            </div>
            <!-- End Default Light Table -->
            <!-- Default Dark Table -->
          </div>
</x-layouts.admin>
