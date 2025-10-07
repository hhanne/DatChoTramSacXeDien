@extends('layouts.app')
@section('title', 'Đăng nhập')

@section('content')
<div class="card p-4 mx-auto" style="max-width:400px;">
    <h4 class="text-center mb-3">🔑 Đăng nhập</h4>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <input class="form-control mb-3" type="text" name="tendangnhap" placeholder="Tên đăng nhập" required>
        <input class="form-control mb-3" type="password" name="password" placeholder="Mật khẩu" required>
        <button class="btn btn-primary w-100">Đăng nhập</button>
    </form>
    <p class="text-center mt-3">Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký</a></p>
</div>
@endsection
