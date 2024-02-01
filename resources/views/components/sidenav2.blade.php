
<!--<div class="se-pre-con"></div>-->
<div class="theme-layout">

	<div class="responsive-header">
		<div class="mh-head first Sticky">
			<span class="mh-btns-left">
				<a class="" href="#menu"><i class="fa fa-align-justify"></i></a>
			</span>
			<span class="mh-text">
				<a href="" title="{{ route('home') }}"><img src="/images/logo.png" alt=""></a>
			</span>
			<span class="mh-btns-right">
				<a class="fa fa-sliders" href="#shoppingbag"></a>
			</span>
		</div>
		<div class="mh-head second">
			<form class="mh-form">
				<input placeholder="search" />
				<a href="#/" class="fa fa-search"></a>
			</form>
		</div>
		<nav id="menu" class="res-menu">
			<ul>
				<li><span>Home</span>

				</li>
				<li><span>Add New Post</span>

				</li>
				<li><span>My Profile</span>

				</li>
				<li><span>Messages</span>
				</li>
		</nav>

	</div><!-- responsive header -->

	<div class="topbar stick">
		<div class="logo">
			<a title="" href="{{ route('home') }}"><img src="/images/logo.png" alt="" width="120" height="50"></a>
		</div>

		<div class="top-area">
			<ul class="main-menu">
				<li>
					<a href="{{ route('home') }}" title="">Home</a>

				</li>
				<li>
					<a href="{{ route('posts.create') }}" title="">Add New Post</a>

				</li>
				<li>
					<a href="{{ route('myprofile.show', $user)}}" title="">My Profile</a>

				</li>
				<li>
					<a href="{{ route('myuni') }}" title="">Messages</a>

				</li>
                @if (auth()->check() && auth()->user()->type == 1)
                <li>
					<a href="{{ route('dash') }}" title="">Dashboard</a>

				</li>
                @endif



			</ul>
			<ul class="setting-area mr-5">
				<li>
					<a href="#" title="Home" data-ripple=""><i class="fa fa-search"></i></a>
					<div class="searched">
						<form action="{{ route('search') }}" method="GET" class="form-search">
							<input type="text" placeholder="Search Posts" name="search">
							<button data-ripple type="submit"><i class="fa fa-search" ></i></button>
						</form>
					</div>
				</li>
			</ul>



			<div class="user-img">
				<img src="" alt="">
				<span></span>

			</div>
		</div>
	</div><!-- topbar -->
