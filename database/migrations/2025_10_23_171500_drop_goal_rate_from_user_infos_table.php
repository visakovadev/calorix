<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasColumn('user_infos', 'goal_rate')) {
            Schema::table('user_infos', function (Blueprint $table) {
                $table->dropColumn('goal_rate');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('user_infos', 'goal_rate')) {
            Schema::table('user_infos', function (Blueprint $table) {
                // Возвращаем колонку для отката, если понадобится
                $table->decimal('goal_rate', 3, 2)->nullable()->after('target_weight');
            });
        }
    }
};