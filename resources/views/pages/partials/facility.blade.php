<section id="facilities" class="py-16 md:py-24">
    <div class="container mx-auto px-4 md:px-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row justify-between items-end mb-8 gap-8">
            <div class="max-w-xl">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-fiesphere-blue leading-tight mb-4">Fasilitas Fiesphere</h2>
                <p class="text-sm sm:text-base text-slate-500 mt-4 max-w-xl md:max-w-2xl mx-auto leading-relaxed">Kami memberikan kenyamanan maksimal untuk menunjang proses belajarmu</p>
            </div>
        </div>

        <!-- Slider Fasilitas -->
        <div class="relative group mb-5">
            <!-- Scroll Container -->
            <div id="sliderContainer" class="flex overflow-x-auto gap-6 pb-8 snap-x snap-mandatory scrollbar-hide scroll-smooth">
                @forelse($facilities as $facility)
                <!-- Slot 1: Ruang Kelas -->
                <div class="shrink-0 basis-[85%] md:basis-[45%] lg:basis-[32%] snap-center">
                    <div class="aspect-3/2 rounded-3xl overflow-hidden relative group">

                        <img
                            src="{{ asset('storage/' . $facility->image_path) }}"
                            alt="{{ $facility->title }}"
                            loading="lazy"
                            class="w-full h-full object-cover">

                        <div class="absolute inset-x-0 bottom-0 h-20 bg-linear-to-t from-black/70 to-transparent"></div>

                        <div class="absolute bottom-4 left-4 z-10">
                            <p class="text-white text-sm md:text-base font-semibold drop-shadow-lg">
                                {{ $facility->title }}
                            </p>
                        </div>

                    </div>
                </div>
                    @empty
                     <div class="w-full py-20 text-center border-2 border-dashed border-slate-200 rounded-[40px]">
                        <p class="text-slate-400 italic">Belum ada Fasilitas saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
        
        <div class="flex items-center justify-center gap-4 ">
        <!-- Navigation Buttons -->
            <button id="prevBtn" class="p-4 transition border rounded-full bg-white border-slate-300 hover:bg-[#092a57] hover:text-white">
                <i data-lucide="chevron-left"></i>
            </button>
            <button id="nextBtn" class="p-4 transition border rounded-full bg-white border-slate-300 hover:bg-[#092a57] hover:text-white">
                <i data-lucide="chevron-right"></i>
            </button>
        </div>
    </div>
</section>
