<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Psikolog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends ApiController
{
    /**
     * Get authenticated user profile.
     */
    public function me(Request $request): JsonResponse
    {
        return $this->success($request->user()->load('psikolog'));
    }

    /**
     * Login user and create token.
     */
    public function login(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
                'device_name' => 'nullable|string',
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return $this->error('Email atau password salah.', 401);
            }

            if (!$user->is_active) {
                return $this->error('Akun Anda tidak aktif.', 403);
            }

            // Create token using Sanctum
            $token = $user->createToken($request->device_name ?? 'api_token')->plainTextToken;

            return $this->success([
                'user' => $user->load('psikolog'),
                'token' => $token,
                'token_type' => 'Bearer',
            ], 'Login berhasil.');

        } catch (ValidationException $e) {
            return $this->error('Validasi gagal.', 422, $e->errors());
        }
    }

    /**
     * Register a new user.
     */
    public function register(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => ['required', 'confirmed', Password::min(8)],
                'phone' => 'nullable|string|max:20',
                'role' => 'required|in:user,psikolog',
            ]);

            // Additional validation for psikolog
            if ($request->role === 'psikolog') {
                $request->validate([
                    'str_number' => 'required|string|unique:psikologs',
                    'specialization' => 'required|string',
                    'experience_years' => 'required|integer|min:0',
                    'consultation_fee' => 'required|numeric|min:0',
                ]);
            }

            $user = DB::transaction(function () use ($request): User {
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'phone' => $request->phone,
                    'role' => $request->role,
                ]);

                // Create psikolog profile if role is psikolog
                if ($request->role === 'psikolog') {
                    Psikolog::create([
                        'user_id' => $user->id,
                        'str_number' => $request->str_number,
                        'specialization' => $request->specialization,
                        'experience_years' => $request->experience_years,
                        'consultation_fee' => $request->consultation_fee,
                        'verification_status' => 'pending',
                    ]);
                }

                return $user;
            });

            $token = $user->createToken('api_token')->plainTextToken;

            return $this->success([
                'user' => $user->load('psikolog'),
                'token' => $token,
                'token_type' => 'Bearer',
            ], 'Registrasi berhasil.', 201);

        } catch (ValidationException $e) {
            return $this->error('Validasi gagal.', 422, $e->errors());
        }
    }

    /**
     * Logout user (revoke current token).
     */
    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()?->currentAccessToken();
        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return $this->success(null, 'Logout berhasil.');
    }

    /**
     * Update user profile.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        try {
            $user = $request->user();

            $request->validate([
                'name' => 'sometimes|string|max:255',
                'email' => ['sometimes', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string',
                'photo' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            ]);

            if ($request->hasFile('photo')) {
                if (
                    $user->photo
                    && !str_starts_with($user->photo, 'http://')
                    && !str_starts_with($user->photo, 'https://')
                    && !str_starts_with(ltrim($user->photo, '/'), 'images/')
                    && Storage::disk('public')->exists($user->photo)
                ) {
                    Storage::disk('public')->delete($user->photo);
                }
                $photoPath = $request->file('photo')->store('profile-photos', 'public');
                $user->photo = $photoPath;
            }

            $user->fill($request->only(['name', 'email', 'phone', 'address']));
            $user->save();

            return $this->success($user->fresh()->load('psikolog'), 'Profil berhasil diperbarui.');

        } catch (ValidationException $e) {
            return $this->error('Validasi gagal.', 422, $e->errors());
        }
    }

    /**
     * Change authenticated user password.
     */
    public function changePassword(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'current_password' => 'required|string',
                'password' => ['required', 'confirmed', Password::min(8)],
            ]);

            $user = $request->user();
            if (!Hash::check($request->current_password, $user->password)) {
                return $this->error('Password saat ini tidak sesuai.', 422);
            }

            $user->password = Hash::make($request->password);
            $user->save();

            return $this->success(null, 'Password berhasil diubah.');
        } catch (ValidationException $e) {
            return $this->error('Validasi gagal.', 422, $e->errors());
        }
    }

    /**
     * Send password reset link.
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'email' => 'required|email',
            ]);

            try {
                PasswordBroker::sendResetLink($request->only('email'));
            } catch (\Throwable $e) {
                Log::warning('API password reset link dispatch failed: ' . $e->getMessage());
            }

            return $this->success(null, 'Jika email terdaftar, instruksi reset password telah diproses.');

        } catch (ValidationException $e) {
            return $this->error('Format email tidak valid.', 422, $e->errors());
        }
    }
}
