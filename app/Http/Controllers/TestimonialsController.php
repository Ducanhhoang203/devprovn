<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestimonialsController extends Controller
{
    // ✅ Hiển thị form thêm testimonial
    public function add_testimonial()
    {
        $testimonials = DB::table('testimonials')->orderBy('id', 'desc')->get();
        return view('admin.add_testimonial', compact('testimonials'));
    }

    // ✅ Lưu testimonial mới
    public function save_testimonial(Request $request)
    {
        $request->validate([
            'testimonial_text' => 'required|string',
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'testimonial_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:6048',
        ]);

        $upload_path = public_path('uploads/testimonials');
        if (!file_exists($upload_path)) mkdir($upload_path, 0755, true);

        $image = '';
        if ($request->hasFile('testimonial_image')) {
            $file = $request->file('testimonial_image');
            $image = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($upload_path, $image);
        }

        DB::table('testimonials')->insert([
            'testimonial_text' => $request->testimonial_text,
            'testimonial_image' => $image,
            'name' => $request->name,
            'designation' => $request->designation,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Thêm testimonial thành công!');
    }

    // ✅ Hiển thị danh sách tất cả testimonials
    public function all_testimonial()
    {
        $all_testimonials = DB::table('testimonials')->orderBy('id','desc')->paginate(6);
        return view('admin.all_testimonial', compact('all_testimonials'));
    }

    // ✅ Hiển thị form sửa testimonial
    public function edit_testimonial($id)
    {
        $testimonial = DB::table('testimonials')->where('id', $id)->first();
        if (!$testimonial) return redirect()->back()->with('error', 'Testimonial không tồn tại!');

        return view('admin.edit_testimonial', compact('testimonial'));
    }

    // ✅ Cập nhật testimonial
    public function update_testimonial(Request $request, $id)
    {
        $request->validate([
            'testimonial_text' => 'required|string',
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'testimonial_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:6048',
        ]);

        $upload_path = public_path('uploads/testimonials');
        if (!file_exists($upload_path)) mkdir($upload_path, 0755, true);

        $testimonial = DB::table('testimonials')->where('id', $id)->first();
        if (!$testimonial) return redirect()->back()->with('error', 'Testimonial không tồn tại!');

        $image = $testimonial->testimonial_image;
        if ($request->hasFile('testimonial_image')) {
            $oldPath = public_path('uploads/testimonials/'.$image);
            if ($image && file_exists($oldPath)) unlink($oldPath);

            $file = $request->file('testimonial_image');
            $image = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($upload_path, $image);
        }

        DB::table('testimonials')->where('id', $id)->update([
            'testimonial_text' => $request->testimonial_text,
            'testimonial_image' => $image,
            'name' => $request->name,
            'designation' => $request->designation,
            'updated_at' => now(),
        ]);

        return redirect()->route('all.testimonial')->with('success', 'Cập nhật testimonial thành công!');
    }

    // ✅ Xóa testimonial
    public function delete_testimonial($id)
    {
        $testimonial = DB::table('testimonials')->where('id', $id)->first();
        if (!$testimonial) return redirect()->back()->with('error', 'Testimonial không tồn tại!');

        if (!empty($testimonial->testimonial_image)) {
            $path = public_path('uploads/testimonials/'.$testimonial->testimonial_image);
            if (file_exists($path)) unlink($path);
        }

        DB::table('testimonials')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Xóa testimonial thành công!');
    }
}
