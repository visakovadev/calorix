<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Dish extends Model
{
    /** @use HasFactory<\Database\Factories\DishFactory> */
    use HasFactory;

    protected $fillable = [
        'name', 'calories', 'created_user_id', 'image'
    ];


    public function meals(): BelongsToMany
    {
        return $this->belongsToMany(Meal::class,
            'dish_meal',
            'dish_id',
            'meal_id',
            'id',
            'id'
        )
            ->using(DishMeal::class)
            ->withPivot('weight');
    }


}
