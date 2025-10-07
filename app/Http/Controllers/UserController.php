<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function profile()
    {
        $user = Auth::user(); // Lấy thông tin người dùng đang đăng nhập
        return view('thongtin', compact('user')); // Hiển thị ra view
    }
}
