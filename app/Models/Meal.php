<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meal extends Model
{
    protected $table = 'meal';

    protected $primaryKey = 'meal_id';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'date',
        'which_meal',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function dietMeals(): HasMany
    {
        return $this->hasMany(DietMeal::class, 'meal_id', 'meal_id');
    }
}
