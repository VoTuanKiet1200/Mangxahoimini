<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SanPham;
use App\Models\DonHang;
use App\Models\ChiTietDonHang;
use App\Models\ThanhToan;
use App\Models\ThongBao;
use App\Models\DoanhNghiep;
use App\Models\GioHang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\DatHangThanhCongEmail;

class DonHangController extends Controller
{
    public function showForm(Request $request, $id)
    {
        $sanPham = SanPham::findOrFail($id);

        $soLuong = max(1, (int) $request->get('so_luong', 1));

        $doanhNghiep = null;
        if ($sanPham->doanh_nghiep_id) {
            $doanhNghiep = DoanhNghiep::find($sanPham->doanh_nghiep_id);
        }
        return view('donhang.muasp', compact('sanPham', 'soLuong', 'doanhNghiep'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ten_nguoi_nhan'   => 'required|string|max:255',
            'so_dien_thoai'    => 'required|string|max:20',
            'email_nguoi_nhan' => 'required|email|max:255',
            'dia_chi_giao'     => 'required|string|max:255',
            'phuong_thuc'      => 'required|string',
            'san_pham_id'      => 'required|exists:san_pham,id',
        ]);

        $user = Auth::user();
        $sanPham = SanPham::findOrFail($request->san_pham_id);

        if ($sanPham->so_luong < 1) {
            return back()->with('error', '⚠️ Sản phẩm đã hết hàng.');
        }

        $km = $sanPham->khuyenMaiHienTai()->first();
        $giaSauKhuyenMai = $km ? $sanPham->gia_sau_khuyen_mai : $sanPham->gia;

        $soLuong = max(1, (int) $request->so_luong);

        $tongGoc = $sanPham->gia * $soLuong;
        $tongSauGiam = $giaSauKhuyenMai * $soLuong;
        $tongGiam = $tongGoc - $tongSauGiam;
        $vat = $tongSauGiam * 0.1;
        $tongCuoi = $tongSauGiam + $vat;

        DB::beginTransaction();
        try {
            $doanhNghiepId = $sanPham->doanh_nghiep_id ?? null;

            $donHang = DonHang::create([
                'user_id'          => $user->id,
                'doanh_nghiep_id'  => $doanhNghiepId,
                'ten_nguoi_nhan'   => $request->ten_nguoi_nhan,
                'so_dien_thoai'    => $request->so_dien_thoai,
                'email_nguoi_nhan' => $request->email_nguoi_nhan,
                'dia_chi_giao'     => $request->dia_chi_giao,
                'tong_tien'        => $tongCuoi,
                'trang_thai'       => 'cho_xac_nhan',
            ]);

            ChiTietDonHang::create([
                'don_hang_id' => $donHang->id,
                'san_pham_id' => $sanPham->id,
                'so_luong'    => $soLuong,
                'don_gia'     => $giaSauKhuyenMai,
            ]);



            $trangThaiThanhToan = $request->phuong_thuc === 'chuyen_khoan'
                ? 'cho_thanh_toan'                    : 'da_thanh_toan';
            $thanhToan = ThanhToan::create([
                'don_hang_id'   => $donHang->id,
                'so_tien'       => $tongCuoi,
                'phuong_thuc'   => $request->phuong_thuc,
                'trang_thai'    => $trangThaiThanhToan,
                'ma_giao_dich'  => Str::upper(Str::random(10)),
            ]);


            $sanPham->decrement('so_luong', $soLuong);

            $sanPham->refresh();
            $sanPham->capNhatTrangThaiTheoSoLuong();
            if ($doanhNghiepId) {
                $doanhNghiep = DoanhNghiep::find($doanhNghiepId);
                if ($doanhNghiep && $doanhNghiep->user_id) {
                    ThongBao::create([
                        'user_id'  => $doanhNghiep->user_id,
                        'noi_dung' => 'Bạn có đơn hàng mới từ khách hàng "' . $user->name . '" — mã đơn #' . $donHang->id,
                        'link'     => null,
                    ]);
                }
            }

            ThongBao::create([
                'user_id'  => $user->id,
                'noi_dung' => 'Đặt hàng thành công! Mã đơn #' . $donHang->id . ' — vui lòng chờ doanh nghiệp xác nhận.',
                'link'     => route('donhang.daMua'),
            ]);
            Mail::to($user->email)
                ->send(new DatHangThanhCongEmail($donHang->load('doanhNghiep')));
            if ($request->phuong_thuc === 'vi_dien_tu') {

                $thanhToan->update(['trang_thai' => 'cho_thanh_toan']);

                $embedData = json_encode([
                    'redirecturl' => route('donhang.daMua'),
                    'order_id'    => $donHang->id,
                ]);

                $description = "Thanh toán ZaloPay cho đơn #" . $donHang->id;
                $appTransId  = date('ymd') . '_' . $donHang->id;

                $zp  = app(\App\Services\ZaloPayService::class);
                $res = $zp->createOrder($tongCuoi, $description, $appTransId, $embedData);

                DB::commit();

                if (!isset($res['order_url'])) {
                    return back()->with('error', 'Lỗi tạo đơn ZaloPay: ' . json_encode($res, JSON_UNESCAPED_UNICODE));
                }

                return redirect()->away($res['order_url']);
            }


            DB::commit();

            return redirect()->route('donhang.thanhcong')
                ->with('success', 'Đặt hàng thành công! Giá đã bao gồm khuyến mãi và VAT.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra khi đặt hàng: ' . $e->getMessage());
        }
    }

