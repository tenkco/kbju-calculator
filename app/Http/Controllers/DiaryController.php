<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Diary\DiaryIndexRequest;
use App\Http\Requests\Diary\DiaryMealRequest;
use App\Http\Requests\Diary\StoreDiaryFoodRequest;
use App\Http\Requests\Diary\StoreFavoriteRequest;
use App\Http\Requests\Diary\StoreCustomFoodRequest;
use App\Http\Requests\Diary\SearchFoodsRequest;

class DiaryController extends Controller
{
    public function index(DiaryIndexRequest $request)
    {
        $validated = $request->validated();
        $date = $validated['date'];
        $meals = DB::table('meal')
            ->where('user_id', Auth::id())
            ->whereDate('date', $date)
            ->get()
            ->keyBy('which_meal');
        $mealNames = ['завтрак', 'обед', 'ужин'];
        $foodsByMeal = [];
        $totals = [
            'calories' => 0,
            'proteins' => 0,
            'fats' => 0,
            'carbohydrates' => 0,
        ];

        foreach ($mealNames as $mealName) {
            $meal = $meals->get($mealName);
            $foods = collect();

            if ($meal) {
                $foods = DB::table('diet_meal')
                    ->join(
                        'diet',
                        'diet_meal.diet_id',
                        '=',
                        'diet.diet_id'
                    )
                    ->join(
                        'food',
                        'diet.food_id',
                        '=',
                        'food.food_id'
                    )
                    ->where('diet_meal.meal_id', $meal->meal_id)
                    ->select(
                        'food.food_id',
                        'food.name',
                        'food.calories',
                        'food.proteins',
                        'food.fats',
                        'food.carbohydrates',
                        'diet.grams',
                        'diet.diet_id',
                        'diet_meal.meal_id'
                    )
                    ->get();

                foreach ($foods as $food) {
                    $factor = $food->grams / 100;

                    $food->total_calories =
                        $food->calories * $factor;

                    $food->total_proteins =
                        $food->proteins * $factor;

                    $food->total_fats =
                        $food->fats * $factor;

                    $food->total_carbohydrates =
                        $food->carbohydrates * $factor;

                    foreach (array_keys($totals) as $nutrient) {
                        $totals[$nutrient] +=
                            $food->{'total_' . $nutrient};
                    }
                }
            }

            $foodsByMeal[$mealName] = $foods;
        }

        $favoriteIds = DB::table('favorites')
            ->where('user_id', Auth::id())
            ->pluck('food_id')
            ->all();

        $datesWithFood = DB::table('meal')
            ->join(
                'diet_meal',
                'meal.meal_id',
                '=',
                'diet_meal.meal_id'
            )
            ->join(
                'diet',
                'diet_meal.diet_id',
                '=',
                'diet.diet_id'
            )
            ->where('meal.user_id', Auth::id())
            ->selectRaw('DATE(meal.date) as food_date')
            ->distinct()
            ->pluck('food_date')
            ->map(function ($foodDate) {
                return (string) $foodDate;
            })
            ->all();

        $foodDateSet = array_fill_keys($datesWithFood, true);

        $streakStart = now()->startOfDay();
        $today = $streakStart->toDateString();

        if (!isset($foodDateSet[$today])) {
            $streakStart->subDay();

            if (!isset($foodDateSet[$streakStart->toDateString()])) {
                $streakStart = null;
            }
        }
        $streakDays = 0;

        while (
            $streakStart !== null &&
            isset($foodDateSet[$streakStart->toDateString()])
        ) {
            $streakDays++;
            $streakStart->subDay();
        }

        $lastTwoDigits = $streakDays % 100;
        $lastDigit = $streakDays % 10;

        if ($lastTwoDigits >= 11 && $lastTwoDigits <= 14) {
            $streakWord = 'дней';
        } elseif ($lastDigit === 1) {
            $streakWord = 'день';
        } elseif ($lastDigit >= 2 && $lastDigit <= 4) {
            $streakWord = 'дня';
        } else {
            $streakWord = 'дней';
        }

        return view('diary.index', [
            'date' => $date,
            'mealNames' => $mealNames,
            'foodsByMeal' => $foodsByMeal,
            'totals' => $totals,
            'favoriteIds' => $favoriteIds,
            'datesWithFood' => $datesWithFood,
            'streakDays' => $streakDays,
            'streakWord' => $streakWord,
        ]);
    }

