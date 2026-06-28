<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\TinNhan;
use App\Models\User;
use App\Events\MessageCreated; // Sự kiện broadcast qua Reverb
use App\Events\MessageDeleted;

class TinNhanController extends Controller
{

    public function show($id)
    {
        $userId = Auth::id();
        $friend = User::findOrFail($id);

        $messages = TinNhan::where(function ($q) use ($userId, $id) {
            $q->where('nguoi_gui_id', $userId)
                ->where('nguoi_nhan_id', $id);
        })
            ->orWhere(function ($q) use ($userId, $id) {
                $q->where('nguoi_gui_id', $id)
                    ->where('nguoi_nhan_id', $userId);
            })
            ->orderBy('ngay_gui')
            ->get();

        $friendAvatar = $friend->anh_dai_dien
            ? asset('public/storage/' . ltrim($friend->anh_dai_dien, '/'))
            : asset('public/uploads/default.png');

        $html = '';

        foreach ($messages as $m) {
            $isMe = ((int)$m->nguoi_gui_id === (int)$userId);

            if ($isMe) {
                // Kiểm tra loại tin nhắn 'call' của người gửi
                $html .= "<div class='msg me " . ($m->loai_tin_nhan === 'call' ? 'call' : '') . "' data-msg-id='{$m->id}'>";
                $html .= "<button class='delete-msg-btn' data-id='{$m->id}' title='Xóa tin nhắn'>
                    <i class='bi bi-trash'></i>
                  </button>";

                if (!empty($m->noi_dung)) {
                    // Tạo bubble riêng cho tin nhắn 'call'
                    $bubbleClass = $m->loai_tin_nhan === 'call' ? 'bubble-call' : 'bubble';
                    $html .= "<div class='{$bubbleClass}'>" . nl2br(e($m->noi_dung)) . "</div>";
                }
                if ($m->loai_tin_nhan === 'call') {
                }


                if (!empty($m->hinh_anh)) {
                    $imgUrl = asset('public/storage/' . ltrim($m->hinh_anh, '/'));
                    $html  .= "<img src='{$imgUrl}' class='chat-img'>";
                }

                $html .= "</div>";
            } else {
                // Kiểm tra loại tin nhắn 'call' của người nhận
                $html .= "<div class='msg you " . ($m->loai_tin_nhan === 'call' ? 'call' : '') . "' data-msg-id='{$m->id}'>";
                $html .= "<img src='{$friendAvatar}' class='avatar'>";

                if (!empty($m->noi_dung)) {
                    // Tạo bubble riêng cho tin nhắn 'call'
                    $bubbleClass = $m->loai_tin_nhan === 'call' ? 'bubble-call' : 'bubble';
                    $html .= "<div class='{$bubbleClass}'>" . nl2br(e($m->noi_dung)) . "</div>";
                }

                // Thêm nút "Gọi lại" cho tin nhắn loại 'call' cho người nhận
                if ($m->loai_tin_nhan === 'call') {
                }



                if (!empty($m->hinh_anh)) {
                    $imgUrl = asset('public/storage/' . ltrim($m->hinh_anh, '/'));
                    $html  .= "<img src='{$imgUrl}' class='chat-img'>";
                }

                $html .= "</div>";
            }
        }

        return $html ?: '';
    }

