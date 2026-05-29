<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Requirement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route($this->getDashboardRoute(Auth::user()->type));
        }
        return view('frontend.login');
    }

    public function login(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route($this->getDashboardRoute(Auth::user()->type));
        }

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'type' => 'required|in:student,teacher,school,parent,staff',
        ]);

        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return back()->withErrors(['email' => 'No account found with this email.'])
                ->withInput($request->only('email', 'type'));
        }
        
        if ($user->type !== $request->type) {
            return back()->withErrors(['type' => 'This email is registered as ' . $user->type . ', not ' . $request->type . '.'])
                ->withInput($request->only('email', 'type'));
        }
        
        if (!$user->is_active) {
            return back()->withErrors(['email' => 'Your account is deactivated.'])
                ->withInput($request->only('email', 'type'));
        }

        if (Auth::attempt($request->only('email', 'password'))) {
            if (Auth::user()->type !== $request->type) {
                Auth::logout();
                return back()->withErrors(['type' => 'Authentication type mismatch.']);
            }

            Auth::user()->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            // ✅ CHECK FOR PAYMENT SUCCESS IN SESSION
            if (session()->has('payment_success_data')) {
                $paymentData = session()->get('payment_success_data');
                session()->forget('payment_success_data');

                if (! empty($paymentData['teacher_id'])) {
                    $req = Requirement::find($paymentData['requirement_id']);
                    if ($req) {
                        if (($paymentData['source'] ?? '') === 'student') {
                            return redirect()->route('student.requirements.show', $req->id)
                                ->with('success', 'Payment successful! Full teacher contact is available on this page.')
                                ->with('unlock_teacher_id', (int) $paymentData['teacher_id']);
                        }

                        return redirect()->to(requirement_show_url($req))
                            ->with('success', 'Payment successful! Full teacher contact is available on this page.')
                            ->with('unlock_teacher_id', (int) $paymentData['teacher_id']);
                    }
                }

                return redirect()->route('requirements.index')
                    ->with('success', 'Payment successful!');
            }

            $localRedirect = $this->safeLocalRedirectPath($request->input('redirect'));
            if ($localRedirect) {
                return redirect()->to($localRedirect)->with('success', 'Welcome back!');
            }

            $intendedUrl = $request->session()->pull('url.intended');
            if (is_string($intendedUrl) && $intendedUrl !== '' && $this->isSafeIntendedUrl($request, $intendedUrl)) {
                return redirect()->to($intendedUrl)->with('success', 'Welcome back!');
            }

            return redirect()->route($this->getDashboardRoute(Auth::user()->type))
                ->with('success', 'Welcome back!');
        }

        return back()->withErrors(['password' => 'Incorrect password.'])
            ->withInput($request->only('email', 'type'));
    }

    private function getDashboardRoute(string $type): string
    {
        $routes = [
            'student' => 'student.dashboard',
            'teacher' => 'teacher.dashboard',
            'parent' => 'parent.dashboard',
            'staff' => 'staff.dashboard',
            'school' => 'school.dashboard',
        ];
        return $routes[$type] ?? 'home';
    }

    /**
     * Allow only same-site relative paths (prevents open redirects).
     */
    private function safeLocalRedirectPath(mixed $path): ?string
    {
        if (!is_string($path) || $path === '') {
            return null;
        }

        $path = urldecode(trim($path));
        if (!str_starts_with($path, '/') || str_starts_with($path, '//')) {
            return null;
        }

        return $path;
    }

    /**
     * Honor auth middleware "intended" URL only when it targets this host (open-redirect safe).
     */
    private function isSafeIntendedUrl(Request $request, string $url): bool
    {
        $parts = parse_url($url);
        if (! isset($parts['path']) || $parts['path'] === '' || ! str_starts_with($parts['path'], '/')) {
            return false;
        }

        $expectedHost = $request->getHost();
        $urlHost = $parts['host'] ?? $expectedHost;

        return strcasecmp($urlHost, $expectedHost) === 0;
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }
}