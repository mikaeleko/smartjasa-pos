<?php

namespace App\Http\Controllers\Api\Auth;

use App\Events\MailSendEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\SigninRequest;
use App\Http\Resources\UserResource;
use App\Repositories\UserRepository;
use App\Repositories\VerificationRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class UserAuthenticationController extends Controller
{
    public function signIn(SigninRequest $request)
    {
        $user = UserRepository::findByEmail($request->email);

        $credentials = ['email' => $user->email, 'password' => $request->password];
        if (!$token = JWTAuth::attempt($credentials)) {
            return $this->json('Credential is invalid!', [], 422);
        }

        return $this->json('Signed in successfully', [
            'user' => UserResource::make($user),
            'access' => [
                'auth_type' => "Bearer",
                'token' => $token,
                'expires_at' => Carbon::now()->addMinutes(config('jwt.ttl'))->format('Y-m-d H:i:s'),
            ]
        ]);
    }

    public function forgotPassword(Request $request)
    {
        $user = UserRepository::findByEmail($request->email);
        if (!$user) {
            return $this->json('Invalid email address!', [], 422);
        }

        VerificationRepository::query()->where('email', $user->email)->delete();
        $varificationCode = VerificationRepository::storeByRequest($user);
        MailSendEvent::dispatch($user, $varificationCode, 'forgot-password');

        return $this->json('Recovery email successfully send', []);
    }

    public function checkOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string',
        ]);

        // Maksimal 5 percobaan OTP per email dalam 10 menit
        $limiterKey = 'otp:' . Str::lower($request->email);
        if (RateLimiter::tooManyAttempts($limiterKey, 5)) {
            return $this->json('Too many attempts, please try again later!', [], 429);
        }
        RateLimiter::hit($limiterKey, 600);

        $varificationCode = VerificationRepository::query()
            ->where('email', $request->email)
            ->where('created_at', '>=', Carbon::now()->subMinutes(10))
            ->latest('id')
            ->first();

        if (!$varificationCode || !hash_equals((string) $varificationCode->code, (string) $request->otp)) {
            return $this->json('Credential is invalid OTP!', [], 422);
        }

        $varificationCode = VerificationRepository::updateByRequest($varificationCode);

        return $this->json('Signed in successfully', [
            'token' => $varificationCode->token,
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $request->validate(['token' => 'required|string']);

        $varificationCode = VerificationRepository::query()
            ->where('token', $request->token)
            ->where('updated_at', '>=', Carbon::now()->subMinutes(15))
            ->first();
        $user = $varificationCode ? UserRepository::findByEmail($varificationCode->email) : null;

        if (!$user) {
            return $this->json('Invalid or expired token!', [], 422);
        }

        UserRepository::resetPassword($request, $user);
        VerificationRepository::query()->where('email', $user->email)->delete();

        return $this->json('Your password is changed successfully.');
    }

    public function logout(Request $request)
    {
        $token = $request->header('Authorization');
        JWTAuth::parseToken()->invalidate($token);
        return response()->json(['message' => 'Successfully logged out']);
    }
}
