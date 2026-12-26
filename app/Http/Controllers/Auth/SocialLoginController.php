<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialLoginController extends Controller
{
    public function redirect(string $provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider)
    {
        $social = Socialite::driver($provider)->user();

        $user = User::firstOrCreate(
            ['email' => $social->getEmail()],
            ['name' => $social->getName() ?? $social->getEmail()]
        );

        Auth::login($user, remember: true);

        return redirect()->route('billing');
    }
}
