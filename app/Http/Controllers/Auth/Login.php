<?php

namespace App\Http\Controllers\Auth;

use App\Abstracts\Http\Controller;
use App\Http\Requests\Auth\Login as Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class Login extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest', ['except' => 'destroy']);
    }

    public function create()
    {
        return view('auth.login.create');
    }

    public function store(Request $request)
    {
        // Only the failed logins count against the login limit, so it is applied here
        // and not as middleware, which would count every login and answer with a 429
        // the login form does not show
        $limit = RateLimiter::limiter('login')($request);
        $throttle_key = 'login|' . $limit->key;

        if (RateLimiter::tooManyAttempts($throttle_key, $limit->maxAttempts)) {
            return $this->respondLoginFailed(trans('auth.throttle', ['seconds' => RateLimiter::availableIn($throttle_key)]));
        }

        // Attempt to login
        if (! auth()->attempt($request->only('email', 'password'), $request->get('remember', false))) {
            RateLimiter::hit($throttle_key, $limit->decayMinutes * 60);

            return $this->respondLoginFailed();
        }

        RateLimiter::clear($throttle_key);

        // Get user object
        $user = user();

        // Check if user is enabled
        if (! $user->enabled) {
            $this->logout();

            // Security (CWE-204): avoid distinct error messages that would
            // allow valid email enumeration. Log the real reason server-side
            // for administrators/auditing without leaking it to the client.
            Log::info('Login denied: account disabled', [
                'email' => $request->email,
            ]);

            return $this->respondLoginFailed();
        }

        $has_company = $user->withoutEvents(function () use ($user) {
            return $user->companies()->enabled()->exists();
        });

        // Logout if no company assigned
        if (! $has_company) {
            $this->logout();

            // Security (CWE-204): do not expose "no company" message to the
            // client; log it server-side instead.
            Log::info('Login denied: no company assigned', [
                'email' => $request->email,
            ]);

            return $this->respondLoginFailed();
        }

        // Redirect to portal if is customer
        if ($user->isCustomer()) {
            $path = session('url.intended', '');

            // Path must be in the portal of a company of the user
            if (! $this->isPortalPathOfUser($path)) {
                $path = $user->getCompanyPageOfUser();
            }

            return response()->json([
                'status' => null,
                'success' => true,
                'error' => false,
                'message' => trans('auth.login_redirect'),
                'data' => null,
                'redirect' => url($path),
            ]);
        }

        // Redirect to the only or default company, which opens the landing page, or to the
        // page that asks for the company
        $url = $user->getCompanyPageOfUser();

        return response()->json([
            'status' => null,
            'success' => true,
            'error' => false,
            'message' => trans('auth.login_redirect'),
            'data' => null,
            'redirect' => redirect()->intended($url)->getTargetUrl(),
        ]);
    }

    /**
     * Check if the url is in the portal of a company the logged in user can open.
     */
    protected function isPortalPathOfUser(string $url): bool
    {
        $user = user();

        $company_ids = $user->withoutEvents(function () use ($user) {
            return $user->companies()->enabled()->pluck('companies.id');
        });

        return $company_ids->contains(function ($company_id) use ($url) {
            $portal = route('portal.dashboard', ['company_id' => $company_id]);

            return $url === $portal || Str::startsWith($url, [$portal . '/', $portal . '?']);
        });
    }

    /**
     * Build the generic failed-login JSON response.
     *
     * Security (CWE-204): every rejected login returns the same message and
     * response shape so an unauthenticated attacker cannot distinguish
     * "email does not exist" from "disabled" or "no company" and enumerate
     * valid registered email addresses.
     */
    protected function respondLoginFailed(?string $message = null)
    {
        return response()->json([
            'status' => null,
            'success' => false,
            'error' => true,
            'message' => $message ?? trans('auth.failed'),
            'data' => null,
            'redirect' => null,
        ]);
    }

    public function destroy()
    {
        $this->logout();

        // A new session and CSRF token with the other session drivers too, logout() renews the database ones
        if (config('session.driver') != 'database') {
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }

        // The browser drops the pages it keeps of the app, so going back after logging out does not show them
        return redirect()->route('login')->header('Clear-Site-Data', '"cache"');
    }

    public function logout()
    {
        auth()->logout();

        // Session destroy is required if stored in database
        if (config('session.driver') == 'database') {
            $request = app('Illuminate\Http\Request');

            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->getHandler()->destroy($request->session()->getId());
        }
    }
}
