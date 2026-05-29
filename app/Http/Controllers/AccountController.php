<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\UserAccountRequest;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Auth;
use Kreait\Firebase\Exception\Auth\EmailExists;
use Kreait\Firebase\Exception\AuthException;
use Kreait\Firebase\Exception\FirebaseException;
use App\Models\User;
use Illuminate\Support\Arr;

class AccountController extends Controller
{
    public function createUserAccount(UserAccountRequest $request)
    {
        $validated = $request->validated();

        $auth = app('firebase.auth');

        try {
            $user = $auth->createUser([
                'email' => $validated['email'],
                'emailVerified' => false,
                'password' => $validated['password'],
                'disabled' => false,
            ]);
        } catch (EmailExists $e) {
            return response()->json([
                'error' => 'Email_Exists',
                'message' => 'Email already exists',
            ], 422);
        } catch (AuthException $e) {
            return response()->json([
                'error' => 'Auth_Error',
                'message' => $e->getMessage(),
            ], 422);
        } catch (FirebaseException $e) {
            \Log::error($e->getMessage());
            return response()->json([
                'type' => 'System_Error',
                'error' => 'System error occurred',
            ], 500);
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return response()->json([
                'type' => 'System_Error',
                'error' => 'System error occurred',
            ], 500);
        }

        $userData = Arr::only($validated, [
            'first_name',
            'middle_name',
            'last_name',
            'phone_number',
        ]);
        $userData['user_id'] = $user->uid;
        $userData['role'] = 'customer';
    
        User::create($userData);

        return response()->json([
            'type' => 'Account_Created',
            'message' => 'User account created successfully',
        ], 201);
    }

    public function createDriverAccount(UserAccountRequest $request)
    {
        $validated = $request->validated();

        $auth = app('firebase.auth');

        try {
            $user = $auth->createUser([
                'email' => $validated['email'],
                'emailVerified' => false,
                'password' => $validated['password'],
                'disabled' => false,
            ]);
        } catch (EmailExists $e) {
            return response()->json([
                'error' => 'Email_Exists',
                'message' => 'Email already exists',
            ], 422);
        } catch (AuthException $e) {
            return response()->json([
                'error' => 'Auth_Error',
                'message' => $e->getMessage(),
            ], 422);
        } catch (FirebaseException $e) {
            \Log::error($e->getMessage());
            return response()->json([
                'type' => 'System_Error',
                'error' => 'System error occurred',
            ], 500);
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return response()->json([
                'type' => 'System_Error',
                'error' => 'System error occurred',
            ], 500);
        }

        $userData = Arr::only($validated, [
            'first_name',
            'middle_name',
            'last_name',
            'phone_number',
        ]);
        $userData['user_id'] = $user->uid;
        $userData['role'] = 'driver';
    
        User::create($userData);

        return response()->json([
            'type' => 'Account_Created',
            'message' => 'User account created successfully',
        ], 201);
    }
    
}
