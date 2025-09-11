<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    public function sendPhone(Request $request)
    {
        // Validate SĐT (từ 9-15 chữ số)
        $request->validate([
            'phone' => 'required|regex:/^[0-9]{9,15}$/'
        ], [
            'phone.required' => 'Vui lòng nhập số điện thoại',
            'phone.regex' => 'Số điện thoại không hợp lệ'
        ]);

        $to_email = "hangmnm@gmail.com";
        $data = ['phone' => $request->phone];

        // Gửi mail
        Mail::send('clients.newsletter', $data, function ($message) use ($to_email) {
            $message->to($to_email)->subject("Đăng ký nhận hỗ trợ qua SĐT");
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Cảm ơn! Chúng tôi đã nhận số điện thoại của bạn.'
        ]);
    }
}
