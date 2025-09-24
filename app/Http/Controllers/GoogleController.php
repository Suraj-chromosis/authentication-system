<?php

namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
    ->stateless()
    ->scopes(['openid', 'profile', 'email'])
    ->with(['prompt' => 'select_account'])
    ->redirect();

    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            // Check if user already exists
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                // Create new user
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(), // random password
                ]);
            }

            // Log the user in
            Auth::login($user);

            // Redirect to the admin dashboard using the named route
            return redirect()->route('dashboard');
        } catch (\Exception $e) {
            return redirect('/login')->withErrors('Something went wrong, please try again.');
        }
    }

//     public function handleGoogleCallback()
// {
//     try {
//         $googleUser = Socialite::driver('google')->stateless()->user();

//         // Check if user already exists
//         $user = User::where('email', $googleUser->getEmail())->first();

//         if (!$user) {
//             // Create new user
//             $user = User::create([
//                 'name' => $googleUser->getName(),
//                 'email' => $googleUser->getEmail(),
//                 'google_id' => $googleUser->getId(),
//             ]);
//         }

//         // Log the user in
//         Auth::login($user);

//         return redirect()->route('dashboard');

//     } catch (\Exception $e) {
//         // Debug — show the real error instead of generic message
//         return response()->json([
//             'error' => $e->getMessage(),
//             'trace' => $e->getTrace()
//         ], 500);
//     }
// }

}
