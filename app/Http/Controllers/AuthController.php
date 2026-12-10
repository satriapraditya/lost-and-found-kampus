<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        $activeRole = $request->query('role') === 'admin' ? 'admin' : 'user';

        return view('pages.auth.login', compact('activeRole'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'identifier' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'role' => ['required', 'in:user,admin'],
        ]);

        $field = filter_var($credentials['identifier'], FILTER_VALIDATE_EMAIL) ? 'email' : 'nim';
        $remember = $request->boolean('remember');

        if (! Auth::attempt([$field => $credentials['identifier'], 'password' => $credentials['password']], $remember)) {
            return back()
                ->withErrors(['identifier' => 'Email/NIM atau kata sandi tidak sesuai.'])
                ->onlyInput('identifier', 'role');
        }

        $isAdmin = $request->user()->role === 'admin';
        $expectedRole = $isAdmin ? 'admin' : 'user';

        if ($credentials['role'] !== $expectedRole) {
            Auth::logout();
            $request->session()->forget('url.intended');

            return redirect()
                ->route('login', ['role' => $expectedRole])
                ->withErrors([
                    'identifier' => $isAdmin
                        ? 'Akun ini terdaftar sebagai Administrator. Silakan masuk melalui halaman Administrator.'
                        : 'Akun ini terdaftar sebagai User. Silakan masuk melalui halaman User.',
                ])
                ->withInput([
                    'identifier' => $credentials['identifier'],
                    'role' => $expectedRole,
                ]);
        }

        $request->session()->regenerate();

        return redirect($isAdmin ? route('admin.index') : route('beranda'));
    }

    public function showRegister()
    {
        return view('pages.auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:255', 'unique:users,nim'],
            'study_program' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
        ]);

        unset($data['terms']);
        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'user';

        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('beranda');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}
