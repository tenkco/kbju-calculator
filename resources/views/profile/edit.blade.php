<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет — NutriTrack</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style_profile.css') }}">
</head>
<body>

<header>
    <div class="logo_green">
        <a href="{{ route('dashboard') }}">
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
            <div class="blur profile_div">

                {{-- Аватар и данные пользователя --}}
                <article class="avatar_profile">
                    <div>
                        <img
                            src="{{ $user->avatar
                                ? asset('storage/' . $user->avatar)
                                : asset('assets/img/profile/avatar.png') }}"
                            alt="Аватар пользователя"
                        >
                    </div>

                    <p class="comfortaa user_name_profile">
                        {{ $user->login }}
                    </p>

                    <p class="comfortaa email_name_profile">
                        {{ $user->email }}
                    </p>

                    {{-- Загрузка нового аватара --}}
                    <form
                        action="{{ route('profile.avatar') }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        <label for="avatar" class="montserrat">
                            Выбрать аватар
                        </label>

                        <input
                            type="file"
                            id="avatar"
                            name="avatar"
                            accept=".jpg,.jpeg,.png,.webp"
                            required
                        >

                        @error('avatar')
                        <p class="montserrat" style="color: #c0392b;">
                            {{ $message }}
                        </p>
                        @enderror

                        @if (session('avatar-updated'))
                            <p class="montserrat" style="color: green;">
                                {{ session('avatar-updated') }}
                            </p>
                        @endif

                        <button type="submit" class="montserrat">
                            Загрузить аватар
                        </button>
                    </form>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="montserrat">
                            выйти из аккаунта
                        </button>
                    </form>
                </article>

            </div>
        </div>
    </section>
</main>

</body>
</html>
