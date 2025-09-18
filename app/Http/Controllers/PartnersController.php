<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PartnersController extends Controller
{
    // ✅ Hiển thị form thêm đối tác
    public function add_partner()
    {
        $partners = DB::table('partners')->orderBy('id', 'desc')->get();
        return view('admin.add_partner', compact('partners'));
    }

    // ✅ Lưu đối tác mới
    public function save_partner(Request $request)
    {
        $request->validate([
            'partner_name' => 'nullable|string|max:255',
            'partner_link' => 'nullable|url',
            'partner_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:6048',
        ], [
            'partner_logo.image' => 'Logo phải là ảnh hợp lệ.',
        ]);

        $upload_path = public_path('uploads/partners');
        if (!file_exists($upload_path)) mkdir($upload_path, 0755, true);

        $logo = '';
        if ($request->hasFile('partner_logo')) {
            $image = $request->file('partner_logo');
            $logo = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move($upload_path, $logo);
        }

        DB::table('partners')->insert([
            'partner_name' => $request->partner_name,
            'partner_link' => $request->partner_link,
            'partner_logo' => $logo,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Thêm đối tác thành công!');
    }

    // ✅ Hiển thị danh sách tất cả đối tác
    public function all_partner()
    {
        $all_partners = DB::table('partners')->orderBy('id','desc')->paginate(6);
        return view('admin.all_partner', compact('all_partners'));
    }

    // ✅ Hiển thị form sửa đối tác
    public function edit_partner($id)
    {
        $partner = DB::table('partners')->where('id', $id)->first();
        if (!$partner) return redirect()->back()->with('error', 'Đối tác không tồn tại!');
        return view('admin.edit_partner', compact('partner'));
    }

    // ✅ Cập nhật đối tác
    public function update_partner(Request $request, $id)
    {
        $request->validate([
            'partner_name' => 'nullable|string|max:255',
            'partner_link' => 'nullable|url',
            'partner_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:6048',
        ]);

        $upload_path = public_path('uploads/partners');
        if (!file_exists($upload_path)) mkdir($upload_path, 0755, true);

        $partner = DB::table('partners')->where('id', $id)->first();
        if (!$partner) return redirect()->back()->with('error', 'Đối tác không tồn tại!');

        $logo = $partner->partner_logo;
        if ($request->hasFile('partner_logo')) {
            $oldPath = public_path('uploads/partners/'.$logo);
            if ($logo && file_exists($oldPath)) unlink($oldPath);

            $image = $request->file('partner_logo');
            $logo = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move($upload_path, $logo);
        }

        DB::table('partners')->where('id', $id)->update([
            'partner_name' => $request->partner_name,
            'partner_link' => $request->partner_link,
            'partner_logo' => $logo,
            'updated_at' => now(),
        ]);

        return redirect()->route('all.partner')->with('success', 'Cập nhật đối tác thành công!');
    }

    // ✅ Xóa đối tác
    public function delete_partner($id)
    {
        $partner = DB::table('partners')->where('id', $id)->first();
        if (!$partner) return redirect()->back()->with('error', 'Đối tác không tồn tại!');

        if (!empty($partner->partner_logo)) {
            $path = public_path('uploads/partners/'.$partner->partner_logo);
            if (file_exists($path)) unlink($path);
        }

        DB::table('partners')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Xóa đối tác thành công!');
    }
}
