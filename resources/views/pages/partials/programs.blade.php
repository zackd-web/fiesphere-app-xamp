<section id="programs" class="py-24 bg-fiesphere-white font-sans">
    <div class="container mx-auto px-4 md:px-6">
            <div class="text-center mb-16 space-y-4">
                <h2 class="text-3xl md:text-4xl font-extrabold text-fiesphere-blue">Program Utama</h2>
                <p class="text-slate-500 max-w-xl mx-auto">Kami menawarkan berbagai program, silakan pilih program yang paling sesuai untuk Anda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 lg:gap-8">
                @forelse($top_program as $item)
                    <div class="bg-white rounded-xl overflow-hidden flex flex-col h-full {{ $item->is_popular ? 'border-2 border-fiesphere-yellow' : 'border border-slate-300' }}">

                    {{-- Hero Image --}}
                    <div class="relative aspect-video overflow-hidden">
                        <img
                            src="{{ asset('storage/' . $item->image) }}"
                            alt="{{ $item->title }}"
                            class="w-full h-full object-cover">

                        @if($item->is_popular)
                            <div class="absolute top-0 right-0 bg-fiesphere-yellow px-4 py-1 text-[12px] font-bold tracking-widest text-fiesphere-blue rounded-bl-xl">
                                Populer
                            </div>
                        @endif
                    </div>

                    {{-- Content --}}
                    <div class="p-6 flex flex-col flex-1">
                        <h3 class="text-xl font-bold text-fiesphere-blue mb-2">
                            {{ $item->title }}
                        </h3>

                        <p class="text-sm text-slate-500 leading-relaxed wrap-break-word">
                            {{ $item->description }}
                        </p>

                        <div class="border-t border-slate-100 pt-5">
                            <h4 class="text-sm font-bold tracking-wider text-fiesphere-blue mb-3">
                                Benefit
                            </h4>

                            <ul class="space-y-2 text-sm text-slate-600 mb-3 flex-1">
                                @foreach($item->benefits as $benefit)
                                    <li class="flex gap-2">
                                        <span class="text-fiesphere-yellow font-bold">•</span>
                                        <span>{{ $benefit }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                         <a href="https://docs.google.com/forms/d/e/1FAIpQLScSbiQ43tNwkA8DECnUS4TVWmedTiBVBrJcr-WaeieY4MfwjA/viewform?usp=send_form" target="_blank" class="text-fiesphere-blue font-bold flex items-center gap-2 uppercase text-sm tracking-wider transition-all duration-300 hover:gap-3 mt-auto">
                            Daftar Sekarang →
                        </a>
                    </div>

                </div>
                @empty
                    <div class="col-span-1 md:col-span-3 py-16 text-center text-slate-400 border-2 border-dashed border-slate-200 rounded-4xl">
                        <p class="font-sm text-sm">Belum ada program unggulan yang aktif.</p>
                    </div>
                @endforelse
            </div>
        </div>
</section>