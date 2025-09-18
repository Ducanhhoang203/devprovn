@include('layoutadmin')
@section('admin_content')
<div class="right_col canchinh" role="main">
	
	<div class="row">
		<div class="col-md-12 col-sm-12 ">
			<div class="x_panel">
				<div class="x_title">
					<h2>Quản lý Video <small>Danh sách Video</small></h2>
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
					<table class="table table-bordered">
						<thead>
							<tr>
								<th>ID</th>
								<th>Tiêu đề</th>
								<th>Mô tả</th>
								<th>Thumbnail</th>
								<th>Link video</th>
								<th>Hành động</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($videos as $video)
								<tr>
									<td>{{ $video->id }}</td>
									<td>{{ $video->title }}</td>
									<td>{{ $video->description }}</td>
									<td>
										@if($video->thumbnail)
											<img src="{{ asset($video->thumbnail) }}" alt="thumb" width="80">
										@endif
									</td>
									<td>
										<a href="{{ $video->video_url }}" target="_blank">{{ $video->video_url }}</a>
									</td>
									<td>
										<a href="{{ route('edit.video', $video->id) }}" class="btn btn-sm btn-primary">Sửa</a>
										<a onclick="return confirm('Bạn có chắc muốn xóa video này không?')" 
										   href="{{ route('delete.video', $video->id) }}" 
										   class="btn btn-sm btn-danger">Xóa</a>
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

