<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TinNhan extends Model
{
    use HasFactory;

    protected $table = 'tin_nhan';
    protected $primaryKey = 'id';

    // Thêm 'loai_tin_nhan' vào $fillable để có thể gán giá trị khi tạo hoặc cập nhật tin nhắn
    protected $fillable = [
        'nguoi_gui_id',
        'nguoi_nhan_id',
        'noi_dung',
        'da_doc',
        'ngay_gui',
        'hinh_anh',
        'loai_tin_nhan', // Thêm dòng này
    ];

    // Quan hệ với bảng User (người gửi)
    public function nguoiGui()
    {
        return $this->belongsTo(User::class, 'nguoi_gui_id', 'id');
    }

    // Quan hệ với bảng User (người nhận)
    public function nguoiNhan()
    {
        return $this->belongsTo(User::class, 'nguoi_nhan_id', 'id');
    }
}
