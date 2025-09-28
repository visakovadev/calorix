<?php

namespace App\Models;

use App\Models\Enum\MealType;
use App\Models\Enum\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meal extends Model
{
    /** @use HasFactory<\Database\Factories\MealFactory> */
    use HasFactory;

    protected $fillable = [
        'mealtime', 'type'
    ];

    protected function casts(): array
    {
        return [
            'type' => MealType::class,
        ];
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(Meal::class, 'user_id', 'id');
    }

    public function dishes(): BelongsToMany
    {
        return $this->belongsToMany(Dish::class,
            'dish_meal',
            'meal_id',
            'dish_id',
            'id',
            'id'
        )
            ->using(DishMeal::class)
            ->withPivot('weight');
    }

}
