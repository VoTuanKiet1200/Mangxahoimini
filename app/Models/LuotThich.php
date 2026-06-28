<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LuotThich extends Model
{
    use HasFactory;

    protected $table = 'luot_thich';
    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'bai_viet_id',
        'san_pham_id',
        'cam_xuc',
        'ngay_thich',
    ];

    public function baiViet()
    {
        return $this->belongsTo(BaiViet::class, 'bai_viet_id', 'id');
    }
    public function sanPham()
    {
        return $this->belongsTo(SanPham::class, 'san_pham_id', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
