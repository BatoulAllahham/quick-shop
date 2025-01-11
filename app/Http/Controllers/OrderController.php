<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;


class OrderController extends Controller
{
    //showing the orders
    public function index() : JsonResponse
    {
        $order = Order::with(['user','address','store','status','driver', 'orderProducts.product'])->get();
        return response()->json($order);
    }

    //creating an order
    public function store(OrderRequest $orderRequest) : JsonResponse
    {
        // TODO update order process
        $order_data = $orderRequest->validated();
        $order = Order::create([
            'user_id'=>Auth::id(),
            //'user_id' => $order_data['user_id'],
            'address_id' => $order_data['address_id'],
            'store_id' => $order_data['store_id'],
            'status_id' => $order_data['status_id'],
            'driver_id' => $order_data['driver_id'],
            'total' => $order_data['total'],
            'commission' => $order_data['commission'],
            'driver_charge' => $order_data['driver_charge'],
            'being_prepared_date' => $order_data['being_prepared_date'],
            'ready_date' => $order_data['ready_date'],
            'out_to_delivery_date' => $order_data['out_to_delivery_date'],
            'delivered_date' => $order_data['delivered_date']
        ]);
        return response()->json($order,201);
    }

    //updating the order
    public function updateOrder(OrderRequest $orderRequest, $id) : JsonResponse
    {
        $order_data = $orderRequest->validated();
        $order = Order::query()->findOrFail($id);

    }
}
