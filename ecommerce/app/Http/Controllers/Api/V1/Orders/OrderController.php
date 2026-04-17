<?php

namespace App\Http\Controllers\Api\V1\Orders;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\Orders\StoreOrderRequest;
use App\Http\Requests\Orders\UpdateOrderStatusRequest;
use App\Http\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Services\Orders\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends BaseController
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index(Request $request): JsonResponse
    {
        $orders = $this->orderService->list($request->get('per_page', 10));
        return $this->success(OrderResource::collection($orders));
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $order = $this->orderService->createOrder($request->user()->id, $request->validated());
        return $this->success(new OrderResource($order), __('messages.success'), 201);
    }

    public function show(Order $order): JsonResponse
    {
        return $this->success(new OrderResource($order->load(['items', 'user'])));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): JsonResponse
    {
        $updatedOrder = $this->orderService->updateStatus($order, $request->validated());
        return $this->success(new OrderResource($updatedOrder));
    }

    public function myOrders(Request $request): JsonResponse
    {
        $orders = $this->orderService->getRepository()->getUserOrders($request->user()->id, $request->get('per_page', 10));
        return $this->success(OrderResource::collection($orders));
    }
}
