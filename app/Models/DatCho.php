<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DatCho extends Model
{
    protected $table = 'datcho';
    protected $primaryKey = 'datcho_id';
    public $timestamps = false; // ✅ vì bảng không có created_at, updated_at

    protected $fillable = [
        'ngaydat', 'timebatdau', 'timeketthuc',
        'user_id', 'tramsac_id', 'congsac_id', 'trangthai'
    ];

    // Quan hệ với trạm sạc
    public function tramSac()
    {
        return $this->belongsTo(TramSac::class, 'tramsac_id', 'tramsac_id');
    }
}
