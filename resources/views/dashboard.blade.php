<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NutriTrack</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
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
        <div class="baner">
            <img class="container" src="{{ asset('assets/img/baner.png') }}" alt="banner">
        </div>

        <section class="link_diary">
            <div class="container">
                <a href="{{ route('diary.index') }}" class="montserrat">
                    попробовать считать
                </a>
            </div>
        </section>

        <section class="info">
            <div>
                <article class="calories">
                    <div class="circle">
                        <p class="montserrat">калории</p>
                    </div>
                    <p class="montserrat info_text">
                        Это энергия, которую даёт еда. Чем больше калорий —
                        тем больше энергии тело получает. Нужны, чтобы двигаться,
                        думать, жить. Но если есть слишком много — лишнее превращается в жир.
                    </p>
                </article>

                <article class="protein">
                    <div class="circle">
                        <p class="montserrat">белки</p>
                    </div>
                    <p class="montserrat info_text">
                        Строительный материал для мышц, кожи, волос и клеток.
                        Помогают восстанавливаться после нагрузок и поддерживают
                        иммунитет. Без них организм не может нормально работать.
                    </p>
                </article>

                <article class="fats">
                    <div class="circle">
                        <p class="montserrat">жиры</p>
                    </div>
                    <p class="montserrat info_text">
                        Энергетический запас и «изолятор» для органов.
                        Также помогают усваивать витамины и строить гормоны.
                        Не все жиры вредные — есть полезные.
                    </p>
                </article>

                <article class="carbohydrates">
                    <div class="circle">
                        <p class="montserrat">углеводы</p>
                    </div>
                    <p class="montserrat info_text">
                        Главный источник быстрой энергии для мозга и мышц.
                        Есть простые — дают энергию быстро, но ненадолго.
                        И сложные — дают силы надолго и полезнее.
                    </p>
                </article>
            </div>

            <aside class="aside_img">
                <div class="slider_window">
                    <div class="slider_track">
                        <img src="{{ asset('assets/img/info_img_1.png') }}" alt="Иллюстрация">
                        <img src="{{ asset('assets/img/info_img_2.png') }}" alt="Иллюстрация">
                        <img src="{{ asset('assets/img/info_img_3.png') }}" alt="Иллюстрация">
                        <img src="{{ asset('assets/img/info_img_4.png') }}" alt="Иллюстрация">

                        <img src="{{ asset('assets/img/info_img_1.png') }}" alt="Иллюстрация">
                        <img src="{{ asset('assets/img/info_img_2.png') }}" alt="Иллюстрация">
                    </div>
                </div>
            </aside>
        </section>

        <div class="img_girl">
            <img src="{{ asset('assets/img/img.png') }}" alt="Иллюстрация">
        </div>
    </main>

    <footer>
        <div>
            <p class="comfortaa">© NutriTrack 2025</p>
        </div>
    </footer>
</div>
</body>
</html>

