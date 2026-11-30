<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'id_user' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $idUserEncryptionKey = config('services.aes_id_user_encryption_key');
        $passwordEncryptionKey = config('services.aes_password_encryption_key');

        if (! is_string($idUserEncryptionKey) || $idUserEncryptionKey === '') {
            throw new RuntimeException('AES_ID_USER_ENCRYPTION_KEY belum diatur pada file .env.');
        }

        if (! is_string($passwordEncryptionKey) || $passwordEncryptionKey === '') {
            throw new RuntimeException('AES_PASSWORD_ENCRYPTION_KEY belum diatur pada file .env.');
        }

        $record = User::query()
            ->whereRaw(
                'HEX(`id_user`) = HEX(AES_ENCRYPT(?, ?))',
                [$credentials['id_user'], $idUserEncryptionKey]
            )
            ->whereRaw(
                'HEX(`password`) = HEX(AES_ENCRYPT(?, ?))',
                [$credentials['password'], $passwordEncryptionKey]
            )
            ->first();

        if ($record === null) {
            return back()
                ->withErrors(['id_user' => 'ID pengguna atau password tidak sesuai.'])
                ->onlyInput('id_user');
        }

        $request->session()->put('nik_pegawai', $credentials['id_user']);

        Auth::login($record);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
