<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Diet extends Model
{
    protected $table = 'diet';

    protected $primaryKey = 'diet_id';

    public $timestamps = false;

    protected $fillable = [
        'food_id',
        'grams',
    ];

    public function food(): BelongsTo
    {
        return $this->belongsTo(Food::class, 'food_id', 'food_id');
    }

    public function dietMeals(): HasMany
    {
        return $this->hasMany(DietMeal::class, 'diet_id', 'diet_id');
    }
}
