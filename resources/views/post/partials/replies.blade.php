                                  <script type="text/javascript" src="{{url ('js/app.js') }}"></script>


                                      @foreach($comments as $comment)
													<div class="comet-avatar">
                                                   @if ($comment->user->image)
                     <img src="{{ asset('storage/' . $comment->user->image) }}" alt="Profile Image" width="45" height="45">
                   @else
                 <img src="{{ asset('storage/images/avatar.png') }}" alt="Profile Image"  width="45" height="45">
                        @endif
													</div>
													<div class="we-comment">
														<div class="coment-head">
															<h5><a href="{{ route('myprofile.show', $comment->user->id) }}" title="">{{ $comment->user->name }}</a></h5>
															<span>{{ $comment->created_at }}</span>
															<a class="we-reply" href="#" title="Reply"><i class="fa fa-reply"></i></a>

														</div>
														<p>{{ $comment->comment }}</p>
													</div>
													<ul>
                                                    @include('post.partials.replies', ['comments' => $comment->replies])

													</ul>
												</li>
                                                @endforeach









