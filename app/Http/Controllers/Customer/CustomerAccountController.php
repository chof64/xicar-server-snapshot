<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\Resolvers\Customer\CustomerContextResolver;
use App\Http\Requests\CustomerProfileRequest;
use App\Http\Resources\Client\CustomerResource;

class CustomerAccountController extends Controller
{
    public function updateCustomerProfile(CustomerProfileRequest $request) 
    {
        $user = auth('api')->user();
        $validated = $request->validated();
        $user->customerProfile()->updateOrCreate($validated);

        return response()->json([
            'type' => 'Profile_Updated',
            'message' => 'Customer profile update successfully',
        ], 200);
    }

    public function details()
    {
        $user = auth('api')->user()->load('customerProfile');
        return new CustomerResource($user);
    }

    public function getContext(CustomerContextResolver $resolver)
    {
        $user = auth('api')->user();
        $context = $resolver->resolve($user);
        return response()->json([
            'code' => 'Context_Fetched',
            'data' => $context,
        ], 200);
    }
}
