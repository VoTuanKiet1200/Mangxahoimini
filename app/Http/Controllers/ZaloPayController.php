<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DonHang;
use App\Services\ZaloPayService;
use App\Models\ThanhToan;

class ZaloPayController extends Controller
{
    protected $zp;

    public function __construct(ZaloPayService $zp)
    {
        $this->zp = $zp;
    }

    public function createPayment($orderId)
    {
        $order = DonHang::findOrFail($orderId);

        $amount      = (int) $order->tong_tien;
        $description = "Thanh toán đơn hàng #" . $order->id;

        $res = $this->zp->createOrder($amount, $description, $order->id);

        if (!isset($res['order_url'])) {
            return "Lỗi tạo đơn hàng DEMO: " . json_encode($res);
        }


        return redirect()->away($res['order_url']);
    }

    public function callback(Request $request)
    {
        $check = $this->zp->handleCallback($request->all());

        if (!$check['valid']) {
            return ['returncode' => -1, 'returnmessage' => 'INVALID_MAC'];
        }

        $data = $check['data'];

        $embed = json_decode($data['embed_data'] ?? '{}', true);
        $orderId = $embed['order_id'] ?? null;

        if (!$orderId) {
            return ['returncode' => 1, 'returnmessage' => 'MISSING_ORDER_ID'];
        }

        $order = DonHang::find($orderId);

        if (!$order) {
            return ['returncode' => 1, 'returnmessage' => 'ORDER_NOT_FOUND'];
        }


        if (($data['return_code'] ?? -1) == 1) {

            $order->update(['trang_thai' => 'da_thanh_toan']);

            ThanhToan::where('don_hang_id', $orderId)
                ->update([
                    'trang_thai'   => 'da_thanh_toan',
                    'ma_giao_dich' => $data['zp_trans_id'] ?? null
                ]);

            return ['returncode' => 1, 'returnmessage' => 'OK'];
        }


        foreach ($order->chiTietDonHang as $ct) {
            $ct->sanPham->increment('so_luong', $ct->so_luong);
        }


        $order->chiTietDonHang()->delete();


        ThanhToan::where('don_hang_id', $orderId)->delete();


        $order->delete();

        return ['returncode' => 1, 'returnmessage' => 'PAYMENT_FAILED_DELETED'];
    }


    public function testCallback($orderId, $status)
    {
        $order = DonHang::with('chiTietDonHang.sanPham')->findOrFail($orderId);

        if ($status === 'success') {
            ThanhToan::where('don_hang_id', $orderId)->update([
                'trang_thai'   => 'da_thanh_toan',
                'phuong_thuc'  => 'vi_dien_tu',
                'ma_giao_dich' => 'DEMO_' . time(),
            ]);


            return redirect()
                ->route('donhang.daMua')
                ->with('success', " Đơn #{$orderId} đã GIẢ LẬP thanh toán ZaloPay THÀNH CÔNG.");
        }


        ThanhToan::where('don_hang_id', $orderId)->update([
            'trang_thai' => 'that_bai',
        ]);

        foreach ($order->chiTietDonHang as $ct) {
            if ($ct->sanPham) {
                $ct->sanPham->increment('so_luong', $ct->so_luong);
            }
        }

        $order->update([
            'trang_thai' => 'huy',
        ]);

        return redirect()
            ->route('donhang.daMua')
            ->with('error', " Đơn #{$orderId} đã GIẢ LẬP thanh toán THẤT BẠI/HỦY.");
    }
}
