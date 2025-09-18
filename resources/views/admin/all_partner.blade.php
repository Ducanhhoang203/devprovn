@include('layoutadmin')
@section('admin_content')
<div class="right_col canchinh" role="main">
	
	<div class="row">
		<div class="col-md-12 col-sm-12 ">
			<div class="x_panel">
				<div class="x_title">
					<h2>Quản lý Đối Tác <small>Danh sách Đối Tác</small></h2>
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
						@if (Session::has('message'))
							<span class="text-alert">{{ Session::get('message') }}</span>
						@endif
                    </div>
				</div>

                <div class="x_content">
					<table class="table table-striped jambo_table bulk_action">
						<thead>
							<tr class="headings">
								<th class="column-title">ID</th>
								<th class="column-title">Tên đối tác</th>
								<th class="column-title">Logo</th>
								<th class="column-title">Hành động</th>
							</tr>
						</thead>

						<tbody>
							@foreach($all_partners as $key => $partner)
							<tr>
								<td>{{ $partner->id }}</td>
								<td>{{ $partner->partner_name }}</td>
								<td>
									<img src="{{ asset('uploads/partners/'.$partner->partner_logo) }}" height="80" width="120">
								</td>
								
								<td>
									<div style="display:flex; gap:6px">
										<a href="{{ route('edit.partner', $partner->id) }}" class="btn btn-sm btn-primary">Sửa</a>
										
										<form action="{{ route('delete.partner', $partner->id) }}" method="POST">
											@csrf
											@method('DELETE')
											<button type="submit" onclick="return confirm('Bạn có chắc muốn xóa?')" class="btn btn-sm btn-danger">Xóa</button>
										</form>
									</div>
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

