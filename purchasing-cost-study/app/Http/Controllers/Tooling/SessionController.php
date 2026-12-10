<?php

namespace App\Http\Controllers\Tooling;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

final class SessionController
{
    public function login(): View
    {
        return view('tooling.auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $input = $request->validate(['email' => 'required|email|max:200', 'password' => 'required|string|max:200']);
        $input['email'] = strtolower($input['email']);
        if (!Auth::attempt($input)) {
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi belum sesuai.']);
        }
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function activation(string $token): View
    {
        return view('tooling.auth.activation', ['account' => $this->pending($token)->firstOrFail(), 'token' => $token]);
    }

    public function activate(Request $request, string $token): RedirectResponse
    {
        $input = $request->validate(['password' => ['required', 'string', 'min:12', 'max:72', 'confirmed',
            fn ($attribute, $value, $fail) => strlen($value) > 72 ? $fail('Kata sandi maksimal 72 byte.') : null]]);
        $changed = $this->pending($token)->update([
            'password' => Hash::make($input['password']), 'activation_hash' => null, 'activation_expires_at' => null,
        ]);
        abort_unless($changed, 404);

        return to_route('login')->with('success', 'Akun aktif. Silakan masuk untuk membuka permintaan penawaran.');
    }

    private function pending(string $token): Builder
    {
        return User::where('role', User::SUPPLIER)->whereNull('password')
            ->where('activation_hash', hash('sha256', $token))->where('activation_expires_at', '>', now());
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('login');
    }
}
