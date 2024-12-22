<?php

namespace App\Http\Controllers;

use App\Http\Requests\SignUpRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function register(SignUpRequest $signUpRequest): JsonResponse
    {
        $user = User::create([
            'phone' => $signUpRequest->phone,
            'password' => $signUpRequest->password
        ]);
        $token = $user->createToken('register token');
        return response()->json([
            'message' => trans('app.created'),
            'user' => $user,
            'token' => $token
        ]);
    }

  //  public function completePersonalInfo
}
