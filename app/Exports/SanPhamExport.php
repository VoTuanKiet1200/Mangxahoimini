<?php

namespace App\Exports;

use App\Models\SanPham;
use App\Models\DoanhNghiep;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SanPhamExport implements FromCollection, WithHeadings, WithMapping
{
    // 🧱 Tiêu đề cột trong Excel
    public function headings(): array
    {
        return [
            'ten_san_pham',
            'mo_ta',
            'hinh_anh',
            'gia',
            'so_luong',
            'trang_thai',
            'loai_id',
        ];
    }


    public function map($sp): array
    {
        return [
            $sp->ten_san_pham,
            $sp->mo_ta,
            $sp->hinh_anh,
            $sp->gia,
            $sp->so_luong,
            $sp->trang_thai,
            $sp->loai_id,
        ];
    }


    public function collection()
    {
        $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())->first();
        if (!$doanhNghiep) {
            return collect([]);
        }
        return SanPham::where('doanh_nghiep_id', $doanhNghiep->id)->get();
    }
}
