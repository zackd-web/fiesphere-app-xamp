<?php

namespace App\Http\Controllers;

use App\Models\Mentor;   
use App\Models\Program;  
use App\Models\Promo;    
use App\Models\TopProgram;    
use App\Models\Gallery;    
use App\Models\ClassType;    
use App\Models\Facility;    


class DashboardController extends Controller
{
    public function index()
    {
        // Ambil semua data dari database
        $promos = Promo::all();
        $mentors = Mentor::all();
        $programs = Program::all();
        $gallery = Gallery::all();
        $classTypes = ClassType::all();
        $facilities = Facility::all();

        $latestPrograms = Program::latest()->take(6)->get();
        $latestTopPrograms = TopProgram::latest()->take(6)->get();
        // Lempar semua variabel ke view 'dashboard'
        return view('dashboard', compact('promos', 'mentors', 'programs', 'latestPrograms', 'latestTopPrograms', 'gallery', 'classTypes', 'facilities'));
    }
}