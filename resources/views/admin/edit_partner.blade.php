@include('layoutadmin')
@section('admin_content')
<div class="right_col canchinh" role="main">
	
	<div class="row">
		<div class="col-md-12 col-sm-12 ">
			<div class="x_panel">
				<div class="x_title">
					<h2>Quản lý Đối Tác <small>Sửa Đối Tác</small></h2>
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
					
				<form action="{{ route('update.partner', $partner->id) }}" method="POST" enctype="multipart/form-data" class="form-horizontal form-label-left">
    @csrf
    {{-- KHÔNG dùng @method('PUT') --}}
    
    <div class="item form-group">
        <label class="col-form-label col-md-3 col-sm-3 label-align">Tên đối tác</label>
        <div class="col-md-6 col-sm-6">
            <input type="text" name="partner_name" value="{{ $partner->partner_name }}" class="form-control">
        </div>
    </div>

    <div class="item form-group">
        <label class="col-form-label col-md-3 col-sm-3 label-align">Logo đối tác</label>
        <div class="col-md-6 col-sm-6">
            <input type="file" name="partner_logo" class="form-control">
            @if($partner->partner_logo)
                <img src="{{ asset('uploads/partners/'.$partner->partner_logo) }}" width="100" class="mt-2">
            @endif
        </div>
    </div>

    <div class="ln_solid"></div>
    <div class="item form-group">
        <div class="col-md-6 col-sm-6 offset-md-3">
            <button class="btn btn-primary" type="submit">Cập nhật đối tác</button>
        </div>
    </div>
</form>

				</div> <!-- end x_content -->
			</div>
		</div>
	</div>
</div>

