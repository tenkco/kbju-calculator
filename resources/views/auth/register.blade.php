<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NutriTrack — Регистрация</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style_profile.css') }}">
</head>

<body>

<header>
    <div class="logo_green">
        <a href="{{ url('/') }}">
            <img src="{{ asset('assets/img/profile/logo_green.png') }}" alt="logo">
        </a>
    </div>
</header>

<main>
    <section>
        <div class="wrapper">
            <div class="blur">
                <article class="registration">

                    <h2 class="comfortaa">Регистрация</h2>

                    <form class="registration_form"
                          method="POST"
                          action="{{ route('register') }}">
                        @csrf

                        <div class="registration_div">
                            <label class="comfortaa" for="login">Логин</label>

                            <input
                                class="montserrat input_registration"
                                type="text"
                                id="login"
                                name="login"
                                value="{{ old('login') }}"
                                placeholder="Введите логин..."
                                required
                                maxlength="50"
                                autocomplete="username"
                            >

                            @error('login')
                            <p>{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="registration_div">
                            <label class="comfortaa" for="email">Email</label>

                            <input
                                class="montserrat input_registration"
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Введите email..."
                                required
                                autocomplete="email"
                            >

                            @error('email')
                            <p>{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="registration_div">
                            <label class="comfortaa" for="password">Пароль</label>

                            <input
                                class="montserrat input_registration"
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Введите пароль..."
                                required
                                autocomplete="new-password"
                            >

                            @error('password')
                            <p>{{ $message }}</p>
                            @enderror

                            <input
                                class="montserrat input_registration"
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Повторите пароль..."
                                required
                                autocomplete="new-password"
                            >
                        </div>

                        <input
                            class="comfortaa submit_registration hover_button_green"
                            type="submit"
                            value="Зарегистрироваться"
                        >
                    </form>

                    <div class="registration_link">
                        <p class="montserrat">Уже есть аккаунт?</p>
                        <a class="montserrat" href="{{ route('login') }}">Войти</a>
                    </div>

                </article>
            </div>
        </div>
    </section>
</main>

</body>
</html>
