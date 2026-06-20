<x-layouts.admin title="Edit Program Unggulan">
    <div class="max-w-5xl mx-auto py-10 px-4 space-y-8">
    
        <div class="space-y-3">
            <a href="{{ route('admin.top-program.index') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-white transition-all group">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span class="text-xs font-bold tracking-widest">Kembali ke Daftar</span>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-white tracking-tight">Edit Program Unggulan</h1>
                <p class="text-sm text-slate-400 mt-1">Silahkan lengkapi detail paket program yang ingin Anda perbarui.</p>
            </div>
        </div>

        <div class="border border-white/10 rounded-2xl backdrop-blur-sm overflow-hidden">
            <div class="p-6 md:p-8">
                <form action="{{ route('admin.top-program.update', $topProgram->id) }}" method="POST" class="space-y-8" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                        
                        <div class="lg:col-span-7 space-y-6">
                            <div>
                                <h3 class="text-sm font-semibold text-white mb-1">Detail Program</h3>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-400 tracking-wider ml-1">Nama Paket</label>
                                <input type="text" name="title" required placeholder="Contoh: Intensive Class" value="{{ old('title', $topProgram->title) }}" 
                                    class="w-full bg-white/5 border border-white/10 rounded-xl py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 transition-all">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-400 tracking-wider ml-1">Deskripsi</label>
                                <textarea name="description" required placeholder="Contoh: Kelas Private untuk siswa yang belajar di rumah" rows="3"
                                        class="w-full bg-white/5 border border-white/10 rounded-xl py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 transition-all resize-none">{{ old('description', $topProgram->description) }}</textarea>
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-center justify-between border-b border-white/5 pb-2">
                                    <label class="block text-xs font-bold text-slate-400 tracking-wider ml-1">Benefit Program</label>
                                    <button type="button" id="add-feature" class="text-xs font-bold text-blue-400 hover:text-blue-300 transition-colors flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                                            <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
                                        </svg>
                                        Tambah Poin
                                    </button>
                                </div>
                                
                                <div id="feature-list" class="space-y-3">
                                    @foreach(old('benefits', $topProgram->benefits) as $benefit)
                                        <div class="flex gap-3 feature-item animate-in fade-in slide-in-from-top-2 duration-300">
                                            <div class="relative flex-1 group">
                                                <input type="text" name="benefits[]" placeholder="Contoh: 16x Pertemuan / Bulan" required value="{{ $benefit }}"
                                                    class="w-full bg-white/5 border border-white/10 rounded-xl py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 transition-all">
                                            </div>
                                            <button type="button" class="remove-feature p-3 text-slate-500 hover:text-red-400 hover:bg-red-500/10 rounded-xl transition-all">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                </svg>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-5 space-y-6 lg:border-l lg:border-white/5 lg:pl-8 flex flex-col justify-between">
                            <div class="space-y-5">
                                <div>
                                    <h3 class="text-sm font-semibold text-white mb-1">Ganti Foto</h3>
                                    <p class="text-xs text-slate-500">Kelola gambar iklan dan setelan rekomendasi.</p>
                                </div>

                                <div class="space-y-4">
                                    <label class="block text-xs font-bold text-slate-400 tracking-wider ml-1">Poster Program (Rasio 16:9)</label>
                                    
                                    <div class="space-y-4 items-start">
                                        <div class="space-y-1.5">
                                            <p class="text-[14px] font-medium text-slate-500 tracking-wider pl-0.5">Gambar Aktif</p>
                                            <div class="relative w-full aspect-video rounded-xl overflow-hidden border border-white/10 bg-white/5 group">
                                                <img src="{{ asset('storage/' . $topProgram->image) }}"
                                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                                    alt="Poster aktif">
                                            </div>
                                        </div>

                                        <div class="space-y-1.5">
                                            <p class="text-[14px] font-medium text-slate-500 tracking-wider pl-0.5">Ganti Gambar Aktif</p>
                                            <div class="relative w-full aspect-video">
                                                <input type="file" name="image" id="image-upload" class="hidden" accept="image/*">
                                                
                                                <label for="image-upload" id="dropzone-label" class="flex flex-col items-center justify-center w-full h-full border-2 border-dashed border-white/20 rounded-xl bg-white/2 hover:bg-white/5 hover:border-white/40 cursor-pointer transition-all relative overflow-hidden group">
                                                    
                                                    <div id="placeholder-ui" class="text-center p-2 transition-all">
                                                        <div class="w-8 h-8 bg-slate-800/50 rounded-lg flex items-center justify-center mx-auto mb-1.5">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-slate-400">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                                                            </svg>
                                                        </div>
                                                        <p class="text-[16px] font-medium text-slate-300 leading-tight mb-0.5">Upload baru</p>
                                                        <p class="text-[14px] text-slate-500">Maks 1MB</p>
                                                    </div>

                                                    <div id="image-error-msg" class="hidden absolute inset-0 bg-red-950/50 backdrop-blur-xs flex flex-col items-center justify-center p-3 text-center transition-all">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-red-400 mb-1.5">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                                        </svg>
                                                        <span id="error-text" class="text-[15px] font-medium text-red-400 leading-tight px-1">Ukuran file melebihi 1MB.</span>
                                                        <span class="text-[14px] text-slate-400 mt-2 bg-white/5 border border-white/10 px-2 py-0.5 rounded">Ganti</span>
                                                    </div>

                                                    <div id="preview-container" class="hidden absolute inset-0 w-full h-full">
                                                        <img id="preview" class="w-full h-full object-cover" alt="Preview gambar baru">
                                                        <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                            <span class="bg-white text-slate-900 px-2.5 py-1 rounded-md text-[10px] font-bold tracking-wider">Ganti</span>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @if ($errors->any())
                                        <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-3 rounded-xl text-xs mt-2">
                                            <ul class="list-disc pl-4 space-y-0.5">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>

                                <div class="relative flex items-start p-4 bg-blue-600/3 border border-blue-500/10 rounded-xl group hover:border-blue-500/20 transition-all">
                                    <div class="flex items-center h-5">
                                        <input type="checkbox" name="is_popular" id="is_popular" value="1"
                                            class="w-4 h-4 bg-white/10 border-white/20 rounded text-blue-600 focus:ring-offset-slate-900 cursor-pointer"
                                            {{ $topProgram->is_popular ? 'checked' : '' }}>
                                    </div>
                                    <div class="ml-3 text-left text-xs">
                                        <label for="is_popular" class="font-bold text-blue-200 cursor-pointer tracking-tight">Rekomendasikan Program</label>
                                        <p class="text-blue-300/50 text-[11px] mt-0.5">Tampilkan lencana khusus di landing page utama.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-end items-center gap-3 pt-5 border-t border-white/10">
                        <button type="submit" class="w-full sm:w-auto px-8 py-3 bg-blue-600 hover:bg-blue-500 text-white rounded-xl font-semibold transition-all tracking-wider text-xs active:scale-95 shadow-md shadow-blue-900/10">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.top-program.index') }}" class="w-full sm:w-auto px-6 py-3 bg-white/5 hover:bg-white/10 text-slate-400 rounded-xl font-semibold transition-all tracking-wider text-xs text-center">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const featureList = document.getElementById('feature-list');
        const addBtn = document.getElementById('add-feature');

        // Menambah elemen baru
        addBtn.addEventListener('click', () => {
            const firstItem = document.querySelector('.feature-item');
            const newItem = firstItem.cloneNode(true);
            
            // Reset value input
            const input = newItem.querySelector('input');
            input.value = '';
            
            // Masukkan ke list
            featureList.appendChild(newItem);
            input.focus();
        });

        // Menghapus elemen (Event Delegation)
        featureList.addEventListener('click', (e) => {
            if (e.target.closest('.remove-feature')) {
                const items = document.querySelectorAll('.feature-item');
                if (items.length > 1) {
                    e.target.closest('.feature-item').remove();
                } else {
                    alert('Minimal harus ada satu poin fitur.');
                }
            }
        });

        // Script validasi ukuran 1MB & rendering preview aman via FileReader
        const uploadInput = document.getElementById('image-upload');
        const imageErrorMsg = document.getElementById('image-error-msg');
        const errorText = document.getElementById('error-text');
        const dropzoneLabel = document.getElementById('dropzone-label');
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('preview');
        const placeholderUi = document.getElementById('placeholder-ui');

        const MAX_SIZE = 1 * 1024 * 1024; // 1MB

        uploadInput.addEventListener('change', function() {
            const file = this.files[0];

            if (file) {
                if (file.size > MAX_SIZE) {
                    const fileSizeInMB = (file.size / (1024 * 1024)).toFixed(2);
                    errorText.innerText = `File ditolak! Ukuran file (${fileSizeInMB} MB) melebihi batas maksimal 1MB.`;
                    
                    imageErrorMsg.classList.remove('hidden');
                    placeholderUi.classList.add('hidden');
                    previewContainer.classList.add('hidden');

                    dropzoneLabel.classList.remove('border-white/20', 'hover:border-white/40', 'bg-white/2');
                    dropzoneLabel.classList.add('border-red-500/40', 'bg-red-500/[0.02]');

                    this.value = ''; 
                } else {
                    imageErrorMsg.classList.add('hidden');
                    dropzoneLabel.classList.remove('border-red-500/40', 'bg-red-500/[0.02]');
                    dropzoneLabel.classList.add('border-white/20', 'hover:border-white/40', 'bg-white/2');

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        previewContainer.classList.remove('hidden');
                        placeholderUi.classList.add('hidden');
                    }
                    reader.readAsDataURL(file);
                }
            }
        });
    </script>
</x-layouts.admin>