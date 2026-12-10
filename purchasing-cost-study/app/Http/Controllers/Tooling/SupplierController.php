<?php

namespace App\Http\Controllers\Tooling;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

final class SupplierController
{
    public function index(): View
    {
        return view('tooling.suppliers', ['suppliers' => User::where('role', User::SUPPLIER)->orderBy('name')->paginate(25)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower((string) $request->input('email'))]);
        $input = $request->validate(['name' => 'required|string|max:150', 'email' => 'required|email|max:200|unique:users']);
        $token = Str::random(64);
        User::create($input + ['role' => User::SUPPLIER, 'activation_hash' => hash('sha256', $token),
            'activation_expires_at' => now()->addDays(7)]);

        return $this->invitation($token);
    }

    public function renew(User $supplier): RedirectResponse
    {
        $token = Str::random(64);
        $changed = User::whereKey($supplier->id)->where('role', User::SUPPLIER)->whereNull('password')
            ->update(['activation_hash' => hash('sha256', $token), 'activation_expires_at' => now()->addDays(7)]);
        abort_unless($changed, 409);

        return $this->invitation($token);
    }

    private function invitation(string $token): RedirectResponse
    {
        return to_route('suppliers.index')->with('activation', route('activation', $token));
    }
}
