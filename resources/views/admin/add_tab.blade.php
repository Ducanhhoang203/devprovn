@include('layoutadmin')

@section('admin_content')
<div class="right_col canchinh" role="main">
	
	<div class="row">
		<div class="col-md-12 col-sm-12 ">
			<div class="x_panel">
				<div class="x_title">
					<h2>Quản lý Tab Giới Thiệu <small>Thêm Tab</small></h2>
					<ul class="nav navbar-right panel_toolbox">
						<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
						<li class="dropdown">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><i class="fa fa-wrench"></i></a>
							<ul class="dropdown-menu" role="menu">
								<li><a class="dropdown-item" href="#">Cài đặt 1</a></li>
								<li><a class="dropdown-item" href="#">Cài đặt 2</a></li>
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

					<form role="form" action="{{ route('save.tab') }}" method="post" enctype="multipart/form-data" data-parsley-validate class="form-horizontal form-label-left">
						@csrf
						
						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Tiêu đề Tab <span class="required">*</span></label>
							<div class="col-md-6 col-sm-6 ">
								<input type="text" name="tab_title" value="{{ old('tab_title') }}" required="required" class="form-control">
							</div>
						</div>

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Icon</label>
							<div class="col-md-6 col-sm-6 ">
								<input type="text" name="tab_icon" value="{{ old('tab_icon') }}" class="form-control" placeholder="vd: fa fa-star hoặc bi bi-heart">
							</div>
						</div>

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Nội dung</label>
							<div class="col-md-6 col-sm-6 ">
								<textarea name="tab_content" class="form-control" rows="5">{{ old('tab_content') }}</textarea>
							</div>
						</div>

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Ảnh minh họa</label>
							<div class="col-md-6 col-sm-6 ">
								<input type="file" name="tab_image" class="form-control">
							</div>
						</div>

						<div class="ln_solid"></div>
						<div class="item form-group">
							<div class="col-md-6 col-sm-6 offset-md-3">
								<button class="btn btn-primary" type="submit">💾 Lưu Tab</button>
								<a href="{{ route('all.tab') }}" class="btn btn-secondary">⬅ Quay lại</a>
							</div>
						</div>
					</form>
				</div> <!-- end x_content -->
			</div>
		</div>
	</div>
</div>

