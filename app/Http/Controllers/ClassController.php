<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class ClassController extends Controller
{
    // Hiển thị form thêm lớp
    public function add_class()
    {
        $cate_class = DB::table('tbl_category_product')->orderBy('catgory_id', 'desc')->get();
        return view('admin.add_lophoc', compact('cate_class'));
    }

    // Lưu lớp học mới
    public function save_class(Request $request)
    {
        $messages = [
            'class_name.required'  => 'Tên lớp học là bắt buộc',
            'class_name.string'    => 'Tên lớp học phải là chuỗi ký tự',
            'class_name.max'       => 'Tên lớp học không được vượt quá 255 ký tự',
            'class_price.required' => 'Giá lớp học là bắt buộc',
            'class_price.numeric'  => 'Giá lớp học phải là số',
            'class_price.min'      => 'Giá lớp học phải lớn hơn hoặc bằng 0',
            'class_image.image'    => 'Ảnh phải là file hình',
            'class_image.mimes'    => 'Ảnh phải có định dạng jpg, jpeg, png, gif',
            'class_image.max'      => 'Ảnh không được vượt quá 2MB',
            'class_desc.string'    => 'Mô tả lớp học phải là chuỗi ký tự',
            'class_content.string' => 'Nội dung lớp học phải là chuỗi ký tự',
            'class_cate.required'  => 'Danh mục lớp học là bắt buộc',
            'class_cate.exists'    => 'Danh mục lớp học không tồn tại',
            'class_status.required'=> 'Trạng thái là bắt buộc',
            'class_status.in'      => 'Trạng thái không hợp lệ',
        ];

        $request->validate([
            'class_name'    => 'required|string|max:255',
            'class_price'   => 'required|numeric|min:0',
            'class_image'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'class_desc'    => 'nullable|string',
            'class_content' => 'nullable|string',
            'class_cate'    => 'required|exists:tbl_category_product,catgory_id',
            'class_status'  => 'required|in:0,1',
        ], $messages);

        $data = [
            'class_name'    => $request->class_name,
            'class_price'   => $request->class_price,
            'class_desc'    => $request->class_desc,
            'class_content' => $request->class_content,
            'category_id'   => $request->class_cate,
            'class_status'  => $request->class_status,
            'created_at'    => now(),
            'updated_at'    => now(),
        ];

        if ($request->hasFile('class_image')) {
            $image = $request->file('class_image');
            $image_name = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $upload_path = public_path('uploads/classes');
            if (!file_exists($upload_path)) {
                mkdir($upload_path, 0755, true);
            }
            $image->move($upload_path, $image_name);
            $data['class_image'] = $image_name;
        }

        DB::table('classes')->insert($data);
        Session::put('message', 'Thêm lớp học thành công!');
        return Redirect::to('add-class');
    }

    // Hiển thị tất cả lớp học
    public function all_class()
    {
        $all_class = DB::table('classes')
            ->join('tbl_category_product', 'tbl_category_product.catgory_id', '=', 'classes.category_id')
            ->orderBy('classes.id', 'desc')
            ->get();

        return view('admin.all_class', compact('all_class'));
    }

    // Chỉnh sửa lớp học
    public function edit_class($id)
    {
        $cate_class = DB::table('tbl_category_product')->orderBy('catgory_id', 'desc')->get();
        $edit_value = DB::table('classes')->where('id', $id)->first();

        if (!$edit_value) {
            Session::put('message', 'Lớp học không tồn tại');
            return Redirect::to('all-class');
        }

        return view('admin.edit_class', compact('edit_value', 'cate_class'));
    }

    // Cập nhật lớp học
    public function update_class(Request $request, $id)
    {
        $messages = [
            'class_name.required'  => 'Tên lớp học là bắt buộc',
            'class_name.string'    => 'Tên lớp học phải là chuỗi ký tự',
            'class_name.max'       => 'Tên lớp học không được vượt quá 255 ký tự',
            'class_price.required' => 'Giá lớp học là bắt buộc',
            'class_price.numeric'  => 'Giá lớp học phải là số',
            'class_price.min'      => 'Giá lớp học phải lớn hơn hoặc bằng 0',
            'class_image.image'    => 'Ảnh phải là file hình',
            'class_image.mimes'    => 'Ảnh phải có định dạng jpg, jpeg, png, gif',
            'class_image.max'      => 'Ảnh không được vượt quá 2MB',
            'class_desc.string'    => 'Mô tả lớp học phải là chuỗi ký tự',
            'class_content.string' => 'Nội dung lớp học phải là chuỗi ký tự',
            'class_cate.required'  => 'Danh mục lớp học là bắt buộc',
            'class_cate.exists'    => 'Danh mục lớp học không tồn tại',
            'class_status.required'=> 'Trạng thái là bắt buộc',
            'class_status.in'      => 'Trạng thái không hợp lệ',
        ];

        $request->validate([
            'class_name'    => 'required|string|max:255',
            'class_price'   => 'required|numeric|min:0',
            'class_image'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'class_desc'    => 'nullable|string',
            'class_content' => 'nullable|string',
            'class_cate'    => 'required|exists:tbl_category_product,catgory_id',
            'class_status'  => 'required|in:0,1',
        ], $messages);

        $data = [
            'class_name'    => $request->class_name,
            'class_price'   => $request->class_price,
            'class_desc'    => $request->class_desc,
            'class_content' => $request->class_content,
            'category_id'   => $request->class_cate,
            'class_status'  => $request->class_status,
            'updated_at'    => now(),
        ];

        if ($request->hasFile('class_image')) {
            $image = $request->file('class_image');
            $image_name = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/classes'), $image_name);
            $data['class_image'] = $image_name;
        }

        DB::table('classes')->where('id', $id)->update($data);
        Session::put('message', 'Cập nhật lớp học thành công!');
        return Redirect::to('all-class');
    }

    // Xóa lớp học
    public function delete_class($id)
    {
        $class = DB::table('classes')->where('id', $id)->first();
        if ($class) {
            DB::table('classes')->where('id', $id)->delete();
            Session::put('message', 'Xóa lớp học thành công');
        } else {
            Session::put('message', 'Lớp học không tồn tại');
        }
        return Redirect::to('all-class');
    }
}
