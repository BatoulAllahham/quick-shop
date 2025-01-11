<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddressRequest;
use App\Http\Requests\CompletePersonalInfoRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\SignUpRequest;
use App\Models\Address;
use App\Models\User;
use http\Env\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(SignUpRequest $signUpRequest): JsonResponse
    {
        $user = User::create([
            'phone' => $signUpRequest->phone,
            'password' => Hash :: make ($signUpRequest->password),
        ]);
        $token = $user->createToken('register token');
        return response()->json([
            'message' => trans('app.created'),
            'user' => $user,
            'token' => $token
        ]);
    }

    public function login(LoginRequest $loginRequest): JsonResponse
    {
        if (auth()->attempt(['phone' => $loginRequest->phone, 'password' => $loginRequest->password])) {
            $user = auth()->user();
            $token = $user->createToken('login token');

            return response()->json([
                'message' => trans('app.login_success'),
                'user' => $user,
                'token' => $token
            ]);
        }
        return response()->json([
            'message' => trans('app.invalid_credentials'),
        ], 401);
    }


    public function resetPassword(ResetPasswordRequest $resetPasswordRequest): JsonResponse
    {
        $user = User::where('phone', $resetPasswordRequest->phone)->first();
        if ($user) {
            $user->password = ($resetPasswordRequest->password);
            $user->save();
            return response()->json(['message' => trans('app.password_reset_successfully.')], 200);
        }
        return response()->json(['message' => trans('app.user_not_found.')], 404);
    }

    public function completePersonalInfo(CompletePersonalInfoRequest $completePersonalInfoRequest): JsonResponse
    {
        $user = auth()->user();
        $user->first_name = $completePersonalInfoRequest->first_name;
        $user->last_name = $completePersonalInfoRequest->last_name;
        $user->email = $completePersonalInfoRequest->email;

        if ($completePersonalInfoRequest->has('address')) {
            $user->address = $completePersonalInfoRequest->address;
        }

        if ($completePersonalInfoRequest->has('birth_date')) {
            $user->birth_date = $completePersonalInfoRequest->birth_date;
        }
        if ($completePersonalInfoRequest->hasFile('photo')) {

            $path = $completePersonalInfoRequest->file('photo')->store('photos', 'public');
            $user->photo = $path;
        }
        $user->save();

        return response()->json(['message' => trans('app.personal_information_updated_successfully.'), 'user' => $user]);
    }

    public function addAddress(AddressRequest $addressRequest) : JsonResponse
    {
        $data = $addressRequest->validated();
        $data['user_id'] = Auth::id();
        $address = Address::create($data);
        return response()->json(['message'=>'Added successfully','address'=>$address],201);
    }




}
