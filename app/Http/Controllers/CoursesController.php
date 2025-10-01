<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CoursesController extends Controller
{
    public function add_courses()
    {
        // Lấy sản phẩm và phân trang (mỗi trang 6 sản phẩm)
       $all_product = DB::table('tbl_product')
    ->join('tbl_brand', 'tbl_brand.brand_id', '=', 'tbl_product.brand_id')
    ->select('tbl_product.*', 'tbl_brand.brand_name') // nên select rõ cột
    ->where('tbl_product.product_status', 1)
    ->orderBy('tbl_product.slug', 'desc')
    ->paginate(8);


        $title = 'Khóa Học';
        return view('clients.courses', compact('title', 'all_product'));
    }
}
