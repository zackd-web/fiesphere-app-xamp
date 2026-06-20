<x-layouts.admin title="Tambah Mentor">

    {{-- ERROR --}}
    @if ($errors->any())
        <div class="max-w-5xl mx-auto mb-6 bg-red-500/10 border border-red-500 text-red-500 p-4 rounded-xl">
            <ul class="text-xs font-semibold  tracking-widest list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.mentor.store') }}" method="POST" enctype="multipart/form-data" class="max-w-5xl mx-auto pb-16">
        @csrf

        {{-- Header & Breadcrumb --}}
        <div class="mb-8">
            <a href="{{ route('admin.mentor.index') }}" class="group inline-flex items-center gap-2 text-sm text-slate-400 hover:text-blue-400 transition-colors mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Daftar Mentor
            </a>
            <h1 class="text-2xl font-bold text-white">Tambah Profil Mentor</h1>
            <p class="text-slate-400 text-sm">Tambahkan informasi mentor di sini.</p>
        </div>


        <div class="grid lg:grid-cols-3 gap-6">

            {{-- FOTO --}}
            <div class="space-y-4">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 text-center">
                    <label class="block text-xs font-semibold text-slate-400  tracking-widest mb-4">
                        Foto Mentor
                    </label>

                    <input type="file" name="photo" id="photo-upload" class="hidden" accept="image/*" required>

                    <label for="photo-upload" id="dropzone-label"
                        class="relative block w-full aspect-square border border-dashed border-white/20 rounded-xl overflow-hidden cursor-pointer hover:bg-white/5 transition group">

                        <div id="placeholder"
                            class="absolute inset-0 flex flex-col items-center justify-center gap-3 group-hover:scale-105 transition">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-slate-200 " fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.822 1.316Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
                            </svg>

                            <p class="text-xs font-semibold text-slate-200  ">
                                Upload Foto
                            </p>
                            <p class="text-[14px] text-slate-500">Maks 1MB</p>
                        </div>

                        <div id="image-error-msg" class="hidden absolute inset-0 bg-red-950/50 backdrop-blur-xs flex flex-col items-center justify-center p-4 text-center transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8 text-red-400 mb-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                            </svg>
                            <span id="error-text" class="text-xs font-semibold text-red-400 leading-tight px-1">Ukuran file melebihi 1MB.</span>
                            <span class="text-[14px] text-slate-400 mt-3 bg-white/5 border border-white/10 px-2.5 py-0.5 rounded-md">Pilih berkas lain</span>
                        </div>

                        <img id="preview" class="hidden absolute inset-0 w-full h-full object-cover">
                    </label>
                </div>
            </div>

            {{-- FORM --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- INFORMASI --}}
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 space-y-6">
                    <h4 class="text-xs font-semibold text-slate-200  tracking-widest">Informasi Dasar</h4>

                    <div class="grid md:grid-cols-2 gap-4">

                        <div class="space-y-2">
                            <label class="text-xs text-slate-200  ">Nama</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="w-full py-3 px-4 rounded-xl bg-white/5 border border-white/10 text-white outline-none focus:ring-2 focus:ring-blue-500/20">
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs text-slate-200  ">Spesialisasi</label>
                            <input type="text" name="specialization" value="{{ old('specialization') }}"
                                class="w-full py-3 px-4 rounded-xl bg-white/5 border border-white/10 text-white outline-none focus:ring-2 focus:ring-blue-500/20">
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs text-slate-200  ">Badge</label>
                            <input type="text" name="expertise_badge" value="{{ old('expertise_badge') }}"
                                class="w-full py-3 px-4 rounded-xl bg-white/5 border border-white/10 text-white outline-none">
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs text-slate-200  ">Urutan</label>
                            <input type="number" name="order" value="{{ old('order', 0) }}"
                                class="w-full py-3 px-4 rounded-xl bg-white/5 border border-white/10 text-white outline-none">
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
                            <h2 class="text-sm font-semibold text-white uppercase tracking-widest">Pengalaman & Skill</h2>
                        </div>
                        <button type="button" id="add-tag" class="p-2 text-blue-400 hover:bg-blue-500/10 rounded-full transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>

                    <div id="tags-container" class="flex flex-wrap gap-3">
                        @foreach(old('tags', $mentor->tags ?? ['']) as $tag)
                        <div class="tag-item group flex items-center gap-2 pl-4 pr-2 py-2 bg-white/5 border border-white/10 rounded-md hover:border-blue-500/50 transition-all">
                            <input type="text" name="tags[]" value="{{ $tag }}" 
                                   class="bg-transparent outline-none w-28 text-sm text-white placeholder-white-600"
                                   placeholder="Contoh: TOEFL, Public Speaking...">
                            <button type="button" class="remove-tag p-1 text-slate-500 hover:text-red-400 opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- STATUS --}}
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 flex items-center justify-between">
                    <div class="space-y-1">
                        <h4 class="text-sm font-semibold text-white">Status</h4>
                        <p class="text-xs text-slate-200 ">Tampil di landing page</p>
                    </div>

                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="sr-only peer">
                        <div class="w-12 h-7 bg-slate-700 rounded-full peer-checked:bg-blue-600 
                            after:content-[''] after:absolute after:top-1 after:left-1 
                            after:bg-white after:w-5 after:h-5 after:rounded-full 
                            after:transition-all peer-checked:after:translate-x-5">
                        </div>
                    </label>
                </div>


                {{-- Actions --}}
                <div class="flex items-center justify-end gap-4">
                    <button type="submit"
                        class="w-fit px-5 py-2.5 bg-blue-600 rounded-xl text-white font-semibold transition-all hover:bg-blue-500 hover:shadow-[0_0_20px_rgba(37,99,235,0.4)]">
                        Simpan Perubahan Profil
                    </button>
                    
                    <a href="{{ route('admin.mentor.index') }}"
                        class="px-5 py-2.5 bg-white/5 border border-white/10 rounded-xl text-slate-200  font-semibold hover:bg-white/10 transition-all text-center">
                        Batalkan
                    </a>
                </div>

            </div>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const upload = document.getElementById('photo-upload');
            const preview = document.getElementById('preview');
            const placeholder = document.getElementById('placeholder');
            const imageErrorMsg = document.getElementById('image-error-msg');
            const errorText = document.getElementById('error-text');
            const dropzoneLabel = document.getElementById('dropzone-label');

            // Batasan 1MB dalam ukuran byte
            const MAX_SIZE = 1 * 1024 * 1024;

            upload.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    if (file.size > MAX_SIZE) {
                        const fileSizeInMB = (file.size / (1024 * 1024)).toFixed(2);
                        errorText.innerText = `File ditolak! Ukuran foto (${fileSizeInMB} MB) melebihi batas maksimal 1MB.`;
                        
                        // Tampilkan error overlay, sembunyikan preview & placeholder lama
                        imageErrorMsg.classList.remove('hidden');
                        placeholder.classList.add('hidden');
                        preview.classList.add('hidden');

                        // Ganti border dropzone menjadi style error merah redup
                        dropzoneLabel.classList.remove('border-white/20', 'hover:bg-white/5');
                        dropzoneLabel.classList.add('border-red-500/40', 'bg-red-500/[0.02]');

                        // Kosongkan value berkas agar form menolak mengirim file ilegal
                        this.value = '';
                    } else {
                        // Sembunyikan pesan error dan kembalikan border ke semula
                        imageErrorMsg.classList.add('hidden');
                        dropzoneLabel.classList.remove('border-red-500/40', 'bg-red-500/[0.02]');
                        dropzoneLabel.classList.add('border-white/20', 'hover:bg-white/5');

                        // Bangun pratinjau foto dengan FileReader
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            preview.src = e.target.result;
                            preview.classList.remove('hidden');
                            placeholder.classList.add('hidden');
                        }
                        reader.readAsDataURL(file);
                    }
                }
            });

            // Tags Management logic
            const addBtn = document.getElementById('add-tag');
            const container = document.getElementById('tags-container');

            addBtn.onclick = () => {
                const div = document.createElement('div');
                div.className = 'tag-item group flex items-center gap-2 pl-4 pr-2 py-2 bg-white/5 border border-white/10 rounded-md hover:border-blue-500/50 transition-all';
                div.innerHTML = `
                    <input type="text" name="tags[]" class="bg-transparent outline-none w-28 text-sm text-white placeholder-white-600" placeholder="Tag baru...">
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