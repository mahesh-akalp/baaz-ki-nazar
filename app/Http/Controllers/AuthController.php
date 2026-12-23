<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Services\LoginLimiter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Register a new user.
     */
    public function register(Request $request)
    {
        if (!config('app.registration_enabled')) {
            return response()->json(['message' => 'Public registration is disabled'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        // Default role is guest_author or simple user
        $guestRole = Role::where('slug', 'guest_author')->first();
        if ($guestRole) {
            $user->roles()->attach($guestRole->id);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user->load('roles.permissions', 'author'),
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    /**
     * Login user and create token.
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
            'two_factor_code' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $limiter = new LoginLimiter($request);
        if ($wait = $limiter->start()) {
            $lang = $request->input('lang') === 'hi' ? 'hi' : 'en';

            return response()->json([
                'message' => LoginLimiter::message($wait, $lang),
                'retry_after' => $wait,
            ], 429)->header('Retry-After', (string) $wait);
        }

        // validate() takes the same time whether or not the email exists
        $guard = Auth::guard('web');
        if (!$guard->validate($request->only('email', 'password'))) {
            $limiter->failed();
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $user = $guard->getLastAttempted();

        if (!$user->is_active) {
            $limiter->succeeded();
            return response()->json(['message' => 'Your account is deactivated'], 403);
        }

        // Check if 2FA is enabled
        if ($user->two_factor_secret) {
            if (app()->isProduction()) {
                return response()->json(['message' => 'Two-factor authentication is unavailable until production OTP is configured'], 503);
            }

            if (!$request->has('two_factor_code')) {
                return response()->json([
                    'requires_2fa' => true,
                    'message' => 'Two factor authentication code required'
                ], 200);
            }

            // Verify mock code (default to '123456' for ease of development)
            if ($request->two_factor_code !== '123456') {
                $limiter->failed();
                return response()->json(['message' => 'Invalid two factor authentication code'], 401);
            }
        }

        $limiter->succeeded();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user->load('roles.permissions', 'author'),
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    /**
     * Logout user (Revoke token).
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }

    /**
     * Get authenticated user profile.
     */
    public function profile(Request $request)
    {
        return response()->json([
            'user' => $request->user()->load('roles.permissions', 'author')
        ]);
    }

    /**
     * Mock Social Login (Google/Facebook).
     */
    public function mockSocialLogin(Request $request)
    {
        if (app()->isProduction()) {
            return response()->json(['message' => 'Social login is not configured'], 404);
        }

        $validator = Validator::make($request->all(), [
            'provider' => 'required|string|in:google,facebook',
            'token' => 'required|string',
            'email' => 'required|string|email',
            'name' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $provider = $request->provider;
        $providerIdField = $provider . '_id';

        // Check if user exists by provider ID or email
        $user = User::where($providerIdField, $request->token)
                    ->orWhere('email', $request->email)
                    ->first();

        if ($user) {
            // Update provider ID if not set
            if (!$user->{$providerIdField}) {
                $user->{$providerIdField} = $request->token;
                $user->save();
            }
        } else {
            // Create new user for social login
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                $providerIdField => $request->token,
                'password' => null, // No password needed for social users
                'is_active' => true,
                'email_verified_at' => now()
            ]);

            // Assign default guest_author role
            $guestRole = Role::where('slug', 'guest_author')->first();
            if ($guestRole) {
                $user->roles()->attach($guestRole->id);
            }
        }

        if (!$user->is_active) {
            return response()->json(['message' => 'Your account is deactivated'], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user->load('roles.permissions', 'author'),
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    /**
     * Setup Two Factor Authentication (Mock QR and Secret).
     */
    public function enable2FA(Request $request)
    {
        if (app()->isProduction()) {
            return response()->json(['message' => 'Two-factor authentication is not configured'], 503);
        }

        $user = $request->user();
        
        // Generate mock secret and recovery codes
        $secret = 'MOCK_' . Str::random(16);
        $recoveryCodes = [
            Str::random(10), Str::random(10), Str::random(10), Str::random(10)
        ];

        $user->two_factor_secret = $secret;
        $user->two_factor_recovery_codes = $recoveryCodes;
        $user->save();

        return response()->json([
            'secret' => $secret,
            'qr_code_url' => 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=otpauth://totp/AdivasiSamachar:' . urlencode($user->email) . '?secret=' . $secret . '&issuer=AdivasiSamachar',
            'recovery_codes' => $recoveryCodes,
            'message' => 'Scan the QR code and enter verification code "123456" to enable 2FA.'
        ]);
    }

    /**
     * Confirm and activate 2FA.
     */
    public function confirm2FA(Request $request)
    {
        if (app()->isProduction()) {
            return response()->json(['message' => 'Two-factor authentication is not configured'], 503);
        }

        $request->validate([
            'code' => 'required|string'
        ]);

        if ($request->code === '123456') {
            return response()->json([
                'status' => 'success',
                'message' => 'Two factor authentication has been enabled.'
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Invalid code. Use "123456" to test.'
        ], 422);
    }

    /**
     * Disable Two Factor Authentication.
     */
    public function disable2FA(Request $request)
    {
        $user = $request->user();
        $user->two_factor_secret = null;
        $user->two_factor_recovery_codes = null;
        $user->save();

        return response()->json([
            'message' => 'Two factor authentication disabled.'
        ]);
    }
}
