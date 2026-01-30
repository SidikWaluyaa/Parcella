<x-app-layout>
    <div class="min-h-screen bg-[#FDFDFD] pb-12">
        <!-- Premium Header Area -->
        <div class="bg-white border-b border-gray-100 mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div class="flex items-center space-x-2 text-[#C62828] mb-2">
                            <span class="h-1 w-10 bg-[#C62828] rounded-full"></span>
                            <span class="text-xs font-black uppercase tracking-[0.3em]">Katalog Produk</span>
                        </div>
                        <h2 class="text-5xl font-black text-gray-900 tracking-tight">
                            Master <span class="text-[#C62828]">Parcel</span>
                        </h2>
                        <p class="text-gray-500 text-sm mt-2 font-medium">Katalog paket parcel Bos yang siap diproduksi.</p>
                    </div>
                    <div>
                        <a href="{{ route('produksi.parcels.create') }}" class="bg-[#C62828] text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-red-100 flex items-center hover:bg-[#B71C1C] active:scale-[0.98]">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                            BUAT PAKET BARU
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Alert Session Success -->
            @if (session('success'))
                <div class="mb-8 bg-emerald-50 border border-emerald-100 p-6 rounded-[2rem] flex items-center shadow-sm shadow-emerald-50">
                    <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span class="text-sm font-black text-emerald-800 uppercase tracking-tight">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-100 border border-red-50 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Kode & Nama Parcel</th>
                                <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Bahan Baku (BOM)</th>
                                <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Harga Jual</th>
                                <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Status</th>
                                <th class="px-8 py-6"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($parcels as $parcel)
                            <tr class="hover:bg-red-50/30 transition-all group">
                                <td class="px-8 py-8 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 rounded-2xl bg-gray-50 flex items-center justify-center mr-4 group-hover:bg-white transition-colors border border-transparent group-hover:border-red-100 shadow-sm">
                                            <svg class="w-6 h-6 text-gray-300 group-hover:text-[#C62828]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[10px] font-black text-[#C62828] font-mono tracking-tighter uppercase">{{ $parcel->code }}</span>
                                            <span class="text-sm font-black text-gray-900 group-hover:text-[#C62828] transition-colors tracking-tight">{{ $parcel->name }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-8">
                                    <div class="flex items-center space-x-2">
                                        <span class="px-3 py-1 bg-gray-100 text-gray-700 text-[10px] font-black rounded-lg border border-gray-200">
                                            {{ $parcel->parcel_items_count }} Komponen
                                        </span>
                                    </div>
                                </td>
                                <td class="px-8 py-8 whitespace-nowrap">
                                    <span class="text-sm font-black text-gray-900 tracking-tight">
                                        Rp {{ number_format($parcel->selling_price, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-8 py-8">
                                    @if($parcel->is_active)
                                        <span class="inline-flex items-center px-4 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            AKTIF
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-4 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest bg-red-50 text-[#C62828] border border-red-100">
                                            NON-AKTIF
                                        </span>
                                    @endif
                                </td>
                                <td class="px-8 py-8 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end space-x-3">
                                        <a href="{{ route('produksi.parcels.show', $parcel) }}" class="inline-flex items-center px-5 py-2.5 bg-gray-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-[#C62828] transition-all transform hover:-translate-y-0.5 shadow-lg shadow-gray-200">
                                            DETIL
                                        </a>
                                        <a href="{{ route('produksi.parcels.edit', $parcel) }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-200 text-gray-500 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-gray-50 transition-all shadow-sm">
                                            EDIT
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-8 py-24 text-center">
                                    <div class="flex flex-col items-center max-w-xs mx-auto">
                                        <div class="w-24 h-24 bg-gray-50 rounded-[2.5rem] flex items-center justify-center mb-6">
                                            <svg class="w-12 h-12 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                        </div>
                                        <h4 class="text-gray-900 font-black tracking-tight mb-2 uppercase text-xs tracking-[0.2em]">Katalog Kosong</h4>
                                        <p class="text-gray-400 text-sm font-medium leading-relaxed italic">Belum ada master parcel yang dibuat.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
