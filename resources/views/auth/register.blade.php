<!DOCTYPE html>
<html lang="en">

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet"  type="text/css" href="{{url ('css/app.css') }}">


    <link href="{{url('https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css')}}" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="{{url('https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css')}}" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" id="main-stylesheet" data-version="1.1.0" href="{{url('styles/shards-dashboards.1.1.0.min.css')}}">
    <link rel="stylesheet" href="{{url('styles/extras.1.1.0.min.css')}}">
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <script type="text/javascript" src="{{url ('js/app.js') }}"></script>
    <script src="{{asset('https://code.jquery.com/jquery-3.3.1.min.js')}}" integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="{{asset('https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js')}}" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.1/Chart.min.js"></script>
    <script src="https://unpkg.com/shards-ui@latest/dist/js/shards.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sharrre/2.0.1/jquery.sharrre.min.js"></script>
    <script src="js/extras.1.1.0.min.js"></script>
    <script src="js/shards-dashboards.1.1.0.min.js"></script>
    <script src="js/app/app-blog-overview.1.1.0.js"></script>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>


</head>
<body>
  <!-- Page Header -->
  @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
  <div class="page-header row no-gutters py-4">
    <div class="col-12 col-sm-4 text-center text-sm-left mb-6"></div>
  </div>
  <!-- End Page Header -->
  <!-- Default Light Table -->
  <div class="d-flex justify-content-center">
    <div class="col-lg-8">
      <div class="card card-small mb-4">
        <div class="card-header border-bottom">
          <h6 class="m-0">Registration Request</h6>
        </div>
        <ul class="list-group list-group-flush">
          <li class="list-group-item p-3">
            <div class="row">
              <div class="col">
                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                  @csrf
                  <div class="form-group col-md-6">
                    <label for="feFirstName">{{ __('Full Name') }}</label>
                    <input type="text" class="form-control" id="feFirstName" placeholder="Full Name" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                    @error('name')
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
                    <label for="formFile" class="form-label">ID Photo (upload)</label>
                    <label class="file-label">
                      <input class="form-control" type="file" id="formFile" name="id_photo" accept="image/*">
                    </label>
                    @error('id_photo')
                    <p class="help is-danger">{{ $message }}</p>
                    @enderror
                  </div>

                  <div class="form-group col-md-6">
                    <label for="formFile" class="form-label">University Card Photo (upload)</label>
                    <label class="file-label">
                      <input class="form-control" type="file" id="formFile" name="uni_card_photo" accept="image/*">
                    </label>
                    @error('uni_card_photo')
                    <p class="help is-danger">{{ $message }}</p>
                    @enderror
                  </div>

                  <div class="form-group col-md-6">
                    <label for="feEmailAddress">{{ __('Email Address') }}</label>
                    <input type="email" class="form-control" id="feEmailAddress" placeholder="Email Address" name="email" value="{{ old('email') }}" required autocomplete="email">
                    @error('email')
                    <p class="help is-danger" role="alert">
                      {{ $message }}
                    </p>
                    @enderror
                  </div>

                  <div class="form-group col-md-6">
                    <label for="fePassword">{{ __('Password') }}</label>
                    <input type="password" class="form-control" id="fePassword" placeholder="Password" name="password" required autocomplete="new-password">
                    @error('password')
                    <p class="help is-danger" role="alert">
                      {{ $message }}
                    </p>
                    @enderror
                  </div>

                  <div class="form-group col-md-6">
                    <label for="fePasswordConfirmation">{{ __('Confirm Password') }}</label>
                    <input type="password" class="form-control" id="fePasswordConfirmation" placeholder="Confirm Password" name="password_confirmation" required autocomplete="new-password">
                  </div>

                  <div class="form-group col-md-12">
                    <button type="submit" class="btn btn-accent">{{ __('Register') }}</button>
                  </div>
                </form>
              </div>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
  <!-- End Default Light Table -->
</body>
</html>
