@extends('layouts.app')
@section('title', 'Đăng ký')

@section('content')
<div class="card p-4 mx-auto" style="max-width:400px;">
    <h4 class="text-center mb-3">🧾 Tạo tài khoản</h4>
    <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <input class="form-control mb-3" type="text" name="hoten" placeholder="Họ tên" required>
        <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
        <input class="form-control mb-3" type="password" name="password" placeholder="Mật khẩu" required>
        <button class="btn btn-primary w-100">Đăng ký</button>
    </form>
    <p class="text-center mt-3">Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a></p>
</div>
@endsection
