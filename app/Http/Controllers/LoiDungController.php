<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoiDungController extends Controller
{
    public function them()
    {
        $loi_dung = DB::table('loi_dung')->orderBy('id', 'desc')->get();
        return view('admin.add', compact('loi_dung'));
    }

    public function luu(Request $request)
    {
        $request->validate([
            'noi_dung'   => 'required|string',
            'ten'        => 'required|string|max:255',
            'chuc_danh'  => 'required|string|max:255', // ✅ BẮT BUỘC
            'anh'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:6048',
        ], [
            'noi_dung.required'  => 'Vui lòng nhập nội dung lời chứng thực.',
            'ten.required'       => 'Vui lòng nhập tên người chứng thực.',
            'chuc_danh.required' => 'Vui lòng nhập chức danh.',
            'anh.image'          => 'Ảnh tải lên phải là hình ảnh.',
            'anh.mimes'          => 'Ảnh chỉ được phép có định dạng jpeg, png, jpg hoặc gif.',
            'anh.max'            => 'Ảnh không được vượt quá 6MB.',
        ]);

        $upload_path = public_path('uploads/loi_dung');
        if (!file_exists($upload_path)) mkdir($upload_path, 0755, true);

        $image = '';
        if ($request->hasFile('anh')) {
            $file = $request->file('anh');
            $image = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($upload_path, $image);
        }

        DB::table('loi_dung')->insert([
            'noi_dung'   => $request->noi_dung,
            'anh'        => $image,
            'ten'        => $request->ten,
            'chuc_danh'  => $request->chuc_danh,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Thêm lời chứng thực thành công!');
    }

    public function tatca()
    {
        $tat_ca = DB::table('loi_dung')->orderBy('id','desc')->paginate(6);
        return view('admin.all', compact('tat_ca'));
    }

    public function sua($id)
    {
        $loidung = DB::table('loi_dung')->where('id', $id)->first();
        if (!$loidung) {
            return redirect()->route('loidung.tatca')->with('error', 'Không tìm thấy dữ liệu!');
        }
        return view('admin.edit', compact('loidung'));
    }

    public function capnhat(Request $request, $id)
    {
        $request->validate([
            'noi_dung'   => 'required|string',
            'ten'        => 'required|string|max:255',
            'chuc_danh'  => 'required|string|max:255', // ✅ BẮT BUỘC
            'anh'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:6048',
        ], [
            'noi_dung.required'  => 'Vui lòng nhập nội dung lời chứng thực.',
            'ten.required'       => 'Vui lòng nhập tên người chứng thực.',
            'chuc_danh.required' => 'Vui lòng nhập chức danh.',
            'anh.image'          => 'Ảnh tải lên phải là hình ảnh.',
            'anh.mimes'          => 'Ảnh chỉ được phép có định dạng jpeg, png, jpg hoặc gif.',
            'anh.max'            => 'Ảnh không được vượt quá 6MB.',
        ]);

        $upload_path = public_path('uploads/loi_dung');
        if (!file_exists($upload_path)) mkdir($upload_path, 0755, true);

        $loi_dung = DB::table('loi_dung')->where('id', $id)->first();
        if (!$loi_dung) return redirect()->back()->with('error', 'Không tìm thấy dữ liệu!');

        $image = $loi_dung->anh;
        if ($request->hasFile('anh')) {
            $oldPath = public_path('uploads/loi_dung/'.$image);
            if ($image && file_exists($oldPath)) unlink($oldPath);

            $file = $request->file('anh');
            $image = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($upload_path, $image);
        }

        DB::table('loi_dung')->where('id', $id)->update([
            'noi_dung'   => $request->noi_dung,
            'anh'        => $image,
            'ten'        => $request->ten,
            'chuc_danh'  => $request->chuc_danh,
            'updated_at' => now(),
        ]);

        return redirect()->route('loidung.tatca')->with('success', 'Cập nhật thành công!');
    }

    public function xoa($id)
    {
        $loi_dung = DB::table('loi_dung')->where('id', $id)->first();
        if (!$loi_dung) return redirect()->back()->with('error', 'Không tìm thấy dữ liệu!');

        if (!empty($loi_dung->anh)) {
            $path = public_path('uploads/loi_dung/'.$loi_dung->anh);
            if (file_exists($path)) unlink($path);
        }

        DB::table('loi_dung')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Xóa thành công!');
    }
}
