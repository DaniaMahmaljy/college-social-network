<x-layouts.admin>
<div class="main-content-container container-fluid px-4">
            <!-- Page Header -->
            <div class="page-header row no-gutters py-4">
              <div class="col-12 col-sm-4 text-center text-sm-left mb-0">
              </div>
            </div>
            <!-- End Page Header -->
            <!-- Default Light Table -->
            <div class="row">
              <div class="col">
                <div class="card card-small mb-4">
                  <div class="card-header border-bottom">
                    <h6 class="m-0">Active Users</h6>
                  </div>
                  <div class="card-body p-0 pb-3 text-center">
                    <table class="table mb-0">
                      <thead class="bg-light">
                        <tr>
                          <th scope="col" class="border-0">#</th>
                          <th scope="col" class="border-0">Name</th>
                          <th scope="col" class="border-0">E-mail</th>
                          <th scope="col" class="border-0">Major</th>
                          <th scope="col" class="border-0">joined at</th>
                          <th scope="col" class="border-0"></th>
                        </tr>
                      </thead>
                      <tbody>
                      @php
                      $count=1;
                      @endphp
                        @foreach ($users as $user)
                        <tr>
                          <td>{{ $count }}</td>
                          <td>{{ $user->name}}</td>
                          <td>{{ $user->email }}</td>
                          <td>{{ $user->major->name ?? ''}}</td>
                          <td>{{ $user->created_at->toDateString() }}</td>
                          <td><a href="{{ route('myprofile.show', $user) }}"><button type="button" class="btn btn-sm btn-outline-primary mr-1">View</button></a></td>
                        </tr>
                        @php
                        $count = $count+1;
                        @endphp
                        @endforeach
                      </tbody>
                    </table>
                    <div class="container">
    <div class="row">
        <div class="col-md-2 mx-auto">
                    <div class="d-felx justify-content-center">
                {{ $users->links('pagination::bootstrap-4')}}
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
