<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NutriTrack — добавить еду</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style_diary_food.css') }}">
</head>

<body>
<div class="wrapper">
    <header class="header">
        <div class="container">
            <div class="header_logo">
                <a href="{{ route('dashboard') }}">
                    <img src="{{ asset('assets/img/logo.png') }}" alt="logo">
                </a>
            </div>

            <div>
                <nav class="header_nav">
                    <a href="{{ route('dashboard') }}" class="comfortaa">
                        главная
                    </a>

                    @auth
                        <a href="{{ route('diary.index') }}" class="comfortaa">
                            дневник
                        </a>

                        <a href="{{ route('profile.edit') }}"
                           class="header_avatar_link"
                           aria-label="Профиль">

                            <img
                                src="{{ Auth::user()->avatar
                                ? asset('storage/' . Auth::user()->avatar)
                                : asset('assets/img/profile/avatar.png') }}"
                                alt="Аватар пользователя"
                                class="avatar_profile_nav"
                            >
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="comfortaa">
                            войти
                        </a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <main>
        <section>
            <div class="wrapper">
                <div class="blur">
                    <article>
                        <form
                            class="food_form"
                            method="POST"
                            action="{{ route('food.store') }}"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="date"
                                value="{{ $date }}"
                            >

                            <input
                                type="hidden"
                                name="which_meal"
                                value="{{ $whichMeal }}"
                            >

                            <input
                                class="montserrat food_name"
                                type="text"
                                name="name"
                                placeholder="введите название еды"
                                value="{{ old('name') }}"
                                maxlength="255"
                                required
                            >

                            <input
                                class="montserrat kpfc"
                                type="number"
                                name="calories"
                                placeholder="ккалории на 100 г"
                                value="{{ old('calories') }}"
                                min="0"
                                step="1"
                                required
                            >

                            <input
                                class="montserrat kpfc"
                                type="number"
                                name="proteins"
                                placeholder="белки на 100 г"
                                value="{{ old('proteins') }}"
                                min="0"
                                step="1"
                                required
                            >

                            <input
                                class="montserrat kpfc"
                                type="number"
                                name="fats"
                                placeholder="жиры на 100 г"
                                value="{{ old('fats') }}"
                                min="0"
                                step="1"
                                required
                            >

                            <input
                                class="montserrat kpfc"
                                type="number"
                                name="carbohydrates"
                                placeholder="углеводы на 100 г"
                                value="{{ old('carbohydrates') }}"
                                min="0"
                                step="1"
                                required
                            >

                            @if ($errors->any())
                                <div class="form_errors">
                                    @foreach ($errors->all() as $error)
                                        <p>{{ $error }}</p>
                                    @endforeach
                                </div>
                            @endif

                            <input
                                class="comfortaa button hover_button"
                                type="submit"
                                value="добавить"
                            >
                        </form>
                    </article>
                </div>
            </div>
        </section>
    </main>
</div>
</body>
</html>
