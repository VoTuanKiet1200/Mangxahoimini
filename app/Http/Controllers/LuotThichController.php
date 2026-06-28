<?php

namespace App\Http\Controllers;

use App\Models\LuotThich;
use App\Models\BaiViet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LuotThichController extends Controller
{
    public function store(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Bạn cần đăng nhập để thả cảm xúc.');
        }

        $userId = Auth::id();
        $camXuc = $request->input('cam_xuc', 'like');
        $sanPhamId = $request->input('san_pham_id', null);

        if ($sanPhamId !== null) {

            $existing = LuotThich::where('san_pham_id', $sanPhamId)
                ->where('user_id', $userId)
                ->first();

            if ($existing) {
                if ($existing->cam_xuc !== $camXuc) {
                    $existing->update(['cam_xuc' => $camXuc]);
                    $trangThai = 'updated';
                } else {
                    $trangThai = 'nochange';
                }
            } else {
                LuotThich::create([
                    'san_pham_id' => $sanPhamId,
                    'user_id'     => $userId,
                    'cam_xuc'     => $camXuc,
                ]);
                $trangThai = 'added';
            }

            if ($request->ajax()) {
                $tatCa = LuotThich::where('san_pham_id', $sanPhamId)->get();
                $tong = $tatCa->count();
                $top3 = $tatCa->groupBy('cam_xuc')->map->count()->sortDesc()->take(3);

                return response()->json([
                    'success' => true,
                    'trang_thai' => $trangThai,
                    'cam_xuc' => $camXuc,
                    'tong' => $tong,
                    'top3' => $top3,
                ]);
            }

            return back();
        }


        $post = BaiViet::find($id);
        $sanPhamIdTuPost = $post->san_pham_id ?? null;

        $existing = LuotThich::where('bai_viet_id', $id)
            ->where('user_id', $userId)
            ->first();

        if ($existing) {
            if ($existing->cam_xuc !== $camXuc) {
                $existing->update([
                    'cam_xuc' => $camXuc,
                    'san_pham_id' => $sanPhamIdTuPost
                ]);
                $trangThai = 'updated';
            } else {
                $trangThai = 'nochange';
            }
        } else {
            LuotThich::create([
                'bai_viet_id' => $id,
                'san_pham_id' => $sanPhamIdTuPost,
                'user_id'     => $userId,
                'cam_xuc'     => $camXuc,
            ]);
            $trangThai = 'added';
        }

        if ($request->ajax()) {
            $tatCa = LuotThich::where('bai_viet_id', $id)->get();
            $tong = $tatCa->count();
            $top3 = $tatCa->groupBy('cam_xuc')->map->count()->sortDesc()->take(3);

            return response()->json([
                'success' => true,
                'trang_thai' => $trangThai,
                'cam_xuc' => $camXuc,
                'tong' => $tong,
                'top3' => $top3,
            ]);
        }

        return back();
    }


    public function destroy($id)
    {
        $userId = Auth::id();
        $sanPhamId = request('san_pham_id');
        if ($sanPhamId !== null) {

            $like = LuotThich::where('san_pham_id', $sanPhamId)
                ->where('user_id', $userId)
                ->first();

            if ($like) $like->delete();

            if (request()->ajax()) {
                $tatCa = LuotThich::where('san_pham_id', $sanPhamId)->get();
                $tong = $tatCa->count();
                $top3 = $tatCa->groupBy('cam_xuc')->map->count()->sortDesc()->take(3);

                return response()->json([
                    'success' => true,
                    'trang_thai' => 'deleted',
                    'tong' => $tong,
                    'top3' => $top3,
                ]);
            }

            return back();
        }

        $like = LuotThich::where('bai_viet_id', $id)
            ->where('user_id', $userId)
            ->first();

        if ($like) {
            $like->delete();
        }

        if (request()->ajax()) {
            $tatCa = LuotThich::where('bai_viet_id', $id)->get();
            $tong = $tatCa->count();
            $top3 = $tatCa->groupBy('cam_xuc')->map->count()->sortDesc()->take(3);

            return response()->json([
                'success'    => true,
                'trang_thai' => 'deleted',
                'tong'       => $tong,
                'top3'       => $top3,
            ]);
        }

        return back();
    }
}
