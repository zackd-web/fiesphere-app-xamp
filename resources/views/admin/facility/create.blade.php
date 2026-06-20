<x-layouts.admin title="Buat Foto Fasilitas Baru">
    <div class="max-w-5xl mx-auto py-10 px-6 lg:px-10 space-y-8">

        <div class="space-y-3">
            <a href="{{ route('admin.facility.index') }}"
               class="inline-flex items-center gap-2 text-slate-400 hover:text-white transition-colors group">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3.5 group-hover:-translate-x-0.5 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span class="text-xs font-bold  tracking-widest">Kembali ke daftar</span>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-white tracking-tight">Buat Foto Fasilitas Baru</h1>
                <p class="text-slate-400 text-sm mt-1">
                    Tambahkan foto fasilitas dan judulnya untuk dipublikasikan
                </p>
            </div>
        </div>

        <div class=" border border-white/10 rounded-2xl backdrop-blur-sm overflow-hidden">
            <div class="p-6 md:p-8">
                <form action="{{ route('admin.facility.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                        
                        <div class="lg:col-span-7 space-y-4">
                            <div>
                                <h3 class="text-sm font-semibold text-white mb-1">Konten Utama</h3>
                                <p class="text-xs text-slate-400">Tulis nama atau judul dokumentasi foto.</p>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-400  tracking-wider ml-1">Judul Fasilitas</label>
                                <input type="text" name="title" value="{{ old('title') }}" required
                                       placeholder="Contoh: Foto bersama Mentor..."
                                       class="w-full bg-white/4 border border-white/10 rounded-xl py-3 px-4 text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500/40 transition-all">
                                @error('title')
                                    <p class="text-xs text-red-400 mt-2 pl-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="lg:col-span-5 space-y-4 lg:border-l lg:border-white/5 lg:pl-8">
                            <div>
                                <h3 class="text-sm font-semibold text-white mb-1">Foto Fasilitas</h3>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-400  tracking-wider ml-1">File Gambar</label>
                                <div class="relative w-full aspect-4/5">
                                    <input type="file" name="image_path" required id="image-upload" class="hidden" accept="image/*">
                                    
                                    <label for="image-upload" id="dropzone-label"
                                           class="flex flex-col items-center justify-center w-full h-full border-2 border-dashed border-white/20 rounded-xl bg-white/2 hover:bg-white/5 hover:border-white/40 cursor-pointer transition-all relative overflow-hidden group">

                                        <div id="placeholder-ui" class="text-center p-4 transition-all">
                                            <div class="w-10 h-10 bg-slate-800/50 rounded-lg flex items-center justify-center mx-auto mb-2.5">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-slate-400">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                                                </svg>
                                            </div>
                                            <p class="text-sm font-medium text-slate-300 mb-0.5">Upload gambar poster</p>
                                            <p class="text-[14px] text-slate-500">PNG, JPG • Max 1MB</p>
                                        </div>

                                        <div id="image-error-msg" class="hidden absolute inset-0 bg-red-950/50 backdrop-blur-xs flex flex-col items-center justify-center p-4 text-center transition-all">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7 text-red-400 mb-2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                            </svg>
                                            <span id="error-text" class="text-xs font-semibold text-red-400 leading-relaxed px-2">Ukuran file melebihi 1MB.</span>
                                            <span class="text-[14px] text-slate-400 mt-2 bg-white/5 border border-white/10 px-2.5 py-0.5 rounded-md">Ganti file</span>
                                        </div>

                                        <div id="preview-container" class="hidden absolute inset-0 w-full h-full">
                                            <img id="preview" class="w-full h-full object-cover" alt="Preview">
                                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                <span class="bg-white text-slate-900 px-3 py-1.5 rounded-md text-[11px] font-bold  tracking-wider">Ganti Gambar</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                @error('image')
                                    <p class="text-xs text-red-400 mt-2 pl-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-end items-center gap-3 pt-5 border-t border-white/10">
                        <button type="submit"
                                class="w-full sm:w-auto px-8 py-3 bg-blue-600 hover:bg-blue-500 text-white rounded-xl font-semibold transition-all  tracking-wider text-xs active:scale-95 ">
                            Buat Foto Fasilitas
                        </button>
                        <a href="{{ route('admin.facility.index') }}"
                           class="w-full sm:w-auto px-6 py-3 bg-white/5 hover:bg-white/10 text-slate-400 rounded-xl font-semibold transition-all  tracking-wider text-xs text-center">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.admin>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const imageUpload = document.getElementById('image-upload');
        const imageErrorMsg = document.getElementById('image-error-msg');
        const errorText = document.getElementById('error-text');
        const dropzoneLabel = document.getElementById('dropzone-label');
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('preview');
        const placeholderUi = document.getElementById('placeholder-ui');

        // Batas maksimal 1MB
        const MAX_SIZE = 1 * 1024 * 1024; 

        imageUpload.addEventListener('change', function() {
            const file = this.files[0];

            if (file) {
                if (file.size > MAX_SIZE) {
                    const fileSizeInMB = (file.size / (1024 * 1024)).toFixed(2);
                    errorText.innerText = `File ditolak! Ukuran file (${fileSizeInMB} MB) melebihi batas maksimal 1MB.`;
                    
                    // Aktifkan overlay error, matikan komponen preview & placeholder
                    imageErrorMsg.classList.remove('hidden');
                    placeholderUi.classList.add('hidden');
                    previewContainer.classList.add('hidden');

                    dropzoneLabel.classList.remove('border-white/20', 'hover:border-white/40', 'bg-white/2');
                    dropzoneLabel.classList.add('border-red-500/40', 'bg-red-500/[0.02]');

                    // Reset input agar data file ilegal dibersihkan total
                    this.value = ''; 
                } else {
                    // Kondisi aman: normalkan style pembungkus dropzone
                    imageErrorMsg.classList.add('hidden');
                    dropzoneLabel.classList.remove('border-red-500/40', 'bg-red-500/[0.02]');
                    dropzoneLabel.classList.add('border-white/20', 'hover:border-white/40', 'bg-white/2');

                    // Olah dan tampilkan gambar valid dengan FileReader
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
    });
</script>