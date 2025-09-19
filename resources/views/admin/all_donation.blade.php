@include('layoutadmin')

@section('admin_content')
<div class="right_col canchinh" role="main">
	<div class="row">
		<div class="col-md-12 col-sm-12 ">
			<div class="x_panel">
				<div class="x_title">
					<h2>Quản lý Donation <small>Danh sách</small></h2>
					<ul class="nav navbar-right panel_toolbox">
						<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
						<li><a class="close-link"><i class="fa fa-close"></i></a></li>
					</ul>
					<div class="clearfix"></div>
				</div>

				<div class="x_content">
					<?php
						$message = Session::get('message');
						if($message){
							echo '<span class="text-alert">'.$message.'</span>';
							Session::put('message', null);
						}
					?>

					<table class="table table-striped table-bordered">
						<thead>
							<tr>
								<th>ID</th>
								<th>Ảnh</th>
								<th>Tiêu đề</th>
								<th>Mô tả</th>
								<th>Nút</th>
								<th>Hành động</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($all_donations as $donation)
								<tr>
									<td>{{ $donation->id }}</td>
									<td>
										@if ($donation->image)
											<img src="{{ asset('uploads/donations/'.$donation->image) }}" height="60">
										@endif
									</td>
									<td>{{ $donation->title }}</td>
									<td>{{ Str::limit($donation->description, 50) }}</td>
									<td>
										@if($donation->button_text)
											<a href="{{ $donation->button_link }}" target="_blank" class="btn btn-sm btn-success">
												{{ $donation->button_text }}
											</a>
										@endif
									</td>
									<td>
										<a href="{{ route('edit.donation', $donation->id) }}" class="btn btn-sm btn-primary">Sửa</a>
										<a href="{{ route('delete.donation', $donation->id) }}" onclick="return confirm('Bạn có chắc chắn muốn xóa?')" class="btn btn-sm btn-danger">Xóa</a>
									</td>
								</tr>
							@endforeach
						</tbody>
					</table>
				</div> <!-- end x_content -->
			</div>
		</div>
	</div>
</div>

