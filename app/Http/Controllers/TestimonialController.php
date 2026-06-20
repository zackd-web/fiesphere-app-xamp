<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonial = Testimonial::inRandomOrder()->take(6)->get();

        return view('admin.testimonial.index', compact('testimonial'));
    }

    public function create () {

        return view('admin.testimonial.create');

    }

    public function store(Request $request){

        $validated = $request->validate([
            'name' => 'required|string',
            'class' => 'required|string',
            'message' => 'required|string',
            'rating' => 'required|integer|min:1|max:5'
        ]);

         Testimonial::create($validated);


        return redirect()->route('admin.testimonial.index')->with('success', 'Testimonial berhasil ditambahkan!');
    }

    public function update(Request $request, $id){

        $testimonial = Testimonial::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'class' => 'required|string|max:255',
            'message' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $testimonial->update($validated);

        return redirect()
            ->route('admin.testimonial.index')
            ->with('success', 'Testimonial berhasil diupdate');
    }

    public function edit($id){
        $testimonial = Testimonial::findOrFail($id);

        return view('admin.testimonial.edit', compact('testimonial'));
    }

    public function destroy($id){
        $testimonial = Testimonial::findOrFail($id);

        $testimonial->delete();

        return redirect()
            ->route('admin.testimonial.index')
            ->with('success', 'Testimonial berhasil dihapus');
    }
}
