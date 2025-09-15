<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GTController extends Controller
{
public function index(){
    $title ='Trang giới thiệu';
    return view('clients.blocks.gtcongty',compact('title'));
}
}
