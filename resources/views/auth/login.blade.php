<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <title>{{ config('app.name') }}</title>
    <link rel="icon" href="images/fav.png" type="image/png" sizes="16x16">

    <link rel="stylesheet" href="css/main.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/color.css">
    <link rel="stylesheet" href="css/responsive.css">

</head>
<body>
<!--<div class="se-pre-con"></div>-->
<div class="theme-layout">
	<div class="container-fluid pdng0">
		<div class="row merged">
			<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
				<div class="land-featurearea">
					<div class="land-meta">
						<h1>MyUni</h1>
						<p>
						</p>
						<div class="friend-logo">
							<span><img src="images/login.png" alt=""></span>
						</div>
                        <a href="{{ route('news.index') }}" title="" class="folow-me">University News</a>

					</div>
				</div>
			</div>
			<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
				<div class="login-reg-bg">
					<div class="log-reg-area sign">
						<h2 class="log-title">Login</h2>
							<p>
							</p>
                            <form method="POST" action="{{ route('login') }}">
                             @csrf
                            <div class="form-group">
							  <input type="email" id="input" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus/>
							  <label class="control-label" for="email">{{ __('E-Mail Address') }}</label><i class="mtrl-select"></i>
                              @error('email')
                     <p role="alert">
                       {{ $message }}
                          </p>
                           @enderror
							</div>
							<div class="form-group">
							  <input type="password" name="password" required autocomplete="current-password"/>
							  <label class="control-label" for="password">{{ __('Password') }}</label><i class="mtrl-select"></i>
                              @error('password')
                        <p class="help is-danger" role="alert">
                          {{ $message }}
                             </p>
                           @enderror
							</div>
							<div class="checkbox">
							  <label for="check-box">Remember me
								<input type="checkbox" checked="checked"/><i class="check-box"></i>{{ old('remember') ? 'checked' : '' }}
							  </label>
							</div>
                            @if (Route::has('password.request'))
							<a href="{{ route('password.request') }}" title="" class="forgot-pwd">{{ __('Forgot Your Password?') }}</a>
                            @endif
							<div class="submit-btns">
                            <button class="mtr-btn signin" type="submit"><span>{{ __('Login') }}</span></button>
                           <a href="{{ route('register') }}"> <button class="mtr-btn" type="button"><span>{{ __('Register') }}</span></button></a>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

	<script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="js/main.min.js"></script>
	<script src="js/script.js"></script>

</body>

</html>
