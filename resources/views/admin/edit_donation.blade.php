@include('layoutadmin')

@section('admin_content')
<div class="right_col canchinh" role="main">
	
	<div class="row">
		<div class="col-md-12 col-sm-12 ">
			<div class="x_panel">
				<div class="x_title">
					<h2>Quản lý Donation <small>Sửa</small></h2>
					<ul class="nav navbar-right panel_toolbox">
						<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
						<li><a class="close-link"><i class="fa fa-close"></i></a></li>
					</ul>
					<div class="clearfix"></div>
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
					
					<form role="form" action="{{ route('update.donation', $donation->id) }}" method="post" enctype="multipart/form-data" class="form-horizontal form-label-left">
    					@csrf
						
						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Tiêu đề <span class="required">*</span></label>
							<div class="col-md-6 col-sm-6 ">
								<input type="text" name="title" value="{{ $donation->title }}" required="required" class="form-control">
							</div>
						</div>

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Mô tả</label>
							<div class="col-md-6 col-sm-6 ">
								<textarea name="description" class="form-control" rows="4">{{ $donation->description }}</textarea>
							</div>
						</div>

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Chữ trên nút</label>
							<div class="col-md-6 col-sm-6 ">
								<input type="text" name="button_text" value="{{ $donation->button_text }}" class="form-control">
							</div>
						</div>

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Link nút</label>
							<div class="col-md-6 col-sm-6 ">
								<input type="text" name="button_link" value="{{ $donation->button_link }}" class="form-control">
							</div>
						</div>

						<div class="item form-group">
							<label class="col-form-label col-md-3 col-sm-3 label-align">Ảnh minh họa</label>
							<div class="col-md-6 col-sm-6 ">
								<input type="file" name="image" class="form-control">
								@if ($donation->image)
									<br>
									<img src="{{ asset('uploads/donations/'.$donation->image) }}" height="80">
								@endif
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

