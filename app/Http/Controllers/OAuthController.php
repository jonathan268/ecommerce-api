<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\OAuthProvider;
use Illuminate\Support\Str;

class OAuthController extends Controller
{
    public function redirect($provider)
    {
        return Socialite::driver($provider)->stateless()->redirect();
    }

    public function callback($provider)
    {
        $socialUser = Socialite::driver($provider)->stateless()->user();
        $user = User::firstOrCreate(
            ['email' => $socialUser->email],
            ['name' => $socialUser->name, 'password' => bcrypt(Str::random(16)), 'role_id' => 'USER_ROLE_UUID']
        );
        $user->oauthProviders()->updateOrCreate(
            ['provider' => $provider, 'provider_id' => $socialUser->id],
            []
        );
        return response()->json($user);
    }
}
