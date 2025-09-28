<?php

namespace App\Models\Enum;

enum MealType: string
{
 case Breakfast = 'breakfast';
 case Lunch = 'lunch';
 case Dinner = 'dinner';
 case Snack = 'snack';
}
