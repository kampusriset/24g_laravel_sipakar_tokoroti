<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Redirect ke Google.
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Callback dari Google.
     */
    public function callback()
    {
        try {

            $googleUser = Socialite::driver('google')->user();

            $user = User::firstOrCreate(
                [
                    'email' => $googleUser->getEmail(),
                ],
                [
                    'name'     => $googleUser->getName(),
                    'password' => Hash::make(Str::random(32)),
                    'role'     => 'kasir',
                ]
            );

            // Login menggunakan guard web
            Auth::guard('web')->login($user, true);

            // Regenerate session
            request()->session()->regenerate();

            Log::info('Google Login Success', [
                'id'    => $user->id,
                'email' => $user->email,
                'role'  => $user->role,
                'auth'  => Auth::guard('web')->check(),
            ]);

            // Redirect berdasarkan role
            if ($user->role === 'admin') {
                return redirect()->intended('/admin');
            }

            if ($user->role === 'kasir') {
                return redirect()->intended('/kasir/dashboard');
            }

            Auth::guard('web')->logout();

            return redirect('/login')
                ->with('error', 'Role akun tidak dikenali.');

        } catch (\Throwable $e) {

            Log::error('Google Login Error', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);

            return redirect('/login')
                ->with('error', 'Login Google gagal.');
        }
    }
}