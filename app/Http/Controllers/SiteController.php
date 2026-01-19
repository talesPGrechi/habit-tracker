<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index() {
        $name = 'fulano';
        $habits = ['ler', 'correr', 'estudar', 'viajar'];

        return view('home',compact('name','habits'));
    }

    public function dashboard() {
        return view("dashboard");
    }
}
