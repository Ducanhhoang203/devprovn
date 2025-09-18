<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class about_tabController extends Controller
{
    // Hiển thị form thêm tab
    public function add_tab()
    {
        return view('admin.add_tab');
    }

    // Lưu tab mới
    public function save_tab(Request $request)
    {
        $request->validate([
            'tab_title'   => 'required|string|max:255',
            'tab_icon'    => 'nullable|string|max:100',
            'tab_content' => 'nullable|string',
            'tab_image'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
        ], [
            'tab_title.required' => 'Vui lòng nhập tiêu đề tab',
            'tab_image.image'    => 'Ảnh tab phải là file hình ảnh',
            'tab_image.mimes'    => 'Ảnh phải có định dạng jpg, jpeg, png hoặc gif',
            'tab_image.max'      => 'Ảnh không được vượt quá 2MB',
        ]);

        $data = $request->only(['tab_title','tab_icon','tab_content']);

        // Upload ảnh nếu có
        if ($request->hasFile('tab_image')) {
            $image = $request->file('tab_image');
            $image_name = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads/about_tabs'), $image_name);
            $data['tab_image'] = 'uploads/about_tabs/'.$image_name;
        }

        DB::table('about_tabs')->insert($data);

        return redirect()->route('all.tab')->with('success','Thêm tab thành công!');
    }

    // Hiển thị tất cả tab
    public function all_tab()
    {
        $tabs = DB::table('about_tabs')->orderBy('id', 'desc')->get();
        return view('admin.all_tab', compact('tabs'));
    }

    // Hiển thị form sửa tab
    public function edit_tab($id)
    {
        $tab = DB::table('about_tabs')->where('id', $id)->first();
        return view('admin.edit_tab', compact('tab'));
    }

    // Cập nhật tab
    public function update_tab(Request $request, $id)
    {
        $request->validate([
            'tab_title'   => 'required|string|max:255',
            'tab_icon'    => 'nullable|string|max:100',
            'tab_content' => 'nullable|string',
            'tab_image'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
        ]);

        $data = $request->only(['tab_title','tab_icon','tab_content']);

        // Nếu có upload ảnh mới
        if ($request->hasFile('tab_image')) {
            $image = $request->file('tab_image');
            $image_name = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads/about_tabs'), $image_name);
            $data['tab_image'] = 'uploads/about_tabs/'.$image_name;
        }

        DB::table('about_tabs')->where('id', $id)->update($data);

        return redirect()->route('all.tab')->with('success','Cập nhật tab thành công!');
    }

    // Xóa tab
    public function delete_tab($id)
    {
        DB::table('about_tabs')->where('id', $id)->delete();
        return redirect()->route('all.tab')->with('success','Xóa tab thành công!');
    }
}
