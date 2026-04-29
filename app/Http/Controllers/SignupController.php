<?php
// app/Http/Controllers/SignupController.php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class SignupController extends Controller
{
    public function register(Request $request)
    {
        Log::info('Signup attempt:', $request->all());

        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:100|min:2',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:4',
        ]);

        if ($validator->fails()) {
            Log::error('Validation failed:', $validator->errors()->toArray());

            return response()->json([
                'success' => false,
                'errors' => $validator->errors()->all()
            ], 422);
        }

        try {
            $user = User::create([
                'full_name' => $request->full_name,  // Using full_name
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            Log::info('User created:', ['id' => $user->id]);

            return response()->json([
                'success' => true,
                'message' => "Welcome {$request->full_name}! Your account has been created successfully.",
                'showLoginModal' => true,
                'email' => $request->email
            ]);

        } catch (\Exception $e) {
            Log::error('Signup error:', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'errors' => ['Failed to create account. ' . $e->getMessage()]
            ], 500);
        }
    }
}