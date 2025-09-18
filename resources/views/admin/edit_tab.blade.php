@include('layoutadmin')

@section('admin_content')
<div class="right_col canchinh" role="main">
	
	<div class="row">
		<div class="col-md-12 col-sm-12 ">
			<div class="x_panel">
				<div class="x_title">
					<h2>Chỉnh sửa Tab Giới Thiệu <small>{{ $tab->tab_title }}</small></h2>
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
					<div class="clearfix"><br></div>
				</div>

				<div class="x_content">
					@if ($errors->any())
						<div class="alert alert-danger">
							<ul class="mb-0">
								@foreach ($errors->all() as $error)
									<li>⚠️ {{ $error }}</li>
								@endforeach
							</ul>
						</div>
					@endif

					@if(session('success'))
						<div class="alert alert-success">{{ session('success') }}</div>
					@endif

					<form action="{{ route('update.tab', $tab->id) }}" method="POST" enctype="multipart/form-data">
						@csrf
						@method('POST')

						<div class="form-group mb-3">
							<label for="tab_title">Tiêu đề Tab <span class="text-danger">*</span></label>
							<input type="text" name="tab_title" id="tab_title" 
								   class="form-control" value="{{ old('tab_title', $tab->tab_title) }}" required>
						</div>

						<div class="form-group mb-3">
							<label for="tab_icon">Icon (FontAwesome / Bootstrap Icon)</label>
							<input type="text" name="tab_icon" id="tab_icon" 
								   class="form-control" value="{{ old('tab_icon', $tab->tab_icon) }}">
						</div>

						<div class="form-group mb-3">
							<label for="tab_content">Nội dung</label>
							<textarea name="tab_content" id="tab_content" 
									  class="form-control" rows="5">{{ old('tab_content', $tab->tab_content) }}</textarea>
						</div>

						<div class="form-group mb-3">
							<label for="tab_image">Ảnh minh họa</label><br>
							@if($tab->tab_image)
								<img src="{{ asset($tab->tab_image) }}" alt="tab image" width="120" class="mb-2">
							@endif
							<input type="file" name="tab_image" id="tab_image" class="form-control-file">
						</div>

						<button type="submit" class="btn btn-success">💾 Cập nhật</button>
						<a href="{{ route('all.tab') }}" class="btn btn-secondary">⬅ Quay lại</a>
					</form>
				</div> <!-- end x_content -->
			</div>
		</div>
	</div>
</div>

