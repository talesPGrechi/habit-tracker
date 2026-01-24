<?php

namespace App\Http\Controllers;

use App\Http\Requests\HabitRequest;
use App\Models\Habit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HabitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $habits = auth()->guard()->user()->habits;
        
        return view("dashboard",compact('habits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('habits.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HabitRequest $request)
    {
        $validated = $request->validated();

        Auth::user()->habits()->create($validated);
        auth()->guard()->user();
        

        return redirect()->route('habits.index')->with('success', 'Hábito criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Habit $habit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Habit $habit)
    {
        return view('habits.edit',compact('habit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HabitRequest $request, Habit $habit)
    {
        if($habit->user_id !== auth()->guard()->user()->id){
            abort('403','Sem autorização para deletar esse hábito');
        }

        $habit->update($request->all());

        return redirect()->route('habits.index')->with('success','Hábito editado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Habit $habit)
    {
        // dd($habit->user_id, auth()->guard()->user()->id, $habit->user_id !== auth()->guard()->user());
        if($habit->user_id !== auth()->guard()->user()->id){
            abort('403','Sem autorização para deletar esse hábito');
        }

        $habit->delete();

        return redirect()->route('habits.index')->with('success','Hábito removido com sucesso!');
    }

    public function settings(){
        $habits = auth()->guard()->user()->habits;
        return view('habits.settings',compact('habits'));
    }
}
