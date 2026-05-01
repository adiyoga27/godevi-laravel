<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SocialAccount;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialLoginController extends Controller
{
    public function redirectGoogle() { return Socialite::driver('google')->redirect(); }
    public function redirectFacebook() { return Socialite::driver('facebook')->redirect(); }

    public function callbackGoogle() { return $this->handleCallback('google'); }
    public function callbackFacebook() { return $this->handleCallback('facebook'); }

    protected function handleCallback(string $provider)
    {
        $socialUser = Socialite::driver($provider)->user();
        $user = User::where('email', $socialUser->getEmail())->first();

        if (!$user) {
            $user = User::create([
                'name' => $socialUser->getName() ?? $socialUser->getNickname(),
                'email' => $socialUser->getEmail(),
                'email_verified_at' => now(),
                'is_active' => true,
            ]);
            $user->assignRole('customer');
        }

        SocialAccount::updateOrCreate(
            ['provider' => $provider, 'provider_id' => $socialUser->getId()],
            [
                'user_id' => $user->id,
                'provider_token' => $socialUser->token,
                'provider_refresh_token' => $socialUser->refreshToken,
            ]
        );

        Auth::login($user, true);
        return redirect()->intended(route('home'));
    }
}
