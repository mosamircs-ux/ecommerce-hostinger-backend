<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\Payment;
use App\Repositories\Payments\PaymentRepository;
use App\Services\BaseService;
use Illuminate\Support\Facades\DB;

class PaymentService extends BaseService
{
    protected PaymentRepository $paymentRepository;

    public function __construct(PaymentRepository $paymentRepository)
    {
        $this->paymentRepository = $paymentRepository;
    }

    public function listPayments(int $perPage = 10)
    {
        return $this->paymentRepository->getPaginated($perPage, ['order', 'paymentMethod']);
    }

    public function processPayment(array $data): Payment
    {
        return DB::transaction(function () use ($data) {
            $order = Order::findOrFail($data['order_id']);

            $payment = $this->paymentRepository->create([
                'order_id' => $order->id,
                'payment_method_id' => $data['payment_method_id'] ?? null,
                'provider' => $data['provider'],
                'transaction_id' => $data['transaction_id'] ?? null,
                'amount' => $data['amount'] ?? $order->total,
                'currency' => $data['currency'] ?? $order->currency,
                'status' => $data['status'] ?? 'pending',
                'payment_response' => $data['payment_response'] ?? null,
            ]);

            // If payment is completed, update order payment status
            if ($payment->status === 'completed') {
                $order->update(['payment_status' => 'paid']);
            }

            return $payment;
        });
    }

    public function updatePaymentStatus(Payment $payment, string $status, ?array $response = null): Payment
    {
        return DB::transaction(function () use ($payment, $status, $response) {
            $payment->update([
                'status' => $status,
                'payment_response' => $response ? array_merge($payment->payment_response ?? [], $response) : $payment->payment_response,
            ]);

            if ($status === 'completed') {
                $payment->order->update(['payment_status' => 'paid']);
            } elseif (in_array($status, ['failed', 'refunded'])) {
                $payment->order->update(['payment_status' => $status]);
            }

            return $payment;
        });
    }
}
