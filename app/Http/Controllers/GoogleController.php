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
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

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
}
