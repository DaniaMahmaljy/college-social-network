<x-layouts.admin>
<div class="main-content-container container-fluid px-4">
            <!-- Page Header -->
            <div class="page-header row no-gutters py-4">
              <div class="col-12 col-sm-4 text-center text-sm-left mb-6">
              </div>
            </div>
            <!-- End Page Header -->
            <!-- Default Light Table -->
            @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
         @endif
              <div class="col-lg-8">
                <div class="card card-small mb-4">
                  <div class="card-header border-bottom">
                    <h6 class="m-0">Add New Major</h6>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item p-3">
                      <div class="row">
                        <div class="col">
                        <form action="/majors/store" method="POST" enctype="multipart/form-data">
                         @csrf
                              <div class="form-group ">
                                <label for="feFirstName">{{ __('Name') }}</label>
                                <input type="text" class="form-control" id="feFirstName" placeholder="Add major name..." name="name"
                                   value="{{ old('title') }}" required autocomplete="name" autofocus>
                       @error('title')
                         <p class="help is-danger" role="alert">
                        {{ $message }}
                       </p>
                       @enderror
                          </div>
                            <div class="form-group col-md-6">
                            <button type="submit" class="btn btn-accent ">Add</button>
                         </div>
                          </form>
                        </div>
                      </div>
                </div>
              </div>
            <!-- End Default Light Table -->
          </div>
</x-layouts.admin>
