<x-layouts.admin>
    {{-- 1. Statistik Dinamis (Top Row) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {{-- Card: Promo Aktif --}}
        <div class="bg-white/5 border border-white/10 p-6 rounded-xl flex items-center gap-5 ">
            <div class="w-12 h-12 bg-blue-600/15 text-blue-400 rounded-xl flex items-center justify-center shrink-0">
                <flux:icon.megaphone class="size-6" />
            </div>
            <div>
                <p class="text-sm font-medium text-slate-400">Promo Aktif</p>
                <h3 class="text-2xl font-bold text-white mt-0.5">{{ $promos->count() ?? 0 }}</h3>
            </div>
        </div>

        {{-- Card: Mentor Pengajar --}}
        <div class="bg-white/5 border border-white/10 p-6 rounded-xl flex items-center gap-5 ">
            <div class="w-12 h-12 bg-purple-600/15 text-purple-400 rounded-xl flex items-center justify-center shrink-0">
                <flux:icon.users class="size-6" />
            </div>
            <div>
                <p class="text-sm font-medium text-slate-400">Mentor Aktif</p>
                <h3 class="text-2xl font-bold text-white mt-0.5">{{ $mentors->count() ?? 0 }}</h3>
            </div>
        </div>

        {{-- Card: Program Kursus --}}
        <div class="bg-white/5 border border-white/10 p-6 rounded-xl flex items-center gap-5 ">
            <div class="w-12 h-12 bg-emerald-600/15 text-emerald-400 rounded-xl flex items-center justify-center shrink-0">
                <flux:icon.academic-cap class="size-6" />
            </div>
            <div>
                <p class="text-sm font-medium text-slate-400">Paket Kursus</p>
                <h3 class="text-2xl font-bold text-white mt-0.5">{{ $programs->count() ?? 0 }}</h3>
            </div>
        </div>
    </div>

    {{-- 2. Bagian Tengah yang Diisi (Middle Row Layout) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        {{-- BUNDLE KOLOM KIRI (Mengambil 2 Kolom) --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Card: Program Kursus Terbaru --}}
            <div class="bg-white/5 border border-white/10 rounded-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-white">Program Kursus Terbaru</h3>
                    <a href="{{ route('admin.program.index') }}" class="text-sm text-blue-400 hover:underline">Lihat Semua</a>
                </div>

                <p class="text-xs text-slate-400 mb-4">
                    Update terakhir :
                    <span class="font-medium {{ $programs->first()?->updated_at ? 'text-green-400' : 'text-red-400' }}">
                        {{ $programs->first()?->updated_at?->locale('id')->diffForHumans() ?? 'Belum ada data' }}
                    </span>
                </p>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="text-xs bg-white/5 text-slate-400">
                            <tr>
                                <th class="py-3 px-4 rounded-l-lg">Nama Kursus</th>
                                <th class="py-3 px-4">Harga</th>
                                <th class="py-3 px-4 rounded-r-lg text-right">Status Kursus</th>
                            </tr>
                        </thead>
                        @if($programs->isEmpty())
                        <tbody class="divide-y divide-white/5">
                            <tr>
                                <td colspan="3" class="py-3.5 px-4 text-center text-slate-400">
                                    Tidak ada kursus.
                                </td>
                            </tr>
                        </tbody>
                        @else
                        <tbody class="divide-y divide-white/5">
                            @foreach($latestPrograms as $program)
                            <tr class="hover:bg-white/2">
                                <td class="py-3.5 px-4 font-medium text-white">{{ $program->title }}</td>
                                <td class="py-3.5 px-4 text-white">Rp {{ number_format($program->price, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-4 text-right">
                                    <span class="
                                        text-xs px-2.5 py-1 rounded-md border
                                        {{ $program->is_featured
                                            ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20'
                                            : 'bg-slate-500/10 text-slate-300 border-slate-500/20'
                                        }}
                                    ">
                                        {{ $program->is_featured ? 'Rekomendasi' : 'Biasa' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        @endif
                    </table>
                </div>
            </div>

            {{-- Card: Program Unggulan Terbaru --}}
            <div class="bg-white/5 border border-white/10 rounded-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-white">Program Unggulan Terbaru</h3>
                    <a href="{{ route('admin.top-program.index') }}" class="text-sm text-blue-400 hover:underline">Lihat Semua</a>
                </div>

                <p class="text-xs text-slate-400 mb-4">
                    Update terakhir :
                    <span class="font-medium {{ $latestTopPrograms->first()?->updated_at ? 'text-green-400' : 'text-red-400' }}">
                        {{ $latestTopPrograms->first()?->updated_at?->locale('id')->diffForHumans() ?? 'Belum ada data' }}
                    </span>
                </p>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="text-xs bg-white/5 text-slate-400">
                            <tr>
                                <th class="py-3 px-4 rounded-l-lg">Nama Program</th>
                                <th class="py-3 px-4">Deskripsi</th>
                                <th class="py-3 px-4 rounded-r-lg text-right">Status Program</th>
                            </tr>
                        </thead>
                        @if($latestTopPrograms->isEmpty())
                        <tbody class="divide-y divide-white/5">
                            <tr>
                                <td colspan="3" class="py-3.5 px-4 text-center text-slate-400">
                                    Tidak ada program unggulan.
                                </td>
                            </tr>
                        </tbody>
                        @else
                        <tbody class="divide-y divide-white/5">
                             @foreach($latestTopPrograms as $top_program)
                            <tr class="hover:bg-white/2">
                                <td class="py-3.5 px-4 font-medium text-white">{{ $top_program->title }}</td>
                                <td class="py-3.5 px-4 text-white">{{ \Illuminate\Support\Str::limit($top_program->description, 50) }}</td>
                                <td class="py-3.5 px-4 text-right">
                                    <span class="
                                        text-xs px-2.5 py-1 rounded-md border
                                        {{ $top_program->is_featured
                                            ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20'
                                            : 'bg-slate-500/10 text-slate-300 border-slate-500/20'
                                        }}
                                    ">
                                        {{ $top_program->is_featured ? 'Rekomendasi' : 'Biasa' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        @endif
                    </table>
                </div>
            </div>
        </div> 
        {{-- BUNDLE KOLOM KANAN (Mengambil 1 Kolom) --}}
        <div class="space-y-6">
            
            {{-- Card: Aksi Cepat --}}
            <div class="bg-white/5 border border-white/10 rounded-xl p-6 flex flex-col justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-white mb-2">Aksi Cepat</h3>
                    <div class="space-y-3">
                        <a href="{{ route('admin.program.create') }}" class="w-full bg-white/5 hover:bg-blue-500 text-white text-sm font-medium py-2.5 px-4 rounded-lg transition-colors flex items-center justify-center gap-2">
                            <flux:icon.plus class="size-4" /> Tambah Kursus
                        </a>

                        <a href="{{ route('admin.promo.create') }}" class="w-full bg-white/5 hover:bg-blue-500 border-white/10 text-white text-sm font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                            <flux:icon.plus class="size-4" /> Tambah Promo
                        </a>
                        
                        <a href="{{ route('admin.testimonial.create') }}" class="w-full bg-white/5 hover:bg-blue-500 border-white/10 text-white text-sm font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                            <flux:icon.plus class="size-4" /> Tambah Testimoni 
                        </a>

                        <a href="{{ route('admin.mentor.create') }}" class="w-full bg-white/5 hover:bg-blue-500 border-white/10 text-white text-sm font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                            <flux:icon.plus class="size-4" /> Tambah Mentor
                        </a>

                        <a href="{{ route('admin.gallery.create') }}" class="w-full bg-white/5 hover:bg-blue-500 border-white/10 text-white text-sm font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                            <flux:icon.plus class="size-4" /> Tambah Galeri
                        </a>
                        <a href="{{ route('admin.gallery.create') }}" class="w-full bg-white/5 hover:bg-blue-500 border-white/10 text-white text-sm font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                            <flux:icon.plus class="size-4" /> Tambah Tipe Kelas
                        </a>
                        <a href="{{ route('admin.gallery.create') }}" class="w-full bg-white/5 hover:bg-blue-500 border-white/10 text-white text-sm font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                            <flux:icon.plus class="size-4" /> Tambah Program Unggulan
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-white/5 border border-white/10 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">
                    Informasi Tambahan
                </h3>

                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Total Galeri</span>
                        <span class="text-white font-semibold">{{ $gallery->count() }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-slate-400">Total Tipe Kelas</span>
                        <span class="text-white font-semibold">{{ $classTypes->count() }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-slate-400">Program Unggulan</span>
                        <span class="text-white font-semibold">{{ $latestTopPrograms->count() }}</span>
                    </div>
                </div>
            </div>
        </div> 
    </div>
</x-layouts.admin>