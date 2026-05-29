<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Requirement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirectToGoogle(Request $request)
    {
        if ($request->query('redirect')) {
            $request->session()->put('oauth_redirect', $request->query('redirect'));
        }

        // Stateless avoids session/state issues on localhost (SameSite/Secure cookies).
        return Socialite::driver('google')
            ->stateless()
            ->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            $email = $googleUser->getEmail();
            $googleId = $googleUser->getId();
            $name = $googleUser->getName() ?: $googleUser->getNickname() ?: 'User';
            $avatar = $googleUser->getAvatar();

            if (!$email) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Google did not provide an email address for this account.',
                ]);
            }

            // Prefer matching by email to prevent duplicate accounts.
            $user = User::where('email', $email)->first();

            if (!$user) {
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    // App requires role; default Google sign-in to student.
                    'type' => 'student',
                    'is_active' => true,
                    'email_verified_at' => now(),
                    // Random password (user can still login via Google).
                    'password' => Hash::make(Str::random(32)),
                    // Optional:
                    'profile_image' => $avatar,
                ]);
                $user->ensureStudentTrialStarted();
            } else {
                // Ensure active.
                if (!$user->is_active) {
                    return redirect()->route('login')->withErrors([
                        'email' => 'Your account is deactivated.',
                    ]);
                }

                // If profile image empty, store Google's avatar as helpful default.
                if (empty($user->profile_image) && $avatar) {
                    $user->profile_image = $avatar;
                    $user->save();
                }
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            // If payment flow stored a post-login redirect, respect it.
            if (session()->has('payment_success_data')) {
                $paymentData = session()->get('payment_success_data');
                session()->forget('payment_success_data');

                if (! empty($paymentData['teacher_id'])) {
                    $req = Requirement::find($paymentData['requirement_id']);
                    if ($req) {
                        if (($paymentData['source'] ?? '') === 'student') {
                            return redirect()
                                ->route('student.requirements.show', $req->id)
                                ->with('success', 'Payment successful! Full teacher contact is available on this page.')
                                ->with('unlock_teacher_id', (int) $paymentData['teacher_id']);
                        }

                        return redirect()
                            ->to(requirement_show_url($req))
                            ->with('success', 'Payment successful! Full teacher contact is available on this page.')
                            ->with('unlock_teacher_id', (int) $paymentData['teacher_id']);
                    }
                }

                return redirect()
                    ->route('requirements.index')
                    ->with('success', 'Payment successful!');
            }

            if ($request->session()->has('oauth_redirect')) {
                $oauthRedirect = $request->session()->pull('oauth_redirect');
                if (is_string($oauthRedirect) && str_starts_with($oauthRedirect, '/') && ! str_starts_with($oauthRedirect, '//')) {
                    return redirect()->to($oauthRedirect)->with('success', 'Welcome back!');
                }
            }

            // Redirect to correct dashboard.
            return redirect()->route($this->getDashboardRoute($user->type))->with('success', 'Welcome back!');
        } catch (\Throwable $e) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google login failed. Please try again.',
            ]);
        }
    }

    private function getDashboardRoute(string $type): string
    {
        $routes = [
            'student' => 'student.dashboard',
            'teacher' => 'teacher.dashboard',
            'parent' => 'parent.dashboard',
            'staff' => 'staff.dashboard',
            'school' => 'school.dashboard',
            'admin' => 'admin.dashboard',
        ];

        return $routes[$type] ?? 'home';
    }
}

