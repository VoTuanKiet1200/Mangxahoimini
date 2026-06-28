<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use Illuminate\Support\Facades\Auth;
use App\Models\ThongKeBanHang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\SanPham;
use App\Models\ThanhToan;

class DonHangDoanhNghiepController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'doanh_nghiep') {
            abort(403, 'Bạn không có quyền truy cập.');
        }

        $maDon         = $request->input('ma_don');
        $ttThanhToan   = $request->input('tt_thanh_toan');
        $query = DonHang::where('doanh_nghiep_id', $user->id)
            ->with(['chiTietDonHang.sanPham', 'thanhToan'])
            ->orderBy('ngay_dat', 'desc');

        if (!empty($maDon)) {
            $query->where('id', (int)$maDon);
        }

        if (in_array($ttThanhToan, ['cho_thanh_toan', 'da_thanh_toan'])) {
            $query->whereHas('thanhToan', function ($q) use ($ttThanhToan) {
                $q->where('trang_thai', $ttThanhToan);
            });
        }

        $donHangs = $query->paginate(5)->appends($request->query());

        return view('doanhnghiep.donhang.index', compact('donHangs'));
    }

    public function show($id)
    {
        $user = Auth::user();

        $donHang = DonHang::where('doanh_nghiep_id', $user->id)
            ->with(['chiTietDonHang.sanPham', 'thanhToan'])
            ->findOrFail($id);

        return view('doanhnghiep.donhang.show', compact('donHang'));
    }

    public function updateTrangThai(Request $request, $id)
    {
        $request->validate([
            'trang_thai' => 'required|in:cho_xac_nhan,dang_giao,hoan_thanh,huy',
        ]);

        $user = Auth::user();
        $donHang = DonHang::where('doanh_nghiep_id', $user->id)
            ->with('chiTietDonHang.sanPham')->findOrFail($id);

        $oldStatus = $donHang->trang_thai;
        $newStatus = $request->trang_thai;
        $donHang->update(['trang_thai' => $newStatus]);

        if ($oldStatus !== 'hoan_thanh' && $newStatus === 'hoan_thanh') {


            $this->capNhatThongKe($donHang);


            foreach ($donHang->chiTietDonHang as $ct) {
                if ($ct->sanPham) {
                    $ct->sanPham->increment('da_ban', $ct->so_luong);
                }
            }
        }

        return redirect()->back()->with('success', 'Cập nhật trạng thái đơn hàng thành công!');
    }

    protected function capNhatThongKe($donHang)
    {
        $doanhNghiepId = $donHang->doanh_nghiep_id;
        $ngayHomNay = now()->toDateString();
        $soSanPhamBan = $donHang->chiTietDonHang()->sum('so_luong');

        $thongKe = ThongKeBanHang::where('doanh_nghiep_id', $doanhNghiepId)
            ->where('thoi_gian', $ngayHomNay)
            ->first();

        if ($thongKe) {
            $thongKe->tong_doanh_thu += $donHang->tong_tien;
            $thongKe->so_don_hang += 1;
            $thongKe->so_san_pham_ban += $soSanPhamBan;
            $thongKe->save();
        } else {

            ThongKeBanHang::create([
                'doanh_nghiep_id' => $doanhNghiepId,
                'tong_doanh_thu' => $donHang->tong_tien,
                'so_don_hang' => 1,
                'so_san_pham_ban' => $soSanPhamBan,
                'thoi_gian' => $ngayHomNay,
            ]);
        }
    }
    public function updateTrangThaiThanhToan(Request $request, $id)
    {
        $request->validate([
            'trang_thai' => 'required|in:cho_thanh_toan,da_thanh_toan,that_bai',
        ]);

        $user = Auth::user();

        $thanhToan = ThanhToan::where('id', $id)
            ->whereHas('donHang', function ($q) use ($user) {
                $q->where('doanh_nghiep_id', $user->id);
            })
            ->firstOrFail();

        $thanhToan->update([
            'trang_thai' => $request->trang_thai,
        ]);

        return redirect()->back()->with('success', 'Cập nhật trạng thái thanh toán thành công!');
    }
}
