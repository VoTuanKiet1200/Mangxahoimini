<?php

namespace App\Http\Controllers;

use App\Models\SanPham;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $friendCount = DB::table('ket_ban')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('ban_be_id', $user->id);
            })
            ->where('trang_thai', 'chap_nhan')
            ->count();

        $groupCount = DB::table('thanh_vien_nhom')
            ->where('user_id', $user->id)
            ->where('trang_thai', 'tham_gia')
            ->count();

        $orderCount = DB::table('don_hang')
            ->where('user_id', $user->id)
            ->count();

        $pendingOrdersCount = DB::table('don_hang')
            ->where('user_id', $user->id)
            ->where('trang_thai', 'cho_xac_nhan')
            ->count();

        $cartCount = DB::table('gio_hang')
            ->where('user_id', $user->id)
            ->count();

        $unreadNotificationsCount = DB::table('thong_bao')
            ->where('user_id', $user->id)
            ->where('da_doc', 0)
            ->count();

        $unreadMessagesCount = DB::table('tin_nhan')
            ->where('nguoi_nhan_id', $user->id)
            ->where('da_doc', 0)
            ->count();

        $recentOrders = DB::table('don_hang')
            ->where('user_id', $user->id)
            ->orderByDesc('ngay_dat')
            ->limit(5)
            ->get();

        $recentNotifications = DB::table('thong_bao')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $recentMessages = DB::table('tin_nhan')
            ->join('users', 'tin_nhan.nguoi_gui_id', '=', 'users.id')
            ->where('tin_nhan.nguoi_nhan_id', $user->id)
            ->orderByDesc('tin_nhan.ngay_gui')
            ->select('tin_nhan.*', 'users.name as sender_name', 'users.anh_dai_dien as sender_avatar')
            ->limit(4)
            ->get();

        $relatedRows = DB::table('ket_ban')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('ban_be_id', $user->id);
            })
            ->get();

        $relatedFriendIds = $relatedRows->pluck('user_id')
            ->merge($relatedRows->pluck('ban_be_id'))
            ->push($user->id)->unique()
            ->values()
            ->all();

        $suggestedFriends = DB::table('users')
            ->whereNotIn('id', $relatedFriendIds)
            ->whereNotIn('role', ['admin', 'doanh_nghiep'])
            ->limit(4)
            ->get();

        return view('user.dashboard', compact(
            'user',
            'friendCount',
            'groupCount',
            'orderCount',
            'pendingOrdersCount',
            'cartCount',
            'unreadNotificationsCount',
            'unreadMessagesCount',
            'recentOrders',
            'recentNotifications',
            'recentMessages',
            'suggestedFriends'
        ));
    }
}
