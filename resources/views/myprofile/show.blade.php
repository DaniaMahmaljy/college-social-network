<x-layouts.auth>

<section>


								</aside>
							</div><!-- sidebar -->
							<div class="col-lg-5">
								<!-- add post new box -->
                                @if (count($posts)==0)
                                   <div>
                              <div class="central-meta item">
                              @if (($user->id)!= ($userId))

                         <strong>{{ $user->name }} hasn't made any posts yet !</strong>
                          @else <strong> You haven't made any posts yet !</strong>
                              @endif
                               </div>
                                  </div>
                                  @else
								<div class="">
                                  @foreach ($posts as $post)
								  <div class="central-meta item">
									<div class="user-post">
										<div class="friend-info">

											<figure>
                                            @if ($user->image)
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
                                                   <h4> <a style="color: inherit;" href="{{ route('posts.show', $post) }}">{{ $post->title }} </a></h4>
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
                                @endif

							</div><!-- centerl meta -->
							<div class="col-lg-4">
								<aside class="sidebar static">




									<div class="widget">
										<h4 class="widget-title">Your page</h4>
										<div class="your-page">
											<figure>
                                            @if ($user->image)
                          <img src="{{ asset('storage/' . $user->image) }}" alt="Profile Image">
                          @else
                         <img src="{{ asset('storage/images/avatar.png') }}" alt="Profile Image">
                            @endif
            	            </figure>


											<div class="page-meta">
												<a href="#" title="" class="underline">{{$user->name}}</a>
                                                @if ($user->type == 1)
                                                <span><h6><i class="fas fa-user-tie"></i>Manager</h6></span>
                                                 @else

												<span><h6><i class="fas fa-graduation-cap"></i>{{$user->major->name}}</h6></span>
                                                @endif
                                                <br>

											</div>
											<div class="page-likes">
												<ul class="nav nav-tabs likes-btn">
                                                @if (($user->id)!= ($userId))
                                                <li class="nav-item pl-5"><a class="active button" style ="text-decoration: none;" href="{{ route('myuni',$user->id) }}" >Send Message</a></li>
                                                    @else
                                                    <li class="nav-item pl-5"><a class="active" style ="text-decoration: none;" href="{{ route('myprofile.edit', $user) }}" >Edit account</a></li>
                                                    @endif
												</ul>
												<!-- Tab panes -->

											</div>
										</div>
									</div><!-- page like widget -->




								</aside>
							</div><!-- sidebar -->
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>


   </x-layouts.auth>
