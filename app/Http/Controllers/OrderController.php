<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\ProductOption;
use App\Models\Status;
use App\Models\Store;
use http\Env\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;


class OrderController extends Controller
{

    public function index(): JsonResponse
    {
        $userId = \auth()->id();
        $orders = Order::query()->where('user_id', $userId)
            ->with(['store', 'address', 'status', 'orderProducts.product', 'orderProducts.option'])
            ->get();
        return response()->json([
            'orders' => OrderResource::collection($orders),
            'status' => true,
            'message' => trans('app.success')
        ]);
    }


    public function store(OrderRequest $orderRequest): JsonResponse
    {
        $userId = \auth()->id();
        $cartProducts = Cart::query()->with(['product', 'productOption'])
            ->where('user_id', $userId)
            ->get();

        if ($cartProducts->count() == 0) {
            return response()->json([
                'status' => true,
                'message' => trans('app.cart_empty'),
            ], 400);
        }

        $groupedCart = $cartProducts->groupBy('store_id');
        foreach ($groupedCart as $key => $cart) {
            $store = Store::find($key);
            $totalPrice = 0;
            foreach ($cart as $item)
                $totalPrice += $item->productOption->price * $item->quantity;

            $storeCommission = $store->commission;
            $orderCommission = ($storeCommission * $totalPrice) / 100;
            $orderPrice = $totalPrice + $orderCommission;
            $order = Order::create([
                'user_id' => $userId,
                'address_id' => $orderRequest->address_id,
                'store_id' => $store->id,
                'total' => $orderPrice,
                'commission' => $orderCommission,
                'status_id' => 1
            ]);

            foreach ($cart as $cartItem) {
                $orderProducts = OrderProduct::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'product_option_id' => $cartItem->option_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->productOption->price,
                    'note' => $cartItem->note ?? null
                ]);

                ProductOption::query()
                    ->where('id', $cartItem->option_id)
                    ->decrement('quantity', $cartItem->quantity);
            }
        }
        Cart::query()->where('user_id', $userId)->delete();
        return response()->json([
            'status' => true,
            'message' => trans('app.success'),
        ]);
    }
}
