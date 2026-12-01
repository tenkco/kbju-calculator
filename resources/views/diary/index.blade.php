<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NutriTrack — дневник</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style_diary.css') }}">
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
        <section class="diary_layout">

            <article class="summary_panel">
                <div class="background_img">
                    <div class="blur number_kk">

                        <div class="kk">
                            <p class="comfortaa">{{ round($totals['calories']) }}</p>
                            <p class="comfortaa">калории</p>
                        </div>

                        <div class="kpfc">
                            <div>
                                <p class="comfortaa">{{ round($totals['proteins']) }}</p>
                                <p class="comfortaa">белки</p>
                            </div>

                            <div>
                                <p class="comfortaa">{{ round($totals['fats']) }}</p>
                                <p class="comfortaa">жиры</p>
                            </div>

                            <div>
                                <p class="comfortaa">{{ round($totals['carbohydrates']) }}</p>
                                <p class="comfortaa">углеводы</p>
                            </div>
                        </div>

                    </div>
                </div>
            </article>

            <article class="meals_panel">

                @if (session('success'))
                    <p>{{ session('success') }}</p>
                @endif

                    <div class="week">

                        <div class="streak_info">
                            <span class="streak_fire">🔥</span>

                            <div class="streak_text">
                                <p class="comfortaa">
                                    Вы продержались уже
                                    <strong>{{ $streakDays }}</strong>
                                    {{ $streakWord }}!
                                </p>

                                <p class="montserrat">
                                    Продолжайте вести дневник каждый день!
                                </p>
                            </div>
                        </div>
                        <div class="week_dates">
                            @foreach (range(-3, 3) as $offset)
                                @php
                                    $day = \Carbon\Carbon::parse($date)->addDays($offset);
                                    $dayDate = $day->toDateString();
                                    $hasFood = in_array($dayDate, $datesWithFood);
                                    $isSelected = $dayDate === $date;
                                @endphp

                                <a
                                    href="{{ route('diary.index', ['date' => $dayDate]) }}"
                                    class="date_item comfortaa {{ $hasFood ? 'has-food' : 'no-food' }} {{ $isSelected ? 'selected' : '' }}"
                                >
                                    {{ $day->format('d') }}
                                </a>
                            @endforeach
                        </div>

                    </div>

                <div class="meal_list">
                    @foreach ($mealNames as $mealName)
                        @php
                            $mealFoods = $foodsByMeal[$mealName] ?? collect();

                            $mealProteins = $mealFoods->sum('total_proteins');
                            $mealFats = $mealFoods->sum('total_fats');
                            $mealCarbohydrates = $mealFoods->sum('total_carbohydrates');
                        @endphp

                        <div class="meal_card">
                            <div class="meal_header">
                                <p class="comfortaa meal_title">{{ $mealName }}</p>

                                <a
                                    href="{{ route('diary.meal', [
                                        'date' => $date,
                                        'which_meal' => $mealName
                                    ]) }}"
                                    class="add_meal comfortaa"
                                >+</a>
                            </div>

                            @if ($mealFoods->isNotEmpty())
                                <div class="meal_nutrients">
                                    <div>
                                        <p class="comfortaa">{{ round($mealProteins) }}</p>
                                        <p class="comfortaa">белки</p>
                                    </div>
                                    <div>
                                        <p class="comfortaa">{{ round($mealFats) }}</p>
                                        <p class="comfortaa">жиры</p>
                                    </div>
                                    <div>
                                        <p class="comfortaa">{{ round($mealCarbohydrates) }}</p>
                                        <p class="comfortaa">углеводы</p>
                                    </div>
                                </div>

                                @foreach ($mealFoods as $food)
                                    <div class="food_item">

                                        <p class="comfortaa">
                                            {{ $food->name }} — {{ $food->grams }} г
                                        </p>

                                        <form
                                            method="POST"
                                            action="{{ route('diary.food.destroy', [
                                                'mealId' => $food->meal_id,
                                                'dietId' => $food->diet_id]) }}"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="comfortaa breakfest_submit">
                                                Удалить
                                            </button>
                                        </form>

                                    </div>
                                @endforeach
                            @else
                                <p class="comfortaa">Пока нет добавленных продуктов</p>
                            @endif
                        </div>
                    @endforeach
                </div>

            </article>
        </section>
    </main>
</div>
</body>
</html>
