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
                    <h6 class="m-0">Request Details</h6>
                  </div>
                  <div class="card-body p-0 pb-3 text-center">
                    <table class="table mb-0">
                      <tbody>

                          <tr>
                           <td>Name</td>
                          <td>{{ $user->name}}</td>
                          </tr>
                          <tr>
                          <td>E-mail</td>
                          <td>{{ $user->email }}</td>
                          </tr>
                          <tr>
                          <td>Major</td>
                          <td>{{ $user->major->name ?? ''}}</td>
                          </tr>
                          <tr>
                          <td>ID</td>
                          <td><img src = "{{ asset('users-images/' . $user->id_photo)}}" class="d-inline-block align-top mr-1" style="width: 300px; height: auto;"></td>
                        </tr>
                        <td>University Card</td>
                          <td><img src = "{{ asset('users-images/' . $user->uni_card_photo)}}" class="d-inline-block align-top mr-1" style="width: 300px; height: auto;"></td>
                        </tr>

                      </tbody>
                    </table>&nbsp

                    <form action="/accept/{{ $user->id }}" method="GET" enctype="multipart/form-data">
                     @csrf
                     <div class="col-sm-5">

                         </div>


                         <div class="col-md-2 mx-auto">
  <div class="d-flex justify-content-center">
    <button type="submit" class="mb-2 btn btn-primary mr-4">Approve</button>
    <button type="button" class="mb-2 btn btn-secondary mr-2">Cancel</button>
  </div>
</div>
                     </from>

                  </div>
                </div>
              </div>
            </div>
            <!-- End Default Light Table -->
            <!-- Default Dark Table -->
          </div>
</x-layouts.admin>
