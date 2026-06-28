<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BaiViet extends Model
{
    use HasFactory;

    protected $table = 'bai_viet';
    protected $primaryKey = 'id';
    protected $fillable = [
        'user_id',
        'noi_dung',
        'hinh_anh',
        'video',
        'luot_xem',
        'ngay_dang',
        'san_pham_id',

    ];
    protected $casts = [
        'hinh_anh' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function binhLuan()
    {
        return $this->hasMany(BinhLuan::class, 'bai_viet_id', 'id');
    }

    public function luotThich()
    {
        return $this->hasMany(LuotThich::class, 'bai_viet_id', 'id');
    }
    public function sanPham()
    {
        return $this->belongsTo(SanPham::class, 'san_pham_id');
    }
}
