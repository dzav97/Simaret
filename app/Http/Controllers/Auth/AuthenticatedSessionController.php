<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate(); // Melakukan autentikasi pengguna

        $request->session()->regenerate(); // Regenerasi sesi untuk mencegah session fixation

        $user = Auth::user(); // Mendapatkan data pengguna yang login

        // Redirect berdasarkan role pengguna
        if ($user->role === 'admin') {
            return redirect()->intended('/admin/dashboard'); // Arahkan ke dashboard admin
        } else {
            return redirect()->intended('/waspang/dashboard'); // Arahkan ke dashboard waspang
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
