@extends('layouts.app')
@section('title', 'Đặt chỗ trạm sạc')

@section('content')
<div class="container mt-5">
    <h3 class="mb-4 text-center">🔌 Đặt chỗ trạm sạc</h3>

    {{-- Thông báo --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('datcho') }}" method="POST" class="card p-4 shadow-sm">
        @csrf

        {{-- 🔹 Thông tin người dùng --}}
        <div class="mb-4 border rounded p-3 bg-light">
            <h5 class="fw-bold mb-3">👤 Thông tin người dùng</h5>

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
                    <input type="email" class="form-control" value="{{ Auth::user()->email }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="fw-bold">🏠 Địa chỉ:</label>
                    <input type="text" class="form-control" value="{{ Auth::user()->diachi }}" readonly>
                </div>
            </div>

            {{-- Ẩn user_id để gửi vào controller --}}
            <input type="hidden" name="user_id" value="{{ Auth::user()->user_id }}">
        </div>

        {{-- 🔹 Chọn trạm sạc --}}
        <div class="mb-3">
            <label class="fw-bold">🚗 Chọn trạm sạc:</label>
            <select name="tram_sac_id" class="form-control" required>
                <option value="">-- Chọn trạm sạc --</option>
                @foreach ($trams as $tram)
                    <option value="{{ $tram->tramsac_id }}">{{ $tram->tentram }} - {{ $tram->diachi }}</option>
                @endforeach
            </select>
        </div>

        {{-- 🔹 Giờ bắt đầu --}}
        <div class="mb-3">
            <label class="fw-bold">⏰ Giờ bắt đầu:</label>
            <input type="datetime-local" name="timebatdau" class="form-control" required>
        </div>

        {{-- 🔹 Giờ kết thúc --}}
        <div class="mb-3">
            <label class="fw-bold">⏳ Giờ kết thúc:</label>
            <input type="datetime-local" name="timeketthuc" class="form-control" required>
        </div>

        {{-- 🔹 Nút xác nhận --}}
        <button type="submit" class="btn btn-primary w-100">✅ Xác nhận đặt chỗ</button>
    </form>

    <a href="{{ route('home') }}" class="btn btn-outline-secondary mt-3">← Quay lại</a>
</div>
@endsection
