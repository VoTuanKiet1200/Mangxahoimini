<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DoanhNghiep;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\SanPham;
use Illuminate\Support\Facades\DB;
use App\Models\BaiViet;
use App\Models\DonHang;

use App\Models\ThongBao;

class DoanhNghiepThongBaoController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $thongBaos = ThongBao::where('user_id', $user->id)
            ->whereNotNull('link')->where('link', 'like', '%/doanhnghiep/donhang/%')->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('doanhnghiep.thongbao.index', compact('thongBaos'));
    }


    public function markAsRead($id)
    {
        $user = auth()->user();

        $tb = ThongBao::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $tb->da_doc = 1;
        $tb->save();

        return back();
    }
}
