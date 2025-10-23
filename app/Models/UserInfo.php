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
        'activity_level',
        'weight_goal',
        'target_weight',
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
        'sedentary' => 1.3,
        'light' => 1.4,
        'moderate' => 1.5,
        'active' => 1.7,
        'very_active' => 1.9,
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

        $multiplier = self::ACTIVITY_MULTIPLIERS[$this->activity_level] ?? 1.2;
        $tdee = $bmr * $multiplier;

        // учёт цели веса
        $adjustment = match ($this->weight_goal) {
            'lose' => -0.15,
            'gain' => 0.10,
            'maintain' => 0.0,
            default => 0.0,
        };

        return (int)round($tdee * (1 + $adjustment));
    }

    /**
     * Рассчитывает дневную норму белков (1.2-2.2г на кг веса в зависимости от активности)
     */
    public function calculateProteinNorm(): float
    {
        if (!$this->weight) {
            return 0;
        }

        $proteinPerKg = match ($this->weight_goal) {
            'lose' => 2.0,
            'maintain' => 1.6,
            'gain' => 1.8,
            default => 1.6,
        };

        return round($this->weight * $proteinPerKg, 2);
    }

    /**
     * Рассчитывает дневную норму жиров (30% от общих калорий)
     */
    public function calculateFatNorm(): float
    {
        if (!$this->weight) {
            return 0;
        }

        $fatPerKg = match ($this->weight_goal) {
            'lose' => 0.8,
            'maintain' => 0.9,
            'gain' => 1.0,
            default => 0.9,
        };

        return round($this->weight * $fatPerKg, 2);
    }

    /**
     * Рассчитывает дневную норму углеводов (40-45% от общих калорий)
     */
    public function calculateCarbsNorm(): float
    {
        $calories = $this->calculateDailyCalories();
        if (!$calories || !$this->weight) {
            return 0;
        }

        // Рассчитываем углеводы как остаток калорий после белков и жиров
        $proteinGrams = $this->daily_protein_norm ?? $this->calculateProteinNorm();
        $fatGrams = $this->daily_fat_norm ?? $this->calculateFatNorm();

        $spentCalories = ($proteinGrams * 4) + ($fatGrams * 9);
        $remainingCalories = max(0, $calories - $spentCalories);

        return round($remainingCalories / 4, 2);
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
