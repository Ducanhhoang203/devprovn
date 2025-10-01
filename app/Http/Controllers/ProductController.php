<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use App\Models\Product;
use League\CommonMark\CommonMarkConverter;
use Illuminate\Support\Str; // để tạo slug

class ProductController extends Controller
{
    // Thêm sản phẩm mới
    public function add_product()
    {
        $cate_product = DB::table('tbl_category_product')->orderBy('catgory_id', 'desc')->get();
        $brand_product = DB::table('tbl_brand')->orderBy('brand_id', 'desc')->get();
        return view('admin.add_product', compact('cate_product', 'brand_product'));
    }

    // Hiển thị tất cả sản phẩm
    public function all_product()
    {
       $all_product = DB::table('tbl_product')
    ->join('tbl_category_product', 'tbl_category_product.catgory_id', '=', 'tbl_product.category_id')
    ->join('tbl_brand', 'tbl_brand.brand_id', '=', 'tbl_product.brand_id')
    ->select(
        'tbl_product.product_id',
        'tbl_product.product_name',
        'tbl_product.product_price',
        'tbl_product.product_image',
        'tbl_product.product_status',
        'tbl_category_product.catgory_name',
        'tbl_brand.brand_name'
    )
    ->distinct()
    ->orderBy('tbl_product.product_id', 'desc')
    ->paginate(6);


        return view('admin.all_product', compact('all_product'));
    }

    // Lưu sản phẩm mới
    public function save_product(Request $request)
    {
        $messages = [
            'required' => ':attribute không được để trống',
            'string'   => ':attribute phải là chuỗi ký tự',
            'numeric'  => ':attribute phải là số',
            'min'      => ':attribute phải lớn hơn hoặc bằng :min',
            'image'    => ':attribute phải là ảnh hợp lệ',
            'mimes'    => ':attribute phải có định dạng: :values',
            'exists'   => ':attribute không tồn tại trong hệ thống',
            'in'       => ':attribute phải là giá trị hợp lệ',
            'max'      => ':attribute không được vượt quá :max ký tự',
        ];

        $attributes = [
            'product_name'    => 'Tên sản phẩm',
            'product_content' => 'Nội dung sản phẩm',
            'product_price'   => 'Giá sản phẩm',
            'product_desc'    => 'Mô tả sản phẩm',
            'product_status'  => 'Trạng thái sản phẩm',
            'product_image'   => 'Ảnh sản phẩm',
            'product_cate'    => 'Danh mục sản phẩm',
            'product_brand'   => 'Thương hiệu sản phẩm',
        ];

        $request->validate([
            'product_name'    => 'required|string|max:255',
            'product_content' => 'required|string',
            'product_price'   => 'required|numeric|min:0',
            'product_desc'    => 'required|string',
            'product_status'  => 'required|in:0,1',
            'product_image'   => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
            'product_cate'    => 'required|exists:tbl_category_product,catgory_id',
            'product_brand'   => 'required|exists:tbl_brand,brand_id',
        ], $messages, $attributes);

        // Tạo slug tự động
        $slug = Str::slug($request->product_name);

        $data = [
            'product_name'    => $request->product_name,
            'product_content' => $request->product_content,
            'product_price'   => $request->product_price,
            'category_id'     => $request->product_cate,
            'brand_id'        => $request->product_brand,
            'product_desc'    => $request->product_desc,
            'product_status'  => $request->product_status,
            'slug'            => $slug,
            'created_at'      => now(),
            'updated_at'      => now(),
        ];

        // Xử lý ảnh
        if ($request->hasFile('product_image')) {
            $image = $request->file('product_image');
            $image_name = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $upload_path = public_path('uploads/product');
            if (!file_exists($upload_path)) {
                mkdir($upload_path, 0755, true);
            }
            $image->move($upload_path, $image_name);
            $data['product_image'] = $image_name;
        }

        DB::table('tbl_product')->insert($data);
        Session::put('message', 'Thêm sản phẩm thành công!');
        return Redirect::to('add-product');
    }

    // Chỉnh sửa sản phẩm
    public function edit_product($product_id)
    {
        $cate_product = DB::table('tbl_category_product')->orderBy('catgory_id', 'desc')->get();
        $brand_product = DB::table('tbl_brand')->orderBy('brand_id', 'desc')->get();
        $edit_value = DB::table('tbl_product')->where('product_id', $product_id)->first();

        if (!$edit_value) {
            Session::put('message', 'Sản phẩm không tồn tại');
            return Redirect::to('all-product');
        }

        return view('admin.edit_product', compact('edit_value', 'cate_product', 'brand_product'));
    }

