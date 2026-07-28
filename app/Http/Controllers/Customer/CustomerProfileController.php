<?php

namespace App\Http\Controllers\Customer;

use App\Events\CustomerRegisteredEvent;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\CustomerProfileRequest;
use App\Http\Resources\Client\CustomerResource;
use App\Services\Resolvers\Customer\CustomerContextResolver;
use Illuminate\Support\Facades\DB;
use App\Facades\AttachmentService;

class CustomerProfileController extends Controller
{
    public function updateOrCreateProfile(CustomerProfileRequest $request)
    {
        $user = auth('api')->user();
        $validated = $request->validated();
        
        DB::transaction(function () use ($user, $validated) {
            $customerProfile = $user->customerProfile()->updateOrCreate([],
                collect($validated)->except('id')->toArray()
            );
            if (!$customerProfile->wasRecentlyCreated) {
                foreach ($customerProfile->attachments as $attachment) {
                    AttachmentService::delete($attachment);
                }
            } else {
                DB::afterCommit(function () use ($customerProfile) {
                    CustomerRegisteredEvent::dispatch($customerProfile);
                });
            }

            if (!empty($validated['profile_picture'])) {
                AttachmentService::store(
                    $customerProfile,
                    $validated['profile_picture'],
                    'profile_picture',
                    'public',
                );
            }
        });

        return response()->json([
            'type' => 'Profile_Updated',
            'message' => 'Customer profile update successfully',
        ], 200);
    }

    public function details()
    {
        $user = auth('api')->user()->load('customerProfile');
        
        if (!$user->customerProfile) {
            return response()->json([
                'code' => 'Profile_Missing',
                'message' => "Cannot get missing user profile details.",
            ], 404);
        }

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
