@include('layoutadmin')
@section('admin_content')
<div class="right_col canchinh" role="main">
    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Danh sách lớp học</h2>
                    <div class="clearfix"></div>
                </div>

                <div class="x_content">
                    @if(Session::has('message'))
                        <span class="text-alert">{{ Session::get('message') }}</span>
                        {{ Session::put('message', null) }}
                    @endif

                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tên lớp</th>
                                <th>Giá</th>
                                <th>Hình ảnh</th>
                                <th>Danh mục</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($all_class as $cls)
                            <tr>
                                <td>{{ $cls->id }}</td>
                                <td>{{ $cls->class_name }}</td>
                                <td>{{ number_format($cls->class_price) }} VNĐ</td>
                                <td>
                                    @if($cls->class_image)
                                        <img src="{{ asset('uploads/classes/'.$cls->class_image) }}" width="80">
                                    @endif
                                </td>
                                <td>{{ $cls->catgory_name ?? '' }}</td>
                                <td>{{ $cls->class_status == 1 ? 'Hiện' : 'Ẩn' }}</td>
                                <td>
                                    <a href="{{ URL::to('edit-class/'.$cls->id) }}" class="btn btn-sm btn-primary">Sửa</a>
                                    <a href="{{ URL::to('delete-class/'.$cls->id) }}" onclick="return confirm('Bạn có chắc muốn xóa?')" class="btn btn-sm btn-danger">Xóa</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                          <!-- Thêm phân trang -->
      <div class="d-flex justify-content-center">
        {{ $all_class->links('pagination::bootstrap-4') }}
      </div>
                </div>

            </div>
        </div>
    </div>
</div>

