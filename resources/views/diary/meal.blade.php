<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NutriTrack</title>
    <script src="{{ asset('assets/js/diary.js') }}" defer></script>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style_diary_meal.css') }}">
</head>

<body>
<div class="wrapper"
     data-search-url="{{ route('diary.foods.search') }}"
     data-favorites-url="{{ route('diary.favorites.store') }}">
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
                            <p class="comfortaa">{{ round($totals->calories) }}</p>
                            <p class="comfortaa">калории</p>
                        </div>

                        <div class="kpfc">
                            <div>
                                <p class="comfortaa">{{ round($totals->proteins) }}</p>
                                <p class="comfortaa">белки</p>
                            </div>

                            <div>
                                <p class="comfortaa">{{ round($totals->fats) }}</p>
                                <p class="comfortaa">жиры</p>
                            </div>

                            <div>
                                <p class="comfortaa">{{ round($totals->carbohydrates) }}</p>
                                <p class="comfortaa">углеводы</p>
                            </div>
                        </div>
                    </div>
                </div>
            </article>

            <article class="meals_panel">

                <form class="breakfest_name" onsubmit="return false;">
                    <input
                        id="food-search"
                        class="montserrat food_name"
                        type="text"
                        placeholder="поиск еды"
                        autocomplete="off"
                    >
                </form>

                <button type="button" class="iconic_hert" id="open-favorites">
                    <img
                        src="{{ asset('assets/img/diary/iconic.png') }}"
                        alt="избранное"
                    >
                </button>

                <div class="favorites_modal" id="favorites-modal">
                    <div class="favorites_modal_content">

                        <button
                            type="button"
                            class="favorites_close"
                            id="close-favorites"
                        >
                            &times;
                        </button>

                        <h2 class="comfortaa">Избранное</h2>

                        <div class="favorites_list">

                            @forelse ($favorites as $favorite)
                                <button
                                    type="button"
                                    class="favorite_item montserrat"
                                    data-id="{{ $favorite->food_id }}"
                                    data-name="{{ $favorite->name }}"
                                >
                                    {{ $favorite->name }}
                                </button>
                            @empty
                                <p class="montserrat">
                                    В избранном пока нет продуктов
                                </p>
                            @endforelse

                        </div>

                        <form
                            id="favorite-food-form"
                            method="POST"
                            action="{{ route('diary.food.store') }}"
                        >
                            @csrf

                            <input type="hidden" name="date" value="{{ $date }}">
                            <input type="hidden" name="which_meal" value="{{ $whichMeal }}">
                            <input type="hidden" name="food_id" id="favorite-food-id">

                            <p
                                id="favorite-selected-food"
                                class="montserrat"
                            >
                                Выбери продукт из списка
                            </p>

                            <label for="favorite-grams" class="montserrat">
                                Количество, грамм
                            </label>

                            <input
                                type="number"
                                id="favorite-grams"
                                name="grams"
                                min="1"
                                step="1"
                                value="100"
                                required
                                class="montserrat input_gr"
                            >

                            <button
                                type="submit"
                                class="comfortaa breakfest_submit hover_button"
                                id="favorite-add-button"
                                disabled
                            >
                                Добавить в приём пищи
                            </button>
                        </form>

                    </div>
                </div>

                <div id="search-results"></div>

                <div class="breakfest">
                    <p class="comfortaa">{{ $whichMeal }}</p>

                    @forelse ($foods as $food)
                        <div class="breakfest_food">
                            <p class="montserrat">{{ $food->name }}</p>
                            <p class="montserrat">{{ $food->grams }} гр</p>
                        </div>
                    @empty
                        <p class="montserrat">Пока нет добавленных продуктов</p>
                    @endforelse
                </div>

                <form
                    id="add-food-form"
                    method="POST"
                    action="{{ route('diary.food.store') }}"
                >
                    @csrf

                    <input type="hidden" name="date" value="{{ $date }}">
                    <input type="hidden" name="which_meal" value="{{ $whichMeal }}">
                    <input type="hidden" name="food_id" id="food-id">

                    <label for="grams" class="montserrat">Количество, грамм</label>
                    <input
                        id="grams"
                        name="grams"
                        type="number"
                        min="1"
                        step="1"
                        value="100"
                        required
                        class="montserrat input_gr"
                    >

                    <p id="selected-food" class="montserrat">Продукт не выбран</p>

                    <button
                        type="submit"
                        class="comfortaa breakfest_submit hover_button"
                    >
                        Добавить в приём пищи
                    </button>
                </form>

                <a
                    href="{{ route('food.create') }}"
                    class="comfortaa breakfest_submit hover_button"
                >
                    добавить новую еду
                </a>

                @if ($errors->any())
                    <div>
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if (session('success'))
                    <p>{{ session('success') }}</p>
                @endif

            </article>
        </section>
    </main>
</div>

</body>
</html>
