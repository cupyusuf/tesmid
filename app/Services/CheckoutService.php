<?php

namespace App\Services;

use App\Repositories\TransactionRepositoryInterface;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutService
{
    protected $transactionRepository;

    public function __construct(TransactionRepositoryInterface $transactionRepository)
    {
        $this->transactionRepository = $transactionRepository;

        // configure Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    public function processCheckout(array $data)
    {
        $transaction = $this->transactionRepository->createTransaction([
            'product_id' => $data['product_id'] ?? null,
            'customer_id' => $data['customer_id'] ?? null,
            'quantity' => $data['quantity'] ?? 1,
            'total_price' => $data['total_price'] ?? 0,
            'status' => 'pending'
        ]);

        // Generate unique order_id
        $orderId = 'ORDER-' . time() . '-' . $transaction->id;

        // Update transaction with order_id
        $transaction->update(['order_id' => $orderId]);

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (float) $transaction->total_price,
            ],
            'customer_details' => [
                'first_name' => $data['customer_name'] ?? null,
                'email' => $data['customer_email'] ?? null,
                'phone' => $data['customer_phone'] ?? null,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return [
            'transaction' => $transaction,
            'snap_token' => $snapToken,
        ];
    }
}
