<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NutriTrack — Вход</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style_profile.css') }}">
</head>

<body>

<header>
    <div class="logo_green">
        <a href="{{ url('/') }}">
            <img
                src="{{ asset('assets/img/profile/logo_green.png') }}"
                alt="NutriTrack"
            >
        </a>
    </div>
</header>

<main>
    <section>
        <div class="wrapper">
            <div class="blur">
                <article class="registration logout">

                    <h2 class="comfortaa">Вход в аккаунт</h2>

                    <form
                        class="registration_form"
                        method="POST"
                        action="{{ route('login') }}"
                    >
                        @csrf

                        <div class="registration_div">
                            <label class="comfortaa" for="email">
                                Email
                            </label>

                            <input
                                class="montserrat input_registration"
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Введите email..."
                                required
                                autocomplete="username"
                                autofocus
                            >

                            @error('email')
                            <p class="form_error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="registration_div">
                            <label class="comfortaa" for="password">
                                Пароль
                            </label>

                            <input
                                class="montserrat input_registration"
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Введите пароль..."
                                required
                                autocomplete="current-password"
                            >

                            @error('password')
                            <p class="form_error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="registration_div">
                            <a href="{{ route('password.request') }}" class="comfortaa vostanovlenie">
                                Забыли пароль?
                            </a>
                        </div>

                        <input
                            class="comfortaa submit_registration hover_button_green"
                            type="submit"
                            value="Войти"
                        >
                    </form>

                    <div class="registration_link">
                        <p class="montserrat">У вас нет аккаунта?</p>

                        <a
                            class="montserrat"
                            href="{{ route('register') }}"
                        >
                            Создать аккаунт
                        </a>
                    </div>


                </article>
            </div>
        </div>
    </section>
</main>

</body>
</html>
