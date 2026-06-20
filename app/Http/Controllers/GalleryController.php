<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index() {
        $gallery = Gallery::latest()->get();

        return view('admin.gallery.index', compact('gallery'));
    }

    public function create() {
        return view('admin.gallery.create');
    }

    public function store(Request $request) {
        
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = $request->file('image')->store('galeri', 'public');

        Gallery::create([
            'title' => $request->title,
            'image' => $imagePath
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Galeri berhasil diupload!');
    }

    public static function update(Request $request, $id){
        $gallery = Gallery::findOrFail($id);
        
        $request->validate([
            'title'=>'required|string|max:255',
            'image'=>'nullable|image|mimes:jpeg,png,jpg,gif',
        ]);

        $imagePath = $gallery->image;


        if ($request->hasFile('image')) {

           if( Storage::disk('public')->exists($gallery->image) ) {
                Storage::disk('public')->delete($gallery->image);
            }   

            $imagePath = $request->file('image')->store('galeri', 'public');
            
        }

         $gallery->update([
            'title' => $request->title,
            'image' => $imagePath
        ]);

       return redirect()->route('admin.gallery.index')->with('success', 'Galeri berhasil diupdate!');
    }

    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);

        if (Storage::disk('public')->exists($gallery->image)) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

         return redirect()->route('admin.gallery.index')->with('success', 'Galeri berhasil dihapus!');
    }

    public function edit($id)
    {
        $gallery = Gallery::findOrFail($id);

        return view('admin.gallery.edit', compact('gallery'));
    }
}
