<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;
use Illuminate\Support\Facades\Log;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = $request->email;
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->with(
                'status',
                'Если аккаунт с таким email существует, ссылка для восстановления будет отправлена.'
            );
        }

        $token = Str::random(64);
        $cacheKey = 'password_reset:' . sha1(Str::lower($email));

        Cache::store('file')->put(
            $cacheKey,
            Hash::make($token),
            now()->addMinutes(60)
        );

        $url = route('password.reset', [
            'token' => $token,
            'email' => $email,
        ]);

        try {
            Mail::send(
                'emails.password-reset',
                ['url' => $url],
                function ($message) use ($email) {
                    $message
                        ->to($email)
                        ->subject('Восстановление пароля — NutriTrack');
                }
            );
        } catch (Throwable $e) {

            Log::error('Ошибка отправки письма для восстановления пароля', [
                'email' => $email,
                'error' => $e->getMessage(),
            ]);

            Cache::store('file')->forget($cacheKey);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Не удалось отправить письмо. Проверь настройки почты и попробуй ещё раз.',
                ]);
        }

        return back()->with(
            'status',
            'Ссылка для восстановления пароля отправлена на твою почту.'
        );
    }
}
