@include('layoutadmin')
@section('admin_content')
<div class="right_col canchinh" role="main">
	
	<div class="row">
		<div class="col-md-12 col-sm-12 ">
			<div class="x_panel">
				<div class="x_title">
					<h2>Quản lý Video <small>Sửa Video</small></h2>
					<ul class="nav navbar-right panel_toolbox">
						<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
						<li class="dropdown">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
								<i class="fa fa-wrench"></i>
							</a>
							<ul class="dropdown-menu" role="menu">
								<li><a class="dropdown-item" href="#">Settings 1</a></li>
								<li><a class="dropdown-item" href="#">Settings 2</a></li>
							</ul>
						</li>
						<li><a class="close-link"><i class="fa fa-close"></i></a></li>
					</ul>
					<div class="clearfix">
						<br />
						<?php
							$message = Session::get('message');
							if($message){
								echo '<span class="text-alert">'.$message.'</span>';
								Session::put('message', null);
							}
						?>
					</div>
				</div>

				<div class="x_content">
					{{-- Hiển thị lỗi --}}
					@if ($errors->any())
						<div class="alert alert-danger">
							<ul>
								@foreach ($errors->all() as $error)
									<li>{{ $error }}</li>
								@endforeach
							</ul>
						</div>
					@endif

					<form action="{{ route('update.video', $video->id) }}" method="POST" enctype="multipart/form-data">
						@csrf
						

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Tiêu đề Video</label>
							<div class="col-md-6 col-sm-6 ">
								<input type="text" name="title" class="form-control" value="{{ old('title', $video->title) }}">
							</div>
						</div>

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Mô tả Video</label>
							<div class="col-md-6 col-sm-6 ">
								<textarea name="description" class="form-control" rows="3">{{ old('description', $video->description) }}</textarea>
							</div>
						</div>

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Link Video <span class="required">*</span></label>
							<div class="col-md-6 col-sm-6 ">
								<input type="text" name="video_url" class="form-control" required value="{{ old('video_url', $video->video_url) }}">
							</div>
						</div>

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Thumbnail (ảnh đại diện)</label>
							<div class="col-md-6 col-sm-6 ">
								<input type="file" name="thumbnail" class="form-control" accept="image/*">
								@if($video->thumbnail)
									<br>
									<img src="{{ asset($video->thumbnail) }}" alt="thumbnail" width="150">
								@endif
							</div>
						</div>

						<div class="ln_solid"></div>
						<div class="item form-group">
							<div class="col-md-6 col-sm-6 offset-md-3">
								<button class="btn btn-success" type="submit">Cập nhật Video</button>
								<a href="{{ route('all.video') }}" class="btn btn-secondary">Quay lại</a>
							</div>
						</div>

					</form>
				</div> <!-- end x_content -->
			</div>
		</div>
	</div>
</div>

