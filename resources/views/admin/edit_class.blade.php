@include('layoutadmin')
@section('admin_content')
<div class="right_col canchinh" role="main">
    <div class="row">
        <div class="col-md-12 col-sm-12 ">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Quản lý lớp học <small>Chỉnh sửa lớp</small></h2>
                    <div class="clearfix">
                        <br />
                        @if(Session::has('message'))
                            <span class="text-alert">{{ Session::get('message') }}</span>
                            {{ Session::put('message', null) }}
                        @endif
                    </div>
                </div>

                <div class="x_content">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                  <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form role="form" action="{{ URL::to('update-class/'.$edit_value->id) }}" method="post" enctype="multipart/form-data" class="form-horizontal form-label-left">
                        @csrf
                        @method('POST')
                        
                        <div class="item form-group">
                            <label class="col-form-label col-md-3 col-sm-3 label-align">Tên<span class="required">*</span></label>
                            <div class="col-md-6 col-sm-6 ">
                                <input type="text" name="class_name" value="{{ $edit_value->class_name }}" required class="form-control">
                            </div>
                        </div>

                        <div class="item form-group">
                            <label class="col-form-label col-md-3 col-sm-3 label-align">Giá <span class="required">*</span></label>
                            <div class="col-md-6 col-sm-6 ">
                                <input type="text" name="class_price" value="{{ $edit_value->class_price }}" required class="form-control" >
                            </div>
                        </div>

                        <div class="item form-group">
                            <label class="col-form-label col-md-3 col-sm-3 label-align">Hình ảnh Môn Học</label>
                            <div class="col-md-6 col-sm-6 ">
                                <input type="file" name="class_image" class="form-control" accept="image/*" onchange="previewImage(event)">
                                <br>
                                @if($edit_value->class_image)
                                    <img id="preview_img" src="{{ asset('uploads/classes/'.$edit_value->class_image) }}" width="150">
                                @else
                                    <img id="preview_img" src="" style="display:none;" width="150">
                                @endif
                            </div>
                        </div>

                        <div class="item form-group">
                            <label class="col-form-label col-md-3 col-sm-3 label-align">Mô tả Môn Học</label>
                            <div class="col-md-6 col-sm-6 ">
                                <textarea style="resize:none" rows="5" class="form-control" name="class_desc">{{ $edit_value->class_desc }}</textarea>
                            </div>
                        </div>

                        <div class="item form-group">
                            <label class="col-form-label col-md-3 col-sm-3 label-align">Nội dung Môn Học</label>
                            <div class="col-md-6 col-sm-6 ">
                                <textarea style="resize:none" rows="5" class="form-control" name="class_content">{{ $edit_value->class_content }}</textarea>
                            </div>
                        </div>

                        <div class="item form-group">
                            <label class="col-form-label col-md-3 col-sm-3 label-align">Danh mục</label>
                            <div class="col-md-6 col-sm-6 ">
                                <select class="form-control chon" name="class_cate">
                                    @foreach ($cate_class as $cate)
                                        <option value="{{ $cate->catgory_id }}" {{ $edit_value->category_id == $cate->catgory_id ? 'selected' : '' }}>{{ $cate->catgory_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="item form-group">
                            <label class="col-form-label col-md-3 col-sm-3 label-align">Hiển thị</label>
                            <div class="col-md-6 col-sm-6 ">
                                <select class="form-control chon" name="class_status">
                                    <option value="0" {{ $edit_value->class_status == 0 ? 'selected' : '' }}>Ẩn</option>
                                    <option value="1" {{ $edit_value->class_status == 1 ? 'selected' : '' }}>Hiện</option>
                                </select>
                            </div>
                        </div>

                        <div class="ln_solid"></div>
                        <div class="item form-group">
                            <div class="col-md-6 col-sm-6 offset-md-3">
                                <button class="btn btn-success" type="submit" name="update_class">Cập nhật</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('preview_img');
    if(input.files && input.files[0]){
        const reader = new FileReader();
        reader.onload = function(e){
            preview.src = e.target.result;
            preview.style.display = 'inline-block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

