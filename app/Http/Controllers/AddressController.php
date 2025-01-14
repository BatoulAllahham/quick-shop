<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddressIdRequest;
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
        $addresses = Address::query()->where('user_id', $userId)->get();
        return response()->json([
            'addresses' => AddressResource::collection($addresses),
            'status' => true,
            'message' => trans('app.done')
        ]);
    }

    public function store(AddressRequest $addressRequest): JsonResponse
    {
        $payload = $addressRequest->all();
        $userId = auth()->id();
        $payload['user_id'] = $userId;
        Address::create($payload);
        return response()->json([
            'status' => true,
            'message' => trans('app.added'),
        ]);
    }

    public function update(UpdateAddressRequest $addressRequest): JsonResponse
    {
        $address = Address::find($addressRequest->address_id);
        $address->update($addressRequest->all());
        return response()->json([
            'status' => true,
            'message' => trans('app.updated')
        ]);
    }

    public function destroy(AddressIdRequest $addressIdRequest): JsonResponse
    {
        $address = Address::query()->find($addressIdRequest->address_id);
        $address->delete();
        return response()->json([
            'status' => true,
            'message' => trans('app.deleted')
        ]);
    }

}
