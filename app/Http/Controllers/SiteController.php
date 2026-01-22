<?php

namespace App\Http\Controllers;

use App\Models\HabitLog;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function index():View {
        return view('home');
    }

    public function dashboard():View {
        $habits = auth()->user()->habits;
        $a = HabitLog::where('habit_id','=',$habits[0]->id)->get();
        return view("dashboard",compact('habits'));
    }
}
