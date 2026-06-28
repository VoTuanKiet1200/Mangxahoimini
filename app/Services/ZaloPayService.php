<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ZaloPayService
{
    protected $appId;
    protected $key1;
    protected $key2;
    protected $endpoint;
    protected $callbackUrl;
    protected $redirectUrl;

    public function __construct()
    {
        $this->appId       = config('zalopay.app_id');
        $this->key1        = config('zalopay.key1');
        $this->key2        = config('zalopay.key2');
        $this->endpoint    = config('zalopay.endpoint');
        $this->callbackUrl = config('zalopay.callback_url');
        $this->redirectUrl = config('zalopay.redirect_url');
    }

    protected function generateAppTransId($orderId)
    {
        return now()->format('ymd') . '_' . $orderId;
    }

    public function createOrder(int $amount, string $description, $orderId)
    {
        $appTime = round(microtime(true) * 1000);

        $appTransId = $this->generateAppTransId($orderId);

        $embedData = json_encode([
            'redirecturl' => $this->redirectUrl
        ]);

        $item = json_encode([]);


        $dataMac = implode('|', [
            $this->appId,
            $appTransId,
            "user_demo",
            $amount,
            $appTime,
            $embedData,
            $item
        ]);

        $mac = hash_hmac("sha256", $dataMac, $this->key1);

        $params = [
            "app_id"       => $this->appId,
            "app_trans_id" => $appTransId,
            "app_time"     => $appTime,
            "app_user"     => "user_demo",
            "amount"       => $amount,
            "description"  => $description,
            "item"         => $item,
            "embed_data"   => $embedData,
            "callback_url" => $this->callbackUrl,
            "mac"          => $mac,
        ];

        $response = Http::asForm()->post($this->endpoint, $params);

        return $response->json();
    }

    public function handleCallback($payload)
    {
        $data = $payload['data'] ?? '';
        $mac  = $payload['mac'] ?? '';

        $calcMac = hash_hmac('sha256', $data, $this->key2);

        if (!hash_equals($calcMac, $mac)) {
            return ["valid" => false];
        }

        return [
            "valid" => true,
            "data"  => json_decode($data, true)
        ];
    }
}
