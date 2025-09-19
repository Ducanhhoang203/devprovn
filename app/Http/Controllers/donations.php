<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class donations extends Controller
{
    //  Hiển thị form thêm donation
    public function add_donation()
    {
        $donations = DB::table('donations')->orderBy('id', 'desc')->get();
        return view('admin.add_donation', compact('donations'));
    }

    // Lưu donation mới
    public function save_donation(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:6048',
        ]);

        $upload_path = public_path('uploads/donations');
        if (!file_exists($upload_path)) mkdir($upload_path, 0755, true);

        $image = '';
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $image = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($upload_path, $image);
        }

        DB::table('donations')->insert([
            'title'       => $request->title,
            'description' => $request->description,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'image'       => $image,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return redirect()->back()->with('success', 'Thêm donation thành công!');
    }

    // Hiển thị danh sách donation
    public function all_donation()
    {
        $all_donations = DB::table('donations')->orderBy('id', 'desc')->paginate(6);
        return view('admin.all_donation', compact('all_donations'));
    }

    //  Hiển thị form sửa donation
    public function edit_donation($id)
    {
        $donation = DB::table('donations')->where('id', $id)->first();
        if (!$donation) return redirect()->back()->with('error', 'Donation không tồn tại!');

        return view('admin.edit_donation', compact('donation'));
    }

    //  Cập nhật donation
    public function update_donation(Request $request, $id)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:6048',
        ]);

        $upload_path = public_path('uploads/donations');
        if (!file_exists($upload_path)) mkdir($upload_path, 0755, true);

        $donation = DB::table('donations')->where('id', $id)->first();
        if (!$donation) return redirect()->back()->with('error', 'Donation không tồn tại!');

        $image = $donation->image;
        if ($request->hasFile('image')) {
            $oldPath = public_path('uploads/donations/'.$image);
            if ($image && file_exists($oldPath)) unlink($oldPath);

            $file = $request->file('image');
            $image = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($upload_path, $image);
        }

        DB::table('donations')->where('id', $id)->update([
            'title'       => $request->title,
            'description' => $request->description,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'image'       => $image,
            'updated_at'  => now(),
        ]);

        return redirect()->route('all.donation')->with('success', 'Cập nhật donation thành công!');
    }

    //  Xóa donation
    public function delete_donation($id)
    {
        $donation = DB::table('donations')->where('id', $id)->first();
        if (!$donation) return redirect()->back()->with('error', 'Donation không tồn tại!');

        if (!empty($donation->image)) {
            $path = public_path('uploads/donations/'.$donation->image);
            if (file_exists($path)) unlink($path);
        }

        DB::table('donations')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Xóa donation thành công!');
    }
}
