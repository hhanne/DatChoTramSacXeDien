@extends('layouts.app')
@section('title', 'Lịch sử đặt chỗ')

@section('content')
<h3 class="mb-3">📅 Lịch sử đặt chỗ</h3>

@if($lichsu->count() == 0)
    <p class="text-muted">Bạn chưa có lịch sử đặt chỗ nào.</p>
@else
<table class="table table-bordered bg-white shadow-sm">
    <thead style="background-color:#a3c4f3; color:white;">
        <tr>
            <th>Trạm sạc</th>
            <th>Ngày</th>
            <th>Giờ bắt đầu</th>
            <th>Giờ kết thúc</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
    @foreach($lichsu as $item)
        <tr>
            <td>{{ $item->tramSac->tentram ?? 'N/A' }}</td>
            <td>{{ $item->ngaydat }}</td>
            <td>{{ $item->timebatdau }}</td>
            <td>{{ $item->timeketthuc }}</td>
            <td>{{ $item->trangthai }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif

<a href="{{ route('home') }}" class="btn btn-outline-primary">← Quay lại</a>
@endsection
