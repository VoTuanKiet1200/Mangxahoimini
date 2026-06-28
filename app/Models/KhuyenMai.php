<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class KhuyenMai extends Model
{
    use HasFactory;

    protected $table = 'khuyen_mai';

    protected $fillable = [
        'doanh_nghiep_id',
        'ten_khuyen_mai',
        'muc_giam',
        'san_pham_id',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'trang_thai',
    ];

    protected $casts = [
        'ngay_bat_dau' => 'datetime',
        'ngay_ket_thuc' => 'datetime',
    ];

    public function doanhNghiep()
    {
        return $this->belongsTo(DoanhNghiep::class, 'doanh_nghiep_id');
    }

    public function sanPham()
    {
        return $this->belongsTo(SanPham::class, 'san_pham_id');
    }

    public function getConHieuLucAttribute()
    {
        $now = Carbon::now();

        return $this->trang_thai === 'hoat_dong'
            && $now->between($this->ngay_bat_dau, $this->ngay_ket_thuc);
    }
}
