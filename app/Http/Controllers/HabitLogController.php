<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Models\HabitLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HabitLogController extends Controller
{
    public function store(Habit $habit)
    {
        if ($habit->user_id !== Auth::id()) {
            abort(403);
        }

        $alreadyCompleted = HabitLog::where('habit_id', $habit->id)
            ->where('user_id', Auth::id())
            ->whereDate('date', today())
            ->exists();

        if ($alreadyCompleted) {
            return redirect()->route('habits.index')->with('error', 'Este hábito ya fue marcado como cumplido hoy.');
        }

        HabitLog::create([
            'habit_id' => $habit->id,
            'user_id' => Auth::id(),
            'completed_at' => now(),
            'date' => today(),
            'notes' => null,
        ]);

        return redirect()->route('habits.index')->with('success', 'Hábito marcado como cumplido.');
    }
}
