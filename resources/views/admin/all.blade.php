@include('layoutadmin')

@section('admin_content')
<div class="right_col canchinh" role="main">
	<div class="row">
		<div class="col-md-12 col-sm-12 ">
			<div class="x_panel">
				<div class="x_title">
					<h2>Quản lý Lời chứng thực <small>Danh sách</small></h2>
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
					<div class="clearfix"></div>
					<br/>
					{{-- Thông báo --}}
					@if(session('success'))
						<div class="alert alert-success">{{ session('success') }}</div>
					@endif
					@if(session('error'))
						<div class="alert alert-danger">{{ session('error') }}</div>
					@endif
				</div>

				<div class="x_content">
					<table class="table table-striped table-bordered">
						<thead>
							<tr>
								<th>#</th>
							
								<th>Tên</th>
								<th>Chức danh</th>
								<th>Ảnh</th>
								<th>Hành động</th>
							</tr>
						</thead>
						<tbody>
							@foreach($tat_ca as $key => $item)
							<tr>
								<td>{{ $key+1 }}</td>
							
								<td>{{ $item->ten }}</td>
								<td>{{ $item->chuc_danh }}</td>
								<td>
									@if($item->anh)
										<img src="{{ asset('uploads/loidung/'.$item->anh) }}" alt="" width="80">
									@endif
								</td>
								<td style="display: flex; gap: 5px;">
									<a href="{{ route('loidung.sua', $item->id) }}" class="btn btn-sm btn-warning">Sửa</a>
									<a href="{{ route('loidung.xoa', $item->id) }}" 
									   onclick="return confirm('Bạn có chắc muốn xóa?');" 
									   class="btn btn-sm btn-danger">Xóa</a>
								</td>
							</tr>
							@endforeach
						</tbody>
					</table>

					{{-- phân trang --}}
					<div class="d-flex justify-content-center">
						{{ $tat_ca->links() }}
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

