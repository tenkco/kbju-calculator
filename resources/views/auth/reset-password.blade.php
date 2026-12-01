<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новый пароль — NutriTrack</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style_profile.css') }}">
</head>
<body>

<div class="wrapper">

    <main>
        <div class="registration_form">

            <h2 class="comfortaa">
                Создание нового пароля
            </h2>

            <p class="montserrat">
                Остался последний шаг!
            </p>

            <p class="montserrat">
                Придумайте новый надёжный пароль для своего аккаунта
                NutriTrack и повторите его в поле ниже.
            </p>

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <p class="montserrat">
                        {{ $error }}
                    </p>
                @endforeach
            @endif

            <form method="POST" action="{{ route('password.store') }}">
                @csrf

                <input
                    type="hidden"
                    name="token"
                    value="{{ $request->route('token') }}"
                >

                <input
                    class="montserrat"
                    type="email"
                    name="email"
                    placeholder="Электронная почта"
                    value="{{ old('email', $request->email) }}"
                    required
                    autocomplete="email"
                >

                <input
                    class="montserrat"
                    type="password"
                    name="password"
                    placeholder="Новый пароль"
                    required
                    autocomplete="new-password"
                >

                <input
                    class="montserrat"
                    type="password"
                    name="password_confirmation"
                    placeholder="Повторите новый пароль"
                    required
                    autocomplete="new-password"
                >

                <button
                    class="comfortaa submit_registration hover_button_green"
                    type="submit"
                >
                    Сохранить новый пароль
                </button>
            </form>

            <a href="{{ route('login') }}" class="montserrat">
                Вернуться ко входу
            </a>

        </div>
    </main>

</div>

</body>
</html>
