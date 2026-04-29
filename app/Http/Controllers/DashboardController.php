<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Workout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('home');
        }
        
        $user = Auth::user();
        
        // Get user's workouts
        $workouts = Workout::where('user_id', $user->id)
            ->orderBy('workout_date', 'desc')
            ->orderBy('workout_time', 'desc')
            ->get();
        
        // Calculate statistics
        $totalWorkouts = $workouts->count();
        $totalMinutes = $workouts->sum('duration_minutes');
        $totalCalories = $workouts->sum('calories_burned');
        
        // Get this month's workouts
        $thisMonthWorkouts = $workouts->filter(function ($workout) {
            return $workout->workout_date->month === now()->month;
        });
        
        $monthlyMinutes = $thisMonthWorkouts->sum('duration_minutes');
        
        // Get workout types for dropdown
        $workoutTypes = Workout::getWorkoutTypes();
        
        return view('dashboard', compact('user', 'workouts', 'totalWorkouts', 'totalMinutes', 'totalCalories', 'monthlyMinutes', 'workoutTypes'));
    }

    public function storeWorkout(Request $request)
    {
        $request->validate([
            'workout_type' => 'required|string|in:running,cycling,swimming,weight_training,yoga,hiit,walking,elliptical,rowing,dancing',
            'duration_minutes' => 'required|integer|min:1|max:480',
            'workout_date' => 'required|date|before_or_equal:today',
            'workout_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string|max:500'
        ]);

        // Calculate calories automatically
        $caloriesBurned = Workout::calculateCalories(
            $request->workout_type, 
            $request->duration_minutes
        );

        $workout = Workout::create([
            'user_id' => Auth::id(),
            'workout_type' => $request->workout_type,
            'duration_minutes' => $request->duration_minutes,
            'calories_burned' => $caloriesBurned,
            'workout_date' => $request->workout_date,
            'workout_time' => $request->workout_time,
            'notes' => $request->notes
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Workout added successfully!',
                'workout' => $workout,
                'calories' => $caloriesBurned
            ]);
        }

        return redirect()->route('dashboard')->with('success', 'Workout added successfully!');
    }

    public function updateWorkout(Request $request, Workout $workout)
    {
        // Check if workout belongs to user
        if ($workout->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'workout_type' => 'required|string|in:running,cycling,swimming,weight_training,yoga,hiit,walking,elliptical,rowing,dancing',
            'duration_minutes' => 'required|integer|min:1|max:480',
            'workout_date' => 'required|date|before_or_equal:today',
            'workout_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string|max:500'
        ]);

        // Recalculate calories
        $caloriesBurned = Workout::calculateCalories(
            $request->workout_type, 
            $request->duration_minutes
        );

        $workout->update([
            'workout_type' => $request->workout_type,
            'duration_minutes' => $request->duration_minutes,
            'calories_burned' => $caloriesBurned,
            'workout_date' => $request->workout_date,
            'workout_time' => $request->workout_time,
            'notes' => $request->notes
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Workout updated successfully!',
                'workout' => $workout
            ]);
        }

        return redirect()->route('dashboard')->with('success', 'Workout updated successfully!');
    }

    public function destroyWorkout(Workout $workout)
    {
        if ($workout->user_id !== Auth::id()) {
            abort(403);
        }

        $workout->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Workout deleted successfully!'
            ]);
        }

        return redirect()->route('dashboard')->with('success', 'Workout deleted successfully!');
    }
}