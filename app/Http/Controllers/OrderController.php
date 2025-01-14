<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Status;
use App\Models\Store;
use http\Env\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;


class OrderController extends Controller
{

    public function index() : JsonResponse
    {
        $userId =  \auth()->id();
        $orders = Order::where('user_id',$userId)
            ->with('store','address','status','orderProducts')
            ->get();
        return response()->json([
           'orders'=>OrderResource::collection($orders)
        ]);
    }


    public function store(OrderRequest $orderRequest): JsonResponse
    {
        // TODO update order process
        $userId = \auth()->id();
        $cartProducts= Cart::query()->with(['product', 'productOption'])
            ->where('user_id', $userId)
            ->get();

        $totalPrice = 0;

        foreach ($cartProducts as $item)
            $totalPrice += $item->product->price * $item->quantity;

        $store = Store::query()->findOrFail($orderRequest->store_id);
        $storeCommission = $store->commission;
        $orderCommission = $storeCommission * $totalPrice;
        $orderPrice = $totalPrice + $orderCommission;


        $order = Order::create([
            'user_id' => $userId,
            'address_id'=>$orderRequest->address_id,
            'store_id' => $store->id,
            'total_price' => $orderPrice,
            'commission' => $orderCommission,
            'status_id'=>1 //how to update the status and get it correctly
        ]);
        $order->save();
        foreach ($cartProducts  as $cartItem){
            $orderProducts = OrderProduct::create([
                'order_id'=>$order->id,
                'product'=>$cartItem->product_id,
                'product_option_id'=>$cartItem->option_id,
                'quantity' => $cartItem->quantity,
                'price' => $cartItem->product->price,
                 'note'=>$cartItem->note ?? null

            ]);
            $orderProducts->save();
        }

        Cart::query()->where('user_id',$userId)->delete();

        return response()->json([
           'status'=>true,
           'message'=>trans('app.ordered'),
        ]);

    }

}
