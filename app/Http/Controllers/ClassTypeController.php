<?php

namespace App\Http\Controllers;

use App\Models\ClassType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClassTypeController extends Controller
{
    public function index()
    {
        $classType = ClassType::latest()->get();

        return view('admin.class_type.index', compact('classType'));
    }

    public function create()
    {
        return view('admin.class_type.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'subtitle' => 'nullable',
            'description' => 'required',
            'benefits' => 'nullable|array',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('class-types', 'public');
        }

        ClassType::create($validated);

        return redirect()->route('admin.class-type.index')->with('success', 'Tipe Kelas berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $classType = ClassType::findOrFail($id);

        return view('admin.class_type.edit', compact('classType'));
    }

    public function update(Request $request, $id)
    {
        $classType = ClassType::find($id);

        if (!$classType) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'required',
            'subtitle' => 'nullable',
            'description' => 'required',
            'benefits' => 'nullable|array',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($classType->image) {
                Storage::disk('public')->delete($classType->image);
            }

            $validated['image'] = $request->file('image')->store('class-types', 'public');
        }

        $classType->update($validated);

        return redirect()->route('admin.class-type.index')->with('success', 'Tipe Kelas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $classType = ClassType::findOrFail($id);

        if ($classType->image) {
            Storage::disk('public')->delete($classType->image);
        }

        $classType->delete();

        return redirect()->route('admin.class-type.index')->with('success', 'Tipe Kelas berhasil dihapus!');
    }
}