<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_infos', function (Blueprint $table) {
            $table->enum('weight_goal', ['maintain', 'lose', 'gain'])->nullable()->after('activity_level');
            $table->unsignedSmallInteger('target_weight')->nullable()->after('weight_goal');
            $table->decimal('goal_rate', 4, 2)->nullable()->after('target_weight'); // кг/неделю
        });
    }

    public function down(): void
    {
        Schema::table('user_infos', function (Blueprint $table) {
            $table->dropColumn(['weight_goal', 'target_weight', 'goal_rate']);
        });
    }
};