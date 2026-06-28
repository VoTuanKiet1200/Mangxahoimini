<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BaiViet;
use App\Models\BinhLuan;
use App\Models\ThongBao;
use App\Models\DoanhNghiep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\DonHang;
use App\Models\ThanhToan;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim($request->input('keyword'));
        $query = User::where('role', 'user');
        if (!empty($keyword)) {
            $query->where('name', 'like', "%{$keyword}%");
        }
        $users = $query->paginate(10)->appends(['keyword' => $keyword]);
        $tongUser         = User::where('role', 'user')->count();
        $tongBaiViet = BaiViet::count();
        $tongDoanhNghiep  = DoanhNghiep::count();
        $stat_users      = $tongUser;
        $stat_companies  = $tongDoanhNghiep;
        $stat_posts     = $tongBaiViet;
        $stat_alerts = 0;
        return view('admin.nguoidung', compact(
            'users',
            'tongUser',
            'tongBaiViet',
            'tongDoanhNghiep',
            'stat_users',
            'stat_companies',
            'stat_posts',
            'stat_alerts'
        ));
    }



    public function baiViet(Request $request)
    {
        $keyword = trim($request->input('keyword'));

        $query = BaiViet::with('user')->latest();

        if (!empty($keyword)) {
            $query->whereHas('user', function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%");
            });
        }

        $baiViet = $query->paginate(10)->appends(['keyword' => $keyword]);

        $tongBaiViet = BaiViet::count();

        $tongVideo = BaiViet::whereNotNull('video')
            ->where('video', '!=', '')
            ->count();

        $tongHinhAnh = BaiViet::whereNotNull('hinh_anh')
            ->where('hinh_anh', '!=', '')
            ->get()
            ->sum(function ($bv) {
                $images = is_array($bv->hinh_anh)
                    ? $bv->hinh_anh
                    : json_decode($bv->hinh_anh, true);

                return is_array($images) ? count($images) : 0;
            });

        $stat_users     = User::where('role', 'user')->count();
        $stat_companies = DoanhNghiep::count();
        $stat_posts     = $tongBaiViet;
        $stat_alerts    = 0;
        return view('admin.baiviet', compact(
            'baiViet',
            'tongBaiViet',
            'tongVideo',
            'tongHinhAnh',
            'stat_users',
            'stat_companies',
            'stat_posts',
            'stat_alerts'
        ));
    }



    public function doanhNghiep()
    {
        $doanhNghiep = DoanhNghiep::paginate(10);
        $tongDoanhNghiep = DoanhNghiep::count();
        $tongUser = User::count();
        $tongBaiViet = BaiViet::count();

        return view('admin.doanhnghiep.index', compact('doanhNghiep', 'tongDoanhNghiep', 'tongUser', 'tongBaiViet'));
    }

    public function toggleUser($id)
    {
        $user = User::findOrFail($id);

        if (auth()->id() === $user->id) {
            return back()->with('error', 'Không thể tự vô hiệu hóa tài khoản của chính bạn.');
        }

        $user->trang_thai = $user->trang_thai === 'hoat_dong' ? 'vo_hieu' : 'hoat_dong';
        $user->save();

        return back()->with('success', 'Cập nhật trạng thái tài khoản thành công!');
    }

    public function updateRole(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Bạn không thể thay đổi vai trò của chính mình.');
        }

        $request->validate([
            'role' => 'required|in:admin,user,doanh_nghiep'
        ]);

        $user->role = $request->role;
        $user->save();

        return redirect()->back()->with('success', 'Cập nhật vai trò thành công!');
    }
    public function nguoiDungDoanhNghiep(Request $request)
    {
        $keyword = trim($request->input('keyword'));

        $query = DoanhNghiep::with('user')
            ->where('trang_thai', 'hoat_dong');

        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('ten_cua_hang', 'like', "%{$keyword}%")
                    ->orWhereHas('user', function ($u) use ($keyword) {
                        $u->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        $doanhNghiep = $query->paginate(10)->appends(['keyword' => $keyword]);

        $tongBaiVietSP = BaiViet::whereNotNull('san_pham_id')
            ->where('san_pham_id', '!=', '0')
            ->where('san_pham_id', '!=', '')
            ->count();
        $tongBaiViet = baiViet::count();
        $tongDoanhNghiep = DoanhNghiep::count();
        $tongUser = User::where('role', 'user')->count();

        $stat_users     = $tongUser;
        $stat_companies = $tongDoanhNghiep;
        $stat_posts     = $tongBaiViet;
        $stat_alerts    = 0;
        return view('admin.doanhnghiep', compact(
            'doanhNghiep',
            'tongBaiVietSP',
            'tongBaiViet',
            'tongDoanhNghiep',
            'stat_users',
            'stat_companies',
            'stat_posts',
            'stat_alerts'
        ));
    }

    public function xoaDoanhNghiep($id)
    {
        try {
            DB::beginTransaction();

            $dn = DoanhNghiep::findOrFail($id);

            if ($dn->user) {
                $dn->user->update(['role' => 'user']);
            }

            $dn->delete();

            DB::commit();

            return back()->with('success', '✅ Đã xóa doanh nghiệp thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ Lỗi khi xóa: ' . $e->getMessage());
        }
    }
    public function dangKyDoanhNghiep()
    {
        $choDuyet   = DoanhNghiep::where('trang_thai', 'cho_duyet')->get();
        $hoatDong   = DoanhNghiep::where('trang_thai', 'hoat_dong')->get();
        $biTuChoi   = DoanhNghiep::where('trang_thai', 'tu_choi')->get();

        $tongUser        = User::where('role', 'user')->count();
        $tongBaiViet     = BaiViet::count();
        $tongDoanhNghiep = DoanhNghiep::count();

        $stat_users     = $tongUser;
        $stat_companies = $tongDoanhNghiep;
        $stat_posts     = $tongBaiViet;
        $stat_alerts    = $choDuyet->count() + $biTuChoi->count();

        return view('admin.quanlydoanhnghiep', compact(
            'choDuyet',
            'hoatDong',
            'biTuChoi',
            'tongUser',
            'tongBaiViet',
            'tongDoanhNghiep',
            'stat_users',
            'stat_companies',
            'stat_posts',
            'stat_alerts'
        ));
    }
    public function showProfile()
    {
        $user = Auth::user();
        return view('admin.profile', compact('user'));
    }
    public function create()
    {

        $doanhNghieps = DoanhNghiep::with('user')
            ->whereHas('user', function ($q) {
                $q->where('role', 'doanh_nghiep');
            })
            ->get();

        return view('admin.thongbao.create', compact('doanhNghieps'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doanh_nghiep_id' => 'required',
            'noi_dung'        => 'required|string',
            'link'            => 'nullable|string',
        ]);

        $admin = auth()->user();

        if ($request->doanh_nghiep_id !== 'all') {
            $dn = DoanhNghiep::with('user')
                ->where('id', $request->doanh_nghiep_id)
                ->firstOrFail();

            ThongBao::create([
                'user_id'  => $dn->user->id,
                'noi_dung' => $request->noi_dung,
                'link'     => $request->link,
                'da_doc'   => 0,
            ]);
        } else {
            $usersDoanhNghiep = User::where('role', 'doanh_nghiep')->pluck('id');

            $dataInsert = [];
            foreach ($usersDoanhNghiep as $uid) {
                $dataInsert[] = [
                    'user_id'    => $uid,
                    'noi_dung'   => $request->noi_dung,
                    'link'       => $request->link,
                    'da_doc'     => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!empty($dataInsert)) {
                ThongBao::insert($dataInsert);
            }
        }

        return redirect()
            ->route('admin.thongbao.create')
            ->with('success', 'Đã gửi thông báo cho doanh nghiệp.');
    }
    public function guiThongBaoThanhToan($donHangId)
    {
        $don = DonHang::with('doanhNghiep.user')->findOrFail($donHangId);

        if (!$don->doanhNghiep || !$don->doanhNghiep->user) {
            return back()->with('error', 'Đơn hàng này không gắn với doanh nghiệp hợp lệ.');
        }

        $noiDung = "Đơn hàng #{$don->id}: Admin đã nhận tiền chuyển khoản từ khách, "
            . "vui lòng kiểm tra và xác nhận thanh toán.";

        ThongBao::create([
            'user_id'  => $don->doanhNghiep->user->id,
            'noi_dung' => $noiDung,
            'link'     => route('doanhnghiep.donhang.show', $don->id),
            'da_doc'   => 0,
        ]);

        return back()->with('success', 'Đã gửi thông báo cho doanh nghiệp.');
    }
    public function layCuaHangTheoMaGD(Request $request)
    {
        $code = trim($request->query('ma_giao_dich'));

        if ($code === '') {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng nhập mã giao dịch.',
            ], 400);
        }

        $thanhToan = ThanhToan::with('donHang.doanhNghiep.user')
            ->where('ma_giao_dich', $code)
            ->first();

        if (!$thanhToan || !$thanhToan->donHang || !$thanhToan->donHang->doanhNghiep) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng/cửa hàng cho mã giao dịch này.',
            ], 404);
        }

        $don = $thanhToan->donHang;
        $dn  = $don->doanhNghiep;

        return response()->json([
            'success'         => true,
            'doanh_nghiep_id' => $dn->id,
            'ten_cua_hang'    => $dn->ten_cua_hang,
            'ten_chu'         => $dn->user->name ?? '',
            'don_hang_id'     => $don->id,
        ]);
    }
    public function showBaiViet($id)
    {
        $baiViet = BaiViet::with([
            'user',
            'binhLuan.user',
        ])->findOrFail($id);

        return view('admin.baiviet.chitiet', compact('baiViet'));
    }
}
