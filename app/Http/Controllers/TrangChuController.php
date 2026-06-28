<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\BaiViet;
use App\Models\Story;
use App\Models\KetBan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;


class TrangChuController extends Controller
{
    public function index()
    {
        Story::where('thoi_han', '<=', now())->each(function ($story) {
            if ($story->hinh_anh && Storage::disk('public')->exists($story->hinh_anh)) {
                Storage::disk('public')->delete($story->hinh_anh);
            }
            if ($story->video && Storage::disk('public')->exists($story->video)) {
                Storage::disk('public')->delete($story->video);
            }
            $story->delete();
        });

        $userId = Auth::id();

        $friendIds = collect();

        if ($userId) {
            $friendIds = KetBan::where('trang_thai', 'chap_nhan')
                ->where('user_id', $userId)
                ->pluck('ban_be_id');
            $friendIds2 = KetBan::where('trang_thai', 'chap_nhan')
                ->where('ban_be_id', $userId)
                ->pluck('user_id');
            $friendIds = $friendIds->merge($friendIds2);

            $friendIds->push((int) $userId);

            $friendIds = $friendIds->unique()->values();
        }

        if ($friendIds->isEmpty()) {
            $stories    = collect();
            $allStories = collect();
        } else {
            $stories = Story::with('user')
                ->where('thoi_han', '>', now())
                ->whereIn('user_id', $friendIds)->orderBy('ngay_dang', 'desc')
                ->take(10)
                ->get();

            $allStories = Story::with('user')
                ->where('thoi_han', '>', now())
                ->whereIn('user_id', $friendIds)
                ->orderBy('ngay_dang', 'asc')
                ->get();
        }

        $fullFeed = $this->getBaiVietFeed($userId);
        $baiviets = $fullFeed->take(10);

        return view('trangchu.index', compact('stories', 'allStories', 'baiviets'));
    }


    private function getBaiVietFeed($userId)
    {
        if (!$userId) {
            return BaiViet::with(['user', 'luotThich'])
                ->latest('ngay_dang')
                ->limit(100)
                ->get();
        }

        $friendIds = DB::table('ket_ban')
            ->where(function ($q) use ($userId) {
                $q->where('user_id', $userId)->orWhere('ban_be_id', $userId);
            })
            ->where('trang_thai', 'chap_nhan')
            ->pluck(DB::raw(
                "CASE 
                WHEN user_id = $userId THEN ban_be_id 
                ELSE user_id 
            END"
            ))
            ->toArray();

        $friendIds = array_values(array_filter($friendIds));

        $myPosts = BaiViet::with(['user', 'luotThich'])
            ->where('user_id', $userId)
            ->where('ngay_dang', '>=', now()->subDays(7))
            ->latest('ngay_dang')
            ->take(5)
            ->get();
        $postFriends = collect();
        if (!empty($friendIds)) {
            $postFriends = BaiViet::with(['user', 'luotThich'])
                ->whereIn('user_id', $friendIds)
                ->where('ngay_dang', '>=', now()->subDays(7))
                ->latest('ngay_dang')
                ->get();
        }

        $postOthers = BaiViet::with('user')
            ->whereNotIn('user_id', array_merge($friendIds, [$userId]))
            ->latest('ngay_dang')
            ->limit(100)
            ->get();

        $excludeIds = collect()
            ->merge($myPosts)
            ->merge($postFriends)
            ->merge($postOthers)
            ->pluck('id')
            ->toArray();

        $postOld = BaiViet::with('user')
            ->whereNotIn('id', $excludeIds)
            ->orderBy('ngay_dang', 'asc')->limit(200)
            ->get();

        return collect()
            ->merge($myPosts)->merge($postFriends)->merge($postOthers)->merge($postOld)->unique('id')
            ->values();
    }


    public function loadMore(Request $request)
    {
        $userId = Auth::id();
        $offset = $request->input('offset', 0);

        $feed = $this->getBaiVietFeed($userId);

        $items = $feed->slice($offset, 10)->values();

        return response()->json([
            'success' => true,
            'html' => view('trangchu.partials.item', [
                'posts' => $items
            ])->render(),
            'count' => $items->count()
        ]);
    }
}
