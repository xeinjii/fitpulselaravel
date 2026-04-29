<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Workout extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'workout_type',
        'duration_minutes',
        'calories_burned',
        'workout_date',
        'workout_time',
        'notes'
    ];

    protected $casts = [
        'workout_date' => 'date',
        'duration_minutes' => 'integer',
        'calories_burned' => 'integer'
        // NOTE: Do NOT cast workout_time - keep it as a string
    ];

    // Relationship with User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Calculate calories based on workout type and duration
    public static function calculateCalories(string $workoutType, int $durationMinutes): int
    {
        $workoutTypes = self::getWorkoutTypes();
        $caloriesPerMinuteValue = $workoutTypes[$workoutType]['calories_per_min'] ?? 8.0;
        
        return round($caloriesPerMinuteValue * $durationMinutes);
    }

    // Get all available workout types with their details
    public static function getWorkoutTypes(): array
    {
        return [
            'running' => ['name' => '🏃 Running', 'calories_per_min' => 11.4, 'icon' => 'fa-running'],
            'cycling' => ['name' => '🚴 Cycling', 'calories_per_min' => 9.5, 'icon' => 'fa-biking'],
            'swimming' => ['name' => '🏊 Swimming', 'calories_per_min' => 10.0, 'icon' => 'fa-swimmer'],
            'weight_training' => ['name' => '🏋️ Weight Training', 'calories_per_min' => 7.5, 'icon' => 'fa-dumbbell'],
            'yoga' => ['name' => '🧘 Yoga', 'calories_per_min' => 4.0, 'icon' => 'fa-peace'],
            'hiit' => ['name' => '⚡ HIIT', 'calories_per_min' => 12.0, 'icon' => 'fa-bolt'],
            'walking' => ['name' => '🚶 Walking', 'calories_per_min' => 5.0, 'icon' => 'fa-walking'],
            'elliptical' => ['name' => '🔄 Elliptical', 'calories_per_min' => 8.5, 'icon' => 'fa-exchange-alt'],
            'rowing' => ['name' => '🚣 Rowing', 'calories_per_min' => 10.5, 'icon' => 'fa-oar'],
            'dancing' => ['name' => '💃 Dancing', 'calories_per_min' => 7.0, 'icon' => 'fa-music'],
        ];
    }

    // Get icon for a specific workout type
    public static function getIconForType(string $type): string
    {
        $types = self::getWorkoutTypes();
        return $types[$type]['icon'] ?? 'fa-heartbeat';
    }
    
    // Accessor to ensure consistent time format
    public function getWorkoutTimeAttribute($value)
    {
        // Return just the time portion if it's a full datetime string
        if (strlen($value) > 8) {
            return date('H:i:s', strtotime($value));
        }
        return $value;
    }
}