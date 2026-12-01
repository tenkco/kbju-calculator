<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class NewPasswordController extends Controller
{

    public function create(Request $request): View
    {
        return view('auth.reset-password', [
            'request' => $request,
        ]);
    }


    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        $email = $request->email;

        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Неверная или просроченная ссылка для восстановления пароля.',
            ]);
        }

        $cacheKey = 'password_reset:' . sha1(Str::lower($email));

        $storedToken = Cache::store('file')->get($cacheKey);

        if (!$storedToken || !Hash::check($request->token, $storedToken)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Ссылка для восстановления недействительна или срок её действия истёк.',
                ]);
        }

        $user->password = $request->password;
        $user->save();

        Cache::store('file')->forget($cacheKey);

        event(new PasswordReset($user));

        return redirect()
            ->route('login')
            ->with('status', 'Пароль успешно изменён! Теперь можешь войти в аккаунт.');
    }
}
