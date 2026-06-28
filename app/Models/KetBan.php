<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KetBan extends Model
{
    protected $table = 'ket_ban';

    protected $fillable = [
        'user_id',
        'ban_be_id',
        'ngay_ket_ban',
        'trang_thai'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function banBe()
    {
        return $this->belongsTo(User::class, 'ban_be_id');
    }
}
