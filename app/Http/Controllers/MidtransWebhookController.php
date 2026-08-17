<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $serverKey = config('services.midtrans.server_key');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed == $request->signature_key) {
            // Signature valid
            $transactionStatus = $request->transaction_status;
            $orderId = $request->order_id;
            
            // Extract bill ID from order_id (Format: BILL-{id}-{time})
            $parts = explode('-', $orderId);
            if (count($parts) >= 2 && $parts[0] === 'BILL') {
                $billId = $parts[1];
                $bill = \App\Models\Bill::find($billId);

                if ($bill) {
                    if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
                        $bill->update(['status' => 'paid']);
                        
                        // Buat atau update Payment record
                        $payment = \App\Models\Payment::firstOrCreate(
                            ['payment_gateway_ref' => $request->transaction_id],
                            [
                                'bill_id' => $bill->id,
                                'amount_paid' => $request->gross_amount,
                                'method' => $request->payment_type === 'bank_transfer' ? 'va' : ($request->payment_type === 'qris' ? 'qris' : 'ewallet'),
                                'status' => 'verified',
                                'paid_at' => \Carbon\Carbon::parse($request->transaction_time),
                            ]
                        );

                        // Generate Invoice
                        if (!$bill->invoices()->exists()) {
                            \App\Models\Invoice::create([
                                'bill_id' => $bill->id,
                                'invoice_number' => 'INV-' . date('Ymd') . '-' . str_pad($bill->id, 5, '0', STR_PAD_LEFT),
                                'issued_at' => now(),
                            ]);
                        }
                    } else if ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
                        // Jangan cancel billnya, karena siswa bisa coba bayar lagi dengan ID yang baru (Snap). 
                        // Tapi kita bisa mencatat log kegagalannya atau mengubah status Payment ke rejected
                        \App\Models\Payment::where('payment_gateway_ref', $request->transaction_id)->update(['status' => 'rejected']);
                    } else if ($transactionStatus == 'pending') {
                        \App\Models\Payment::firstOrCreate(
                            ['payment_gateway_ref' => $request->transaction_id],
                            [
                                'bill_id' => $bill->id,
                                'amount_paid' => $request->gross_amount,
                                'method' => $request->payment_type === 'bank_transfer' ? 'va' : ($request->payment_type === 'qris' ? 'qris' : 'ewallet'),
                                'status' => 'pending',
                            ]
                        );
                    }
                }
            }
            return response()->json(['message' => 'Notification processed successfully']);
        }

        return response()->json(['message' => 'Invalid signature'], 403);
    }
}
