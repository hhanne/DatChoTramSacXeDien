<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $timestamps = false;

    protected $fillable = [
        'tendangnhap',
        'hoten',
        'gioitinh',
        'diachi',
        'ngaysinh',
        'sdt',
        'email',
        'matkhau',
        'phanquyen'
    ];

    protected $hidden = [
        'matkhau',
    ];

    // Laravel mặc định dùng cột "password", ta chỉ định lại:
    public function getAuthPassword()
    {
        return $this->matkhau;
    }

    // ✅ Hàm phân quyền
    public function isAdmin()
    {
        return $this->phanquyen === 'admin';
    }

    public function isUser()
    {
        return $this->phanquyen === 'user';
    }
}
