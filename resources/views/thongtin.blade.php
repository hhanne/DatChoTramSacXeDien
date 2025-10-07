@extends('layouts.app')
@section('title', 'Thông tin người dùng')

@section('content')
<div class="container mt-5">
    <h3 class="mb-4 text-center">👤 Thông tin người dùng</h3>

    <div class="card p-4 shadow-sm">
        {{-- 🔹 Tiêu đề thay đổi tùy theo vai trò --}}
        <h5 class="fw-bold mb-4 text-center">
            {{ Auth::user()->phanquyen == 'admin' ? '👑 Quản trị viên' : '🙋‍♂️ Người dùng' }}
        </h5>

        {{-- 🔹 Thông tin cá nhân --}}
        <div class="border rounded p-3 bg-light mb-4">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="fw-bold">👤 Họ và tên:</label>
                    <input type="text" class="form-control" value="{{ Auth::user()->hoten }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">🚻 Giới tính:</label>
                    <input type="text" class="form-control" value="{{ Auth::user()->gioitinh }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">📅 Ngày sinh:</label>
                    <input type="text" class="form-control" 
                           value="{{ \Carbon\Carbon::parse(Auth::user()->ngaysinh)->format('d/m/Y') }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">📞 Số điện thoại:</label>
                    <input type="text" class="form-control" value="{{ Auth::user()->sdt }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">📧 Email:</label>
                    <input type="text" class="form-control" value="{{ Auth::user()->email }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">🏠 Địa chỉ:</label>
                    <input type="text" class="form-control" value="{{ Auth::user()->diachi }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">🆔 Tên đăng nhập:</label>
                    <input type="text" class="form-control" value="{{ Auth::user()->tendangnhap }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">🔑 Phân quyền:</label>
                    <input type="text" class="form-control text-uppercase fw-bold text-center" 
                           value="{{ Auth::user()->phanquyen }}" readonly>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="fw-bold">📅 Ngày tạo tài khoản:</label>
                    <input type="text" class="form-control" 
                           value="{{ \Carbon\Carbon::parse(Auth::user()->ngaytaotk)->format('d/m/Y H:i') }}" readonly>
                </div>
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('home') }}" class="btn btn-outline-primary px-4">← Quay lại trang chủ</a>
        </div>
    </div>
</div>

<style>
body {
    background: linear-gradient(to bottom right, #e0f7ff, #f6faff);
}
.card {
    border-radius: 12px;
}
</style>
@endsection
