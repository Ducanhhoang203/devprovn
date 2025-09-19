<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class GTController extends Controller
{
public function index(){
    $title ='Trang giới thiệu';
    $instructors = DB::table('tbl_instructors')
    ->orderBy('instructors_id', 'desc')
    ->limit(8)
       ->get();
      $partners = DB::table('partners')->orderBy('id', 'desc')->get();
      $testimonials = DB::table('testimonials')->orderBy('id', 'desc')->first();
       $videos = DB::table('videos')->orderBy('id', 'desc')->first();
       $tabs = DB::table('about_tabs')->orderBy('id', 'desc')->limit(3)->get();
      $chung_nhan = DB::table('loi_dung')->orderBy('id','desc')->limit(3)->get();
      $donations = DB::table('donations')->orderBy('id', 'desc')->first();
    return view('clients.blocks.gtcongty',compact('title','instructors','partners','testimonials','videos','tabs','chung_nhan','donations'));
}
}