    public function meal(DiaryMealRequest $request)
    {
        $validated = $request->validated();

        $date = $validated['date'];
        $whichMeal = $validated['which_meal'];

        $meal = DB::table('meal')
            ->where('user_id', Auth::id())
            ->whereDate('date', $date)
            ->where('which_meal', $whichMeal)
            ->first();

        $foods = collect();

        if ($meal) {
            $foods = DB::table('diet_meal')
                ->join(
                    'diet',
                    'diet_meal.diet_id',
                    '=',
                    'diet.diet_id'
                )
                ->join(
                    'food',
                    'diet.food_id',
                    '=',
                    'food.food_id'
                )
                ->where('diet_meal.meal_id', $meal->meal_id)
                ->select(
                    'food.food_id',
                    'food.name',
                    'food.calories',
                    'food.proteins',
                    'food.fats',
                    'food.carbohydrates',
                    'diet.grams'
                )
                ->get();
        }

        $favorites = DB::table('favorites')
            ->join(
                'food',
                'favorites.food_id',
                '=',
                'food.food_id'
            )
            ->where('favorites.user_id', Auth::id())
            ->get([
                'food.food_id',
                'food.name',
                'food.calories',
                'food.proteins',
                'food.fats',
                'food.carbohydrates',
            ]);

        $totals = DB::table('meal')
            ->join(
                'diet_meal',
                'meal.meal_id',
                '=',
                'diet_meal.meal_id'
            )
            ->join(
                'diet',
                'diet_meal.diet_id',
                '=',
                'diet.diet_id'
            )
            ->join(
                'food',
                'diet.food_id',
                '=',
                'food.food_id'
            )
            ->where('meal.user_id', Auth::id())
            ->whereDate('meal.date', $date)
            ->selectRaw('
                COALESCE(SUM(food.calories * diet.grams / 100), 0) AS calories,
                COALESCE(SUM(food.proteins * diet.grams / 100), 0) AS proteins,
                COALESCE(SUM(food.fats * diet.grams / 100), 0) AS fats,
                COALESCE(SUM(food.carbohydrates * diet.grams / 100), 0) AS carbohydrates
            ')
            ->first();

        return view('diary.meal', [
            'date' => $date,
            'whichMeal' => $whichMeal,
            'foods' => $foods,
            'favorites' => $favorites,
            'totals' => $totals,
        ]);
    }

    public function createFood(DiaryMealRequest $request)
    {
        $validated = $request->validated();

        return view('diary.food', [
            'date' => $validated['date'],
            'whichMeal' => $validated['which_meal'],
        ]);
    }

    public function store(StoreDiaryFoodRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $meal = DB::table('meal')
                ->where('user_id', Auth::id())
                ->whereDate('date', $validated['date'])
                ->where('which_meal', $validated['which_meal'])
                ->first();

            if (!$meal) {
                $mealId = DB::table('meal')->insertGetId([
                    'user_id' => Auth::id(),
                    'date' => $validated['date'],
                    'which_meal' => $validated['which_meal'],
                ]);
            } else {
                $mealId = $meal->meal_id;
            }

            $dietId = DB::table('diet')->insertGetId([
                'food_id' => $validated['food_id'],
                'grams' => $validated['grams'],
            ]);

            DB::table('diet_meal')->insert([
                'diet_id' => $dietId,
                'meal_id' => $mealId,
            ]);
        });

        return redirect()
            ->route('diary.index', [
                'date' => $validated['date'],
            ]);
    }

    public function storeFood(StoreCustomFoodRequest $request)
    {
        $validated = $request->validated();

        $foodId = DB::table('food')->insertGetId([
            'name' => $validated['name'],
            'calories' => $validated['calories'],
            'proteins' => $validated['proteins'],
            'fats' => $validated['fats'],
            'carbohydrates' => $validated['carbohydrates'],
        ]);

        return redirect()
            ->route('diary.meal', [
                'date' => $validated['date'],
                'which_meal' => $validated['which_meal'],
            ])
            ->with('success', 'Продукт добавлен в базу данных.');
    }

    public function searchFoods(SearchFoodsRequest $request)
    {
        $validated = $request->validated();

        $query = mb_strtolower($validated['q']);

        $foods = DB::table('food')
            ->whereRaw('LOWER(name) = ?', [$query])
            ->get();

        return response()->json($foods);
    }

    /**
     * Добавление продукта в избранное.
     */
    public function storeFavorite(StoreFavoriteRequest $request)
    {
        $validated = $request->validated();

        $userId = Auth::id();
        $foodId = $validated['food_id'];

        $alreadyFavorite = DB::table('favorites')
            ->where('user_id', $userId)
            ->where('food_id', $foodId)
            ->exists();

        if ($alreadyFavorite) {
            return response()->json([
                'success' => false,
                'message' => 'Этот продукт уже есть в избранном.',
            ]);
        }

        DB::table('favorites')->insert([
            'user_id' => $userId,
            'food_id' => $foodId,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Продукт добавлен в избранное!',
        ]);
    }

    public function destroyFood($mealId, $dietId)
    {
        $entry = DB::table('diet_meal')
            ->join(
                'meal',
                'diet_meal.meal_id',
                '=',
                'meal.meal_id'
            )
            ->where('diet_meal.meal_id', $mealId)
            ->where('diet_meal.diet_id', $dietId)
            ->where('meal.user_id', Auth::id())
            ->select(
                'diet_meal.diet_id',
                'diet_meal.meal_id',
                'meal.date'
            )
            ->first();

        if (!$entry) {
            abort(404);
        }

        DB::transaction(function () use ($entry) {
            DB::table('diet_meal')
                ->where('meal_id', $entry->meal_id)
                ->where('diet_id', $entry->diet_id)
                ->delete();

            $dietIsUsed = DB::table('diet_meal')
                ->where('diet_id', $entry->diet_id)
                ->exists();

            if (!$dietIsUsed) {
                DB::table('diet')
                    ->where('diet_id', $entry->diet_id)
                    ->delete();
            }

            $mealIsUsed = DB::table('diet_meal')
                ->where('meal_id', $entry->meal_id)
                ->exists();

            if (!$mealIsUsed) {
                DB::table('meal')
                    ->where('meal_id', $entry->meal_id)
                    ->delete();
            }
        });

        return redirect()
            ->route('diary.index', [
                'date' => $entry->date,
            ])
            ->with('success', 'Продукт удалён из дневника.');
    }
}
