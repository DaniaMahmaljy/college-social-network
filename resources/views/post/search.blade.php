<x-layouts.auth>
@if($posts->isNotEmpty())

<section>


								</aside>
							</div><!-- sidebar -->
							<div class="col-lg-6">
								<!-- add post new box -->

                                @foreach ($posts as $post)

								  <div class="central-meta item">
									<div class="user-post">
										<div class="friend-info">

											<figure>
                                            @if ($post->user->image)
                                                <img src="{{ asset('storage/' . $post->user->image) }}" alt="Profile Image" width="64" height="64">
                                                  @else
                                             <img src="{{ asset('storage/images/avatar.png') }}" alt="Profile Image" width="64" height="64">
                                                    @endif

											</figure>
											<div class="friend-name">
												<ins><a href="{{ route('myprofile.show', $post->user->id) }}" title="">{{ $post->user->name }}</a></ins>

												<span>{{ $post->created_at }}</span>
											</div>
                                            <div class="description" style="display: flex;flex-direction: column; align-items: flex-start;">
                                            <div class="title-container" style= "display: flex; justify-content: space-between; align-items: center; width: 100%;">

                                                   <div class="pos" style ="flex-grow: 1;">
                                                  <h4>{{ $post->title }}</h4>
                                                  </div>
                                             <div class="major-name" style="margin-left: 10px;">
                                                 <p class= "card-post__category badge badge-pill badge-info">{{$post->major->name}}</p>
                                                </div>
                                                </div>
                                                  <p>
                                                  {!!$post->content!!}</p>
                                               </div>
											      <div class="post-meta">
												<img src="{{ $post->featured_image }}" alt="">
												<div class="we-video-info">

												</div>

											</div>
									     	</div>

									 	      <div class="coment-area">
											<ul class="we-comet">
												<li>
                                                @include('post.partials.replies', ['comments' => $post->comments, 'post_id' => $post->id])
                                                <li>
                                                 </li>
                                                <li class="post-comment">
													<div class="comet-avatar">
                                                    @if ($user->image)
                                      <img src="{{ asset('storage/' . $post->user->image) }}" alt="Profile Image">
                                         @else
                                      <img src="{{ asset('storage/images/avatar.png') }}" alt="Profile Image">
                                                @endif													</div>
													<div class="post-comt-box">
														<form method="post" action="{{ route('comment.add') }}">
                                                        @csrf
															<textarea placeholder="Post your comment" name="comment"></textarea>&nbsp
                                                            <input type="hidden" name="post_id" value="{{ $post->id }}" />

															<div class="add-smiles">
																<span class="em em-expressionless" title="add icon"></span>
															</div>
															<div class="">

															</div>
                                                            <div class="d-flex justify-content-center">

															<input type="submit" class="btn btn-primary btn-sm rounded-0 px-3 py-1 mx-auto"  value="Add Comment"/>
														</form>
                                                       </div>
													</div>
												</li>
											</ul>
										</div>
									</div>
								</div>

                                @endforeach

								</div>

							</div><!-- centerl meta -->
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<footer>
		<div class="container">
			<div class="row">
				<div class="col-lg-4 col-md-4">
					<div class="widget">
						<div class="foot-logo">
							<div class="logo">
								<a href="index-2.html" title=""><img src="images/logo.png" alt=""></a>
							</div>
							<p>
								The trio took this simple idea and built it into the world’s leading carpooling platform.
							</p>
						</div>
						<ul class="location">
							<li>
								<i class="ti-map-alt"></i>
								<p>33 new montgomery st.750 san francisco, CA USA 94105.</p>
							</li>
							<li>
								<i class="ti-mobile"></i>
								<p>+1-56-346 345</p>
							</li>
						</ul>
					</div>
				</div>
				<div class="col-lg-2 col-md-4">
					<div class="widget">
						<div class="widget-title"><h4>follow</h4></div>
						<ul class="list-style">
							<li><i class="fa fa-facebook-square"></i> <a href="https://web.facebook.com/shopcircut/" title="">facebook</a></li>
							<li><i class="fa fa-twitter-square"></i><a href="https://twitter.com/login?lang=en" title="">twitter</a></li>
							<li><i class="fa fa-instagram"></i><a href="https://www.instagram.com/?hl=en" title="">instagram</a></li>
							<li><i class="fa fa-google-plus-square"></i> <a href="https://plus.google.com/discover" title="">Google+</a></li>
							<li><i class="fa fa-pinterest-square"></i> <a href="https://www.pinterest.com/" title="">Pintrest</a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-2 col-md-4">
					<div class="widget">
						<div class="widget-title"><h4>Navigate</h4></div>
						<ul class="list-style">
							<li><a href="about.html" title="">about us</a></li>
							<li><a href="contact.html" title="">contact us</a></li>
							<li><a href="terms.html" title="">terms & Conditions</a></li>
							<li><a href="#" title="">RSS syndication</a></li>
							<li><a href="sitemap.html" title="">Sitemap</a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-2 col-md-4">
					<div class="widget">
						<div class="widget-title"><h4>useful links</h4></div>
						<ul class="list-style">
							<li><a href="#" title="">leasing</a></li>
							<li><a href="#" title="">submit route</a></li>
							<li><a href="#" title="">how does it work?</a></li>
							<li><a href="#" title="">agent listings</a></li>
							<li><a href="#" title="">view All</a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-2 col-md-4">
					<div class="widget">
						<div class="widget-title"><h4>download apps</h4></div>
						<ul class="colla-apps">
							<li><a href="https://play.google.com/store?hl=en" title=""><i class="fa fa-android"></i>android</a></li>
							<li><a href="https://www.apple.com/lae/ios/app-store/" title=""><i class="ti-apple"></i>iPhone</a></li>
							<li><a href="https://www.microsoft.com/store/apps" title=""><i class="fa fa-windows"></i>Windows</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</footer><!-- footer -->
	<div class="bottombar">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<span class="copyright"><a target="_blank" href="https://www.templateshub.net">Templates Hub</a></span>
					<i><img src="images/credit-cards.png" alt=""></i>
				</div>
			</div>
		</div>
	</div>
