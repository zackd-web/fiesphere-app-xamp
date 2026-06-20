<section id="pricing" class="py-16 bg-fiesphere-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-5">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-fiesphere-blue mb-4 leading-tight">Pilihan Paket Kursus</h2>
            <p class="text-slate-500 text-sm">Pilih paket yang paling sesuai dengan kebutuhan ya.</p>
        </div>

        <div class="overflow-hidden">
            @if($programs->isEmpty())
                <div class="py-20 text-center border-2 border-dashed border-slate-200 rounded-[40px]">
                    <p class="text-slate-400 italic">
                        Belum ada paket kursus yang tersedia.
                    </p>
                </div>
            @else
                <div id="pricing-carousel"
                    class="flex gap-10 overflow-x-auto pb-6 pt-4 snap-x snap-mandatory scroll-smooth px-8"
                    style="-ms-overflow-style: none; scrollbar-width: none;">

                    @foreach($programs as $plan)

                        @if($plan->is_featured)
                            <div class="snap-center shrink-0 w-80 relative overflow-hidden flex flex-col p-7 border-2 border-fiesphere-yellow bg-fiesphere-blue text-white rounded-2xl z-10 space-y-6">
                                <div class="absolute top-0 right-0 bg-fiesphere-yellow px-4 py-1 text-[12px] font-bold  tracking-widest text-fiesphere-blue">
                                    Rekomendasi
                                </div>

                                @if($plan->badge)
                                    <div class="absolute top-0 right-0 bg-fiesphere-yellow text-fiesphere-blue px-4 py-1 rounded-bl-2xl font-bold text-xs  tracking-wider">
                                        {{ $plan->badge }}
                                    </div>
                                @endif

                                <div class="flex items-center gap-2">
                                    <h4 class="text-md font-bold text-blue-200  tracking-widest">
                                        {{ $plan->title }}
                                    </h4>

                                    @if($plan->is_new)
                                        <span class="inline-flex items-center rounded-full bg-red-500 px-2 py-0.5 text-[12px] font-bold  tracking-wide text-white">
                                            Baru
                                        </span>
                                    @endif
                                </div>

                                <div class="flex flex-col">
                                    <span class="text-sm text-blue-200">Mulai dari</span>
                                    <div class="flex items-end gap-1">
                                        <span class="text-2xl font-extrabold whitespace-nowrap">
                                            Rp {{ number_format($plan->price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <ul class="flex-1 space-y-2.5 text-blue-100 text-sm">
                                    @foreach($plan->features as $feature)
                                        <li class="flex items-center gap-2.5">
                                            <i data-lucide="check" class="shrink-0 wrap-break-word text-fiesphere-yellow w-4 h-4"></i>
                                            {{ $feature }}
                                        </li>
                                    @endforeach
                                </ul>

                                <a href="https://docs.google.com/forms/d/e/1FAIpQLScSbiQ43tNwkA8DECnUS4TVWmedTiBVBrJcr-WaeieY4MfwjA/viewform?usp=send_form"
                                target="_blank"
                                class="block w-full text-center py-3 bg-fiesphere-yellow text-fiesphere-blue rounded-xl font-bold hover:brightness-110 transition-all  tracking-wider text-xs">
                                    Pilih Paket
                                </a>
                            </div>
                        @else
                            <div class="snap-center shrink-0 w-80 flex flex-col p-7 min-h-96 border border-slate-200 bg-white rounded-2xl space-y-6 hover:border-fiesphere-blue transition-all group">
                                <div class="flex items-center gap-2 mb-0">
                                    <h4 class="text-md font-bold text-slate-900  tracking-widest">
                                        {{ $plan->title }}
                                    </h4>

                                    @if($plan->is_new)
                                        <span class="inline-flex items-center rounded-full bg-red-500 px-2 py-0.5 text-[12px] font-bold  tracking-wide text-white">
                                            Baru
                                        </span>
                                    @endif
                                </div>

                                <div class="flex flex-col">
                                    <span class="text-sm text-fiesphere-blue ">Mulai dari</span>
                                    <div class="flex items-end gap-1">
                                        <span class="text-2xl font-extrabold whitespace-nowrap">
                                            Rp {{ number_format($plan->price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <ul class="flex-1 space-y-2.5 text-slate-600 text-sm">
                                    @foreach($plan->features as $feature)
                                        <li class="flex items-center gap-2.5">
                                            <i data-lucide="check" class="shrink-0 wrap-break-word text-fiesphere-blue w-4 h-4"></i>
                                            {{ $feature }}
                                        </li>
                                    @endforeach
                                </ul>

                                <a href="https://docs.google.com/forms/d/e/1FAIpQLScSbiQ43tNwkA8DECnUS4TVWmedTiBVBrJcr-WaeieY4MfwjA/viewform?usp=send_form"
                                target="_blank"
                                class="block w-full text-center py-3 border-2 border-fiesphere-blue text-fiesphere-blue rounded-xl font-bold text-xs group-hover:bg-fiesphere-blue group-hover:text-white transition-all">
                                    Pilih Paket
                                </a>
                            </div>
                        @endif

                    @endforeach

                </div>
            @endif
        </div>

            <div class="flex justify-center items-center gap-4">
                <button id="pricingPrev" class="bg-white p-4 rounded-full border border-slate-300 text-fiesphere-blue hover:bg-fiesphere-blue hover:text-white transition-all group">
                    <i data-lucide="chevron-left" class="group-hover:scale-110 transition-transform"></i>
                </button>
                <button id="pricingNext" class="bg-white p-4 rounded-full border border-slate-300 text-fiesphere-blue hover:bg-fiesphere-blue hover:text-white transition-all group">
                    <i data-lucide="chevron-right" class="group-hover:scale-110 transition-transform"></i>
                </button>
            </div>

            <!-- Note -->
            <div class="text-left max-w-4xl mx-auto p-6 text-blue-fiesphere">
                <h4 class="text-lg font-bold italic mb-3">
                    Note :
                </h4>

                <ul class="space-y-2 text-sm md:text-base list-disc pl-5">
                    <li>Harga sudah termasuk biaya administrasi.</li>
                    <li>
                        Apabila siswa ingin melanjutkan kelas, maka akan digabung dengan
                        kelas yang materinya lebih lanjut.
                    </li>
                    <li>
                        Pembayaran dapat dilakukan dengan DP 50% dan pelunasan saat
                        pertemuan pertama.
                    </li>
                    <li>
                        Khusus siswa yang ingin mencetak sertifikat dikenakan tambahan
                        biaya sebesar Rp 5.000.
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>
