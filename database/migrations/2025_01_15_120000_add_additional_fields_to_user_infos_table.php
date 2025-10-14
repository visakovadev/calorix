<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_infos', function (Blueprint $table) {
            // Добавляем новые поля
            $table->enum('gender', ['male', 'female'])->after('weight');
            $table->enum('activity_level', ['sedentary', 'light', 'moderate', 'active', 'very_active'])->after('gender');
            
            // Расчетные поля (будут автоматически вычисляться)
            $table->decimal('daily_water_norm', 5, 2)->nullable()->after('activity_level'); // в литрах
            $table->unsignedSmallInteger('daily_calories_norm')->nullable()->after('daily_water_norm');
            $table->decimal('daily_protein_norm', 5, 2)->nullable()->after('daily_calories_norm'); // в граммах
            $table->decimal('daily_fat_norm', 5, 2)->nullable()->after('daily_protein_norm'); // в граммах
            $table->decimal('daily_carbs_norm', 5, 2)->nullable()->after('daily_fat_norm'); // в граммах
            
            // BMR (базовый метаболизм) и BMI
            $table->decimal('bmr', 7, 2)->nullable()->after('daily_carbs_norm'); // базовый метаболизм
            $table->decimal('bmi', 4, 2)->nullable()->after('bmr'); // индекс массы тела
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_infos', function (Blueprint $table) {
            $table->dropColumn([
                'gender',
                'activity_level', 
                'daily_water_norm',
                'daily_calories_norm',
                'daily_protein_norm',
                'daily_fat_norm',
                'daily_carbs_norm',
                'bmr',
                'bmi'
            ]);
        });
    }
};