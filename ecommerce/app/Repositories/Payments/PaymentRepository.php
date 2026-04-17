<?php

namespace App\Repositories\Payments;

use App\Models\Payment;
use App\Repositories\BaseRepository;

class PaymentRepository extends BaseRepository
{
    public function __construct(Payment $model)
    {
        parent::__construct($model);
    }

    public function getByOrderId(int $orderId)
    {
        return $this->model->where('order_id', $orderId)->get();
    }

    public function getByTransactionId(string $transactionId)
    {
        return $this->model->where('transaction_id', $transactionId)->first();
    }
}
