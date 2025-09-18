@include('layoutadmin')

@section('admin_content')
<div class="right_col canchinh" role="main">
	<div class="row">
		<div class="col-md-12 col-sm-12 ">
			<div class="x_panel">
				<div class="x_title">
					<h2>Quản lý Testimonial <small>Chỉnh sửa</small></h2>
					<ul class="nav navbar-right panel_toolbox">
						<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
						<li><a class="close-link"><i class="fa fa-close"></i></a></li>
					</ul>
					<div class="clearfix"></div>
				</div>

				<div class="x_content">
					<form role="form" action="{{ route('update.testimonial', $testimonial->id) }}" method="post" enctype="multipart/form-data" data-parsley-validate class="form-horizontal form-label-left">
						@csrf
						
						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Tên <span class="required">*</span></label>
							<div class="col-md-6 col-sm-6 ">
								<input type="text" name="name" required="required" class="form-control" value="{{ $testimonial->name }}">
							</div>
						</div>

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Mô tả ngắn</label>
							<div class="col-md-6 col-sm-6 ">
								<input type="text" name="designation" class="form-control" value="{{ $testimonial->designation }}">
							</div>
						</div>

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Ảnh hiện tại</label>
							<div class="col-md-6 col-sm-6 ">
								@if($testimonial->testimonial_image)
									<img src="{{ asset('uploads/testimonials/'.$testimonial->testimonial_image) }}" width="100">
								@endif
								<input type="file" name="testimonial_image" class="form-control mt-2">
							</div>
						</div>

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Mô tả dài <span class="required">*</span></label>
							<div class="col-md-6 col-sm-6 ">
								<textarea name="testimonial_text" required="required" class="form-control" rows="4">{{ $testimonial->testimonial_text }}</textarea>
							</div>
						</div>

						<div class="ln_solid"></div>
						<div class="item form-group">
							<div class="col-md-6 col-sm-6 offset-md-3">
								<button class="btn btn-primary" type="submit">Cập nhật</button>
							</div>
						</div>

					</form>
				</div> <!-- end x_content -->
			</div>
		</div>
	</div>
</div>

