<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Восстановление пароля — NutriTrack</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style_profile.css') }}">
</head>
<body>

<div class="wrapper">

    <main>
        <div class="registration_form">

            <h2 class="comfortaa">
                Восстановление пароля
            </h2>

            <p class="montserrat">
                Забыли пароль? Не переживайте!
            </p>

            <p class="montserrat">
                Укажите электронную почту, которую вы использовали
                при регистрации. Мы отправим вам ссылку для
                создания нового пароля.
            </p>

            @if (session('status'))
                <p class="montserrat">
                    {{ session('status') }}
                </p>
            @endif

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <p class="montserrat">
                        {{ $error }}
                    </p>
                @endforeach
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <input
                    class="montserrat"
                    type="email"
                    name="email"
                    placeholder="Электронная почта"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                >

                <button
                    class="comfortaa submit_registration hover_button_green"
                    type="submit"
                >
                    Отправить ссылку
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
