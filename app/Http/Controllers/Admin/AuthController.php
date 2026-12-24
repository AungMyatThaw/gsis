<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Display the admin login page.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.home.index');
        }

        return view('pages.admin.login');
    }

    /**
     * Authenticate an admin user using phone and password.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'phone' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            'phone' => $credentials['phone'],
            'password' => $credentials['password'],
        ])) {
            return back()
                ->withInput($request->only('phone'))
                ->withErrors(['phone' => 'Invalid phone number or password.']);
        }

        $user = Auth::user();

        if (! $user || ! in_array($user->role, ['super_admin', 'page_admin'], true)) {
            Auth::logout();

            return back()
                ->withInput($request->only('phone'))
                ->withErrors(['phone' => 'You do not have permission to access the admin area.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.home.index'));
    }

    /**
     * Log the authenticated admin out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
