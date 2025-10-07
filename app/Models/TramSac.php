<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TramSac extends Model
{
    use HasFactory;

    // 👇 chỉ định tên bảng đúng trong database
    protected $table = 'tramsac';

    // Cho phép thêm/sửa các cột sau
    protected $fillable = [
        'tentram',
        'diachi',
        'loaitram',
        'trangthai',
    ];
}
