<?php

namespace App\Http\Controllers;

use App\Models\HabitLog;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function index():View {
        return view('home');
    }

    
}
