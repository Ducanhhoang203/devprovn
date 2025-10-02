<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use  App\Models\Product;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    // Lấy danh mục còn hiển thị
    $cate_product = DB::table('tbl_category_product')
        ->where('catgory_status', 1)
        ->orderBy('catgory_id', 'desc')
        ->get();

    // Lấy thương hiệu còn hiển thị
    $brand_product = DB::table('tbl_brand')
        ->where('brand_status', 1)
        ->orderBy('brand_id', 'desc')
        ->get();

    $title = "Lớp Học Lập Trình";
   

    // Lấy tất cả lớp học còn hiển thị (class_status = 1)
    $all_classes = DB::table('classes')
        ->join('tbl_category_product', 'classes.category_id', '=', 'tbl_category_product.catgory_id')
        ->where('classes.class_status', 1)
        ->orderBy('classes.id', 'desc')
        ->get();

    return view('clients.aboutTwo', compact('title'))
        ->with('category', $cate_product)
        ->with('brand', $brand_product)
        ->with('class', $all_classes)


        ; // Đổi 'product' thành 'all_classes' nếu muốn
        
}
 public function About1(){
    $title ='DevPro Edu';
    $instructors = DB::table('tbl_instructors')->orderBy('instructors_id','desc')->get();
    $product = DB::table('tbl_product')->orderBy('product_id','desc')->limit(4)->get();
    $video = DB::table('videos')->orderBy('id', 'desc')->first();

    return view('clients.about', compact('title','instructors','product','video'));
 }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
