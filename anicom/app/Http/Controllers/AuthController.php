<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('myanimelist')->redirect();
    }

    public function callback()
    {
        try {
            $malUser = Socialite::driver('myanimelist')->user();

            // Simpan atau Update User
            $user = User::updateOrCreate(
                ['username' => $malUser->getNickname()],
                [
                    'profile_picture' => $malUser->getAvatar(),
                    'mal_access_token' => $malUser->token,
                    'mal_refresh_token' => $malUser->refreshToken,
                ]
            );

            Auth::login($user);

            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Login Gagal: ' . $e->getMessage());
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}