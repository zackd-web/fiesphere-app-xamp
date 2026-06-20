<x-layouts.admin title="Fasilitas">
    {{-- Header Section --}}
    <div class="mb-10 flex items-end justify-between">
        <div class="space-y-1">
            <h3 class="text-md font-bold text-slate-400 ">Manajemen Foto Fasilitas Fiesphere</h3>
        </div>
        <flux:button href="{{ route('admin.facility.create') }}" variant="primary" icon="plus" class="rounded-md shadow-xl shadow-blue-500/20 font-black py-6">
            Tambah Foto Baru
        </flux:button>
    </div>

        @if (session('success'))
            <div id="toast-success" class="mb-6 flex items-center gap-3 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 p-4 rounded-xl text-sm animate-in fade-in slide-in-from-top-4 duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                
                <span class="flex-1 font-medium">{{ session('success') }}</span>
                
                <button type="button" onclick="document.getElementById('toast-success').remove()" class="p-1 hover:bg-emerald-500/10 rounded-lg transition-colors text-emerald-500 hover:text-emerald-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <script>
                setTimeout(() => {
                    const toast = document.getElementById('toast-success');
                    if(toast) {
                        toast.classList.add('opacity-0', 'translate-y-[-10px]', 'transition-all', 'duration-500');
                        setTimeout(() => toast.remove(), 500);
                    }
                }, 4000);
            </script>
        @endif

        {{-- Empty State Logic --}}
        @if($facilities->isEmpty())
            <div class="col-span-full">
                <div class="rounded-md border border-dashed border-white/10 bg-white/5 py-20 text-center">
                    <div class="flex flex-col items-center justify-center text-slate-400">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            class="w-14 h-14 mb-4 opacity-50">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 6l12 12M6 18L18 6" />
                        </svg>

                        <p class="font-semibold text-base">
                            Belum ada foto Fasilitas
                        </p>

                        <p class="text-sm text-slate-500 mt-1">
                            Silakan tambahkan terlebih dahulu
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @else

    {{-- Grid Fasilitas --}}
    <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($facilities as $item)
            <div class="group bg-white/5 border border-white/10 rounded-md overflow-hidden">
                
                {{-- Image Area --}}
                <div class="relative aspect-4/3 overflow-hidden">
                    <img src="{{ asset('storage/' . $item->image_path) }}" class="h-full w-full object-cover">
                    <div class="absolute inset-0 bg-linear-to-t from-[#0f172a] via-transparent to-transparent"></div>
                    <div class="absolute top-6 right-6">
                        <span class="rounded-md border border-white/20 bg-blue-600/40 px-4 py-1.5 text-[10px] font-black tracking-widest text-white backdrop-blur-md  shadow-lg">Aktif</span>
                    </div>
                </div>

                {{-- Content Area --}}
                <div class="p-8">
                    <h4 class="mb-6 text-lg font-black text-white  tracking-tight truncate">{{ $item->title }}</h4>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.facility.edit', $item->id) }}" 
                           class="flex-1 rounded-md bg-white/5 hover:bg-blue-600 text-white text-center font-bold py-4 text-xs  tracking-widest transition-all">
                            Edit Data
                        </a>

                        {{-- TRIGGER MODAL HAPUS --}}
                        <flux:modal.trigger name="delete-facilities-{{ $item->id }}">
                            <button class="p-4 bg-white/5 text-red-400 hover:bg-red-500 hover:text-white rounded-md transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0"
                                </svg>
                            </button>
                        </flux:modal.trigger>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @endif

    {{-- MODAL SECTION — Berada di luar grid agar tidak merusak layout --}}
    @foreach($facilities as $item)
        <flux:modal name="delete-facilities-{{ $item->id }}" class="max-w-sm bg-[#0f172a] border border-white/10 rounded-md p-8 shadow-2xl">
            <form action="{{ route('admin.facility.destroy', $item->id) }}" method="POST">
                @csrf
                @method('DELETE')
                
                <div class="text-center space-y-6">
                    {{-- Ikon Peringatan --}}
                    <div class="mx-auto w-20 h-20 rounded-md bg-red-500/10 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-10 text-red-500"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
                    </div>

                    <div class="space-y-2">
                        <h4 class="text-xl font-black text-white  tracking-tight">Hapus Foto Fasilitas?</h4>
                        <p class="text-sm text-slate-400">Foto Fasilitas <span class="text-white font-bold">"{{ $item->title }}"</span> akan dihapus permanen dari sistem.</p>
                    </div>

                    <div class="flex flex-col gap-3 pt-4">
                        <button type="submit" class="w-full py-4 bg-red-600 hover:bg-red-700 text-white rounded-md font-black text-xs  tracking-widest transition-all shadow-xl shadow-red-500/20">
                            Konfirmasi Hapus
                        </button>
                        <flux:modal.close>
                            <button type="button" class="w-full py-4 text-slate-500 hover:text-white font-bold text-xs  tracking-widest transition-colors">
                                Batalkan
                            </button>
                        </flux:modal.close>
                    </div>
                </div>
            </form>
        </flux:modal>
    @endforeach
</x-layouts.admin>