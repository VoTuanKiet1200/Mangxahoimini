<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Story;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class StoryController extends Controller
{
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Bạn cần đăng nhập để đăng story!');
        }

        $request->validate([
            'noi_dung' => 'nullable|string|max:255',
            'hinh_anh' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
            'video'    => 'nullable|mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime|max:102400',
        ]);

        $story = new Story();
        $story->user_id = Auth::id();
        $story->noi_dung = $request->noi_dung;

        if ($request->hasFile('hinh_anh')) {
            $story->hinh_anh = $request->file('hinh_anh')->store('story', 'public');
        }

        if ($request->hasFile('video')) {
            $story->video = $request->file('video')->store('story', 'public');
        }

        $story->thoi_han = Carbon::now()->addHours(24);
        $story->save();

        return redirect()->back()->with('success', 'Đã đăng tin thành công!');
    }

    public function cleanExpired()
    {
        $expiredStories = Story::where('thoi_han', '<=', Carbon::now())->get();
        $count = $expiredStories->count();

        if ($count === 0) {
            return redirect()->back()->with('info', 'Không có story nào hết hạn.');
        }

        foreach ($expiredStories as $story) {
            if ($story->hinh_anh && Storage::disk('public')->exists($story->hinh_anh)) {
                Storage::disk('public')->delete($story->hinh_anh);
            }
            if ($story->video && Storage::disk('public')->exists($story->video)) {
                Storage::disk('public')->delete($story->video);
            }

            $story->delete();
        }

        return redirect()->back()->with('success', "Đã xóa {$count} story hết hạn!");
    }
    public function destroy($id)
    {
        $story = Story::findOrFail($id);

        if ($story->user_id !== auth()->id()) {
            abort(403, 'Không có quyền xóa story này.');
        }

        if ($story->hinh_anh && Storage::disk('public')->exists($story->hinh_anh)) {
            Storage::disk('public')->delete($story->hinh_anh);
        }

        if ($story->video && Storage::disk('public')->exists($story->video)) {
            Storage::disk('public')->delete($story->video);
        }

        $story->delete();

        return response()->json(['success' => true]);
    }
}
