<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHabitRequest;
use App\Models\Habit;
use App\Models\HabitLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HabitController extends Controller
{

    public function index()
    {
        $habits = Habit::where('user_id', Auth::id(),)->where('active', true)->latest()->get();

        return view('page.habit.index', compact('habits'));
    }

    public function store(StoreHabitRequest $request)
    {
        $data = $request->validated();

        Habit::create([
            'user_id' => Auth::id(),
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'frequency' => $data['frequency'],
            'active' => true,
        ]);

        return redirect()->back()->with('success', 'Hábito creado correctamente.');
    }

    public function create()
    {

        return view('page.habit.createHabit');
    }


    public function destroy(Habit $habit)
    {
        if ($habit->user_id !== Auth::id()) {
            return back()->with('error', 'No tienes permiso para eliminar este hábito.');
        }
        $habit->delete();
        return redirect()->route('home')->with('success', 'Hábito eliminado correctamente.');
    }

    public function edit(Habit $habit){
        if ($habit->user_id !== Auth::id()) {
            return back()->with('error', 'No tienes permiso para editar este hábito.');
        }
        return view('page.habit.editHabit', compact('habit'));
    }


    public function update(StoreHabitRequest $request, Habit $habit){
        if ($habit->user_id !== Auth::id()) {
            return back()->with('error', 'No tienes permiso para actualizar este hábito.');
        }

        $data = $request->validated();

        $habit->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'frequency' => $data['frequency'],
        ]);

        return redirect()->route('home')->with('success', 'Hábito actualizado correctamente.');
    }

    public function statistics(){
    $userId = Auth::id();

    
    $totalHabits = Habit::where('user_id', $userId)->count();

    if ($totalHabits === 0) {
        return 0; 
    }

   
    $daysPassed = now()->day;

    
    $totalLogsThisMonth = HabitLog::where('user_id', $userId)
        ->whereBetween('date', [
            now()->startOfMonth(),
            now()->endOfMonth()
        ])
        ->count();

    $possibleCompletions = $totalHabits * $daysPassed;


    $percentage = $possibleCompletions > 0
        ? round(($totalLogsThisMonth / $possibleCompletions) * 100, 2)
        : 0;

     return view('page.habit.statistics', compact('percentage','totalLogsThisMonth'));
}

}
