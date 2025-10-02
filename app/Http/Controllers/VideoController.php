<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VideoController extends Controller
{
    // Hàm convert link YouTube sang dạng embed
    private function convertYoutubeUrl($url)
    {
        // Nếu là dạng youtube.com/watch?v=xxxx
        if (strpos($url, "watch?v=") !== false) {
            return str_replace("watch?v=", "embed/", $url);
        }

        // Nếu là dạng youtu.be/xxxx
        if (strpos($url, "youtu.be") !== false) {
            $id = basename($url);
            return "https://www.youtube.com/embed/" . $id;
        }

        return $url; // fallback giữ nguyên nếu không phải YouTube
    }

    // Hiển thị form thêm video
    public function add_video()
    {
        return view('admin.add_video');
    }

    // Lưu video mới
    public function save_video(Request $request)
    {
        // Validate dữ liệu
        $request->validate([
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'video_url'   => 'required|url',  // bắt buộc là link hợp lệ
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
        ], [
            'video_url.required' => 'Vui lòng nhập link video',
            'video_url.url'      => 'Link video không hợp lệ',
            'thumbnail.image'    => 'Thumbnail phải là ảnh',
            'thumbnail.mimes'    => 'Ảnh phải có định dạng jpg, jpeg, png hoặc gif',
            'thumbnail.max'      => 'Ảnh không được vượt quá 2MB',
        ]);

        $data = $request->only(['title','description']);

        // Convert link video sang dạng embed
        $data['video_url'] = $this->convertYoutubeUrl($request->video_url);

        // Upload thumbnail nếu có
        if ($request->hasFile('thumbnail')) {
            $image = $request->file('thumbnail');
            $image_name = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads/videos'), $image_name);
            $data['thumbnail'] = 'uploads/videos/'.$image_name;
        }

        DB::table('videos')->insert($data);

        return redirect()->route('all.video')->with('success','Thêm video thành công!');
    }

    // Hiển thị tất cả video
    public function all_video()
    {
        $videos = DB::table('videos')->orderBy('id', 'desc')->get();
        return view('admin.all_video', compact('videos'));
    }

    // Hiển thị form sửa video
    public function edit_video($id)
    {
        $video = DB::table('videos')->where('id', $id)->first();
        return view('admin.edit_video', compact('video'));
    }

    // Cập nhật video
    public function update_video(Request $request, $id)
    {
        // Validate dữ liệu
        $request->validate([
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'video_url'   => 'required|url',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
        ], [
            'video_url.required' => 'Vui lòng nhập link video',
            'video_url.url'      => 'Link video không hợp lệ',
        ]);

        $data = $request->only(['title','description']);

        // Convert link YouTube sang dạng embed
        $data['video_url'] = $this->convertYoutubeUrl($request->video_url);

        // Nếu có upload thumbnail mới
        if ($request->hasFile('thumbnail')) {
            // Lấy thumbnail cũ
            $oldThumb = DB::table('videos')->where('id', $id)->value('thumbnail');
            if ($oldThumb && file_exists(public_path($oldThumb))) {
                unlink(public_path($oldThumb));
            }

            // Upload ảnh mới
            $image = $request->file('thumbnail');
            $image_name = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads/videos'), $image_name);
            $data['thumbnail'] = 'uploads/videos/'.$image_name;
        }

        DB::table('videos')->where('id', $id)->update($data);

        return redirect()->route('all.video')->with('success','Cập nhật video thành công!');
    }

    // Xóa video
    public function delete_video($id)
    {
        $video = DB::table('videos')->where('id', $id)->first();

        // Xóa thumbnail nếu có
        if ($video && $video->thumbnail && file_exists(public_path($video->thumbnail))) {
            unlink(public_path($video->thumbnail));
        }

        DB::table('videos')->where('id', $id)->delete();

        return redirect()->route('all.video')->with('success','Xóa video thành công!');
    }
}
