<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class DishMeal extends Pivot
{
    protected $table = 'dish_meal';

    protected $fillable = [
        'meal_id', 'dish_id', 'weight'
    ];
    }
