<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserInfo extends Model
{
    protected $fillable = [
        'user_id',
        'age',
        'height',
        'weight',
        'gender',
        'activity_level'
    ];

    protected $casts = [
        'daily_calories_norm' => 'integer',
        'daily_protein_norm' => 'decimal:2',
        'daily_fat_norm' => 'decimal:2',
        'daily_carbs_norm' => 'decimal:2',
        'bmr' => 'decimal:2',
        'bmi' => 'decimal:2',
    ];

    const ACTIVITY_MULTIPLIERS = [
        'sedentary' => 1.3,      // Сидячий образ жизни (меньше 6000 шагов в день)
        'moderate' => 1.5,       // Средняя активность (3-5 дней в неделю/ 10000 шагов + 2-3 тренировки в неделю)
        'active' => 1.7,         // Высокая активность (от 10000 шагов в день и тренировки 6-7 дней в неделю)
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Автоматически пересчитывает все нормы при сохранении
     */
    protected static function booted()
    {
        static::saving(function ($userInfo) {
            $userInfo->calculateAllNorms();
        });
    }

    public function calculateAllNorms(): void
    {
        $this->bmi = $this->calculateBMI();
        $this->bmr = $this->calculateBMR();
        $this->daily_calories_norm = $this->calculateDailyCalories();
        $this->daily_protein_norm = $this->calculateProteinNorm();
        $this->daily_fat_norm = $this->calculateFatNorm();
        $this->daily_carbs_norm = $this->calculateCarbsNorm();
    }

    public function calculateBMI(): float
    {
        if (!$this->height || !$this->weight) {
            return 0;
        }

        $heightInMeters = $this->height / 100;
        return round($this->weight / ($heightInMeters * $heightInMeters), 2);
    }

    /**
     * Рассчитывает базальный уровень метаболизма
     */
    public function calculateBMR(): float
    {
        if (!$this->weight || !$this->height || !$this->age || !$this->gender) {
            return 0;
        }

        // Формула Миффлина–Сан Жеора
        if ($this->gender === 'male') {
            $bmr = (10 * $this->weight) + (6.25 * $this->height) - (5 * $this->age) + 5;
        } else {
            $bmr = (10 * $this->weight) + (6.25 * $this->height) - (5 * $this->age) - 161;
        }

        return round($bmr, 2);
    }

    /**
     * Рассчитывает общий расход энергии
     */
    public function calculateDailyCalories(): int
    {
        $bmr = $this->calculateBMR();
        if ($bmr <= 0) {
            return 0;
        }

        $activityLevel = $this->activity_level;
        $multiplier = self::ACTIVITY_MULTIPLIERS[$activityLevel] ?? 1.2;

        $tdee = $bmr * $multiplier;

        return (int)round($tdee);
    }

    /**
     * Рассчитывает дневную норму белков (1.2-2.2г на кг веса в зависимости от активности)
     */
    public function calculateProteinNorm(): float
    {
        if (!$this->weight || !$this->activity_level) {
            return 0;
        }

        $proteinPerKg = match ($this->activity_level) {
            'sedentary' => 1.3,
            'moderate' => 1.5,
            'active' => 1.7,
            default => 1.2
        };

        return round($this->weight * $proteinPerKg, 2);
    }

    /**
     * Рассчитывает дневную норму жиров (30% от общих калорий)
     */
    public function calculateFatNorm(): float
    {
        $calories = $this->calculateDailyCalories();
        if (!$calories) {
            return 0;
        }

        // 30% от калорий, 1г жира = 9 ккал
        $fatCalories = $calories * 0.3;
        return round($fatCalories / 9, 2);
    }

    /**
     * Рассчитывает дневную норму углеводов (40-45% от общих калорий)
     */
    public function calculateCarbsNorm(): float
    {
        $calories = $this->calculateDailyCalories();
        if (!$calories) {
            return 0;
        }

        // 40% от калорий, 1г углеводов = 4 ккал
        $carbsCalories = $calories * 0.4;
        return round($carbsCalories / 4, 2);
    }

    /**
     * Получает текстовое описание уровня активности
     */
    public function getActivityLevelTextAttribute(): string
    {
        return match ($this->activity_level) {
            'sedentary' => 'Сидячий образ жизни (меньше 6000 шагов в день)',
            'moderate' => 'Средняя активность (3-5 дней в неделю/ 10000 шагов + 2-3 тренировки в неделю)',
            'active' => 'Высокая активность (от 10000 шагов в день + тренировки 6-7 дней в неделю)',
            default => 'Не указано'
        };
    }

    /**
     * Получает текстовое описание BMI
     */
    public function getBmiCategoryAttribute(): string
    {
        $bmi = $this->bmi ?? $this->calculateBMI();

        return match (true) {
            $bmi < 18.5 => 'Недостаточный вес',
            $bmi < 25 => 'Нормальный вес',
            $bmi < 30 => 'Избыточный вес',
            $bmi >= 30 => 'Ожирение',
            default => 'Не определено'
        };
    }

    /**
     * Получает цвет для BMI категории
     */
    public function getBmiColorAttribute(): string
    {
        $bmi = $this->bmi ?? $this->calculateBMI();

        return match (true) {
            $bmi < 18.5 => 'text-blue-600',
            $bmi < 25 => 'text-green-600',
            $bmi < 30 => 'text-yellow-600',
            $bmi >= 30 => 'text-red-600',
            default => 'text-gray-600'
        };
    }
}
