<?php

namespace App\Http\Controllers;

use App\Services\CheckoutService;
use Illuminate\Http\Request;
use App\Repositories\TransactionRepositoryInterface;
use App\Models\Transaction;

class PaymentController extends Controller
{
    protected $checkoutService;

    public function __construct(CheckoutService $checkoutService)
    {
        $this->checkoutService = $checkoutService;
    }

    public function checkout(Request $request)
    {
        $data = $request->only(['product_id', 'customer_id', 'quantity', 'total_price']);
        $data['customer_name'] = $request->input('name');
        $data['customer_email'] = $request->input('email');
        $data['customer_phone'] = $request->input('phone_number');

        $result = $this->checkoutService->processCheckout($data);

        return response()->json($result);
    }

    public function handleWebhook(Request $request)
    {
        $serverKey = config('midtrans.server_key');

        $signatureKey = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($signatureKey !== $request->signature_key) {
            return response()->json(['message' => 'Invalid signature key'], 403);
        }

        $transaction = Transaction::where('order_id', $request->order_id)->first();
        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        if ($request->transaction_status == 'settlement' || $request->transaction_status == 'capture') {
            $transaction->status = 'paid';
        } elseif ($request->transaction_status == 'cancel' || $request->transaction_status == 'expire') {
            $transaction->status = 'failed';
        } elseif ($request->transaction_status == 'pending') {
            $transaction->status = 'pending';
        }

        $transaction->save();

        return response()->json(['message' => 'Webhook processed successfully']);
    }
}
