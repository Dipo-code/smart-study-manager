<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Semester;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(){
        $semester = Semester::where('user_id', Auth::id())
            ->where('is_active', true)
            ->first();

        $mataKuliahs = $semester 
            ? $semester->mataKuliahs
            : collect();

        return view('dashboard', compact('semester','mataKuliahs'));
    }
}
