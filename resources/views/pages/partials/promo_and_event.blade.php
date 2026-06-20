<!-- NEW & IMPROVED: Poster Section (Horizontal Slider) -->
    <section id="announcement" class="py-24 bg-white overflow-hidden">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-fiesphere-blue mb-4">Promo & Event Mendatang</h2>
            <p class="text-sm sm:text-base text-slate-500 mt-4 max-w-xl md:max-w-2xl mx-auto leading-relaxed">Gulir ke samping untuk melihat berbagai penawaran menarik kami. Klik untuk memperbesar.</p>
        </div>

        <div class="overflow-hidden">
            <div id="posterSlider" class="flex overflow-x-auto gap-6 pb-12 snap-x snap-mandatory scrollbar-hide scroll-smooth px-4">
                @forelse($promos as $promo)
                    <div class="w-full flex-none sm:w-[48%] md:w-[32%] lg:w-[24%] snap-center implementation-card">
                <div class="relative group cursor-pointer overflow-hidden rounded-2xl border-2 border-[#092a57]" onclick="openPoster(this)">
                    
                    <div class="bg-slate-100 aspect-3/4 relative">
                        <img src="{{ asset('storage/' . $promo->image_path) }}" class="absolute inset-0 w-full h-full object-cover" alt="{{ $promo->title }}">
                        
                        <div class="absolute inset-0 bg-fiesphere-blue/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <i data-lucide="maximize-2" class="text-white w-8 h-8 md:w-10 md:h-10"></i>
                        </div>
                    </div>

                </div>
            </div>
                @empty
                    <div class="w-full py-20 text-center border-2 border-dashed border-slate-200 rounded-[40px]">
                        <p class="text-slate-400 italic">Belum ada promo atau event aktif saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="flex justify-center items-center gap-4">
            <button id="posterPrev" class="bg-white p-4 rounded-full border border-slate-300 text-fiesphere-blue hover:bg-fiesphere-blue hover:text-white transition-all group">
                <i data-lucide="chevron-left" class="group-hover:scale-110 transition-transform"></i>
            </button>
            <button id="posterNext" class="bg-white p-4 rounded-full border border-slate-300 text-fiesphere-blue hover:bg-fiesphere-blue hover:text-white transition-all group">
                <i data-lucide="chevron-right" class="group-hover:scale-110 transition-transform"></i>
            </button>
        </div>
    </div>