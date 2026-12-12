<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    /**
     * Tampilkan form login admin
     */
    public function showLogin()
    {
        if (Auth::user()?->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    /**
     * Proses autentikasi login admin (username atau email)
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:150',
            'password' => 'required|string',
        ]);

        $identifier = mb_strtolower(trim($validated['username']));
        $hasUsernameColumn = Schema::hasColumn('users', 'username');

        $user = User::query()
            ->where('is_admin', true)
            ->where(function ($query) use ($identifier, $hasUsernameColumn) {
                $query->whereRaw('LOWER(email) = ?', [$identifier])
                    ->orWhereRaw('LOWER(name) = ?', [$identifier]);

                if ($hasUsernameColumn) {
                    $query->orWhereRaw('LOWER(username) = ?', [$identifier]);
                }
            })
            ->first();

        $dummyHash = '$2y$12$abcdefghijklmnopqrstuuABCDEFGHIJKLMNOPQRSTUVWXYZ01234';
        $passwordValid = Hash::check($validated['password'], $user?->password ?? $dummyHash);

        if ($user && $passwordValid) {
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return back()->withInput($request->only('username'))->withErrors([
            'login' => 'Username atau password yang Anda masukkan salah.',
        ]);
    }

    /**
     * Process logout admin
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Anda telah berhasil logout.');
    }
}
