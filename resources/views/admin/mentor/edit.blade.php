<x-layouts.admin title="Edit Profil Mentor">
    <div class="max-w-4xl mx-auto pb-20">
        
        {{-- Header & Breadcrumb --}}
        <div class="mb-8">
            <a href="{{ route('admin.mentor.index') }}" class="group inline-flex items-center gap-2 text-sm text-slate-400 hover:text-blue-400 transition-colors mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Daftar Mentor
            </a>
            <h1 class="text-2xl font-bold text-white">Edit Profil Mentor</h1>
            <p class="text-slate-400 text-sm">Perbarui informasi publik dan kredensial mentor di sini.</p>
        </div>

        <form action="{{ route('admin.mentor.update', $mentor->id) }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="space-y-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                {{-- Kiri: Foto & Status --}}
                <div class="space-y-6">
                    <div class="bg-white/5  border border-white/10 rounded-2xl p-6 text-center">
                        <label class="block text-xs font-semibold text-slate-400  tracking-wider mb-4">Foto Profil</label>
                        
                        <label for="photo-upload" id="dropzone-label" class="relative group mx-auto w-48 h-48 mb-4 block border border-transparent rounded-2xl overflow-hidden cursor-pointer transition-all">
                            {{-- Preview Image --}}
                            <img id="preview" 
                                 src="{{ asset('storage/' . $mentor->photo_path) }}" 
                                 class="w-full h-full object-cover rounded-2xl border-2 border-white/5 group-hover:border-blue-500/50 transition-all shadow-2xl">
                            
                            {{-- Overlay Upload --}}
                            <div class="absolute inset-0 flex flex-col items-center justify-center bg-black/60 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity backdrop-blur-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="text-xs text-white font-medium">Ganti Foto</span>
                                <span class="text-[14px] text-slate-400 mt-1">Maks 1MB</span>
                            </div>

                            <div id="image-error-msg" class="hidden absolute inset-0 bg-red-950/70 backdrop-blur-xs flex flex-col items-center justify-center p-3 text-center transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-red-400 mb-1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                </svg>
                                <span id="error-text" class="text-[13px] font-semibold text-red-400 leading-tight px-1">Ukuran file melebihi 1MB.</span>
                                <span class="text-[14px] text-slate-300 mt-2 bg-white/5 border border-white/10 px-2 py-0.5 rounded">Coba lagi</span>
                            </div>
                        </label>
                        <input type="file" id="photo-upload" name="photo_path" class="hidden" accept="image/*">
                        
                        @error('photo_path')
                            <p class="text-red-500 text-[10px] mt-2 italic">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Card Status --}}
                    <div class="bg-white/5  border border-white/10 rounded-2xl p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-white">Status Publikasi</p>
                                <p class="text-xs text-slate-500 mt-1">Aktifkan untuk tampil di website.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $mentor->is_active)) class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Kanan: Detail Form --}}
                <div class="lg:col-span-2 space-y-6">
                    
                    {{-- Informasi Dasar --}}
                    <div class=" backdrop-blur-xl border bg-white/5  border-white/10 rounded-2xl p-8 shadow-2xl">
        
                        {{-- Header Section --}}
                        <div class="flex items-center gap-4 mb-10 border-b border-white/5 pb-6">
                            <div>
                                <h2 class="text-lg font-bold text-white tracking-tight">Informasi Utama</h2>
                            </div>
                        </div>

                        {{-- Grid Form --}}
                        <div class="grid md:grid-cols-2 gap-x-10 gap-y-8">
                            
                            {{-- Input Group: Nama --}}
                            <div class="space-y-3">
                                <label class="block text-[14px] font-black text-slate-500  tracking-widest ml-1">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', $mentor->name) }}"
                                    class="w-full border bg-white/5 border-white/10 rounded-2xl px-6 py-4 text-white text-sm transition-all focus:border-blue-500  outline-none">
                            </div>

                            {{-- Input Group: Spesialisasi --}}
                            <div class="space-y-3">
                                <label class="block text-[14px] font-black text-slate-500  tracking-widest ml-1">Bidang Spesialisasi</label>
                                <input type="text" name="specialization" value="{{ old('specialization', $mentor->specialization) }}"
                                    class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white text-sm transition-all focus:border-blue-500  outline-none">
                            </div>

                            {{-- Input Group: Badge --}}
                            <div class="space-y-3">
                                <label class="block text-[14px] font-black text-slate-500  tracking-widest ml-1">Label Keahlian (Badge)</label>
                                <div class="relative">
                                    <input type="text" name="expertise_badge" value="{{ old('expertise_badge', $mentor->expertise_badge) }}"
                                        class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white text-sm transition-all focus:border-blue-500  outline-none">
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2 px-2 py-1 rounded-md">
                                    </div>
                                </div>
                            </div>

                            {{-- Input Group: Urutan --}}
                            <div class="space-y-3">
                                <label class="block text-[14px] font-black text-slate-500  tracking-widest ml-1">Urutan Tampil</label>
                                <input type="number" name="order" value="{{ old('order', $mentor->order) }}"
                                    class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white text-sm transition-all focus:border-blue-500  outline-none">
                            </div>

                        </div>
                    </div>

                    {{-- Tags Pengalaman --}}
                    <div class="bg-white/5  border border-white/10 rounded-2xl p-8 space-y-6">
                        <div class="flex items-center justify-between border-b border-white/5 pb-4">
                            <div class="flex items-center gap-2">
                                <div class="p-2 bg-emerald-500/10 rounded-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                </div>
                                <h2 class="text-sm font-semibold text-white  tracking-widest">Pengalaman & Skill</h2>
                            </div>
                            <button type="button" id="add-tag" class="p-2 text-blue-400 hover:bg-blue-500/10 rounded-full transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>

                        <div id="tags-container" class="flex flex-wrap gap-3">
                            @foreach(old('tags', $mentor->tags ?? ['']) as $tag)
                            <div class="tag-item group flex items-center gap-2 pl-4 pr-2 py-2 bg-white/10 border  border-white/10 rounded-md">
                                <input type="text" name="tags[]" value="{{ $tag }}" 
                                       class="bg-transparent outline-none w-28 text-sm text-white "
                                       placeholder="Contoh: TOEFL, IELTS, dsb...">
                                <button type="button" class="remove-tag p-1 text-slate-500 hover:text-red-400 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-4">
                        <button type="submit"
                            class="w-fit px-5 py-2.5 cursor-pointer bg-blue-600 rounded-xl text-white font-semibold transition-all hover:bg-blue-500 hover:shadow-[0_0_20px_rgba(37,99,235,0.4)]">
                            Simpan Perubahan Profil
                        </button>
                        
                        <a href="{{ route('admin.mentor.index') }}"
                            class="px-5 py-2.5 bg-white/5 border border-white/10 rounded-xl text-slate-300 font-semibold hover:bg-white/10 transition-all text-center">
                            Batalkan
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <style>
        .form-input-custom {
            @apply w-full bg-slate-950/50 border border-white/10 rounded-md px-4 py-3 text-white transition-all focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500/50 outline-none placeholder-slate-600;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const upload = document.getElementById('photo-upload');
            const preview = document.getElementById('preview');
            const imageErrorMsg = document.getElementById('image-error-msg');
            const errorText = document.getElementById('error-text');
            const dropzoneLabel = document.getElementById('dropzone-label');

            // Batas maksimal 1MB
            const MAX_SIZE = 1 * 1024 * 1024;

            upload.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    if (file.size > MAX_SIZE) {
                        const fileSizeInMB = (file.size / (1024 * 1024)).toFixed(2);
                        errorText.innerText = `File ditolak! Ukuran foto (${fileSizeInMB} MB) melebihi batas maksimal 1MB.`;
                        
                        // Tampilkan error overlay di dalam frame foto
                        imageErrorMsg.classList.remove('hidden');

                        // Ganti border dropzone menjadi style error merah redup
                        dropzoneLabel.classList.remove('border-transparent');
                        dropzoneLabel.classList.add('border-red-500/40', 'bg-red-500/[0.02]');

                        // Kosongkan value berkas agar form menolak mengirim file ilegal
                        this.value = '';
                    } else {
                        // Sembunyikan pesan error dan kembalikan border ke semula
                        imageErrorMsg.classList.add('hidden');
                        dropzoneLabel.div
                        dropzoneLabel.classList.remove('border-red-500/40', 'bg-red-500/[0.02]');
                        dropzoneLabel.classList.add('border-transparent');

                        // Jalankan fungsi preview bawaan menggunakan FileReader agar konsisten
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            preview.src = e.target.result;
                        }
                        reader.readAsDataURL(file);
                    }
                }
            });

            // Tags Management
            const addBtn = document.getElementById('add-tag');
            const container = document.getElementById('tags-container');

            addBtn.onclick = () => {
                const div = document.createElement('div');
                div.className = 'tag-item group flex items-center gap-2 pl-4 pr-2 py-2 bg-white/5 border border-white/10 rounded-md hover:border-blue-500/50 transition-all';
                div.innerHTML = `
                    <input type="text" name="tags[]" class="bg-transparent outline-none w-28 text-sm text-white placeholder-slate-600" placeholder="Tag baru...">
                    <button type="button" class="remove-tag p-1 text-slate-500 hover:text-red-400 opacity-0 group-hover:opacity-100 transition-opacity">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                `;
                container.appendChild(div);
                div.querySelector('input').focus();
            };

            container.addEventListener('click', (e) => {
                if (e.target.closest('.remove-tag')) {
                    const items = container.querySelectorAll('.tag-item');
                    if (items.length > 1) {
                        e.target.closest('.tag-item').remove();
                    } else {
                        container.querySelector('input').value = '';
                    }
                }
            });
        });
    </script>
</x-layouts.admin>