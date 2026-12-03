<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Kelola akun staff (KHUSUS ADMIN).
 */
class UserManagementController extends Controller
{
    private const ROLES = ['admin', 'operator', 'user'];

    public function index()
    {
        // Urutan: admin, operator, lalu peserta (aman untuk MySQL maupun SQLite)
        $users = User::orderBy('name')->get()
            ->sortBy(fn (User $u) => array_search($u->role, self::ROLES, true))
            ->values();

        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'min:3', 'max:100'],
            'username' => ['required', 'string', 'min:4', 'max:30', 'alpha_dash:ascii', 'unique:users,username'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'role'     => ['required', Rule::in(self::ROLES)],
            'password' => ['required', Password::min(8)->letters()->numbers()],
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique'   => 'Username sudah dipakai.',
            'email.required'    => 'Email wajib diisi.',
            'email.unique'      => 'Email sudah terdaftar.',
            'role.in'           => 'Role tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',
            'password.letters'  => 'Password harus mengandung huruf.',
            'password.numbers'  => 'Password harus mengandung angka.',
        ]);

        User::create($data + ['status' => 'active']);

        return to_route('users.index')
            ->with('success', 'Akun '.$data['name'].' berhasil dibuat.');
    }

    public function update(Request $request, User $user)
    {
        // Admin tidak boleh mengubah role/status akunnya sendiri (mencegah terkunci)
        if ($user->id === $request->user()->id) {
            return to_route('users.index')
                ->with('error', 'Anda tidak dapat mengubah role atau status akun Anda sendiri.');
        }

        $data = $request->validate([
            'role'   => ['required', Rule::in(self::ROLES)],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $user->update($data);

        return to_route('users.index')
            ->with('success', 'Akun '.$user->name.' berhasil diperbarui.');
    }
}
