<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HanhViNguoiDung extends Model
{
    protected $table = 'hanh_vi_nguoi_dung';

    protected $fillable = [
        'nguoi_dung_id',
        'san_pham_id',
        'hanh_dong',
        'tu_khoa',
    ];
}
