<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DietMeal extends Model
{
    protected $table = 'diet_meal';

    protected $primaryKey = 'diet_meal_id';

    public $timestamps = false;

    protected $fillable = [
        'diet_id',
        'meal_id',
    ];

    public function diet(): BelongsTo
    {
        return $this->belongsTo(Diet::class, 'diet_id', 'diet_id');
    }

    public function meal(): BelongsTo
    {
        return $this->belongsTo(Meal::class, 'meal_id', 'meal_id');
    }
}
