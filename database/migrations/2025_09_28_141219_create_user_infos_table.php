<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_infos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->unique("user_info_user_id_unique")
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
            $table->unsignedSmallInteger('age');
            $table->unsignedSmallInteger('height');
            $table->unsignedSmallInteger('weight');
            // TODO: сделать другие поля позже в новой миграции
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_infos');
    }
};
