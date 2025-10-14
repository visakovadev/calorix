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
        'daily_water_norm' => 'decimal:2',
        'daily_calories_norm' => 'integer',
        'daily_protein_norm' => 'decimal:2',
        'daily_fat_norm' => 'decimal:2',
        'daily_carbs_norm' => 'decimal:2',
        'bmr' => 'decimal:2',
        'bmi' => 'decimal:2',
    ];

    // Коэффициенты активности
    const ACTIVITY_MULTIPLIERS = [
        'sedentary' => 1.2,      // Сидячий образ жизни
        'light' => 1.375,        // Легкая активность (1-3 дня в неделю)
        'moderate' => 1.55,      // Умеренная активность (3-5 дней в неделю)
        'active' => 1.725,       // Высокая активность (6-7 дней в неделю)
        'very_active' => 1.9     // Очень высокая активность (2 раза в день)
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

    /**
     * Рассчитывает все нормы
     */
    public function calculateAllNorms()
    {
        $this->bmi = $this->calculateBMI();
        $this->bmr = $this->calculateBMR();
        $this->daily_calories_norm = $this->calculateDailyCalories();
        $this->daily_water_norm = $this->calculateWaterNorm();
        $this->daily_protein_norm = $this->calculateProteinNorm();
        $this->daily_fat_norm = $this->calculateFatNorm();
        $this->daily_carbs_norm = $this->calculateCarbsNorm();
    }

    /**
     * Рассчитывает индекс массы тела (BMI)
     */
    public function calculateBMI(): float
    {
        if (!$this->height || !$this->weight) {
            return 0;
        }
        
        $heightInMeters = $this->height / 100;
        return round($this->weight / ($heightInMeters * $heightInMeters), 2);
    }

    /**
     * Рассчитывает базовый метаболизм (BMR) по формуле Миффлина-Сан Жеора
     */
    public function calculateBMR(): float
    {
        if (!$this->weight || !$this->height || !$this->age || !$this->gender) {
            return 0;
        }

        if ($this->gender === 'male') {
            // Для мужчин: BMR = 10 × вес + 6.25 × рост - 5 × возраст + 5
            $bmr = (10 * $this->weight) + (6.25 * $this->height) - (5 * $this->age) + 5;
        } else {
            // Для женщин: BMR = 10 × вес + 6.25 × рост - 5 × возраст - 161
            $bmr = (10 * $this->weight) + (6.25 * $this->height) - (5 * $this->age) - 161;
        }

        return round($bmr, 2);
    }

    /**
     * Рассчитывает дневную норму калорий с учетом активности
     */
    public function calculateDailyCalories(): int
    {
        $bmr = $this->calculateBMR();
        if (!$bmr || !$this->activity_level) {
            return 0;
        }

        $multiplier = self::ACTIVITY_MULTIPLIERS[$this->activity_level] ?? 1.2;
        return round($bmr * $multiplier);
    }

    /**
     * Рассчитывает дневную норму воды
     * Базовая формула: 35 мл на кг веса + корректировка на активность
     */
    public function calculateWaterNorm(): float
    {
        if (!$this->weight || !$this->activity_level) {
            return 0;
        }

        $baseWater = $this->weight * 0.035; // 35 мл на кг в литрах
        
        // Корректировка на активность
        $activityBonus = match($this->activity_level) {
            'sedentary' => 0,
            'light' => 0.3,
            'moderate' => 0.5,
            'active' => 0.7,
            'very_active' => 1.0,
            default => 0
        };

        return round($baseWater + $activityBonus, 2);
    }

    /**
     * Рассчитывает дневную норму белков (1.2-2.2г на кг веса в зависимости от активности)
     */
    public function calculateProteinNorm(): float
    {
        if (!$this->weight || !$this->activity_level) {
            return 0;
        }

        $proteinPerKg = match($this->activity_level) {
            'sedentary' => 1.2,
            'light' => 1.4,
            'moderate' => 1.6,
            'active' => 1.8,
            'very_active' => 2.2,
            default => 1.2
        };

        return round($this->weight * $proteinPerKg, 2);
    }

    /**
     * Рассчитывает дневную норму жиров (20-35% от общих калорий)
     */
    public function calculateFatNorm(): float
    {
        $calories = $this->calculateDailyCalories();
        if (!$calories) {
            return 0;
        }

        // 25% от калорий, 1г жира = 9 ккал
        $fatCalories = $calories * 0.25;
        return round($fatCalories / 9, 2);
    }

    /**
     * Рассчитывает дневную норму углеводов (45-65% от общих калорий)
     */
    public function calculateCarbsNorm(): float
    {
        $calories = $this->calculateDailyCalories();
        if (!$calories) {
            return 0;
        }

        // 55% от калорий, 1г углеводов = 4 ккал
        $carbsCalories = $calories * 0.55;
        return round($carbsCalories / 4, 2);
    }

    /**
     * Получает текстовое описание уровня активности
     */
    public function getActivityLevelTextAttribute(): string
    {
        return match($this->activity_level) {
            'sedentary' => 'Сидячий образ жизни',
            'light' => 'Легкая активность (1-3 дня в неделю)',
            'moderate' => 'Умеренная активность (3-5 дней в неделю)',
            'active' => 'Высокая активность (6-7 дней в неделю)',
            'very_active' => 'Очень высокая активность (2 раза в день)',
            default => 'Не указано'
        };
    }

    /**
     * Получает текстовое описание BMI
     */
    public function getBmiCategoryAttribute(): string
    {
        $bmi = $this->bmi ?? $this->calculateBMI();
        
        return match(true) {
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
        
        return match(true) {
            $bmi < 18.5 => 'text-blue-600',
            $bmi < 25 => 'text-green-600',
            $bmi < 30 => 'text-yellow-600',
            $bmi >= 30 => 'text-red-600',
            default => 'text-gray-600'
        };
    }
}