    public function send(Request $request)
    {
        $request->validate([
            'friend_id' => 'required|integer|exists:users,id',
            'noi_dung'  => 'nullable|string',
            'hinh_anh'  => 'nullable|image|max:4096',
            'loai_tin_nhan' => 'nullable|string|in:bth,call',  // Kiểm tra loại tin nhắn (bth: bình thường, call: cuộc gọi)
        ]);

        $me       = Auth::id();
        $friendId = (int) $request->friend_id;

        $path = null;
        if ($request->hasFile('hinh_anh')) {
            $path = $request->file('hinh_anh')->store('chat-images', 'public');
        }

        // Nếu không có nội dung và không có ảnh, không gửi tin nhắn
        if (!$request->filled('noi_dung') && !$path && $request->loai_tin_nhan !== 'call') {
            return response('', 204);
        }

        // Lưu tin nhắn với loại tin nhắn được xác định trong request
        $msg = TinNhan::create([
            'nguoi_gui_id' => $me,
            'nguoi_nhan_id' => $friendId,
            'noi_dung'      => $request->noi_dung,
            'hinh_anh'      => $path,
            'loai_tin_nhan' => $request->loai_tin_nhan ?? 'bth',  // Mặc định là 'bth' nếu không có loại tin nhắn
            'da_doc'        => false,
            'ngay_gui'      => now(),
        ]);

        // Tạo HTML cho tin nhắn người gửi
        $htmlMe = "<div class='msg me " . ($msg->loai_tin_nhan === 'call' ? 'call' : '') . "' data-msg-id='{$msg->id}'>
        <button class='delete-msg-btn' data-id='{$msg->id}' title='Xóa tin nhắn'>
            <i class='bi bi-trash'></i>
        </button>";

        if (!empty($msg->noi_dung)) {
            $htmlMe .= "<div class='bubble'>" . nl2br(e($msg->noi_dung)) . "</div>";
        }
        if (!empty($msg->hinh_anh)) {
            $imgUrl = asset('public/storage/' . ltrim($msg->hinh_anh, '/'));
            $htmlMe .= "<img src='{$imgUrl}' class='chat-img'>";
        }
        $htmlMe .= "</div>";

        // Tạo HTML cho tin nhắn người nhận
        $friend = User::find($me);
        $senderAvatar = $friend && $friend->anh_dai_dien
            ? asset('public/storage/' . ltrim($friend->anh_dai_dien, '/'))
            : asset('public/uploads/default.png');

        $htmlYou = "<div class='msg you " . ($msg->loai_tin_nhan === 'call' ? 'call' : '') . "' data-msg-id='{$msg->id}'>
        <img src='{$senderAvatar}' class='avatar'>";

        if (!empty($msg->noi_dung)) {
            $htmlYou .= "<div class='bubble'>" . nl2br(e($msg->noi_dung)) . "</div>";
        }
        if (!empty($msg->hinh_anh)) {
            $imgUrl = asset('public/storage/' . ltrim($msg->hinh_anh, '/'));
            $htmlYou .= "<img src='{$imgUrl}' class='chat-img'>";
        }
        $htmlYou .= "</div>";

        // Broadcast sự kiện MessageCreated
        event(new MessageCreated([
            'from_id'   => $me,
            'friend_id' => $friendId,
            'html'      => $htmlYou,
        ], $friendId));

        // Trả về HTML của tin nhắn gửi đi
        return response($htmlMe, 200);
    }



    public function kiemTraMoi()
    {
        $userId = Auth::id();

        $unread = TinNhan::where('nguoi_nhan_id', $userId)
            ->where('da_doc', false)
            ->pluck('nguoi_gui_id')
            ->unique()
            ->toArray();

        return response()->json($unread);
    }

    public function danhDauDaDoc($friend_id)
    {
        $userId = Auth::id();

        TinNhan::where('nguoi_gui_id', $friend_id)
            ->where('nguoi_nhan_id', $userId)
            ->where('da_doc', false)
            ->update(['da_doc' => true]);

        return response()->json(['success' => true]);
    }


    public function xoaTinNhan($id)
    {
        $userId = Auth::id();
        $msg = TinNhan::find($id);

        if (!$msg) {
            return response()->json(['success' => false, 'message' => 'Tin nhắn không tồn tại'], 404);
        }
        if ($msg->nguoi_gui_id !== $userId) {
            return response()->json(['success' => false, 'message' => 'Không có quyền xóa tin nhắn này'], 403);
        }

        $friendId = $msg->nguoi_nhan_id;

        if ($msg->hinh_anh && Storage::disk('public')->exists($msg->hinh_anh)) {
            Storage::disk('public')->delete($msg->hinh_anh);
        }
        $msg->delete();

        event(new MessageDeleted($id, $userId, $friendId));

        return response()->json(['success' => true, 'deleted_id' => $id]);
    }
}
