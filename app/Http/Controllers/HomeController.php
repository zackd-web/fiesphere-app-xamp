<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\Promo;
use App\Models\Schedule;
use App\Models\Mentor;
use App\Models\Testimonial;
use App\Models\Gallery;
use App\Models\ClassType;
use App\Models\TopProgram;
use App\Models\Facility;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Ambil data program (buat section pricing/program)
        $programs = Program::orderBy('id', 'asc')->get(); 
        $testimonials = Testimonial::inRandomOrder()->take(6)->get(); 
        $promos = Promo::where('is_active', true)->orderBy('created_at', 'desc')->get();
        $galleries = Gallery::inRandomOrder()->take(6)->get(); 
        $class_type = ClassType::where('is_active', true)->orderBy('created_at')->get();
        $top_program = TopProgram::orderBy('created_at')->get();
        $facilities = Facility::orderBy('created_at')->get();

        // Ambil data paket dan jadwal yang aktif dari database
        $pricings = \App\Models\Program::where('is_active', true)->get();
        $schedules = \App\Models\Schedule::where('is_active', true)->get();
        $mentors = Mentor::where('is_active', true)->orderBy('order')->get();
        // Kirim SEMUA data dalam SATU fungsi compact ke view
        return view('pages.home', compact('programs', 'promos', 'pricings', 'schedules', 'mentors', 'testimonials', 'galleries', 'class_type', 'top_program', 'facilities'));
    }
}