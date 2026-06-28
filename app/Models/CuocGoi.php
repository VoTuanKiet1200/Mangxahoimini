<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuocGoi extends Model
{
    protected $table = 'cuoc_goi';

    protected $fillable = [
        'call_id',
        'nguoi_goi_id',
        'nguoi_nhan_id',
        'loai',
        'trang_thai',
        'ly_do_ket_thuc',
        'thoi_gian_bat_dau',
        'thoi_gian_ket_thuc',
        'thoi_luong',
    ];

    protected $casts = [
        'thoi_gian_bat_dau'  => 'datetime',
        'thoi_gian_ket_thuc' => 'datetime',
    ];
}
