<?php

namespace App\Http\Controllers;

use App\Events\CallSignal;
use App\Events\MessageCreated;
use App\Models\CuocGoi;
use App\Models\TinNhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CallController extends Controller
{
    public function signal(Request $req)
    {
        $from = Auth::id();
        abort_if(!$from, 401, 'Unauthenticated');

        $to   = (int) $req->input('to');
        $type = (string) $req->input('type');
        $data = $req->input('data', []);

        try {
            if ($type === 'incomingCall') {
                $isVideo = !empty($data['isVideo']);

                $call = CuocGoi::create([
                    'call_id'            => (string) Str::uuid(),
                    'nguoi_goi_id'       => $from,
                    'nguoi_nhan_id'      => $to,
                    'loai'               => $isVideo ? 'video' : 'audio',
                    'trang_thai'         => 'dang_goi',
                    'thoi_gian_bat_dau'  => now(),
                    'thoi_gian_ket_thuc' => null,
                    'thoi_luong'         => 0,
                ]);

                $data['call_id'] = $call->call_id;
            }

            if ($type === 'hangup') {
                $call = CuocGoi::query()
                    ->where(function ($q) use ($from, $to) {
                        $q->where('nguoi_goi_id', $from)->where('nguoi_nhan_id', $to);
                    })
                    ->orWhere(function ($q) use ($from, $to) {
                        $q->where('nguoi_goi_id', $to)->where('nguoi_nhan_id', $from);
                    })
                    ->where('trang_thai', 'dang_goi')
                    ->latest('id')
                    ->first();

                if ($call) {
                    $end      = now();
                    $start    = $call->thoi_gian_bat_dau ?: $end;
                    $duration = $end->diffInSeconds($start);

                    // ✅ reason chuẩn hoá
                    $reason = $data['reason'] ?? null;
                    if (!in_array($reason, ['tu_choi', 'khong_nghe', 'loi'], true)) {
                        $reason = 'binh_thuong';
                    }

                    // ✅ chỉ set trang_thai = ket_thuc, còn lý do nằm ở ly_do_ket_thuc
                    $call->update([
                        'trang_thai'         => 'ket_thuc',
                        'ly_do_ket_thuc'     => $reason,
                        'thoi_gian_ket_thuc' => $end,
                        'thoi_luong'         => $duration,
                    ]);

                    $senderId   = $call->nguoi_goi_id;
                    $receiverId = $call->nguoi_nhan_id;

                    // ✅ build text theo reason
                    $noiDung = $this->buildCallMessageText($call, $senderId, $reason, $duration);

                    // Tạo tin nhắn có loại "call"
                    $msg = TinNhan::create([
                        'nguoi_gui_id'  => $senderId,
                        'nguoi_nhan_id' => $receiverId,
                        'noi_dung'      => $noiDung,
                        'da_doc'        => 0,
                        'ngay_gui'      => now(),
                        'loai_tin_nhan' => 'call',  // Đặt loại tin nhắn là 'call'
                    ]);

                    $html = view('chat._message', [
                        'message' => $msg,
                        'me'      => $senderId,
                    ])->render();

                    broadcast(new MessageCreated(
                        payload: [
                            'from_id' => $senderId,
                            'html'    => $html,
                            'msg_id'  => $msg->id,
                        ],
                        toUserId: $receiverId
                    ))->toOthers();
                }
            }
        } catch (\Throwable $e) {
            Log::error('CALL SIGNAL ERROR: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
        }

        broadcast(new CallSignal(
            $from,
            $to,
            $type,
            $data
        ));


        return response()->json(['ok' => true]);
    }

    protected function buildCallMessageText(CuocGoi $call, int $currentUserId, string $reason, int $duration): string
    {
        $prefix = $call->loai === 'video' ? 'Cuộc gọi video ' : 'Cuộc gọi thoại ';

        if ($reason === 'tu_choi') {
            return $prefix . 'đã bị từ chối.';
        }

        if ($reason === 'khong_nghe') {
            return $prefix . 'nhỡ, không có người bắt máy.';
        }

        if ($reason === 'loi') {
            return $prefix . 'kết thúc do lỗi kết nối.';
        }

        $mins = intdiv($duration, 60);
        $secs = $duration % 60;

        $timeStr = $mins > 0
            ? sprintf('%d:%02d phút', $mins, $secs)
            : sprintf('%d giây', $secs);

        return $prefix . 'đã kết thúc. Thời lượng ' . $timeStr . '.';
    }
}
