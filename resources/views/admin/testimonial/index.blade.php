<x-layouts.admin title="Manajemen Testimoni">
    <div class="mb-10 flex items-end justify-between">
        <div class="space-y-1">
            <h3 class="text-md font-bold text-slate-400 ">Daftar Testimoni Fiesphere</h3>
        </div>
        <flux:button href="{{ route('admin.testimonial.create') }}" variant="primary" icon="plus" class="rounded-md font-black py-6">
            Tambah Testimoni Baru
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
    @if($testimonial->isEmpty())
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
                            Belum ada testimoni
                        </p>

                        <p class="text-sm text-slate-500 mt-1">
                            Silakan tambahkan terlebih dahulu
                        </p>

                    </div>
                </div>
            </div>
        </div>
    @else

    <div class="bg-white/5 border border-white/10 rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 border-white/10 text-[17px] font-black text-slate-400 ">
                        <th class="px-8 py-6">Nama Testimoni</th>
                        <th class="px-8 py-6">Kelas</th>
                        <th class="px-8 py-6">Pesan</th>
                        <th class="px-8 py-6">Rating</th>
                        <th class="px-8 py-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($testimonial as $item)
                        <tr class="hover:bg-white/2 transition-colors group">
                            <td class="px-8 py-6">
                                <span class="text-lg font-black text-white ">{{ $item->name }}</span>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-col">
                                    <span class="text-blue-400 font-black">{{ $item->class }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-md bg-white/5 border border-white/10 text-xs font-bold text-slate-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3 text-blue-500">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                    {{ Str::limit($item->message, 50) }}
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-1">
                                    @for($i = 1; $i <=5; $i++ )
                                        <svg 
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24"
                                            fill="currentColor"
                                            class="w-5 h-5 {{ $i <= $item->rating ? 'text-yellow-400' : 'text-slate-600' }}"
                                        >

                                            <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.005Z" clip-rule="evenodd" />
                                        </svg>
                                    @endfor
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('admin.testimonial.edit', $item->id) }}" class="p-3 bg-white/5 hover:bg-blue-600 text-slate-400 hover:text-white rounded-md transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                    </a>
                                    
                                    <flux:modal.trigger name="delete-testimonial-{{ $item->id }}">
                                        <button class="p-3 bg-white/5 hover:bg-red-600/20 text-red-400 hover:text-red-500 rounded-md transition-all">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </flux:modal.trigger>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Modals Loop --}}
    @foreach($testimonial as $item)
        <flux:modal name="delete-testimonial-{{ $item->id }}" class="max-w-sm rounded-md p-10 bg-[#0f172a] border border-white/10">
            <form action="{{ route('admin.testimonial.destroy', $item->id) }}" method="POST">
                @csrf @method('DELETE')
                <div class="text-center space-y-6">
                    <div class="mx-auto w-20 h-20 bg-red-500/10 rounded-md flex items-center justify-center border-4 border-red-500/20">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-10 text-red-500">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                    </div>
                    <div class="space-y-2">
                        <h4 class="font-black text-white ">Hapus Testimonial?</h4>
                        <p class="text-slate-400 text-sm leading-relaxed">Testimonial <span class="text-white font-bold">{{ $item->name }}</span> bakal dihapus permanen.</p>
                    </div>
                    <div class="flex flex-col gap-3">
                        <button type="submit" class="w-full py-4 bg-red-600 hover:bg-red-700 text-white rounded-md font-black text-xs border-0 transition-all">Hapus Sekarang</button>
                        <flux:modal.close><button type="button" class="w-full py-4 bg-white/5 text-slate-400 rounded-md font-bold text-xs hover:bg-white/10 transition-all">Batal</button></flux:modal.close>
                    </div>
                </div>
            </form>
        </flux:modal>
    @endforeach
</x-layouts.admin>