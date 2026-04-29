{{-- resources/views/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard | Fitpulse</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0a0a0a;
            color: #f0f0f0;
            overflow-x: hidden;
        }

        .gym-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 30%, #111, #020202);
            z-index: -2;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2.5rem;
            background: rgba(8, 8, 12, 0.9);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 70, 30, 0.5);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ff7e3a, #ff3a2f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .user-dropdown {
            position: relative;
            display: inline-block;
        }

        .user-btn {
            background: rgba(20, 20, 30, 0.8);
            border: 1px solid #ff5e3a;
            padding: 0.6rem 1.2rem;
            border-radius: 2.5rem;
            font-weight: 700;
            color: #ffaa80;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-btn:hover {
            background: #ff3a2f;
            color: white;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #ff7e3a, #ff3a2f);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            margin-top: 0.5rem;
            background: rgba(20, 20, 28, 0.95);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 70, 30, 0.5);
            border-radius: 1rem;
            min-width: 260px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .user-dropdown.active .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 70, 30, 0.3);
            text-align: center;
        }

        .dropdown-name {
            font-size: 1rem;
            font-weight: 700;
            color: #ffaa80;
        }

        .dropdown-email {
            font-size: 0.8rem;
            color: #aaa;
        }

        .dropdown-footer {
            padding: 0.5rem;
        }

        .logout-dropdown-btn {
            width: 100%;
            background: linear-gradient(95deg, #ff4d2e, #d93b1f);
            border: none;
            padding: 10px;
            border-radius: 2rem;
            font-weight: 700;
            color: white;
            cursor: pointer;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2rem;
        }

        .welcome-card {
            background: linear-gradient(135deg, rgba(255, 70, 30, 0.1), rgba(0, 0, 0, 0.5));
            backdrop-filter: blur(8px);
            border-radius: 2rem;
            padding: 2rem;
            text-align: center;
            border: 1px solid rgba(255, 70, 30, 0.4);
            margin-bottom: 2rem;
        }

        .welcome-card h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #ff7e3a, #ff3a2f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: rgba(20, 20, 25, 0.75);
            backdrop-filter: blur(8px);
            border-radius: 1.5rem;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid rgba(255, 70, 30, 0.4);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            font-size: 2.5rem;
            color: #ff5e3a;
            margin-bottom: 1rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #aaa;
            font-size: 0.9rem;
        }

        .workout-section {
            background: rgba(20, 20, 25, 0.75);
            backdrop-filter: blur(8px);
            border-radius: 2rem;
            padding: 2rem;
            border: 1px solid rgba(255, 70, 30, 0.4);
        }

        .section-title {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #ffaa80;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title h2 {
            font-size: 1.5rem;
            margin: 0;
        }

        .add-workout-form {
            background: rgba(0, 0, 0, 0.4);
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 0.5rem;
            color: #aaa;
            font-size: 0.85rem;
        }

        .form-group select,
        .form-group input,
        .form-group textarea {
            padding: 0.75rem;
            background: rgba(30, 30, 40, 0.8);
            border: 1px solid rgba(255, 70, 30, 0.3);
            border-radius: 0.75rem;
            color: white;
            font-size: 0.9rem;
        }

        .form-group select:focus,
        .form-group input:focus {
            outline: none;
            border-color: #ff5e3a;
        }

        .btn-add {
            background: linear-gradient(95deg, #28a745, #20c997);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 700;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.4);
        }

        .workout-list {
            overflow-x: auto;
        }

        .workout-table {
            width: 100%;
            border-collapse: collapse;
        }

        .workout-table th {
            text-align: left;
            padding: 1rem;
            background: rgba(255, 70, 30, 0.1);
            color: #ffaa80;
        }

        .workout-table td {
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 70, 30, 0.2);
        }

        .workout-table tr:hover {
            background: rgba(255, 70, 30, 0.05);
        }

        .workout-type {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .workout-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #ff7e3a, #ff3a2f);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-edit, .btn-delete {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-edit {
            background: rgba(255, 193, 7, 0.8);
            color: #000;
        }

        .btn-delete {
            background: rgba(220, 53, 69, 0.8);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #888;
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 1rem;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="gym-bg"></div>

<div class="navbar">
    <div class="logo"><i class="fas fa-dumbbell"></i> FITPULSE</div>
    
    <div class="user-dropdown" id="userDropdown">
        <button class="user-btn" id="userBtn">
            <div class="user-avatar"><i class="fas fa-user"></i></div>
            <span>{{ $user->full_name ?? 'User' }}</span>
            <i class="fas fa-chevron-down"></i>
        </button>
        
        <div class="dropdown-menu">
            <div class="dropdown-header">
                <div class="dropdown-name">{{ $user->full_name ?? 'User' }}</div>
                <div class="dropdown-email">{{ $user->email ?? '' }}</div>
            </div>
            <div class="dropdown-footer">
                <button type="button" class="logout-dropdown-btn" id="logoutBtn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </div>
        </div>
    </div>
</div>

<div class="container">

    <!-- Statistics Grid -->
    <div class="stats-grid" data-aos="fade-up" data-aos-delay="100">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
            <div class="stat-value" id="totalWorkouts">{{ $totalWorkouts ?? 0 }}</div>
            <div class="stat-label">Total Workouts</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-value" id="totalMinutes">{{ $totalMinutes ?? 0 }}</div>
            <div class="stat-label">Minutes Active</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-fire"></i></div>
            <div class="stat-value" id="totalCalories">{{ number_format($totalCalories ?? 0) }}</div>
            <div class="stat-label">Calories Burned</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
            <div class="stat-value" id="monthlyMinutes">{{ $monthlyMinutes ?? 0 }}</div>
            <div class="stat-label">Minutes This Month</div>
        </div>
    </div>

    <!-- Workout Section -->
    <div class="workout-section" data-aos="fade-up" data-aos-delay="200">
        <div class="section-title">
            <i class="fas fa-plus-circle"></i>
            <h2>Log New Workout</h2>
        </div>

        <!-- Add Workout Form -->
        <form id="addWorkoutForm" class="add-workout-form" onsubmit="return false;">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label for="workout_type"><i class="fas fa-dumbbell"></i> Workout Type</label>
                    <select name="workout_type" id="workout_type" required>
                        <option value="">Select workout type</option>
                        @php
                            $workoutTypes = \App\Models\Workout::getWorkoutTypes();
                        @endphp
                        @foreach($workoutTypes as $key => $type)
                            <option value="{{ $key }}">{{ $type['name'] }} ({{ $type['calories_per_min'] }} cal/min)</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="duration_minutes"><i class="fas fa-hourglass-half"></i> Duration (minutes)</label>
                    <input type="number" name="duration_minutes" id="duration_minutes" 
                           placeholder="Enter minutes" min="1" max="480" required>
                </div>

                <div class="form-group">
                    <label for="workout_date"><i class="fas fa-calendar"></i> Date</label>
                    <input type="date" name="workout_date" id="workout_date" 
                           value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="form-group">
                    <label for="workout_time"><i class="fas fa-clock"></i> Time</label>
                    <input type="time" name="workout_time" id="workout_time" 
                           value="{{ date('H:i') }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="notes"><i class="fas fa-sticky-note"></i> Notes (optional)</label>
                    <textarea name="notes" id="notes" rows="2" 
                              placeholder="How was your workout? Any achievements?"></textarea>
                </div>

                <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn-add">
                        <i class="fas fa-plus"></i> Add Workout
                    </button>
                </div>
            </div>

            <!-- Live calorie preview -->
            <div id="caloriePreview" style="margin-top: 10px; font-size: 0.9rem; color: #ffaa80; display: none;">
                <i class="fas fa-fire"></i> Estimated calories to burn: <strong id="previewCalories">0</strong> calories
            </div>
        </form>

        <!-- Workout List -->
        <div class="section-title" style="margin-top: 2rem;">
            <i class="fas fa-history"></i>
            <h2>Workout History</h2>
        </div>

        <div class="workout-list">
            <table class="workout-table">
                <thead>
                    <tr>
                        <th>Workout</th>
                        <th>Duration</th>
                        <th>Calories</th>
                        <th>Date & Time</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="workoutsTableBody">
                    @forelse(($workouts ?? []) as $workout)
                        <tr id="workout-row-{{ $workout->id }}" data-workout='@json($workout, JSON_HEX_APOS | JSON_HEX_QUOT)'>
                            <td>
                                <div class="workout-type">
                                    <div class="workout-icon">
                                        <i class="fas {{ \App\Models\Workout::getIconForType($workout->workout_type) }}"></i>
                                    </div>
                                    {{ ucfirst(str_replace('_', ' ', $workout->workout_type)) }}
                                </div>
                            </td>
                            <td class="duration-cell">{{ $workout->duration_minutes }} min</td>
                            <td class="calories-cell">{{ number_format($workout->calories_burned) }} cal</td>
                            <td class="datetime-cell">{{ \Carbon\Carbon::parse($workout->workout_date)->format('M d, Y') }} at {{ date('g:i A', strtotime($workout->workout_time)) }}</td>
                            <td class="notes-cell">{{ $workout->notes ?? '—' }}</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-edit" onclick="editWorkout({{ $workout->id }})">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn-delete" onclick="deleteWorkout({{ $workout->id }})">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyState">
                            <td colspan="6" class="empty-state">
                                <i class="fas fa-dumbbell" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                                No workouts logged yet. Start by adding your first workout above!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Workout Modal -->
<div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 2000; align-items: center; justify-content: center;">
    <div style="background: rgba(20,20,28,0.95); backdrop-filter: blur(16px); border-radius: 1.5rem; padding: 2rem; max-width: 600px; width: 90%; border: 1px solid rgba(255,70,30,0.5);">
        <h2 style="margin-bottom: 1.5rem; color: #ffaa80;">Edit Workout</h2>
        <form id="editWorkoutForm">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit_workout_id" name="workout_id">
            
            <div class="form-group" style="margin-bottom: 1rem;">
                <label>Workout Type</label>
                <select name="workout_type" id="edit_workout_type" required>
                    @php
                        $workoutTypes = \App\Models\Workout::getWorkoutTypes();
                    @endphp
                    @foreach($workoutTypes as $key => $type)
                        <option value="{{ $key }}">{{ $type['name'] }} ({{ $type['calories_per_min'] }} cal/min)</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label>Duration (minutes)</label>
                <input type="number" name="duration_minutes" id="edit_duration_minutes" min="1" max="480" required>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label>Date</label>
                <input type="date" name="workout_date" id="edit_workout_date" required>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label>Time</label>
                <input type="time" name="workout_time" id="edit_workout_time" required>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label>Notes</label>
                <textarea name="notes" id="edit_notes" rows="3"></textarea>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" onclick="closeEditModal()" style="padding: 0.75rem 1.5rem; background: #6c757d; border: none; border-radius: 0.75rem; color: white; cursor: pointer;">Cancel</button>
                <button type="submit" style="padding: 0.75rem 1.5rem; background: linear-gradient(95deg, #ff7e3a, #ff3a2f); border: none; border-radius: 0.75rem; color: white; cursor: pointer;">Update Workout</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Add this safe JSON parse function right after your existing script starts
function safeParseJSON(jsonString, fallback = null) {
    try {
        return JSON.parse(jsonString);
    } catch (e) {
        console.error('JSON Parse Error:', e);
        return fallback;
    }
}

// Add this improved formatDateTime function
function formatDateTime(dateStr, timeStr) {
    try {
        const date = new Date(dateStr + 'T00:00:00');
        if (isNaN(date.getTime())) {
            return 'Invalid Date';
        }
        
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 
                       'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        
        // Handle various time formats (HH:MM, HH:MM:SS, etc.)
        let hours = 0, minutes = 0;
        if (timeStr) {
            const timeParts = timeStr.split(':');
            hours = parseInt(timeParts[0]) || 0;
            minutes = parseInt(timeParts[1]) || 0;
        }
        
        const ampm = hours >= 12 ? 'PM' : 'AM';
        const formattedHours = hours % 12 || 12;
        const formattedMinutes = minutes < 10 ? `0${minutes}` : minutes;
        
        return `${months[date.getMonth()]} ${date.getDate()}, ${date.getFullYear()} at ${formattedHours}:${formattedMinutes} ${ampm}`;
    } catch (e) {
        console.error('Date format error:', e);
        return 'Invalid Date';
    }
}

// Workout types data with icons and calories
const workoutTypesData = {
    'running': { name: '🏃 Running', icon: 'fa-running', caloriesPerMin: 11.4 },
    'cycling': { name: '🚴 Cycling', icon: 'fa-biking', caloriesPerMin: 9.5 },
    'swimming': { name: '🏊 Swimming', icon: 'fa-swimmer', caloriesPerMin: 10.0 },
    'weight_training': { name: '🏋️ Weight Training', icon: 'fa-dumbbell', caloriesPerMin: 7.5 },
    'yoga': { name: '🧘 Yoga', icon: 'fa-peace', caloriesPerMin: 4.0 },
    'hiit': { name: '⚡ HIIT', icon: 'fa-bolt', caloriesPerMin: 12.0 },
    'walking': { name: '🚶 Walking', icon: 'fa-walking', caloriesPerMin: 5.0 },
    'elliptical': { name: '🔄 Elliptical', icon: 'fa-exchange-alt', caloriesPerMin: 8.5 },
    'rowing': { name: '🚣 Rowing', icon: 'fa-oar', caloriesPerMin: 10.5 },
    'dancing': { name: '💃 Dancing', icon: 'fa-music', caloriesPerMin: 7.0 }
};

// Helper function to calculate calories based on workout type and duration
function calculateCalories(workoutType, durationMinutes) {
    const workoutData = workoutTypesData[workoutType];
    const caloriesPerMin = workoutData ? workoutData.caloriesPerMin : 8.0;
    return Math.round(caloriesPerMin * durationMinutes);
}

// Helper function to format date and time
function formatDateTime(date, time) {
    const dateObj = new Date(date);
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    
    const timeObj = new Date(`2000-01-01 ${time}`);
    const hours = timeObj.getHours();
    const minutes = timeObj.getMinutes();
    const ampm = hours >= 12 ? 'PM' : 'AM';
    const formattedHours = hours % 12 || 12;
    const formattedMinutes = minutes < 10 ? `0${minutes}` : minutes;
    
    return `${months[dateObj.getMonth()]} ${dateObj.getDate()}, ${dateObj.getFullYear()} at ${formattedHours}:${formattedMinutes} ${ampm}`;
}

// Helper function to create workout row HTML
function createWorkoutRow(workout) {
    const workoutData = workoutTypesData[workout.workout_type];
    const icon = workoutData ? workoutData.icon : 'fa-heartbeat';
    const displayName = (workoutData ? workoutData.name.split(' ').slice(1).join(' ') : workout.workout_type)
        .replace(/_/g, ' ');
    const workoutJson = JSON.stringify(workout).replace(/'/g, '&#39;');
    
    return `
        <tr id="workout-row-${workout.id}" data-workout='${workoutJson}'>
            <td>
                <div class="workout-type">
                    <div class="workout-icon">
                        <i class="fas ${icon}"></i>
                    </div>
                    ${displayName.charAt(0).toUpperCase() + displayName.slice(1)}
                </div>
            </td>
            <td class="duration-cell">${workout.duration_minutes} min</td>
            <td class="calories-cell">${Number(workout.calories_burned).toLocaleString()} cal</td>
            <td class="datetime-cell">${formatDateTime(workout.workout_date, workout.workout_time)}</td>
            <td class="notes-cell">${workout.notes || '—'}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn-edit" onclick="editWorkout(${workout.id})">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn-delete" onclick="deleteWorkout(${workout.id})">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </td>
        </tr>
    `;
}

// Function to update statistics
function updateStatistics(stats) {
    document.getElementById('totalWorkouts').textContent = stats.total_workouts || 0;
    document.getElementById('totalMinutes').textContent = stats.total_minutes || 0;
    document.getElementById('totalCalories').textContent = Number(stats.total_calories || 0).toLocaleString();
    document.getElementById('monthlyMinutes').textContent = stats.this_month_minutes || stats.total_minutes || 0;
}

// Live calorie preview
const workoutType = document.getElementById('workout_type');
const durationMinutes = document.getElementById('duration_minutes');
const caloriePreview = document.getElementById('caloriePreview');
const previewCalories = document.getElementById('previewCalories');

function updateCaloriePreview() {
    const type = workoutType.value;
    const duration = parseInt(durationMinutes.value);
    
    if (type && duration && duration > 0) {
        const calories = calculateCalories(type, duration);
        previewCalories.textContent = calories.toLocaleString();
        caloriePreview.style.display = 'block';
    } else {
        caloriePreview.style.display = 'none';
    }
}

if (workoutType && durationMinutes) {
    workoutType.addEventListener('change', updateCaloriePreview);
    durationMinutes.addEventListener('input', updateCaloriePreview);
}

// Add Workout with AJAX - UPDATED to add row without refresh
const addWorkoutForm = document.getElementById('addWorkoutForm');
if (addWorkoutForm) {
    addWorkoutForm.addEventListener('submit', async (e) => {
        e.preventDefault();
         e.stopPropagation();
        const submitBtn = e.target.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        // Get form values
        const selectedWorkoutType = document.getElementById('workout_type').value;
        const duration = parseInt(document.getElementById('duration_minutes').value);
        const workoutDate = document.getElementById('workout_date').value;
        const workoutTime = document.getElementById('workout_time').value;
        const notes = document.getElementById('notes').value;
        
        // Validate
        if (!selectedWorkoutType || !duration || !workoutDate || !workoutTime) {
            Swal.fire('Error!', 'Please fill in all required fields', 'error');
            return;
        }
        
        // Calculate calories burned
        const caloriesBurned = calculateCalories(selectedWorkoutType, duration);
        
        // Prepare form data
        const formData = new FormData();
        formData.append('workout_type', selectedWorkoutType);
        formData.append('duration_minutes', duration);
        formData.append('calories_burned', caloriesBurned);
        formData.append('workout_date', workoutDate);
        formData.append('workout_time', workoutTime);
        formData.append('notes', notes);
        
        submitBtn.innerHTML = '<div class="loading-spinner"></div> Adding...';
        submitBtn.disabled = true;
        
        try {
            const response = await fetch('{{ route("workouts.store") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Add the new workout row to the table
                const tbody = document.getElementById('workoutsTableBody');
                const emptyState = document.getElementById('emptyState');
                
                // Remove empty state if it exists
                if (emptyState) {
                    emptyState.remove();
                }
                
                // Add the new row at the top
                const newRow = createWorkoutRow(data.workout);
                tbody.insertAdjacentHTML('afterbegin', newRow);
                
                // Update statistics
                if (data.stats) {
                    updateStatistics(data.stats);
                }
                
                // Reset the form
                addWorkoutForm.reset();
                document.getElementById('workout_date').value = new Date().toISOString().split('T')[0];
                document.getElementById('workout_time').value = new Date().toTimeString().slice(0, 5);
                caloriePreview.style.display = 'none';
                
                Swal.fire({
                    title: 'Success!',
                    text: data.message,
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                let errorMessage = 'Failed to add workout';
                if (data.errors) {
                    errorMessage = Array.isArray(data.errors) ? data.errors.join(', ') : JSON.stringify(data.errors);
                }
                Swal.fire('Error!', errorMessage, 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire('Error!', 'Failed to add workout. Please try again.', 'error');
        } finally {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    });
}

// Delete Workout
window.deleteWorkout = async (id) => {
    const result = await Swal.fire({
        title: 'Delete Workout?',
        text: 'This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    });
    
    if (result.isConfirmed) {
        try {
            const response = await fetch(`/workouts/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Remove the row from the table
                const row = document.getElementById(`workout-row-${id}`);
                if (row) {
                    row.remove();
                }
                
                // Update statistics if provided
                if (data.stats) {
                    updateStatistics(data.stats);
                }
                
                // Check if table is empty and show empty state
                const tbody = document.getElementById('workoutsTableBody');
                if (tbody.children.length === 0) {
                    tbody.innerHTML = `
                        <tr id="emptyState">
                            <td colspan="6" class="empty-state">
                                <i class="fas fa-dumbbell" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                                No workouts logged yet. Start by adding your first workout above!
                            </td>
                        </tr>
                    `;
                }
                
                Swal.fire({
                    title: 'Deleted!',
                    text: data.message,
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                Swal.fire('Error!', data.errors ? data.errors.join(', ') : 'Failed to delete workout.', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire('Error!', 'Failed to delete workout.', 'error');
        }
    }
};

// Edit Workout
window.editWorkout = (id) => {
    const row = document.getElementById(`workout-row-${id}`);
    if (!row) return;
    
    const workout = JSON.parse(row.dataset.workout);
    
    document.getElementById('edit_workout_id').value = workout.id;
    document.getElementById('edit_workout_type').value = workout.workout_type;
    document.getElementById('edit_duration_minutes').value = workout.duration_minutes;
    document.getElementById('edit_workout_date').value = workout.workout_date;
    // Extract time without seconds
    const timeValue = workout.workout_time ? workout.workout_time.substring(0, 5) : '';
    document.getElementById('edit_workout_time').value = timeValue;
    document.getElementById('edit_notes').value = workout.notes || '';
    
    document.getElementById('editModal').style.display = 'flex';
};

window.closeEditModal = () => {
    document.getElementById('editModal').style.display = 'none';
};

// Update Workout - UPDATED to refresh row without page reload
const editWorkoutForm = document.getElementById('editWorkoutForm');
if (editWorkoutForm) {
    editWorkoutForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const id = document.getElementById('edit_workout_id').value;
        
        // Get form values
        const selectedWorkoutType = document.getElementById('edit_workout_type').value;
        const duration = parseInt(document.getElementById('edit_duration_minutes').value);
        const workoutDate = document.getElementById('edit_workout_date').value;
        const workoutTime = document.getElementById('edit_workout_time').value;
        const notes = document.getElementById('edit_notes').value;
        
        // Validate
        if (!selectedWorkoutType || !duration || !workoutDate || !workoutTime) {
            Swal.fire('Error!', 'Please fill in all required fields', 'error');
            return;
        }
        
        // Calculate calories burned
        const caloriesBurned = calculateCalories(selectedWorkoutType, duration);
        
        // Prepare form data
        const formData = new FormData();
        formData.append('_method', 'PUT');
        formData.append('workout_type', selectedWorkoutType);
        formData.append('duration_minutes', duration);
        formData.append('calories_burned', caloriesBurned);
        formData.append('workout_date', workoutDate);
        formData.append('workout_time', workoutTime);
        formData.append('notes', notes);
        
        try {
            const response = await fetch(`/workouts/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Update the row in the table
                const row = document.getElementById(`workout-row-${id}`);
                if (row) {
                    const newRow = createWorkoutRow(data.workout);
                    row.outerHTML = newRow;
                }
                
                // Update statistics if provided
                if (data.stats) {
                    updateStatistics(data.stats);
                }
                
                // Close modal and show success
                closeEditModal();
                
                Swal.fire({
                    title: 'Updated!',
                    text: data.message,
                    icon: 'success',
                    background: '#111118',
                    color: '#fff',
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                let errorMessage = 'Failed to update workout';
                if (data.errors) {
                    errorMessage = Array.isArray(data.errors) ? data.errors.join(', ') : JSON.stringify(data.errors);
                }
                Swal.fire('Error!', errorMessage, 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire('Error!', 'Failed to update workout.', 'error');
        }
    });
}

// Dropdown functionality
const userDropdown = document.getElementById('userDropdown');
const userBtn = document.getElementById('userBtn');

if (userBtn && userDropdown) {
    userBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        userDropdown.classList.toggle('active');
    });
}

document.addEventListener('click', (e) => {
    if (userDropdown && !userDropdown.contains(e.target)) {
        userDropdown.classList.remove('active');
    }
});

// Logout with Fetch API
const logoutBtn = document.getElementById('logoutBtn');
if (logoutBtn) {
    logoutBtn.addEventListener('click', () => {
        Swal.fire({
            title: 'Logout?',
            text: 'Are you sure you want to logout?',
            icon: 'question',
            background: '#111118',
            color: '#fff',
            showCancelButton: true,
            confirmButtonColor: '#ff4d2e',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Logout',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("logout") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    credentials: 'same-origin'
                }).then(response => {
                    if (response.redirected) {
                        window.location.href = response.url;
                    } else {
                        window.location.href = '{{ route("login") }}';
                    }
                }).catch(error => {
                    console.error('Logout error:', error);
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ route("logout") }}';
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    form.appendChild(csrfInput);
                    document.body.appendChild(form);
                    form.submit();
                });
            }
        });
    });
}
</script>

@if(session('success') || session('error') || $errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: {!! json_encode(session('success')) !!},
                background: '#111118',
                color: '#fff',
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: {!! json_encode(session('error')) !!},
                background: '#111118',
                color: '#fff'
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                html: {!! json_encode(implode('<br>', $errors->all())) !!},
                background: '#111118',
                color: '#fff'
            });
        @endif
    });
</script>
@endif

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init();</script>
</body>
</html>