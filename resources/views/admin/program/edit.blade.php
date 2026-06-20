<x-layouts.admin title="Edit Paket Kursus">
    <div class="max-w-6xl mx-auto py-7 px-4">
        <!-- Header & Back Link -->
        <div class="mb-10">
            <a href="{{ route('admin.program.index') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-white transition-all group">
                <div class="p-2 rounded-full group-hover:bg-white/10 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </div>
                <span class="text-xs font-bold  tracking-widest">Kembali ke Daftar</span>
            </a>
            <div class="mt-4">
                <h1 class="text-3xl font-bold text-white">Edit Paket</h1>
                <p class="text-blue-400 font-medium text-lg mt-1">{{ $program->title }}</p>
            </div>
        </div>

        <div class="border text-white border-white/10 rounded-2xl backdrop-blur-sm overflow-hidden">
            <div class="p-6 md:p-10">
                <div class="mb-8 border-b border-white/5 pb-4">
                    <h2 class="text-lg font-semibold text-white">Edit Program</h2>
                    <p class="text-xs text-slate-400 mt-1">Perbarui detail program di bawah ini secara berurutan.</p>
                </div>

                <form action="{{ route('admin.program.update', $program->id) }}" method="POST" class="space-y-8">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pb-6 border-b border-white/5">
                        <div class="md:col-span-1">
                            <p class="text-xs text-slate-400 mt-1">Nama dan target harga paket yang akan tampil di halaman depan.</p>
                        </div>
                        <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-400 tracking-wider ml-1">Nama Paket</label>
                                <input type="text" name="title" value="{{ old('title', $program->title) }}" required 
                                    class="w-full bg-white/5 border border-white/10 rounded-xl py-3.5 px-5 text-white focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-400 tracking-wider ml-1">Harga (Tampil)</label>
                                <input type="text" name="price" value="{{ old('price', $program->price) }}" required 
                                    class="w-full bg-white/5 border border-white/10 rounded-xl py-3.5 px-5 text-white focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 transition-all">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
                        <div class="md:col-span-1">
                            <p class="text-xs text-slate-400 mt-1">Pengaturan poin unggulan serta penanda promosi program.</p>
                        </div>
                        <div class="md:col-span-2 space-y-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between mb-2">
                                    <label class="block text-xs font-bold text-slate-400 tracking-wider ml-1">Poin Fitur & Keunggulan</label>
                                    <button type="button" id="add-feature" class="text-xs font-bold text-blue-400 hover:text-blue-300 transition-colors flex items-center gap-1.5px-3 py-1.5 rounded-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4">
                                            <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
                                        </svg>
                                        Tambah Poin
                                    </button>
                                </div>
                                
                                <div id="feature-list" class="space-y-3">
                                    @foreach($program->features as $feature)
                                    <div class="flex gap-3 feature-item animate-in fade-in slide-in-from-top-2 duration-300">
                                        <div class="relative flex-1 group">
                                            <input type="text" name="features[]" value="{{ $feature }}" required 
                                                class="w-full bg-white/5 border border-white/10 rounded-xl py-3.5 px-5 text-white focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 transition-all">
                                        </div>
                                        <button type="button" class="remove-feature p-3 text-slate-500 hover:text-red-400 hover:bg-red-500/10 rounded-xl transition-all">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                                <label for="is_featured" class="relative flex cursor-pointer items-start gap-3 rounded-xl border border-blue-500/10 bg-blue-600/5 p-4 transition-all hover:border-blue-500/30">
                                    <input type="checkbox" name="is_featured" id="is_featured" class="mt-0.5 size-5 rounded border-white/20 bg-white/10 text-blue-600 focus:ring-blue-500" {{ $program->is_featured ? 'checked' : '' }}>
                                    <div>
                                        <div class="font-bold text-blue-100 tracking-tight text-xs">Rekomendasi</div>
                                        <p class="mt-1 text-xs text-blue-300/60">Tampil sebagai program unggulan.</p>
                                    </div>
                                </label>
                                <label for="is_new" class="relative flex cursor-pointer items-start gap-3 rounded-xl border border-blue-500/10 bg-blue-600/5 p-4 transition-all hover:border-blue-500/30">
                                    <input type="checkbox" name="is_new" id="is_new" class="mt-0.5 size-5 rounded border-white/20 bg-white/10 text-blue-600 focus:ring-blue-500" {{ $program->is_new ? 'checked' : '' }}>
                                    <div>
                                        <div class="font-bold text-blue-100 tracking-tight text-xs">Program Baru</div>
                                        <p class="mt-1 text-xs text-blue-300/60">Menampilkan badge "Baru".</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-white/5">
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-sm font-semibold transition-all active:scale-[0.98] whitespace-nowrap shadow-lg shadow-blue-600/20">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.program.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-400 hover:text-slate-200 border border-white/10 hover:bg-white/5 rounded-xl transition-all whitespace-nowrap">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script menggunakan Event Delegation yang lebih efisien -->
    <script>
        const featureList = document.getElementById('feature-list');
        const addBtn = document.getElementById('add-feature');

        addBtn.addEventListener('click', () => {
            const firstItem = document.querySelector('.feature-item');
            const newItem = firstItem.cloneNode(true);
            const input = newItem.querySelector('input');
            
            input.value = ''; // Kosongkan input baru
            featureList.appendChild(newItem);
            input.focus();
        });

        featureList.addEventListener('click', (e) => {
            if (e.target.closest('.remove-feature')) {
                const items = document.querySelectorAll('.feature-item');
                if (items.length > 1) {
                    e.target.closest('.feature-item').remove();
                } else {
                    alert('Minimal harus ada satu poin fitur, bro.');
                }
            }
        });
    </script>
</x-layouts.admin>