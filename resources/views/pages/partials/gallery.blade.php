<section id="gallery" class="w-full max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8 font-sans">
    <div class=" max-w-full" >
        <div class="mb-10 text-center">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-fiesphere-blue leading-tight">
                Yuk lihat, Keseruan Belajar di FieSphere
            </h2>

            <p class="text-sm sm:text-base text-slate-500 mt-4 max-w-xl md:max-w-2xl mx-auto leading-relaxed">
                Foto kegiatan belajar di Fiesphere 
            </p>
        </div>
    </div>
    <div class="bg-white rounded-[2.5rem]">

        {{-- Slider --}}
        <div class="overflow-hidden">
            <div id="gallerySlider" class="flex overflow-x-auto gap-6 pb-12 snap-x snap-mandatory scrollbar-hide scroll-smooth px-4">
                @forelse( $galleries as $gallery)
                    <div class="flex-none w-full sm:w-[50%] md:w-[32%] lg:w-[24%] snap-start">
                        <div class="relative overflow-hidden border-2 border-[#092a57] aspect-3/4 rounded-2xl group bg-[#092a57]">
                            <img src=" {{ asset('storage/' . $gallery->image) }} " alt="{{$gallery->title}}" class="object-center object-cover w-full h-full">
                            <div class="absolute inset-0 flex items-end p-4 transition duration-300 opacity-0 bg-linear-to-t from-black/70 via-black/10 to-transparent group-hover:opacity-100">
                                <p class="text-xs font-medium text-white md:text-sm line-clamp-2">
                                    {{ $gallery->title }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
            </div>
                <div class="w-full py-20 text-center border-2 border-dashed border-slate-200 rounded-[40px]">
                    <p class="text-slate-400 italic">Belum ada Galeri saat ini.</p>
                </div>
            @endforelse
            
        </div>

        {{-- Navigation --}}
        <div class="flex items-center justify-center gap-4 mt-8">
            <button id="galleryPrev" class="p-4 transition border rounded-full bg-white border-slate-300 hover:bg-[#092a57] hover:text-white" >
                <i data-lucide="chevron-left"></i>
            </button>

            <button id="galleryNext" class="p-4 transition border rounded-full bg-white border-slate-300 hover:bg-[#092a57] hover:text-white">
                <i data-lucide="chevron-right"></i>
            </button>
        </div>
    </div>
</section>