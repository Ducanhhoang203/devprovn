@include('layoutadmin')

@section('admin_content')
<div class="right_col canchinh" role="main">
	<div class="row">
		<div class="col-md-12 col-sm-12 ">
			<div class="x_panel">
				<div class="x_title">
					<h2>Quản lý Lời chứng thực <small>Sửa</small></h2>
					<ul class="nav navbar-right panel_toolbox">
						<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
						<li class="dropdown">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><i class="fa fa-wrench"></i></a>
							<ul class="dropdown-menu" role="menu">
								<li><a class="dropdown-item" href="#">Settings 1</a></li>
								<li><a class="dropdown-item" href="#">Settings 2</a></li>
							</ul>
						</li>
						<li><a class="close-link"><i class="fa fa-close"></i></a></li>
					</ul>
					<div class="clearfix"></div>
					<br/>
					{{-- Thông báo --}}
					@if(session('success'))
						<div class="alert alert-success">{{ session('success') }}</div>
					@endif
				</div>

				<div class="x_content">
					{{-- Hiển thị lỗi --}}
					@if ($errors->any())
						<div class="alert alert-danger">
							<ul>
								@foreach ($errors->all() as $error)
									<li>⚠️ {{ $error }}</li>
								@endforeach
							</ul>
						</div>
					@endif

					<form role="form" action="{{ route('loidung.capnhat', $loidung->id) }}" method="post" enctype="multipart/form-data" data-parsley-validate class="form-horizontal form-label-left">
						@csrf
						

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Nội dung <span class="required">*</span></label>
							<div class="col-md-6 col-sm-6 ">
								<textarea name="noi_dung" required="required" class="form-control" rows="4">{{ old('noi_dung', $loidung->noi_dung) }}</textarea>
							</div>
						</div>

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Tên người <span class="required">*</span></label>
							<div class="col-md-6 col-sm-6 ">
								<input type="text" name="ten" value="{{ old('ten', $loidung->ten) }}" required="required" class="form-control">
							</div>
						</div>

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Chức danh</label>
							<div class="col-md-6 col-sm-6 ">
								<input type="text" name="chuc_danh" value="{{ old('chuc_danh', $loidung->chuc_danh) }}" class="form-control">
							</div>
						</div>

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Ảnh đại diện</label>
							<div class="col-md-6 col-sm-6 ">
								@if($loidung->anh)
									<img src="{{ asset('uploads/loidung/'.$loidung->anh) }}" alt="" width="100" class="mb-2">
								@endif
								<input type="file" name="anh" class="form-control" accept="image/*">
							</div>
						</div>

						<div class="ln_solid"></div>
						<div class="item form-group">
							<div class="col-md-6 col-sm-6 offset-md-3">
								<button class="btn btn-primary" type="submit">Cập nhật</button>
								<a href="{{ route('loidung.tatca') }}" class="btn btn-secondary">Quay lại</a>
							</div>
						</div>
					</form>
				</div> <!-- end x_content -->
			</div>
		</div>
	</div>
</div>

