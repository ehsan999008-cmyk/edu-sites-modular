<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\VerificationCode;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|string|min:' . config('edu.auth.password_min_length'),
        ]);

        $existingUser = User::where('email', $request->email)->first();

        if ($existingUser) {
            if ($existingUser->email_verified_at) {
                return response()->json(['message' => 'این ایمیل قبلاً ثبت‌ نام و تایید شده است'], 422);
            }
            $existingUser->delete();
        }

        $studentRole = Role::where('name', 'student')->first();

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $studentRole->id,
        ]);

        $this->issueVerificationCode($user);

        return response()->json([
            'message' => 'ثبت‌ نام انجام شد، کد تایید ارسال شد',
        ]);
    }

    public function resendCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'کاربری با این ایمیل یافت نشد'], 404);
        }

        if ($user->email_verified_at) {
            return response()->json(['message' => 'این ایمیل قبلاً تایید شده است'], 422);
        }

        $this->issueVerificationCode($user);

        return response()->json(['message' => 'کد تایید جدید ارسال شد']);
    }

    public function verifyEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',

            'code' => 'required|string|size:' . config('edu.verification.code_length'),
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'کاربر یافت نشد'], 404);
        }
        $verificationCode = VerificationCode::where('user_id', $user->id)
            ->where('code', $request->code)
            ->first();
        if (!$verificationCode) {
            return response()->json(['message' => 'کد تایید نامعتبر است'], 422);
        }
        if ($verificationCode->expires_at->isPast()) {
            return response()->json(['message' => 'کد تایید منقضی شده است'], 422);
        }
        $user->email_verified_at = now();
        $user->save();
        $verificationCode->delete();
        return response()->json(['message' => 'ایمیل با موفقیت تایید شد']);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'ایمیل یا رمز عبور نامعتبر است'], 401);
        }
        if (!$user->email_verified_at) {
            return response()->json(['message' => 'ایمیل تایید نشده است'], 403);
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'message' => 'ورود موفقیت‌آمیز بود',
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'خروج موفقیت‌آمیز بود']);
    }

    private function issueVerificationCode(User $user): void
    {
        VerificationCode::where('user_id', $user->id)->delete();

        $code = Str::upper(Str::random(config('edu.verification.code_length')));

        VerificationCode::create([
            'user_id' => $user->id,
            'code' => $code,
            'expires_at' => now()->addMinutes(config('edu.verification.code_expiration_minutes')),
        ]);
    }
}
