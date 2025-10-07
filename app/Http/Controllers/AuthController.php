<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

  public function login(Request $request)
{
    $request->validate([
        'tendangnhap' => 'required',
        'password' => 'required',
    ]);

    // ✅ Tìm user theo tên đăng nhập
    $user = User::where('tendangnhap', $request->tendangnhap)->first();

    // ✅ So sánh mật khẩu (chưa hash)
    if ($user && $user->matkhau === $request->password) {
        // ✅ Đăng nhập người dùng
        Auth::login($user);

        // ⚡️ Rất quan trọng — tạo session mới an toàn
        $request->session()->regenerate();

        // ✅ Phân quyền chuyển hướng
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isUser()) {
            return redirect()->route('home');
        }

        return redirect()->route('login')->withErrors([
            'phanquyen' => 'Tài khoản chưa được phân quyền hợp lệ.',
        ]);
    }

    return back()->withErrors([
        'tendangnhap' => 'Sai tên đăng nhập hoặc mật khẩu',
    ]);
}


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
