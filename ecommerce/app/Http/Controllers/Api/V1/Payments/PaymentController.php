<?php

namespace App\Http\Controllers\Api\V1\Payments;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\Payments\StorePaymentRequest;
use App\Http\Resources\Payments\PaymentResource;
use App\Models\Payment;
use App\Services\Payments\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends BaseController
{
    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function index(Request $request): JsonResponse
    {
        $payments = $this->paymentService->listPayments($request->get('per_page', 10));
        return $this->success(PaymentResource::collection($payments));
    }

    public function store(StorePaymentRequest $request): JsonResponse
    {
        $payment = $this->paymentService->processPayment($request->validated());
        return $this->success(new PaymentResource($payment), __('messages.success'), 201);
    }

    public function show(Payment $payment): JsonResponse
    {
        return $this->success(new PaymentResource($payment->load(['order', 'paymentMethod'])));
    }

    public function update(Request $request, Payment $payment): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:pending,completed,failed,refunded,partially_refunded',
            'payment_response' => 'nullable|array'
        ]);

        $updatedPayment = $this->paymentService->updatePaymentStatus(
            $payment, 
            $request->status, 
            $request->payment_response
        );

        return $this->success(new PaymentResource($updatedPayment));
    }

    public function destroy(Payment $payment): JsonResponse
    {
        $payment->delete();
        return $this->success(null, __('messages.success'));
    }
}
