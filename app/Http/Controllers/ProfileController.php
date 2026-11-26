<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'        => ['required', 'string', 'min:3', 'max:100'],
            'username'    => ['required', 'string', 'min:4', 'max:30', 'alpha_dash:ascii',
                              Rule::unique('users', 'username')->ignore($user->id)],
            'email'       => ['required', 'email', 'max:255',
                              Rule::unique('users', 'email')->ignore($user->id)],
            'phone'       => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'institution' => ['nullable', 'string', 'max:150'],
        ], [
            'name.required'       => 'Nama lengkap wajib diisi.',
            'username.required'   => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan garis bawah.',
            'username.unique'     => 'Username sudah dipakai.',
            'email.required'      => 'Email wajib diisi.',
            'email.email'         => 'Format email tidak valid.',
            'email.unique'        => 'Email sudah dipakai akun lain.',
            'phone.regex'         => 'Nomor HP tidak valid (8-20 digit).',
        ]);

        $user->update($data);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', 'different:current_password',
                                   Password::min(8)->letters()->numbers()],
        ], [
            'current_password.required'         => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini salah.',
            'password.required'                 => 'Password baru wajib diisi.',
            'password.confirmed'                => 'Konfirmasi password tidak sama.',
            'password.different'                => 'Password baru harus berbeda dari password lama.',
            'password.min'                      => 'Password minimal 8 karakter.',
            'password.letters'                  => 'Password harus mengandung huruf.',
            'password.numbers'                  => 'Password harus mengandung angka.',
        ]);

        $request->user()->update(['password' => $request->input('password')]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Password berhasil diganti.');
    }
}
