<section>
		<div class="gap gray-bg">
			<div class="container-fluid">
				<div class="row">
					<div class="col-lg-12">
						<div class="row" id="page-contents">
							<div class="col-lg-3">
								<aside class="sidebar static">
									<div class="widget">
										<h4 class="widget-title">Shortcuts</h4>
										<ul class="naves">
											<li>
												<i class="far fa-file"></i>
												<a href="{{ route('home') }}" title="">News feed</a>
											</li>
											<li>
												<i class="fas fa-inbox"></i>
												<a href="{{ route('myuni') }}" title="">Inbox</a>
											</li>
											<li>
												<i class="fas fa-bullhorn"></i>
												<a href="{{ route('news.index')}}" title="">News</a>
											</li>
											<li>
												<i class="far fa-sticky-note"></i>
												<a href="{{ route('myprofile.show', $user)}}" title="">My Posts</a>
											</li>
											<li>
												<i class="fas fa-cog"></i>
												<a href="{{ route('myprofile.edit', $user)}}" title="">Settings</a>
											</li>

											<li>
                                                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                                    @csrf
                                                  <i class="fas fa-sign-out-alt"></i>
                                                  <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                  Logout
                                                     </a>
                                                      </form>
											</li>
										</ul>
									</div><!-- Shortcuts -->
