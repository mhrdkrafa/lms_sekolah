<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use App\Models\Bill;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function createSnapToken(Bill $bill)
    {
        // Tagihan bisa ditambah denda (late_fee) jika ada
        $totalAmount = $bill->amount + $bill->late_fee;

        $params = [
            'transaction_details' => [
                'order_id' => 'BILL-' . $bill->id . '-' . time(),
                'gross_amount' => $totalAmount,
            ],
            'customer_details' => [
                'first_name' => $bill->student->user->name,
                'email' => $bill->student->user->email,
            ],
            'item_details' => [
                [
                    'id' => $bill->billing_type_id,
                    'price' => $bill->amount,
                    'quantity' => 1,
                    'name' => $bill->billingType->name . ' (' . $bill->period . ')',
                ]
            ],
        ];

        // Jika ada late fee, tambahkan sebagai item
        if ($bill->late_fee > 0) {
            $params['item_details'][] = [
                'id' => 'LATE_FEE',
                'price' => $bill->late_fee,
                'quantity' => 1,
                'name' => 'Denda Keterlambatan',
            ];
        }

        try {
            $snapToken = Snap::getSnapToken($params);
            return $snapToken;
        } catch (\Exception $e) {
            \Log::error('Midtrans Snap Error: ' . $e->getMessage());
            return null;
        }
    }
}