    // Cập nhật sản phẩm
    public function update_product(Request $request, $product_id)
    {
        $messages = [
            'required' => ':attribute không được để trống',
            'string'   => ':attribute phải là chuỗi ký tự',
            'numeric'  => ':attribute phải là số',
            'min'      => ':attribute phải lớn hơn hoặc bằng :min',
            'image'    => ':attribute phải là ảnh hợp lệ',
            'mimes'    => ':attribute phải có định dạng: :values',
            'exists'   => ':attribute không tồn tại trong hệ thống',
            'in'       => ':attribute phải là giá trị hợp lệ',
            'max'      => ':attribute không được vượt quá :max ký tự',
        ];

        $attributes = [
            'product_name'    => 'Tên sản phẩm',
            'product_content' => 'Nội dung sản phẩm',
            'product_price'   => 'Giá sản phẩm',
            'product_desc'    => 'Mô tả sản phẩm',
            'product_status'  => 'Trạng thái sản phẩm',
            'product_image'   => 'Ảnh sản phẩm',
            'product_cate'    => 'Danh mục sản phẩm',
            'product_brand'   => 'Thương hiệu sản phẩm',
        ];

        $request->validate([
            'product_name'    => 'required|string|max:255',
            'product_content' => 'required|string',
            'product_price'   => 'required|numeric|min:0',
            'product_desc'    => 'required|string',
            'product_status'  => 'required|in:0,1',
            'product_image'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'product_cate'    => 'required|exists:tbl_category_product,catgory_id',
            'product_brand'   => 'required|exists:tbl_brand,brand_id',
        ], $messages, $attributes);

        $slug = Str::slug($request->product_name);

        $data = [
            'product_name'    => $request->product_name,
            'product_desc'    => $request->product_desc,
            'product_content' => $request->product_content,
            'product_price'   => $request->product_price,
            'product_status'  => $request->product_status,
            'category_id'     => $request->product_cate,
            'brand_id'        => $request->product_brand,
            'slug'            => $slug,
            'updated_at'      => now(),
        ];

        // Nếu có ảnh mới thì cập nhật
        if ($request->hasFile('product_image')) {
            $get_image = $request->file('product_image');
            $new_image_name = time() . '_' . $get_image->getClientOriginalName();
            $get_image->move(public_path('uploads/product'), $new_image_name);
            $data['product_image'] = $new_image_name;
        }

        DB::table('tbl_product')->where('product_id', $product_id)->update($data);
        Session::put('message', 'Cập nhật sản phẩm thành công!');
        return Redirect::to('all-product');
    }

    // Xóa sản phẩm
    public function delete_product($product_id)
    {
        $product = Product::find($product_id);
        if ($product) {
            $product->delete();
            Session::put('message', 'Xóa sản phẩm thành công');
        } else {
            Session::put('message', 'Sản phẩm không tồn tại');
        }
        return Redirect::to('all-product');
    }

    // Chi tiết sản phẩm theo slug (URL đẹp)
    public function detail_product_by_slug($slug)
    {
        $product = DB::table('tbl_product')
            ->join('tbl_category_product', 'tbl_category_product.catgory_id', '=', 'tbl_product.category_id')
            ->join('tbl_brand', 'tbl_brand.brand_id', '=', 'tbl_product.brand_id')
            ->where('tbl_product.slug', $slug)
            ->first();

        if (!$product) {
            Session::put('message', 'Không tìm thấy sản phẩm!');
            return Redirect::to('/');
        }

        // Chuyển Markdown sang HTML
        $converter = new CommonMarkConverter();
        $product->product_content_html = $converter->convert($product->product_content);

        // Lấy dữ liệu liên quan
       $curriculums = DB::table('tbl_curriculums')
    ->where('product_id', $product->product_id)
    ->get()
    ->map(function ($curri) use ($converter) {
        $curri->content_html = $converter->convert($curri->curriculums_content);
        return $curri;
    });
        $instructors = DB::table('tbl_instructors')->where('product_id', $product->product_id)->get();
        $faqs = DB::table('tbl_faqschitiet')->where('product_id', $product->product_id)->get();
        $reviews = DB::table('tbl_review')->where('product_id', $product->product_id)->where('reviews_start', 1)->get();
        $instructors3 = DB::table('tbl_instructors')->where('product_id', $product->product_id)->first();

        $title = $product->product_name;

        return view('clients.chitietkhoahoc', compact('title', 'product', 'curriculums', 'instructors', 'faqs', 'reviews', 'instructors3'));
    }
}
