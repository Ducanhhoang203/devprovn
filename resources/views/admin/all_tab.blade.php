@include('layoutadmin')

@section('admin_content')
<div class="right_col canchinh" role="main">
	
	<div class="row">
		<div class="col-md-12 col-sm-12 ">
			<div class="x_panel">
				<div class="x_title">
					<h2>Quản lý Tab Giới Thiệu <small>Danh sách</small></h2>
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
					@if(session('success'))
						<div class="alert alert-success">{{ session('success') }}</div>
					@endif

					<a href="{{ route('add.tab') }}" class="btn btn-primary mb-3">➕ Thêm Tab</a>

					<table class="table table-striped table-bordered">
						<thead>
							<tr>
								<th width="5%">ID</th>
								<th width="20%">Tiêu đề</th>
								<th width="10%">Icon</th>
								<th width="30%">Nội dung</th>
								<th width="15%">Ảnh</th>
								<th width="20%">Hành động</th>
							</tr>
						</thead>
						<tbody>
							@forelse($tabs as $tab)
								<tr>
									<td>{{ $tab->id }}</td>
									<td>{{ $tab->tab_title }}</td>
									<td>
										@if($tab->tab_icon)
											<i class="{{ $tab->tab_icon }}"></i> {{ $tab->tab_icon }}
										@endif
									</td>
									<td>{{ \Illuminate\Support\Str::limit($tab->tab_content, 100) }}</td>
									<td>
										@if($tab->tab_image)
											<img src="{{ asset($tab->tab_image) }}" alt="tab image" width="100">
										@endif
									</td>
									<td>
										<a href="{{ route('edit.tab', $tab->id) }}" class="btn btn-warning btn-sm">✏️ Sửa</a>
										<a href="{{ route('delete.tab', $tab->id) }}" 
										   onclick="return confirm('Bạn có chắc chắn muốn xóa tab này?')" 
										   class="btn btn-danger btn-sm">🗑️ Xóa</a>
									</td>
								</tr>
							@empty
								<tr>
									<td colspan="6" class="text-center text-muted">Chưa có tab nào</td>
								</tr>
							@endforelse
						</tbody>
					</table>
				</div> <!-- end x_content -->
			</div>
		</div>
	</div>
</div>

