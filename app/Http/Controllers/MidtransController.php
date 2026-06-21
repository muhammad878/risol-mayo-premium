<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use App\Models\Order;

class MidtransController extends Controller
{
    /**
     * Generate Midtrans Snap Token untuk order yang sudah tersimpan di sesi
     */
    public function getSnapToken(Request $request)
    {
        // Konfigurasi Midtrans
        \Midtrans\Config::$serverKey    = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized  = config('midtrans.is_sanitized');
        \Midtrans\Config::$is3ds        = config('midtrans.is_3ds');
        \Midtrans\Config::$curlOptions  = [
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER     => [],  // Wajib ada — SDK mengakses key ini (CURLOPT_HTTPHEADER=10023)
        ];

        // Ambil data dari session
        $orderId     = session('checkout_order_id');
        $orderNumber = session('checkout_order_number');
        $total       = (float) session('checkout_total', 0);
        $delivery    = session('checkout_delivery', []);
        $items       = session('checkout_items', []);

        // Konversi stdClass ke array murni
        $items    = json_decode(json_encode($items), true) ?? [];
        $delivery = json_decode(json_encode($delivery), true) ?? [];

        if (!$orderId || !$total) {
            Log::error('Midtrans snap token: session kosong', [
                'order_id' => $orderId,
                'total'    => $total,
                'items'    => count($items),
            ]);
            return response()->json(['error' => 'Data pesanan tidak ditemukan. Silakan ulangi proses checkout dari awal.'], 422);
        }

        Log::info('Midtrans: membangun item details', [
            'order_number' => $orderNumber,
            'total'        => $total,
            'items_count'  => count($items),
        ]);

        // Hitung ulang total dari item secara mandiri
        $itemDetails    = [];
        $itemTotalCalc  = 0;

        foreach ($items as $index => $item) {
            $ticketId    = $item['ticket']['id']    ?? ($item['ticket_id']    ?? ($index + 1));
            $ticketPrice = (float) ($item['ticket']['price'] ?? ($item['price'] ?? 0));
            $ticketName  = $item['ticket_name']     ?? ($item['ticket']['name'] ?? 'Produk');
            $quantity    = (int) ($item['quantity'] ?? 1);

            // Harga per item harus bilangan bulat untuk Midtrans
            $unitPrice = (int) round($ticketPrice);

            $itemDetails[]   = [
                'id'       => 'ITEM-' . $ticketId,
                'price'    => $unitPrice,
                'quantity' => $quantity,
                'name'     => substr($ticketName, 0, 50),
            ];
            $itemTotalCalc += $unitPrice * $quantity;
        }

        // Tambahkan pajak & biaya layanan
        $tax        = (float) session('checkout_tax', 0);
        $serviceFee = (float) session('checkout_service_fee', 0);

        if ($tax > 0) {
            $taxInt = (int) round($tax);
            $itemDetails[]  = ['id' => 'TAX', 'price' => $taxInt, 'quantity' => 1, 'name' => 'Pajak (11%)'];
            $itemTotalCalc += $taxInt;
        }
        if ($serviceFee > 0) {
            $feeInt = (int) round($serviceFee);
            $itemDetails[]  = ['id' => 'SERVICE', 'price' => $feeInt, 'quantity' => 1, 'name' => 'Biaya Layanan'];
            $itemTotalCalc += $feeInt;
        }

        // gross_amount harus integer
        $grossAmount = (int) round($total);

        // Koreksi selisih pembulatan agar item total == gross_amount
        $diff = $grossAmount - $itemTotalCalc;
        if ($diff !== 0 && !empty($itemDetails)) {
            // Tambahkan/kurangi selisih di item pertama
            $itemDetails[0]['price'] += $diff;
        }

        // Jika item kosong, buat 1 item generik
        if (empty($itemDetails)) {
            $itemDetails[] = [
                'id'       => 'ORDER-' . $orderNumber,
                'price'    => $grossAmount,
                'quantity' => 1,
                'name'     => 'Pesanan Risol Mayo',
            ];
        }

        // Data customer
        $customerName  = $delivery['buyer_name']  ?? (auth()->user()->name ?? 'Customer');
        $customerPhone = $delivery['buyer_phone'] ?? '';

        $params = [
            'transaction_details' => [
                'order_id'     => $orderNumber,
                'gross_amount' => $grossAmount,
            ],
            'item_details'     => $itemDetails,
            'customer_details' => [
                'first_name' => $customerName,
                'phone'      => $customerPhone,
            ],
        ];

        Log::info('Midtrans params', ['params' => $params]);

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            session(['midtrans_snap_token' => $snapToken]);
            return response()->json(['snap_token' => $snapToken]);
        } catch (\Exception $e) {
            Log::error('Midtrans getSnapToken error: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal membuat token: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Webhook / Notification dari Midtrans (Payment Notification)
     * Midtrans akan POST ke endpoint ini setiap ada perubahan status pembayaran
     */
    public function notification(Request $request)
    {
        \Midtrans\Config::$serverKey    = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');

        try {
            $notif = new \Midtrans\Notification();

            $transactionStatus = $notif->transaction_status;
            $orderId           = $notif->order_id; // ini adalah order_number kita (KUYxxxxx)
            $fraudStatus       = $notif->fraud_status ?? null;

            Log::info('Midtrans Notification received', [
                'order_id'           => $orderId,
                'transaction_status' => $transactionStatus,
                'fraud_status'       => $fraudStatus,
            ]);

            // Cari order berdasarkan order_number
            $order = null;
            if (Schema::hasColumn('orders', 'order_number')) {
                $order = Order::where('order_number', $orderId)->first();
            }

            if (!$order) {
                Log::warning('Order not found for Midtrans notification', ['order_id' => $orderId]);
                return response()->json(['message' => 'Order not found'], 404);
            }

            // Tentukan status berdasarkan notifikasi Midtrans
            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'challenge') {
                    $order->status = 'challenge';
                    if (Schema::hasColumn('orders', 'payment_status')) {
                        $order->payment_status = 'challenge';
                    }
                } else if ($fraudStatus == 'accept') {
                    $order->status = 'paid';
                    if (Schema::hasColumn('orders', 'payment_status')) {
                        $order->payment_status = 'paid';
                    }
                }
            } elseif ($transactionStatus == 'settlement') {
                $order->status = 'paid';
                if (Schema::hasColumn('orders', 'payment_status')) {
                    $order->payment_status = 'paid';
                }
            } elseif ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
                $order->status = 'cancelled';
                if (Schema::hasColumn('orders', 'payment_status')) {
                    $order->payment_status = 'cancelled';
                }
            } elseif ($transactionStatus == 'pending') {
                $order->status = 'pending';
                if (Schema::hasColumn('orders', 'payment_status')) {
                    $order->payment_status = 'pending';
                }
            }

            $order->save();

            Log::info('Order status updated from Midtrans', [
                'order_number' => $orderId,
                'new_status'   => $order->status,
            ]);

            return response()->json(['message' => 'OK']);

        } catch (\Exception $e) {
            Log::error('Midtrans notification error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
