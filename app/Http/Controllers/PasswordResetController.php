<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

class PasswordResetController extends Controller
{
    public function request()
    {
        return view('auth.forgot-password');
    }

    public function email(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
        ]);

        $email = $request->input('email');

        // Mode demo (lokal + MAIL_MAILER=log): email tidak benar-benar dikirim,
        // jadi tautan reset ditampilkan langsung di halaman supaya mudah didemokan.
        $modeDemo = app()->environment('local') && config('mail.default') === 'log';

        if ($modeDemo) {
            $user = User::where('email', $email)->first();

            if ($user) {
                $token = Password::createToken($user);
                $link  = route('password.reset', ['token' => $token, 'email' => $email]);

                return back()
                    ->with('status', 'Tautan reset password berhasil dibuat.')
                    ->with('dev_reset_link', $link);
            }
        } else {
            Password::sendResetLink(['email' => $email]);
        }

        // Pesan sama untuk email terdaftar / tidak (mencegah tebak-tebakan email)
        return back()->with(
            'status',
            'Jika email terdaftar, tautan reset password sudah dikirim. Periksa kotak masuk Anda.'
        );
    }

    public function form(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'token'    => ['required'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ], [
            'email.required'     => 'Email wajib diisi.',
            'password.required'  => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.letters'   => 'Password harus mengandung huruf.',
            'password.numbers'   => 'Password harus mengandung angka.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password'       => $password,          // di-hash oleh model
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('success', 'Password berhasil diubah. Silakan login dengan password baru.');
        }

        throw ValidationException::withMessages([
            'email' => 'Tautan reset tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.',
        ]);
    }
}
