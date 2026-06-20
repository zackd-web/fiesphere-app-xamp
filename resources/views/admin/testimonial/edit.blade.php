<x-layouts.admin title="Edit Testimoni">
    <div class="max-w-5xl mx-auto py-10 px-4 space-y-8">
        
        <div class="space-y-3">
            <a href="{{ route('admin.testimonial.index') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-white transition-all group">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                <span class="text-xs font-bold tracking-widest">Kembali ke Daftar</span>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-white tracking-tight">Edit Testimoni</h1>
                <p class="text-sm text-slate-400 mt-1">Silahkan lengkapi detail testimoni yang ingin Anda publikasikan.</p>
            </div>
        </div>

        @error('name')
            <p class="text-red-500 text-sm bg-red-500/10 border border-red-500/20 px-4 py-2 rounded-xl">{{ $message }}</p>
        @enderror

        <div class=" border border-white/10 rounded-2xl backdrop-blur-sm overflow-hidden">
            <div class="p-6 md:p-8">
                <form action="{{ route('admin.testimonial.update', $testimonial->id) }}" method="POST" class="space-y-8">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                        
                        <div class="lg:col-span-5 space-y-6">
                            <div>
                                <h3 class="text-sm font-semibold text-white mb-1">Informasi Pengirim</h3>
                                <p class="text-xs text-slate-500">Ubah identitas singkat dan penilaian ulasan.</p>
                            </div>

                            <div class="space-y-4">
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold text-slate-400 tracking-wider ml-1">Nama Testimoni</label>
                                    <input type="text" name="name" value="{{ old('name', $testimonial->name) }}" required placeholder="Contoh: John Doe" 
                                           class="w-full bg-white/5 border border-white/10 rounded-xl py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 transition-all">
                                </div>

                                <div class="space-y-2">
                                    <label class="block text-xs font-bold text-slate-400 tracking-wider ml-1">Kursus yang dipilih</label>
                                    <input type="text" name="class" value="{{ old('class', $testimonial->class) }}" required placeholder="Contoh: Paket Ramadhan" 
                                           class="w-full bg-white/5 border border-white/10 rounded-xl py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 transition-all">
                                </div>

                                <div class="space-y-2 pt-2">
                                    <label class="block text-xs font-bold text-slate-400 tracking-wider ml-1 mb-1">Rating</label>
                                    <div class="flex items-center gap-1.5" id="rating-stars">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <button type="button" data-value="{{ $i }}" class="rating-star group transition-all hover:scale-110 active:scale-95">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-7 h-7 text-slate-600 group-hover:text-yellow-400 transition-all">
                                                    <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.005Z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        @endfor
                                    </div>
                                    <input type="hidden" name="rating" id="rating-input" value="{{ old('rating', $testimonial->rating) }}" required>
                                    @error('rating')
                                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-7 flex flex-col justify-between space-y-6 lg:border-l lg:border-white/5 lg:pl-8">
                            <div class="space-y-4 flex-1 flex flex-col">
                                <div>
                                    <h3 class="text-sm font-semibold text-white mb-1">Konten Testimoni</h3>
                                    <p class="text-xs text-slate-500">Perbarui ulasan jujur atau pesan sukses yang dikirim pelanggan.</p>
                                </div>
                                
                                <div class="space-y-2 flex-1 flex flex-col">
                                    <label class="block text-xs font-bold text-slate-400 tracking-wider ml-1">Isi Pesan testimoni</label>
                                    <textarea name="message" placeholder="Contoh: Paket ini sangat membantu saya..." required 
                                              class="w-full flex-1 min-h-45 lg:min-h-auto bg-white/5 border border-white/10 rounded-xl py-3.5 px-5 text-white focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 transition-all resize-none">{{ old('message', $testimonial->message) }}</textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-end items-center gap-3 pt-5 border-t border-white/10">
                        <button type="submit" class="w-full sm:w-auto px-8 py-3 bg-blue-600 hover:bg-blue-500 text-white rounded-xl font-semibold transition-all tracking-wider text-xs active:scale-95">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.testimonial.index') }}" class="w-full sm:w-auto px-6 py-3 bg-white/5 hover:bg-white/10 text-slate-400 rounded-xl font-semibold transition-all tracking-wider text-xs text-center">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const stars = document.querySelectorAll('.rating-star');
            const ratingInput = document.getElementById('rating-input');
            
            // Mengisi warna bintang awal berdasarkan nilai database/old value jika ada
            const initialRating = ratingInput.value;
            if (initialRating) {
                updateStars(initialRating);
            }

            stars.forEach((star) => {
                star.addEventListener('click', () => {
                    const rating = star.dataset.value;
                    ratingInput.value = rating;
                    updateStars(rating);
                });
            });

            function updateStars(rating) {
                stars.forEach((s, i) => {
                    const svg = s.querySelector('svg');
                    if (i < rating) {
                        svg.classList.remove('text-slate-600');
                        svg.classList.add('text-yellow-400');
                    } else {
                        svg.classList.remove('text-yellow-400');
                        svg.classList.add('text-slate-600');
                    }
                });
            }
        });
    </script>
</x-layouts.admin>