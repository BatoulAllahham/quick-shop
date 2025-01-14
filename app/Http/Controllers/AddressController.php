<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddressRequest;
use App\Http\Requests\UpdateAddressRequest;
use App\Http\Resources\AddressResource;
use App\Models\Address;
use Illuminate\Http\JsonResponse;


class AddressController extends Controller
{
    public function index(): JsonResponse
    {
        $userId = auth()->id();
        $addresses = Address::where('user_id', $userId)->get();
        return response()->json([
            'addresses' => AddressResource::collection($addresses)
        ]);
    }

    public function store(AddressRequest $addressRequest): JsonResponse
    {
        $userId = auth()->id();
        $address = Address::create([
            'user_id' => $userId,
            'latitude' => $addressRequest->latitude,
            'longitude' => $addressRequest->longitude,
            'note' => $addressRequest->note ?? null
        ]);
        $address->save();
        return response()->json([
            'status' => true,
            'message' => trans('app.added'),
        ]);
    }


    public function update(AddressRequest $addressRequest, $id): JsonResponse
    {
        $userId = auth()->id();
        $address = Address::query()
            ->where('user_id', $userId)
            ->where('id', $id)
            ->first();
        $address->latitude = $addressRequest->latitude;
        $address->longitude = $addressRequest->longitude;
        $address->note = $addressRequest->note;
        $address->save();
        return response()->json([
            'status' => true,
//            'address' => $address,
            'message' => trans('app.updated')
        ]);

    }

    public function destroy($id): JsonResponse
    {
        $address = Address::query()->findOrFail($id);
        $address->delete();
        return response()->json([
            'status' => true,
            'message' => trans('app.deleted')
        ]);
    }

}
