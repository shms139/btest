<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\TokenUser;

class AuthController extends Controller
{
    public function signup(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $uu_id = Str::uuid();
        $plainToken = Str::random(60);
        $hashedToken = hash('sha256', $plainToken);

        TokenUser::create([
            'user_id' => $user->id,
            'uu_id' => $uu_id,
            'token' => $hashedToken,
        ]);

        return response()->json([
            'message' => 'تم التسجيل بنجاح ✅',
            'token' => $plainToken,
        ]);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['error' => 'بيانات خاطئة ❌'], 401);
        }

        $uu_id = Str::uuid();
        $plainToken = Str::random(60);
        $hashedToken = hash('sha256', $plainToken);

        TokenUser::create([
            'user_id' => $user->id,
            'uu_id' => $uu_id,
            'token' => $hashedToken,
        ]);

        return response()->json([
            'message' => 'تم تسجيل الدخول ✅',
            'token' => $plainToken,
        ]);
    }

    public function profile(Request $request): JsonResponse
    {
        $token = $request->header('Authorization');

        if (!$token) {
            return response()->json(['error' => 'التوكن مفقود'], 401);
        }

        $hashedToken = hash('sha256', $token);
        $tokenUser = TokenUser::where('token', $hashedToken)->first();

        if (!$tokenUser) {
            return response()->json(['error' => 'توكن غير صالح'], 401);
        }

        $user = $tokenUser->user;

        return response()->json([
            'message' => 'تم الوصول بنجاح ✅',
            'user' => $user
        ]);
    }

    // ------------------------
    // تسجيل الخروج (Logout)
    // ------------------------
    public function logout(Request $request): JsonResponse
    {
        $token = $request->header('Authorization');

        if (!$token) {
            return response()->json(['error' => 'التوكن مفقود'], 401);
        }

        $hashedToken = hash('sha256', $token);
        $tokenUser = TokenUser::where('token', $hashedToken)->first();

        if (!$tokenUser) {
            return response()->json(['error' => 'توكن غير صالح'], 401);
        }

        // حذف التوكن من قاعدة البيانات
        $tokenUser->delete();

        return response()->json([
            'message' => 'تم تسجيل الخروج بنجاح ✅'
        ]);
    }

}
