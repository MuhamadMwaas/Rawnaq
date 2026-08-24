<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorefrontLoginRequest;
use App\Http\Requests\StorefrontRegisterRequest;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('shop.auth.login');
    }

    public function showRegister(): View
    {
        return view('shop.auth.register');
    }

    /** Accounts are optional — guests are the default path (spec ق7). */
    public function login(StorefrontLoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => __('auth.failed')]);
        }

        // Merge the guest cart + wishlist into the account (spec §9) BEFORE
        // regenerating the session id below.
        app(CartService::class)->mergeGuestCart(Auth::user());

        $request->session()->regenerate();

        return redirect()->intended(route('account.dashboard', app()->getLocale()));
    }

    public function register(StorefrontRegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'name' => $validated = $request->validated()['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        // Guest cart merge before session regeneration (see login()).
        app(CartService::class)->mergeGuestCart($user);

        $request->session()->regenerate();

        return redirect()->route('account.dashboard', app()->getLocale());
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home', app()->getLocale());
    }
}
