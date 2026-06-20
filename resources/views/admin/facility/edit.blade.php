<x-layouts.admin title="Edit Fasilitas">
    <div class="max-w-5xl mx-auto py-10 px-6 lg:px-10">

        <div class="mb-10">
            <a href="{{ route('admin.facility.index') }}"
               class="inline-flex items-center gap-1.5 text-slate-500 hover:text-slate-300 transition-colors group">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3.5 group-hover:-translate-x-0.5 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span class="text-sm font-medium">Kembali ke daftar</span>
            </a>
            <div class="mt-5">
                <h1 class="text-3xl font-bold text-white tracking-tight">Edit Fasilitas</h1>
                <p class="text-slate-400 text-sm mt-1.5">
                    Sedang mengedit : <span class="text-blue-400 font-medium">{{ $facility->title }}</span>
                </p>
            </div>
        </div>

        <form action="{{ route('admin.facility.update', $facility->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="flex flex-col lg:flex-row lg:items-start gap-4 lg:gap-10 py-8 border-t border-white/6">
                <div class="lg:w-52 shrink-0">
                    <p class="text-sm font-semibold text-white">Judul Galeri</p>
                </div>
                <div class="flex-1">
                    <input type="text" name="title" value="{{ old('title', $facility->title) }}" required
                        placeholder="Contoh:  Foto bersama Mentor..."
                        class="w-full bg-white/4 border border-white/10 rounded-lg py-3 px-4 text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500/40 transition-all">
                    @error('title')
                        <p class="text-xs text-red-400 mt-2 pl-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-col lg:flex-row lg:items-start gap-4 lg:gap-10 py-8 border-t border-white/6">
                <div class="lg:w-52 shrink-0">
                    <p class="text-sm font-semibold text-white">Upload Gambar</p>
                    <p class="text-xs text-slate-500 mt-1.5">Rasio rekomendasi 4:5</p>
                </div>

                <div class="flex-1 space-y-3">
                    <div class="grid grid-cols-2 gap-5">

                        <div class="space-y-2.5">
                            <p class="text-xs text-slate-500  tracking-wider">Aktif</p>
                            <div class="relative aspect-3/2 rounded-lg overflow-hidden border border-white/8 bg-white/2 group">
                                <img src="{{ asset('storage/' . $facility->image_path) }}"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                    alt="Poster aktif">
                                <div class="absolute inset-0 bg-linear-to-t from-black/50 via-transparent to-transparent"></div>
                                <div class="absolute bottom-3 left-3">
                                    <span class="text-[14px] text-slate-300 bg-black/50 backdrop-blur-sm px-2.5 py-1 rounded-md border border-white/10">
                                        Gambar aktif
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2.5">
                            <p class="text-xs text-slate-500  tracking-wider">Ganti</p>
                            <div class="relative aspect-3/2">
                                <input type="file" name="image_path" id="image-upload" class="hidden" accept="image/*">
                                
                                <label for="image-upload" id="dropzone-label"
                                    class="flex flex-col items-center justify-center w-full h-full border-2 border-dashed border-white/20 rounded-xl bg-white/2 hover:bg-white/5 hover:border-white/40 cursor-pointer transition-all relative overflow-hidden group">

                                    <div id="placeholder-ui" class="text-center p-6 transition-all">
                                        <div class="w-12 h-12 bg-slate-800/50 rounded-lg flex items-center justify-center mx-auto mb-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-slate-400">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                                            </svg>
                                        </div>
                                        <p class="text-sm font-medium text-slate-300 mb-1">Upload gambar baru</p>
                                        <p class="text-xs text-slate-400">PNG, JPG • Max 1MB</p>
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
                                        <div class="absolute inset-0 bg-black/50 opacity-0 hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <span class="bg-white text-slate-900 px-3 py-1.5 rounded-md text-[11px] font-semibold">Ganti Gambar</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    @error('image')
                        <p class="text-xs text-red-400 mt-2 pl-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 py-6 border-t border-white/6">
                <button type="submit"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-sm font-semibold transition-all active:scale-[0.98] whitespace-nowrap">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.gallery.index') }}"
                   class="px-5 py-2.5 text-sm font-medium text-slate-400 hover:text-slate-200 border border-white/10 hover:bg-white/5 rounded-lg transition-all whitespace-nowrap">
                    Batal
                </a>
            </div>
        </form>
    </div>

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
                        
                        // Aktifkan overlay error, matikan komponen preview lama & placeholder
                        imageErrorMsg.classList.remove('hidden');
                        placeholderUi.classList.add('hidden');
                        previewContainer.classList.add('hidden');

                        dropzoneLabel.classList.remove('border-white/20', 'hover:border-white/40', 'bg-white/2');
                        dropzoneLabel.classList.add('border-red-500/40', 'bg-red-500/[0.02]');

                        // Reset input agar berkas ilegal dibersihkan total
                        this.value = ''; 
                    } else {
                        // Kondisi aman: sembunyikan overlay info error dan normalkan border label kembali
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
</x-layouts.admin>