<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeUser;
use App\Models\User;
use Auth;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException; // 👈 Nayi import
use Throwable; // 👈 Nayi import

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function register(Request $request)
    {
        try {
            // 1️⃣ Validation (Throws ValidationException on failure)
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email',
                'password' => [
                    'required',
                    'confirmed',
                    Password::min(8)
                        ->mixedCase()
                        ->letters()
                        ->numbers()
                        ->symbols()
                ]
            ], [
                'name.required' => 'Name is required',
                'email.required' => 'Email is required',
                'email.email' => 'Please provide a valid email address.',
                'email.unique' => 'This email is already registered. Try another one.',
                'password.required' => 'Password is required',
                'password.confirmed' => 'Passwords do not match. Please confirm correctly.',
                'password.*' => 'Password must be at least 8 characters long and include one uppercase letter, one number, and one special character.',
            ]);

            // 2️⃣ Create user
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            Mail::to($user->email)->send(new WelcomeUser($user));

            // 3️⃣ Return success JSON
            return response()->json([
                'status' => true,
                'message' => 'User registered successfully',
                'data' => $user
            ], 201);

        } catch (ValidationException $e) {
            // ❌ CUSTOM VALIDATION ERROR RESPONSE
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                // Validation errors ko array format mein return karega
                'errors' => $e->errors()
            ], 422); // 422: Unprocessable Entity (Standard for validation)

        } catch (Throwable $e) {
            // ❌ Handle unexpected server errors (e.g., database failure)
            return response()->json([
                'status' => false,
                'message' => 'An unforeseen error occurred during registration.',
                'errors' => $e->getMessage()
            ], 500); // 500: Internal Server Error
        }
    }


    public function login(Request $request)
    {
        // 1️⃣ Validate input
        $validated_data = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string']
        ], [
            'email.required' => 'Email is required.',
            'email.email' => 'Please provide a valid email address.',
            'password.required' => 'Password is required.'
        ]);
        try {
            //code...
            // 2️⃣ Fetch user
            $user = User::where('email', $request->email)->first();

            // 3️⃣ Check credentials
            if (!Auth::attempt($validated_data)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid credentials',
                ], 401);
            }

            // 4️⃣ Create Sanctum token
            $token = $user->createToken('API Token')->plainTextToken;

            // 5️⃣ Return success
            return response()->json([
                'status' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => $user,
                    'token' => $token
                ]
            ]);
        } catch (ValidationException $e) {
            //throw $th;
            return response()->json([
                'status' => false,
                'message' => 'Login failed',
                'errors' => $e->errors()

            ]);
        }


    }




    /**
     * Display the specified resource.
     */
    public function show()
    {
        //
        $data = User::all();

        return response()->json([
            "message" => "data fetch successfully",
            "data" => $data
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function logout()
    {
        //

        Auth::user()->tokens()->delete();

        // 3️⃣ Return response
        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully'
        ]);
    }
}
