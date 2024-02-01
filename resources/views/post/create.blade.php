
<x-layouts.app>




<!--<div class="se-pre-con"></div>-->
<div class="main-content-container container-fluid px-4">
<div class="col-lg-8 mx-auto">

            <!-- Page Header -->
            <div class=" row no-gutters py-4">

            </div>
            <!-- End Page Header -->
            <!-- Default Light Table -->
            <section class="section">
           <div class="container">
            <div class="row">
              <div class="col-lg-11">
                <div class="card card-small mb-4">
                  <div class="card-header border-bottom">
                    <h6 class="m-0">Create New Post</h6>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item p-3">
                      <div class="row">
                        <div class="col">
                        <form action="/posts" method="POST" enctype="multipart/form-data">
                         @csrf
                              <div class="form-group col-md-6">
                                <label for="feFirstName">{{ __('Tiltle') }}</label>
                                <input type="text" class="form-control" id="feFirstName" placeholder="Title" name="title"
                                   value="{{ old('title') }}" required autocomplete="name" autofocus>
                       @error('title')
                         <p class="help is-danger" role="alert">
                        {{ $message }}
                       </p>
                       @enderror
                          </div>

                                <div class="form-group col-md-6">
                                <label for="feInputState">Major</label>
                                <select id="feInputState" class="form-control" name="major_id" value="{{ old('major_id') }}">
                                  <option selected>Choose...</option>
                                  @foreach ($majors as $major)
                                  <option value="{{ $major->id }}">{{$major->name}}</option>
                                  @endforeach
                                </select>
                                </div>

                           <div class="form-group col-md-6">
                     <label  for="formFile" class="form-label">Photo</label>
                    <label class="file-label">
                    <input class="form-control" type="file" id="formFile" name="featured_image_upload" accept="image/*">
            </label>
          @error('featured_image')
              <p class="help is-danger">{{ $message }}</p>
            @enderror
          </div>


          <div class="form-group ml-3">
    		        <label for="description">Content</label>
    		        <textarea rows="5" class="form-control" name="content" ></textarea>
    		    </div>

                            <div class="form-group col-md-6">

                            <button type="submit" class="btn btn-accent ">Create new post</button>
                            <button class="btn btn-accent ">Cancel</button>

                         </div>
                          </form>
                        </div>
                      </div>

                </div>
              </div>
            <!-- End Default Light Table -->
          </div>
          </div>
</div>
</section>


</x-layouts.app>
