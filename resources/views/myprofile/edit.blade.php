<x-layouts.auth>
</aside>
</div><!-- sidebar -->

<div class="col-lg-6">
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
         @endif
									<div class="central-meta">
										<div class="editing-info">
											<h5 class="f-title"><i class="fas fa-user-circle fa-3x"></i>Change Profile Picture</h5>
                                            <figure>
                                            @if ($user->image)
                          <img src="{{ asset('storage/' . $user->image) }}" alt="Profile Image">
                          @else
                         <img src="{{ asset('storage/images/avatar.png') }}" alt="Profile Image">
                            @endif
            	            </figure>
                                            <form method="post" action="{{ route('myprofile.update') }}" enctype="multipart/form-data">
                                            @csrf
												<div class="form-group">
                                                <input type="file" class="form-control-file" id="image" name="image">
												</div>

												<div class="submit-btns">
                                                <button type="submit" class="mtr-btn"><span>Update</span></button>
													<button type="button" class="mtr-btn"><span>Cancel</span></button>
												</div>
											</form>
										</div>
									</div>
								</div><!-- centerl meta -->
</x-layouts.auth>
