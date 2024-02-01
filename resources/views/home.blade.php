<x-layouts.auth>
		                              <div class="widget">
										<h4 class="widget-title">Recent News</h4>
										<ul class="activitiez">
                                        @foreach ($news as $news)
											<li>
												<div class="activity-meta">
													<i>{{ $news->created_at->format('Y-m-d'); }}</i>
													<span><a href="{{ route('news.show', $news) }}" title="">{{ $news->title }}</a></span>
												</div>
											</li>
                                            @endforeach
										</ul>
									</div><!-- recent activites -->

								</aside>
							</div><!-- sidebar -->
							<div class="col-lg-6">
								<!-- add post new box -->
								<div class="">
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
                                                    <h4> <a style="color: inherit;" href="{{ route('posts.show', $post) }}">{{ $post->title }} </a></h4>
                                                  </div>
                                             <div class="major-name" style="margin-left: 10px;">
                                                 <p class= "card-post__category badge badge-pill badge-info">{{$post->major->name}}</p>
                                                </div>
                                                </div>
                                                  <p>
                                                  {!!$post->content!!}
                                                  </p>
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
                                      <img src="{{ asset('storage/' . $user->image) }}" alt="Profile Image">
                                         @else
                                      <img src="{{ asset('storage/images/avatar.png') }}" alt="Profile Image">
                                                @endif
													</div>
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
							<div class="col-lg-3">
								<aside class="sidebar static">
									<div class="widget friend-list stick-widget">
										<h4 class="widget-title">Majors</h4>

										<ul id="people-list" class="">
										  @foreach ($majors as $major)

											<li>

													<span class="fas fa-graduation-cap"></span>
												<div class="friendz-meta">
													<a  href="{{ route('majors.show', $major)}}"  title="" style="color: inherit;">{{$major->name}}</a>
												</div>
											</li>




                                       @endforeach

										</ul>
									</div><!-- friends list sidebar -->
								</aside>
							</div><!-- sidebar -->
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

    </x-layouts.auth>
