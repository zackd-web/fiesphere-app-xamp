<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Facility;
use Illuminate\Support\Facades\Storage;

class FacilityController extends Controller
{
    public function index() {
        $facilities = Facility::latest()->get();

        return view('admin.facility.index', compact('facilities'));
    }

    public function create() {
        return view('admin.facility.create');
    }

    public function store(Request $request) {
        
        $request->validate([
            'title' => 'required|string|max:255',
            'image_path' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = $request->file('image_path')->store('fasilitas', 'public');

        Facility::create([
            'title' => $request->title,
            'image_path' => $imagePath
        ]);

        return redirect()->route('admin.facility.index')->with('success', 'Fasilitas berhasil diupload!');
    }

    public static function update(Request $request, $id){
        $facility = Facility::findOrFail($id);
        
        $request->validate([
            'title'=>'required|string|max:255',
            'image_path'=>'nullable|image|mimes:jpeg,png,jpg,gif',
        ]);

        $imagePath = $facility->image_path;


        if ($request->hasFile('image_path')) {

           if( Storage::disk('public')->exists($facility->image_path) ) {
                Storage::disk('public')->delete($facility->image_path);
            }   

            $imagePath = $request->file('image_path')->store('fasilitas', 'public');
            
        }

        $facility->update([
            'title' => $request->title,
            'image_path' => $imagePath
        ]);

        return redirect()->route('admin.facility.index')->with('success', 'Fasilitas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $facility = Facility::findOrFail($id);

        if (Storage::disk('public')->exists($facility->image_path)) {
            Storage::disk('public')->delete($facility->image_path);
        }

        $facility->delete();

        return redirect()->route('admin.facility.index')->with('success', 'Fasilitas berhasil dihapus!');
    }

    public function edit($id)
    {
        $facility = Facility::findOrFail($id);

        return view('admin.facility.edit', compact('facility'));
    }
}
