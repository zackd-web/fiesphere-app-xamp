<section id="class-type" class="py-16 md:py-24 bg-fiesphere-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-3xl mx-auto mb-8">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-fiesphere-blue leading-tight tracking-tight font-poppins mb-4">
                Pilih Tipe Kelas Sesuai Kebutuhanmu
            </h2>
            <p class="text-sm sm:text-base text-slate-500 mt-4 max-w-xl md:max-w-2xl mx-auto leading-relaxed">
                Kami menyediakan berbagai pilihan kelas interaktif yang dirancang khusus untuk mempercepat pemahaman dan meningkatkan rasa percaya diri berinteraksi.
            </p>
        </div>
        
        @if($class_type->isEmpty())
            <div class="bg-white border-2 border-dashed border-slate-200 rounded-[40px] p-12 text-center">
                <p class="text-slate-400 italic">
                    Belum ada kelas yang tersedia.
                </p>
            </div>
        @else
            <div class="flex justify-center mb-8">
                <div class="bg-gray-200/60 p-1 rounded-2xl flex space-x-1 sm:space-x-2 max-w-lg w-full">
                    @foreach($class_type as $class)
                        <button
                            onclick="switchTab('{{ $class->id }}')"
                            id="tab-{{ $class->id }}"
                            class="flex-1 py-3 px-4 rounded-xl text-xs sm:text-sm font-bold transition-all duration-300 font-poppins {{ $loop->first ? 'bg-fiesphere-blue text-white shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                            {{ $class->title }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Tab Contents --}}
            @foreach($class_type as $class)
            <div id="content-{{ $class->id }}"
                class="tab-content transition-all duration-500 {{ $loop->first ? 'opacity-100 block' : 'opacity-0 hidden' }}">

                <div class="bg-white rounded-lg border border-slate-300 overflow-hidden flex flex-col lg:flex-row">

                    {{-- Gambar --}}
                    <div class="w-full lg:w-2/5 h-64 lg:h-auto flex-shrink-0">
                        <img
                            src="{{ asset('storage/' . $class->image) }}"
                            alt="{{ $class->title }}"
                            class="w-full h-full object-cover"
                            onerror="this.onerror=null; this.src='https://placehold.co/600x450/1e3a8a/white?text=FieSphere+Learning'">
                    </div>

                    {{-- Konten --}}
                    <div class="flex flex-col p-7 sm:p-10 w-full">

                        {{-- Judul --}}
                        <div class="mb-2">
                            <h3 class="text-lg sm:text-xl font-bold font-poppins mb-2 tracking-tight">
                                <span class="text-fiesphere-blue">
                                    {{ $class->title }}
                                </span>
                            </h3>

                            <p class="text-gray-500 text-xs sm:text-sm leading-relaxed">
                                {{ $class->description }}
                            </p>
                        </div>

                        {{-- Benefit --}}
                        <div class="mb-6">
                            <h4 class="text-sm sm:text-base font-bold text-fiesphere-blue mb-3">
                                Benefit :
                            </h4>

                            <ul class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3 text-xs sm:text-sm text-gray-600">
                                @foreach($class->benefits as $benefit)
                                    <li class="flex items-start gap-3">
                                        <span class="text-fiesphere-yellow font-bold text-base leading-none mt-1">
                                            •
                                        </span>
                                        <span>{{ $benefit }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- Tombol --}}
                        <div class="flex items-center gap-3 flex-wrap pt-6 border-t border-gray-100">
                            <a
                                href="https://wa.me/6285292409545"
                                target="_blank"
                                class="px-6 py-2.5 rounded-xl border-2 border-fiesphere-blue text-fiesphere-blue font-bold text-sm font-poppins hover:bg-fiesphere-blue hover:text-white transition-all duration-200">
                                Tanya CS
                            </a>

                            <a
                                href="https://docs.google.com/forms/d/e/1FAIpQLScSbiQ43tNwkA8DECnUS4TVWmedTiBVBrJcr-WaeieY4MfwjA/viewform?usp=send_form"
                                target="_blank"
                                class="px-6 py-2.5 rounded-xl bg-fiesphere-blue text-white font-bold text-sm font-poppins hover:opacity-90 transition-all duration-200">
                                Daftar
                            </a>
                        </div>

                    </div>
                </div>

            </div>
            @endforeach
        @endif
    </div>
</section>