<?php

namespace App\Http\Controllers;

use App\Mail\SendOtpMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
class PasswordController extends Controller
{

    public function sendOtp(Request $request)
    {

        $request->validate(
            ['email' => 'required|email'],
            [
                'email.required' => 'Email is required',
                'email.email' => 'Please provide a valid email address.',
            ]
        );
        // otp sending logic will go here
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User with this email does not exist'
            ], 404);
        }
        $otp = rand(100000, 999999);

        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            [
                'otp' => $otp,
                'expires_at' => now()->addMinutes(5),
                'created_at' => now(),
                'updated_at' => now()
            ]
        );
        Mail::to($request->email)->send(new SendOtpMail($otp));

        return response()->json([
            'status' => true,
            'message' => 'OTP sent to your email'
        ]);

    }
     // 2️⃣ Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|numeric'
        ]);

        $record = DB::table('password_resets')->where('email', $request->email)->first();

        if (!$record) {
            return response()->json(['status' => false, 'message' => 'Invalid email'], 404);
        }

        if ($record->otp != $request->otp) {
            return response()->json(['status' => false, 'message' => 'Invalid OTP'], 400);
        }

        if (Carbon::now()->gt($record->expires_at)) {
            return response()->json(['status' => false, 'message' => 'OTP expired'], 400);
        }

        return response()->json(['status' => true, 'message' => 'OTP verified successfully']);
    }

    // 3️⃣ Reset Password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ],
        [
            'email.required' => 'Email is required',
            'email.email' => 'Please provide a valid email address.',
            'password.required' => 'Password is required.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User not found'], 404);
        }

        $user->update(['password' => Hash::make($request->password)]);

        DB::table('password_resets')->where('email', $request->email)->delete();

        return response()->json(['status' => true, 'message' => 'Password reset successful']);
    }
}