    public function daMua()
    {
        $user = Auth::user();

        $donHangs = DonHang::where('user_id', $user->id)
            ->with(['chiTietDonHang.sanPham', 'thanhToan'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('donhang.damua', compact('donHangs'));
    }
    public function destroy($id)
    {
        $donHang = DonHang::with('doanhNghiep')->findOrFail($id);

        if ($donHang->user_id !== Auth::id() || !in_array($donHang->trang_thai, ['cho_xac_nhan', 'da_huy'])) {
            return redirect()->back()->with('error', 'Bạn không thể xóa đơn hàng này.');
        }

        DB::beginTransaction();
        try {
            $user = Auth::user();

            $doanhNghiep = $donHang->doanhNghiep;

            $donHang->chiTietDonHang()->delete();

            $donHang->delete();

            if ($doanhNghiep && $doanhNghiep->user_id) {
                ThongBao::create([
                    'user_id'  => $doanhNghiep->user_id,
                    'noi_dung' => 'Khách hàng "' . $user->name . '" đã xóa đơn hàng #' . $donHang->id,
                    'link'     => null,
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Đã xóa đơn hàng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi xóa: ' . $e->getMessage());
        }
    }
    public function datHangTuGioHang(Request $request)
    {
        $user = Auth::user();
        $gioHangs = GioHang::where('user_id', $user->id)->with('sanPham')->get();

        if ($gioHangs->isEmpty()) {
            return back()->with('error', 'Giỏ hàng trống!');
        }

        DB::beginTransaction();
        try {
            $nhomTheoDoanhNghiep = $gioHangs->groupBy(fn($g) => $g->sanPham->doanh_nghiep_id);
            $tatCaMaDon = [];

            foreach ($nhomTheoDoanhNghiep as $doanhNghiepId => $items) {
                $tongGoc = $items->sum(fn($i) => $i->so_luong * $i->sanPham->gia);
                $tongSauGiam = $items->sum(function ($i) {
                    $km = $i->sanPham->khuyenMaiHienTai()->first();
                    $gia = $km ? $i->sanPham->gia_sau_khuyen_mai : $i->sanPham->gia;
                    return $i->so_luong * $gia;
                });

                $tongGiam = $tongGoc - $tongSauGiam;
                $vat = $tongSauGiam * 0.1;
                $tongCuoi = $tongSauGiam + $vat;

                $donHang = DonHang::create([
                    'user_id'         => $user->id,
                    'doanh_nghiep_id' => $doanhNghiepId,
                    'ten_nguoi_nhan'  => $user->name,
                    'so_dien_thoai'   => $user->so_dien_thoai ?? 'Chưa có',
                    'email_nguoi_nhan' => $user->email,
                    'dia_chi_giao'    => $request->dia_chi_giao ?? 'Chưa cập nhật',
                    'tong_tien'       => $tongCuoi,
                    'trang_thai'      => 'cho_xac_nhan',
                ]);

                $tatCaMaDon[] = $donHang->id;

                foreach ($items as $item) {
                    $km = $item->sanPham->khuyenMaiHienTai()->first();
                    $gia = $km ? $item->sanPham->gia_sau_khuyen_mai : $item->sanPham->gia;

                    ChiTietDonHang::create([
                        'don_hang_id' => $donHang->id,
                        'san_pham_id' => $item->san_pham_id,
                        'so_luong'    => $item->so_luong,
                        'don_gia'     => $gia,
                    ]);

                    $item->sanPham->decrement('so_luong', $item->so_luong);

                    $item->sanPham->refresh();
                    $item->sanPham->capNhatTrangThaiTheoSoLuong();
                }

                $maGiaoDich = null;
                if (($request->phuong_thuc ?? '') === 'chuyen_khoan') {
                    $maGiaoDich = strtoupper(Str::random(10));
                }

                ThanhToan::create([
                    'don_hang_id' => $donHang->id,
                    'so_tien'     => $tongCuoi,
                    'phuong_thuc' => $request->phuong_thuc ?? 'tien_mat',
                    'trang_thai'  => 'cho_thanh_toan',
                    'ma_giao_dich' => $maGiaoDich,
                ]);

                if ($doanhNghiepId) {
                    $doanhNghiep = DoanhNghiep::find($doanhNghiepId);
                    if ($doanhNghiep) {
                        ThongBao::create([
                            'user_id' => $doanhNghiep->user_id,
                            'noi_dung' => 'Bạn có đơn hàng mới từ khách hàng ' . $user->name,
                            'link' => null,
                        ]);
                    }
                }
                Mail::to($user->email)
                    ->send(new DatHangThanhCongEmail($donHang->load('doanhNghiep')));
            }

            ThongBao::create([
                'user_id'  => $user->id,
                'noi_dung' => '🛍 Đặt hàng thành công! Mã đơn: #' . implode(', #', $tatCaMaDon) .
                    ' — vui lòng chờ xác nhận thanh toán.',
                'link'     => route('donhang.daMua'),
            ]);

            GioHang::where('user_id', $user->id)->delete();

            DB::commit();
            return redirect()->route('donhang.thanhcong')
                ->with('success', 'Đặt hàng thành công! Nếu chọn chuyển khoản, hãy dùng mã giao dịch để xác nhận thanh toán.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Lỗi khi đặt hàng: ' . $e->getMessage());
        }
    }


    public function hienThiFormThanhToan()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập.');
        }

        $user = Auth::user();

        // Lấy danh sách id giỏ hàng đã chọn từ session
        $selectedIds = session('checkout_selected_ids', []);

        $query = GioHang::where('user_id', $user->id)->with('sanPham');

        // Nếu có chọn thì chỉ lấy các item đã chọn
        if (is_array($selectedIds) && count($selectedIds) > 0) {
            $query->whereIn('id', $selectedIds);
        }

        $gioHang = $query->get();

        if ($gioHang->isEmpty()) {
            return redirect()->route('giohang.index')->with('error', 'Không có sản phẩm nào để thanh toán!');
        }

        $tongGoc = $gioHang->sum(fn($i) => $i->so_luong * $i->sanPham->gia);

        $tongSauGiam = $gioHang->sum(function ($i) {
            $km = $i->sanPham->khuyenMaiHienTai()->first();
            $gia = $km ? $i->sanPham->gia_sau_khuyen_mai : $i->sanPham->gia;
            return $i->so_luong * $gia;
        });

        $tongGiam = $tongGoc - $tongSauGiam;
        $vat = $tongSauGiam * 0.1;
        $tongCuoi = $tongSauGiam + $vat;

        $maGiaoDich = strtoupper(Str::random(10));

        return view('donhang.muagiohang', compact(
            'gioHang',
            'tongGoc',
            'tongGiam',
            'vat',
            'tongCuoi',
            'maGiaoDich'
        ));
    }

    public function thanhCong()
    {
        $user = Auth::user();

        $donHang = DonHang::where('user_id', $user->id)
            ->latest()
            ->first();
        if (!$donHang) {
            return redirect()->route('home')->with('error', 'Không tìm thấy đơn hàng.');
        }
        return view('donhang.thanhcong', compact('donHang'));
    }
    public function chiTiet(Request $request, $id)
    {
        $user = Auth::user();

        $donHang = DonHang::with(['chiTietDonHang.sanPham', 'thanhToan'])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        $items = $donHang->chiTietDonHang->map(function ($ct) {
            $sp = $ct->sanPham;

            $qty  = (int) $ct->so_luong;
            $unit = (float) $ct->don_gia;

            // hinh_anh là JSON array, lấy ảnh đầu
            $images = json_decode($sp->hinh_anh ?? '[]', true);
            $firstImage = (is_array($images) && count($images) > 0) ? $images[0] : null;

            return [
                'name'  => $sp->ten_san_pham ?? 'Sản phẩm',
                'img'   => $firstImage, // chỉ là "tenfile.jpg" hoặc "folder/tenfile.jpg"
                'qty'   => $qty,
                'unit'  => $unit,
                'total' => $qty * $unit,
            ];
        });
        $tamTinh = (float) $items->sum('total');
        $vat = $tamTinh * 0.10;
        $phiVanChuyen = 0;
        $tong = (float) $donHang->tong_tien;

        return view('donhang.chitiet', [
            'o' => $donHang,
            'items' => $items,
            'tamTinh' => $tamTinh,
            'vat' => $vat,
            'phiVanChuyen' => $phiVanChuyen,
            'tong' => $tong,
            'q' => $request->query(),
        ]);
    }
}
