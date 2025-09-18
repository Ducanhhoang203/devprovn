@include('layoutadmin')

@section('admin_content')
<div class="right_col canchinh" role="main">
	<div class="row">
		<div class="col-md-12 col-sm-12 ">
			<div class="x_panel">
				<div class="x_title">
					<h2>Quản lý Testimonial <small>Danh sách</small></h2>
					<ul class="nav navbar-right panel_toolbox">
						<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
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
					<table class="table table-bordered">
						<thead>
							<tr>
								<th>#</th>
								<th>Tên</th>
								<th>Mô tả ngắn</th>
								<th>Ảnh đại diện</th>
								<th>Mô tả dài</th>
								<th>Hành động</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($all_testimonials as $key => $item)
								<tr>
									<td>{{ $key+1 }}</td>
									<td>{{ $item->name }}</td>
									<td>{{ $item->designation }}</td>
									<td>
										@if($item->testimonial_image)
											<img src="{{ asset('uploads/testimonials/'.$item->testimonial_image) }}" width="80">
										@endif
									</td>
									<td>{{ Str::limit($item->testimonial_text, 50) }}</td>
									<td>
										<a href="{{ route('edit.testimonial', $item->id) }}" class="btn btn-sm btn-warning">Sửa</a>
										<a onclick="return confirm('Bạn có chắc chắn muốn xóa?')" href="{{ route('delete.testimonial', $item->id) }}" class="btn btn-sm btn-danger">Xóa</a>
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

