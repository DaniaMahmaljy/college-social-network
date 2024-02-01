<main class="main-content col-lg-10 col-md-9 col-sm-12 p-0 offset-lg-2 offset-md-3">
          <div class="main-navbar sticky-top bg-white">
<nav class="navbar align-items-stretch navbar-light flex-md-nowrap p-0">
<form action="{{ route('search') }}" method="GET" class="main-navbar__search w-100 d-none d-md-flex d-lg-flex">
  <div class="input-group input-group-seamless ml-3">
    <div class="input-group-prepend">
      <div class="input-group-text">
      </div>
    </div>
    <input class="navbar-search form-control" type="text" placeholder="Search for something..." aria-label="Search" name="search"  style="border:0; outline:none;">
  </div>
  <button class="btn btn-search ml-3" type="submit">
    <i class="fas fa-search"></i>
  </button>
</form>
              <ul class="navbar-nav border-left flex-row ">
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle text-nowrap px-3" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                    @auth
                    <img class="user-avatar rounded-circle mr-2" src="{{ Chatify::getUserWithAvatar($user)->avatar }}" alt="User Avatar">
                    <span class="d-none d-md-inline-block">{{ Auth::user()->name }}</span>
                  </a>
                  @endauth
                  <div class="dropdown-menu dropdown-menu-small">
                    <a class="dropdown-item" href="{{ route('myprofile.show',$user) }}">
                      <i class="material-icons">&#xE7FD;</i> Profile</a>
                    <a class="dropdown-item" href="{{ route('myprofile.edit', $user)}}">
                      <i class="material-icons">settings</i> Settings</a>
                    <a class="dropdown-item" href="{{ route('posts.create') }}">
                      <i class="material-icons">note_add</i> Add New Post</a>
                    <div class="dropdown-divider"></div>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST">
    @csrf
    <a class="dropdown-item text-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="material-icons text-danger">&#xE879;</i> Logout
    </a>
</form>
                  </div>
                </li>
              </ul>
              <nav class="nav">
                <a href="#" class="nav-link nav-link-icon toggle-sidebar d-md-inline d-lg-none text-center border-left" data-toggle="collapse" data-target=".header-navbar" aria-expanded="false" aria-controls="header-navbar">
                  <i class="material-icons">&#xE5D2;</i>
                </a>
              </nav>
            </nav>
          </div>
