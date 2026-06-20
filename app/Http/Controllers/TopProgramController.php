<?php

namespace App\Http\Controllers;

use App\Models\TopProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TopProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $topProgram = TopProgram::latest()->get();

        return view('admin.top_program.index', compact('topProgram'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.top_program.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        // 1. Validasi data (Masukkan is_popular sekalian agar aman dari Mass Assignment)
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'benefits' => 'required|array|min:1',
            'benefits.*' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_popular' => 'nullable|boolean',
        ]);

        // 2. Proses upload file gambar ke folder storage/app/public/programs
        $imagePath = $request->file('image')->store('programs', 'public');

        // 3. Simpan ke database secara manual (Cukup Panggil SATU Kali)
        $topProgram = TopProgram::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'benefits' => $validated['benefits'], 
            
            // Gunakan $request->boolean() agar nilai seperti "1", "true", atau "on" otomatis dikonversi ke true/false
            'is_popular' => $request->boolean('is_popular', false),
            'image' => $imagePath,
        ]);

        // 4. Kembalikan response JSON
       return redirect()->route('admin.top-program.index')->with('success', 'Program berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(TopProgram $topProgram)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $topProgram = TopProgram::findOrFail($id);

        return view('admin.top_program.edit', compact('topProgram'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id){
        // 1. Cari data lama berdasarkan ID. Jika tidak ada, langsung kembalikan error 404
        $topProgram = TopProgram::findOrFail($id);

        // 2. Validasi data masuk (Untuk 'image', gunakan 'nullable' karena user belum tentu ingin ganti gambar)
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'benefits' => 'required|array|min:1',
            'benefits.*' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_popular' => 'nullable|boolean',
        ]);

        // 3. Ambil jalur gambar yang lama sebagai nilai default awal
        $imagePath = $topProgram->image;

        // 4. Periksa manual: Apakah user mengunggah file gambar baru?
        if ($request->hasFile('image')) {
            // Hapus file gambar lama dari folder storage (jika filenya memang ada)
            if ($topProgram->image && Storage::disk('public')->exists($topProgram->image)) {
                Storage::disk('public')->delete($topProgram->image);
            }

            // Simpan file gambar baru yang diunggah
            $imagePath = $request->file('image')->store('programs', 'public');
        }

        // 5. Perbarui baris data di tabel database secara manual satu per satu
        $topProgram->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'benefits' => $validated['benefits'], // Langsung masukkan array karena tipenya sudah divalidasi
            'is_popular' => $request->boolean('is_popular', false),
            'image' => $imagePath, // Menggunakan gambar baru jika diganti, atau gambar lama jika tidak diubah
        ]);

        // 6. Kembalikan response JSON sukses beserta data yang baru diperbarui
        return redirect()->route('admin.top-program.index')->with('success', 'Program berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id){
        // 1. Cari data berdasarkan ID. Kalau data tidak ditemukan, otomatis kirim error 404
        $topProgram = TopProgram::findOrFail($id);

        // Kita cek dulu apakah datanya punya gambar dan apakah filenya beneran ada di folder
        if ($topProgram->image && Storage::disk('public')->exists($topProgram->image)) {
            Storage::disk('public')->delete($topProgram->image);
        }

        // 3. Hapus baris data dari tabel database
        $topProgram->delete();

        // 4. Kembalikan response JSON sukses
       return redirect()->route('admin.top-program.index')->with('success', 'Program berhasil dihapus!');
    }   
}