</div>
	<div class="side-panel">
			<h4 class="panel-title">General Setting</h4>
			<form method="post">
				<div class="setting-row">
					<span>use night mode</span>
					<input type="checkbox" id="nightmode1"/>
					<label for="nightmode1" data-on-label="ON" data-off-label="OFF"></label>
				</div>
				<div class="setting-row">
					<span>Notifications</span>
					<input type="checkbox" id="switch22" />
					<label for="switch22" data-on-label="ON" data-off-label="OFF"></label>
				</div>
				<div class="setting-row">
					<span>Notification sound</span>
					<input type="checkbox" id="switch33" />
					<label for="switch33" data-on-label="ON" data-off-label="OFF"></label>
				</div>
				<div class="setting-row">
					<span>My profile</span>
					<input type="checkbox" id="switch44" />
					<label for="switch44" data-on-label="ON" data-off-label="OFF"></label>
				</div>
				<div class="setting-row">
					<span>Show profile</span>
					<input type="checkbox" id="switch55" />
					<label for="switch55" data-on-label="ON" data-off-label="OFF"></label>
				</div>
			</form>
			<h4 class="panel-title">Account Setting</h4>
			<form method="post">
				<div class="setting-row">
					<span>Sub users</span>
					<input type="checkbox" id="switch66" />
					<label for="switch66" data-on-label="ON" data-off-label="OFF"></label>
				</div>
				<div class="setting-row">
					<span>personal account</span>
					<input type="checkbox" id="switch77" />
					<label for="switch77" data-on-label="ON" data-off-label="OFF"></label>
				</div>
				<div class="setting-row">
					<span>Business account</span>
					<input type="checkbox" id="switch88" />
					<label for="switch88" data-on-label="ON" data-off-label="OFF"></label>
				</div>
				<div class="setting-row">
					<span>Show me online</span>
					<input type="checkbox" id="switch99" />
					<label for="switch99" data-on-label="ON" data-off-label="OFF"></label>
				</div>
				<div class="setting-row">
					<span>Delete history</span>
					<input type="checkbox" id="switch101" />
					<label for="switch101" data-on-label="ON" data-off-label="OFF"></label>
				</div>
				<div class="setting-row">
					<span>Expose author name</span>
					<input type="checkbox" id="switch111" />
					<label for="switch111" data-on-label="ON" data-off-label="OFF"></label>
				</div>
			</form>
		</div><!-- side panel -->

        @else
    <div>
        <h2>No posts found</h2>
    </div>
@endif
                                                </x-layouts.auth>
