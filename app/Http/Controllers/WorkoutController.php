<?php
// app/Http/Controllers/WorkoutController.php

namespace App\Http\Controllers;

use App\Models\Workout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class WorkoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Format workout time to ensure it has seconds (HH:MM:SS)
     */
    private function formatWorkoutTime($time)
    {
        // If already in HH:MM:SS format, return as is
        if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $time)) {
            return $time;
        }
        
        // If in HH:MM format, add :00 seconds
        if (preg_match('/^\d{2}:\d{2}$/', $time)) {
            return $time . ':00';
        }
        
        // Return original if format is unknown (validation will catch it)
        return $time;
    }
    
    /**
     * Get updated statistics for the current user
     */
    private function getUserStats()
    {
        $workouts = Workout::where('user_id', Auth::id())->get();
        
        return [
            'total_workouts' => $workouts->count(),
            'total_minutes' => $workouts->sum('duration_minutes'),
            'total_calories' => $workouts->sum('calories_burned'),
            'this_week' => $workouts->filter(function($workout) {
                return $workout->workout_date >= now()->startOfWeek();
            })->count(),
            'this_month_minutes' => $workouts->filter(function($workout) {
                return $workout->workout_date >= now()->startOfMonth();
            })->sum('duration_minutes'),
        ];
    }
    
    // Get all workouts for the logged-in user
    public function index()
    {
        try {
            $workouts = Workout::where('user_id', Auth::id())
                ->orderBy('workout_date', 'desc')
                ->orderBy('workout_time', 'desc')
                ->get();
            
            $stats = $this->getUserStats();
            
            return response()->json([
                'success' => true,
                'workouts' => $workouts,
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            Log::error('Index error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'errors' => ['Failed to load workouts: ' . $e->getMessage()]
            ], 500);
        }
    }
    
    // Save a new workout
    public function store(Request $request)
    {
        try {
            Log::info('Store workout request:', $request->all());
            
            $validator = Validator::make($request->all(), [
                'workout_type' => 'required|string|max:50',
                'duration_minutes' => 'required|integer|min:1|max:480',
                'calories_burned' => 'required|integer|min:0',
                'workout_date' => 'required|date',
                'workout_time' => 'required',
                'notes' => 'nullable|string|max:500'
            ]);
            
            if ($validator->fails()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'errors' => $validator->errors()->all()
                    ], 422);
                }
                return redirect()->route('dashboard')->withErrors($validator)->withInput();
            }
            
            // Format the workout time to ensure HH:MM:SS format
            $formattedTime = $this->formatWorkoutTime($request->workout_time);
            
            $workout = Workout::create([
                'user_id' => Auth::id(),
                'workout_type' => $request->workout_type,
                'duration_minutes' => $request->duration_minutes,
                'calories_burned' => $request->calories_burned,
                'workout_date' => $request->workout_date,
                'workout_time' => $formattedTime,
                'notes' => $request->notes
            ]);
            
            Log::info('Workout created:', ['id' => $workout->id, 'time' => $formattedTime]);
            
            // Get updated stats
            $stats = $this->getUserStats();
            
            $response = [
                'success' => true,
                'message' => 'Workout saved successfully! 🔥',
                'workout' => $workout,
                'stats' => $stats
            ];

            if ($request->expectsJson()) {
                return response()->json($response);
            }

            return redirect()->route('dashboard')->with('success', $response['message']);
        } catch (\Exception $e) {
            Log::error('Store error: ' . $e->getMessage());
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => ['Database error: ' . $e->getMessage()]
                ], 500);
            }
            return redirect()->route('dashboard')->with('error', 'Database error: ' . $e->getMessage());
        }
    }
    
    // Update a workout
    public function update(Request $request, $id)
    {
        try {
            $workout = Workout::where('id', $id)->where('user_id', Auth::id())->first();
            
            if (!$workout) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'errors' => ['Workout not found']
                    ], 404);
                }
                return redirect()->route('dashboard')->with('error', 'Workout not found');
            }
            
            $validator = Validator::make($request->all(), [
                'workout_type' => 'required|string|max:50',
                'duration_minutes' => 'required|integer|min:1|max:480',
                'calories_burned' => 'required|integer|min:0',
                'workout_date' => 'required|date',
                'workout_time' => 'required',
                'notes' => 'nullable|string|max:500'
            ]);
            
            if ($validator->fails()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'errors' => $validator->errors()->all()
                    ], 422);
                }
                return redirect()->route('dashboard')->withErrors($validator)->withInput();
            }
            
            // Format the workout time to ensure HH:MM:SS format
            $formattedTime = $this->formatWorkoutTime($request->workout_time);
            
            $workout->update([
                'workout_type' => $request->workout_type,
                'duration_minutes' => $request->duration_minutes,
                'calories_burned' => $request->calories_burned,
                'workout_date' => $request->workout_date,
                'workout_time' => $formattedTime,
                'notes' => $request->notes
            ]);
            
            Log::info('Workout updated:', ['id' => $workout->id, 'time' => $formattedTime]);
            
            // Refresh the model to get updated data
            $workout->refresh();
            
            // Get updated stats
            $stats = $this->getUserStats();
            
            $response = [
                'success' => true,
                'message' => 'Workout updated successfully! 💪',
                'workout' => $workout,
                'stats' => $stats
            ];

            if ($request->expectsJson()) {
                return response()->json($response);
            }

            return redirect()->route('dashboard')->with('success', $response['message']);
        } catch (\Exception $e) {
            Log::error('Update error: ' . $e->getMessage());
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => ['Failed to update: ' . $e->getMessage()]
                ], 500);
            }
            return redirect()->route('dashboard')->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }
    
    // Delete a workout
    public function destroy(Request $request, $id)
    {
        try {
            $workout = Workout::where('id', $id)->where('user_id', Auth::id())->first();
            
            if (!$workout) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'errors' => ['Workout not found']
                    ], 404);
                }
                return redirect()->route('dashboard')->with('error', 'Workout not found');
            }
            
            $workout->delete();
            
            // Get updated stats
            $stats = $this->getUserStats();
            
            $response = [
                'success' => true,
                'message' => 'Workout deleted successfully! 🗑️',
                'stats' => $stats
            ];

            if ($request->expectsJson()) {
                return response()->json($response);
            }

            return redirect()->route('dashboard')->with('success', $response['message']);
        } catch (\Exception $e) {
            Log::error('Delete error: ' . $e->getMessage());
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => ['Failed to delete: ' . $e->getMessage()]
                ], 500);
            }
            return redirect()->route('dashboard')->with('error', 'Failed to delete: ' . $e->getMessage());
        }
    }
}
