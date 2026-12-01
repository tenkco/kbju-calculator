document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.querySelector('.wrapper');
    const searchUrl = wrapper.dataset.searchUrl;
    const favoritesUrl = wrapper.dataset.favoritesUrl;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    const searchInput = document.getElementById('food-search');
    const resultsContainer = document.getElementById('search-results');
    const foodIdInput = document.getElementById('food-id');
    const selectedFood = document.getElementById('selected-food');

    searchInput.addEventListener('input', async function () {
        const query = this.value.trim();
        resultsContainer.replaceChildren();

        if (!query) return;

        try {
            const response = await fetch(
                `${searchUrl}?q=${encodeURIComponent(query)}`,
                { headers: { 'Accept': 'application/json' } }
            );

            if (!response.ok) throw new Error();

            const products = await response.json();

            if (products.length === 0) {
                const message = document.createElement('p');
                message.textContent = 'Продукты не найдены';
                resultsContainer.appendChild(message);
                return;
            }

            products.forEach(function (food) {
                const productRow = document.createElement('div');
                productRow.className = 'search_product_row';

                const selectButton = document.createElement('button');
                selectButton.type = 'button';
                selectButton.className = 'search_product_name';
                selectButton.textContent = food.name;

                selectButton.addEventListener('click', function () {
                    foodIdInput.value = food.food_id;
                    selectedFood.textContent = 'Выбрано: ' + food.name;
                    resultsContainer.replaceChildren();
                    searchInput.value = food.name;
                });

                const favoriteButton = document.createElement('button');
                favoriteButton.type = 'button';
                favoriteButton.className = 'search_favorite_button';
                favoriteButton.textContent = '♥';
                favoriteButton.title = 'Добавить в избранное';

                favoriteButton.addEventListener('click', async function () {
                    try {
                        const response = await fetch(favoritesUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({ food_id: food.food_id })
                        });

                        if (response.ok) {
                            favoriteButton.classList.add('favorite_added');
                            favoriteButton.title = 'Уже в избранном';
                            favoriteButton.disabled = true;
                        }
                    } catch (error) {
                        console.error('Ошибка добавления в избранное:', error);
                    }
                });

                productRow.appendChild(selectButton);
                productRow.appendChild(favoriteButton);
                resultsContainer.appendChild(productRow);
            });
        } catch (error) {
            const message = document.createElement('p');
            message.textContent = 'Не удалось выполнить поиск';
            resultsContainer.appendChild(message);
            console.error(error);
        }
    });

    document.getElementById('add-food-form').addEventListener('submit', function (event) {
        if (!foodIdInput.value) {
            event.preventDefault();
            selectedFood.textContent = 'Сначала найди и выбери продукт.';
        }
    });

    const openFavoritesButton = document.getElementById('open-favorites');
    const closeFavoritesButton = document.getElementById('close-favorites');
    const favoritesModal = document.getElementById('favorites-modal');
    const favoriteItems = document.querySelectorAll('.favorite_item');
    const favoriteFoodId = document.getElementById('favorite-food-id');
    const favoriteSelectedFood = document.getElementById('favorite-selected-food');
    const favoriteAddButton = document.getElementById('favorite-add-button');
    const favoriteFoodForm = document.getElementById('favorite-food-form');

    openFavoritesButton.addEventListener('click', function () {
        favoritesModal.classList.add('active');
    });

    closeFavoritesButton.addEventListener('click', function () {
        favoritesModal.classList.remove('active');
    });

    favoritesModal.addEventListener('click', function (event) {
        if (event.target === favoritesModal) {
            favoritesModal.classList.remove('active');
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            favoritesModal.classList.remove('active');
        }
    });

    favoriteItems.forEach(function (item) {
        item.addEventListener('click', function () {
            favoriteFoodId.value = this.dataset.id;
            favoriteSelectedFood.textContent = 'Выбрано: ' + this.dataset.name;

            favoriteAddButton.disabled = false;

            favoriteItems.forEach(function (favorite) {
                favorite.classList.remove('selected');
            });

            this.classList.add('selected');
        });
    });

    favoriteFoodForm.addEventListener('submit', function (event) {
        if (!favoriteFoodId.value) {
            event.preventDefault();
            favoriteSelectedFood.textContent = 'Сначала выбери продукт из избранного.';
        }
    });
});
