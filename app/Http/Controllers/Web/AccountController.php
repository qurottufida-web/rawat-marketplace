<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|min:3|max:80',
            'email' => ['required', 'email', 'max:120', Rule::unique('users')->ignore($user->id)],
            'phone' => ['required', 'regex:/^(\+?62|0)8\d{7,12}$/'],
        ]);
        $user->update($data);

        return back()->with('ok', 'Data akun disimpan.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);
        $request->user()->forceFill(['password' => $data['password'], 'api_token' => null])->save();
        $request->session()->regenerate();

        return back()->with('ok', 'Kata sandi diganti.');
    }
}
