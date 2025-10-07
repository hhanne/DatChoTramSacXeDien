@extends('layouts.app')
@section('title', 'Trang chủ')

@section('content')
<div class="container mt-5 text-center">
    <h2>🚗 Xin chào, {{ Auth::user()->hoten ?? Auth::user()->tendangnhap }} 👋</h2>
    <p class="text-muted mb-4">
        @if(Auth::user()->isAdmin())
            Bạn đang đăng nhập với quyền <strong>Quản trị viên</strong>.
        @else
            Chào mừng bạn đến với hệ thống đặt chỗ trạm sạc xe điện ⚡
        @endif
    </p>

    <div class="d-flex justify-content-center gap-3">
        @if(Auth::user()->isUser())
            <a href="{{ route('dat.cho.form') }}" class="btn btn-primary btn-lg px-5">
                ⚡ Đặt chỗ trạm sạc
            </a>
            <a href="{{ route('lichsu') }}" class="btn btn-outline-primary btn-lg px-5">
                📅 Xem lịch sử đặt chỗ
            </a>
        @elseif(Auth::user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-lg px-5">
                🛠 Quản lý hệ thống
            </a>
        @endif
    </div>
</div>

<style>
body {
    background: linear-gradient(to bottom right, #e0f7ff, #f6faff);
}
.btn-lg {
    border-radius: 12px;
    font-size: 18px;
}
</style>
@endsection
