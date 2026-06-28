<?php

namespace App\Http\Controllers;

use App\Models\SanPham;
use App\Models\DoanhNghiep;
use App\Models\LoaiSanPham;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Imports\SanPhamImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SanPhamExport;
use App\Exports\KhuyenMai;

use App\Models\ChiTietDonHang;
use Illuminate\Support\Facades\DB;

class SanPhamController extends Controller
{
    public function create()
    {
        $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())
            ->where('trang_thai', 'hoat_dong')
            ->first();

        if (!$doanhNghiep) {
            return redirect()->route('trangchu')
                ->with('error', 'Tài khoản doanh nghiệp của bạn chưa được duyệt.');
        }

        $loaiSanPham = LoaiSanPham::all();

        return view('doanhnghiep.dangsanpham', compact('doanhNghiep', 'loaiSanPham'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'loai_id' => 'required|integer|exists:loai_san_pham,id',
            'ten_san_pham' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
            'hinh_anh.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'gia' => 'required|numeric|min:0',
            'so_luong' => 'required|integer|min:0',
        ]);

        $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())
            ->where('trang_thai', 'hoat_dong')
            ->first();

        if (!$doanhNghiep) {
            return redirect()->route('trangchu')->with('error', 'Bạn không phải là doanh nghiệp hợp lệ.');
        }

        $paths = [];
        if ($request->hasFile('hinh_anh')) {
            foreach ($request->file('hinh_anh') as $file) {
                $paths[] = $file->store('sanpham', 'public');
            }
        }

        SanPham::create([
            'doanh_nghiep_id' => $doanhNghiep->id,
            'ten_san_pham' => $request->ten_san_pham,
            'mo_ta' => $request->mo_ta,
            'hinh_anh' => json_encode($paths),
            'gia' => $request->gia,
            'so_luong' => $request->so_luong,
            'trang_thai' => 'con_hang',
            'loai_id' => $request->loai_id,
        ]);

        return redirect()->route('doanhnghiep.sanpham.index')
            ->with('success', 'Đăng sản phẩm thành công!');
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $userId = $user ? $user->id : null;

        $loaiSanPhams = LoaiSanPham::all();

        $keyword = trim($request->input('keyword', ''));
        $loaiId  = $request->input('loai');

        $isSearch = ($keyword !== '') || !empty($loaiId);

        if ($isSearch) {
            $query = SanPham::with(['doanhNghiep', 'loaiSanPham'])
                ->where('trang_thai', 'con_hang');

            if ($keyword !== '') {
                $query->where(function ($q) use ($keyword) {
                    $q->where('ten_san_pham', 'like', "%{$keyword}%")
                        ->orWhere('mo_ta', 'like', "%{$keyword}%");
                });
            }

            if (!empty($loaiId)) {
                $query->where('loai_id', $loaiId);
            }

            $sanPhams = $query->orderByDesc('created_at')
                ->take(20)
                ->get();

            return view('sanpham.danhsach', [
                'sanPhams'         => $sanPhams,
                'loaiSanPhams'     => $loaiSanPhams,
                'isRecommendation' => false,
            ]);
        }

        $goiY = $this->getGoiYSanPham($userId);

        $sanPhams = $goiY->take(20);

        return view('sanpham.danhsach', [
            'sanPhams'         => $sanPhams,
            'loaiSanPhams'     => $loaiSanPhams,
            'isRecommendation' => true,
        ]);
    }
    private function getGoiYSanPham($userId)
    {
        if (!$userId) {
            return SanPham::where('trang_thai', 'con_hang')
                ->inRandomOrder()
                ->limit(200)
                ->get();
        }

        $spDaThich = SanPham::whereIn('id', function ($q) use ($userId) {
            $q->select('san_pham_id')->from('luot_thich')
                ->where('user_id', $userId)->whereNotNull('san_pham_id');
        })->get();

        $loaiDaThich = $spDaThich->pluck('loai_id')->unique()->toArray();

        $spCungLoai = collect();
        if (!empty($loaiDaThich)) {
            $spCungLoai = SanPham::whereIn('loai_id', $loaiDaThich)
                ->whereNotIn('id', $spDaThich->pluck('id'))
                ->limit(30)
                ->get();
        }

        $spLikeBaiViet = SanPham::whereIn('id', function ($q) use ($userId) {
            $q->select('san_pham_id')->from('bai_viet')
                ->whereIn('id', function ($sub) use ($userId) {
                    $sub->select('bai_viet_id')->from('luot_thich')
                        ->where('user_id', $userId);
                });
        })
            ->whereNotIn('id', $spDaThich->pluck('id'))
            ->whereNotIn('id', $spCungLoai->pluck('id'))
            ->limit(30)
            ->get();

        $spXem = SanPham::whereIn('id', function ($q) {
            $q->select('san_pham_id')->from('bai_viet')
                ->orderBy('luot_xem', 'desc');
        })
            ->limit(30)
            ->get();

        $goiY = collect()
            ->merge($spDaThich)
            ->merge($spCungLoai)
            ->merge($spLikeBaiViet)
            ->merge($spXem)
            ->unique('id')
            ->values();

        if ($goiY->count() < 200) {
            $missing = 200 - $goiY->count();
            $random = SanPham::whereNotIn('id', $goiY->pluck('id'))
                ->inRandomOrder()
                ->limit($missing)
                ->get();
            $goiY = $goiY->merge($random)->values();
        }

        return $goiY;
    }
    public function loadMore(Request $request)
    {
        $userId = auth()->id();
        $offset = (int) $request->input('offset', 0);

        $keyword = trim($request->input('keyword', ''));
        $loaiId  = $request->input('loai');

        $isSearch = ($keyword !== '') || !empty($loaiId);

        if ($isSearch) {
            $query = SanPham::with(['doanhNghiep', 'loaiSanPham'])
                ->where('trang_thai', 'con_hang');

            if ($keyword !== '') {
                $query->where(function ($q) use ($keyword) {
                    $q->where('ten_san_pham', 'like', "%{$keyword}%")
                        ->orWhere('mo_ta', 'like', "%{$keyword}%");
                });
            }

            if (!empty($loaiId)) {
                $query->where('loai_id', $loaiId);
            }

            $sanPhams = $query->orderByDesc('created_at')
                ->skip($offset)
                ->take(20)
                ->get();

            return response()->json([
                'success' => true,
                'html'    => view('sanpham.partials.item', [
                    'sanPhams' => $sanPhams
                ])->render(),
                'count'   => $sanPhams->count(),
            ]);
        }

        $goiY = $this->getGoiYSanPham($userId);

        $items = $goiY->slice($offset, 20)->values();

        return response()->json([
            'success' => true,
            'html'    => view('sanpham.partials.item', [
                'sanPhams' => $items
            ])->render(),
            'count'   => $items->count()
        ]);
    }


    public function indexQuanLy(Request $request)
    {
        $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())
            ->where('trang_thai', 'hoat_dong')
            ->first();

        if (!$doanhNghiep) {
            return redirect()->route('trangchu')
                ->with('error', 'Tài khoản doanh nghiệp của bạn chưa được duyệt.');
        }

        $baseQuery = SanPham::where('doanh_nghiep_id', $doanhNghiep->id);

        $tongSanPham   = (clone $baseQuery)->count();
        $tongConHang   = (clone $baseQuery)->where('so_luong', '>', 0)->count();
        $tongHetHang   = (clone $baseQuery)->where('so_luong', '<=', 0)->count();

        $keyword = trim($request->input('keyword', ''));
        $sanPhamQuery = clone $baseQuery;

        if ($keyword !== '') {
            $sanPhamQuery->where('ten_san_pham', 'like', "%{$keyword}%");
        }

        $sanPhams = $sanPhamQuery
            ->with('loaiSanPham')
            ->orderByDesc('id')
            ->paginate(10)
            ->appends(['keyword' => $keyword]);

        return view('doanhnghiep.sanpham.index', compact(
            'sanPhams',
            'doanhNghiep',
            'tongSanPham',
            'tongConHang',
            'tongHetHang',
            'keyword'
        ));
    }


    public function edit($id)
    {
        $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())->firstOrFail();

        $sanPham = SanPham::where('id', $id)
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->firstOrFail();

        $loaiSanPham = LoaiSanPham::all();

        return view('doanhnghiep.sanpham.edit', compact('sanPham', 'loaiSanPham'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'loai_id' => 'required|integer|exists:loai_san_pham,id',
            'ten_san_pham' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
            'gia' => 'required|numeric|min:0',
            'so_luong' => 'required|integer|min:0',
            'trang_thai' => 'required|in:con_hang,het_hang,an',
            'hinh_anh.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())
            ->where('trang_thai', 'hoat_dong')
            ->firstOrFail();

        $sanPham = SanPham::where('id', $id)
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->firstOrFail();

        $sanPham->fill([
            'ten_san_pham' => $request->ten_san_pham,
            'mo_ta' => $request->mo_ta,
            'gia' => $request->gia,
            'so_luong' => $request->so_luong,
            'trang_thai' => $request->trang_thai,
            'loai_id' => $request->loai_id,
        ]);

        if ($request->hasFile('hinh_anh')) {
            if (!empty($sanPham->hinh_anh)) {
                $oldImages = json_decode($sanPham->hinh_anh, true);
                if (is_array($oldImages)) {
                    foreach ($oldImages as $old) {
                        Storage::disk('public')->delete($old);
                    }
                }
            }

            $paths = [];
            foreach ($request->file('hinh_anh') as $file) {
                $paths[] = $file->store('sanpham', 'public');
            }

            $sanPham->hinh_anh = json_encode($paths);
        }
        $sanPham->save();

        return redirect()
            ->route('doanhnghiep.sanpham.index')
            ->with('success', 'Cập nhật sản phẩm thành công!');
    }
    public function destroy($id)
    {
        $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())->firstOrFail();

        $sanPham = SanPham::where('id', $id)
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->firstOrFail();

        if ($sanPham->hinh_anh) {
            $oldImages = json_decode($sanPham->hinh_anh, true);
            foreach ($oldImages as $old) {
                Storage::disk('public')->delete($old);
            }
        }

        $sanPham->delete();

        return redirect()->route('doanhnghiep.sanpham.index')
            ->with('success', 'Xóa sản phẩm thành công!');
    }
    public function show($id, $slug = null)
    {
        $sanPham = SanPham::with(['doanhNghiep', 'loaiSanPham', 'danhGia.user'])->findOrFail($id);


        $goiY = SanPham::where('doanh_nghiep_id', $sanPham->doanh_nghiep_id)
            ->where('loai_id', $sanPham->loai_id)
            ->where('id', '!=', $sanPham->id)
            ->where('trang_thai', 'con_hang')
            ->orderByDesc('gia')
            ->take(8)
            ->get();

        if ($goiY->count() < 8) {
            $thieu = 8 - $goiY->count();

            $boSung = SanPham::where('loai_id', $sanPham->loai_id)
                ->where('id', '!=', $sanPham->id)
                ->where('doanh_nghiep_id', '!=', $sanPham->doanh_nghiep_id)
                ->where('trang_thai', 'con_hang')
                ->inRandomOrder()
                ->take($thieu)
                ->get();

            $goiY = $goiY->merge($boSung);
        }

        return view('sanpham.chitiet', compact('sanPham', 'goiY'));
    }


    public function postNhap(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls'
        ]);

        try {

            $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())->first();

            if (!$doanhNghiep) {
                return back()->with('error', 'Tài khoản của bạn chưa có doanh nghiệp nào được duyệt!');
            }

            Excel::import(new SanPhamImport($doanhNghiep->id), $request->file('file_excel'));

            return redirect()->route('doanhnghiep.sanpham.index')
                ->with('success', 'Nhập dữ liệu thành công!');
        } catch (\Exception $e) {
            return redirect()->route('doanhnghiep.sanpham.index')
                ->with('error', 'Lỗi khi nhập dữ liệu: ' . $e->getMessage());
        }
    }


    public function getXuat()
    {
        return Excel::download(new SanPhamExport, 'danh-sach-san-pham.xlsx');
    }
    public function xemDanhGia($id)
    {
        $sanPham = SanPham::with('danhGia.user')->findOrFail($id);
        return view('doanhnghiep.sanpham.danhgia', compact('sanPham'));
    }
}
