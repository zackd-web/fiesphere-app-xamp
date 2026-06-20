<section id="testimonials" class="py-24 bg-fiesphere-white overflow-hidden">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12 md:mb-16 px-4">
            <h4 class="text-fiesphere-yellow font-extrabold tracking-widest uppercase text-base sm:text-lg md:text-xl mb-2">
                Testimoni
            </h4>

            <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-fiesphere-blue leading-tight">
                Apa kata mereka soal Fiesphere?
            </h2>
        </div>

        <div class="relative overflow-hidden">
            @if($testimonials->isEmpty())
                <div class="bg-white border-2 border-dashed border-slate-200 rounded-[40px] p-12 text-center">
                    <p class="text-slate-400 italic">
                        Belum ada testimoni pelanggan.
                    </p>
                </div>
            @else

            <div id="testimonialTrack" class="flex transition-transform duration-700 ease-in-out">
                @foreach ($testimonials as $item)
                    <div class="w-full md:w-1/2 lg:w-1/3 shrink-0 px-3">
                        <div class="bg-white p-8 rounded-lg border border-slate-200 h-full flex flex-col justify-between">
                            <div>
                                {{-- Rating --}}
                                <div class="flex gap-1 mb-6">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i data-lucide="star" class="w-5 h-5 {{ $i <= $item->rating ? 'fill-current text-yellow-400' : 'text-slate-300' }}"></i>
                                    @endfor
                                </div>

                                {{-- Message --}}
                                <p class="text-slate-600 italic leading-relaxed mb-8">"{{ $item->message }}"</p>
                            </div>

                            {{-- Footer --}}
                            <div class="flex items-center gap-4 border-t border-slate-100 pt-6">

                                {{-- Avatar --}}
                                <div class="w-12 h-12 rounded-full bg-fiesphere-blue text-white flex items-center justify-center font-bold">{{ strtoupper(substr($item->name, 0, 1)) }}</div>
                                <div>
                                    <h5 class="font-semibold text-lg text-slate-800 uppercase">{{ $item->name }}</h5>
                                    <p class="text-sm text-slate-500">{{ $item->class }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                @endif
            </div>
        </div>
        <div class="flex justify-center items-center gap-4 mt-10">
            <button id="testiPrev" class="bg-white p-4 rounded-full border border-slate-300 text-fiesphere-blue hover:bg-fiesphere-blue hover:text-white transition-all group">
                <i data-lucide="chevron-left" class="group-hover:scale-110 transition-transform"></i>
            </button>
            <button id="testiNext" class="bg-white p-4 rounded-full border border-slate-300 text-fiesphere-blue hover:bg-fiesphere-blue hover:text-white transition-all group">
                <i data-lucide="chevron-right" class="group-hover:scale-110 transition-transform"></i>
            </button>
        </div>
    </div>
</section>