<?php
// database/migrations/2026_04_27_xxxxxx_create_workouts_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('workout_type');
            $table->integer('duration_minutes');
            $table->integer('calories_burned');
            $table->date('workout_date');
            $table->time('workout_time');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'workout_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workouts');
    }
};