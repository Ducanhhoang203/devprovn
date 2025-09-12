<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Hiển thị danh sách menu
    public function index()
    {
        // Chỉ phân trang menu cha, kèm children
        $menus = Menu::with('children')
            ->whereNull('parent_id')
            ->orderByDesc('order')
            ->paginate(6);

        return view('admin.all_menu', compact('menus'));
    }

    // Form tạo menu mới
    public function create()
    {
        $menus = Menu::whereNull('parent_id')->get(); // Chọn menu cha
        return view('admin.add_menu', compact('menus'));
    }

    // Lưu menu mới
    public function store(Request $request)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'url'       => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:menus,id',
            'order'     => 'nullable|integer',
            'status'    => 'nullable|boolean',
        ]);

        Menu::create([
            'title'     => $request->title,
            'url'       => $request->url,
            'parent_id' => $request->parent_id,
            'order'     => $request->order ?? 0,
            'status'    => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu đã được tạo thành công.');
    }

    // Form sửa menu
    public function edit($id)
    {
        $menu  = Menu::findOrFail($id);
        $menus = Menu::whereNull('parent_id')
            ->where('id', '!=', $id)
            ->get();

        return view('admin.edit_menu', compact('menu', 'menus'));
    }

    // Cập nhật menu
    public function update(Request $request, $id)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'url'       => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:menus,id|not_in:' . $id,
            'order'     => 'nullable|integer',
            'status'    => 'nullable|boolean',
        ]);

        $menu = Menu::findOrFail($id);

        $menu->update([
            'title'     => $request->title,
            'url'       => $request->url,
            'parent_id' => $request->parent_id,
            'order'     => $request->order ?? 0,
            'status'    => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu đã được cập nhật.');
    }

    // Xóa menu đệ quy tất cả cấp con
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        $this->deleteMenuRecursive($menu);

        return redirect()->route('menus.index')->with('success', 'Menu đã được xóa.');
    }

    // Hàm đệ quy xoá menu + tất cả menu con
    private function deleteMenuRecursive(Menu $menu)
    {
        foreach ($menu->children as $child) {
            $this->deleteMenuRecursive($child);
        }

        $menu->delete();
    }
}
