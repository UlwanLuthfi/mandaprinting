<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\UiPrototypeStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (session()->has(UiPrototypeStore::ADMIN_SESSION_KEY)) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate(
            [
                'username' => ['required', 'string'],
                'password' => ['required', 'string'],
            ],
            [
                'username.required' => 'Username wajib diisi.',
                'password.required' => 'Password wajib diisi.',
            ],
        );

        $expectedUsername = (string) config('services.demo_admin.username', '');
        $expectedPassword = (string) config('services.demo_admin.password', '');

        $isValid = filled($expectedUsername)
            && filled($expectedPassword)
            && hash_equals($expectedUsername, $credentials['username'])
            && hash_equals($expectedPassword, $credentials['password']);

        if (! $isValid) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password salah.']);
        }

        $request->session()->regenerate();
        $request->session()->put(UiPrototypeStore::ADMIN_SESSION_KEY, 'Sulaiman');

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(UiPrototypeStore::ADMIN_SESSION_KEY);
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('status', 'Anda telah keluar dari panel admin.');
    }
}
