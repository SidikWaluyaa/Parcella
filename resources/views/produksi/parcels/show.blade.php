<x-app-layout>
    <div class="min-h-screen bg-[#FDFDFD] pb-12">
        <!-- Premium Header Area -->
        <div class="bg-white border-b border-gray-100 mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div class="flex items-center space-x-2 text-[#C62828] mb-2">
                            <span class="h-1 w-10 bg-[#C62828] rounded-full"></span>
                            <span class="text-xs font-black uppercase tracking-[0.3em]">Spesifikasi Teknis</span>
                        </div>
                        <h2 class="text-5xl font-black text-gray-900 tracking-tight">
                            Detail <span class="text-[#C62828]">Parcel</span>
                        </h2>
                        <div class="flex items-center mt-3 space-x-3">
                            <span class="bg-gray-900 text-white px-3 py-1 rounded-xl text-[10px] font-black tracking-widest uppercase shadow-lg shadow-gray-200">#{{ $parcel->code }}</span>
                            <p class="text-gray-500 text-sm font-medium italic">Spesifikasi teknis dan komposisi bahan baku.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('produksi.parcels.index') }}" class="bg-white text-gray-500 border border-gray-200 px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all hover:bg-gray-50 shadow-sm flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            KEMBALI
                        </a>
                        <a href="{{ route('produksi.parcels.edit', $parcel) }}" class="bg-[#C62828] text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-red-100 flex items-center hover:bg-[#B71C1C] active:scale-[0.98]">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            EDIT PRODUK
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <!-- Parcel Information -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-100 border border-red-50 p-10 h-full relative overflow-hidden">
                        <div class="relative z-10">
                            <h3 class="text-xl font-black text-gray-900 tracking-tight mb-8 uppercase text-xs tracking-[0.3em] text-center border-b border-gray-100 pb-6">Informasi Produk</h3>
                            <dl class="space-y-8">
                                <div>
                                    <dt class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Nama Parcel</dt>
                                    <dd class="text-2xl font-black text-gray-900 tracking-tight leading-tight">{{ $parcel->name }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Harga Jual Unit</dt>
                                    <dd class="text-3xl font-black text-[#C62828] tracking-tighter">Rp {{ number_format($parcel->selling_price, 0, ',', '.') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Deskripsi Katalog</dt>
                                    <dd class="text-sm text-gray-600 leading-relaxed italic bg-gray-50/50 p-6 rounded-2xl border border-dashed border-gray-200">
                                        {{ $parcel->description ?? 'Tidak ada deskripsi tambahan untuk produk ini.' }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-3">Status Produk</dt>
                                    <dd>
                                        @if($parcel->is_active)
                                            <span class="inline-flex items-center px-6 py-2 rounded-2xl text-[10px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-700 border border-emerald-100 shadow-sm">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2"></span>
                                                AKTIF DI SISTEM
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-6 py-2 rounded-2xl text-[10px] font-black uppercase tracking-widest bg-red-50 text-[#C62828] border border-red-100 shadow-sm">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-2"></span>
                                                NONAKTIF
                                            </span>
                                        @endif
                                    </dd>
                                </div>
                            </dl>
                        </div>
                        <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-red-50/30 rounded-full blur-3xl"></div>
                    </div>
                </div>

                <!-- Bill of Materials (BOM) -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-100 border border-red-50 p-10 h-full">
                        <div class="flex items-center justify-between mb-8 border-b border-gray-100 pb-6">
                            <h3 class="text-xl font-black text-gray-900 tracking-tight uppercase text-xs tracking-[0.3em]">Bill of Materials (BOM)</h3>
                            <span class="px-5 py-2 bg-gray-900 text-white rounded-xl text-[10px] font-black tracking-widest uppercase shadow-lg shadow-gray-200">
                                {{ $parcel->parcelItems->count() }} Komponen
                            </span>
                        </div>
                        
                        <div class="overflow-hidden rounded-[2rem] border border-gray-100 shadow-sm">
                            <table class="w-full text-left">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Identitas Item</th>
                                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Kuantitas / Parcel</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach($parcel->parcelItems as $item)
                                    <tr class="group hover:bg-red-50/30 transition-all">
                                        <td class="px-8 py-6">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center mr-4 group-hover:bg-white border border-transparent group-hover:border-red-100 transition-all shadow-sm">
                                                    <svg class="w-5 h-5 text-gray-300 group-hover:text-[#C62828]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                                </div>
                                                <div class="flex flex-col">
                                                    <span class="text-[10px] font-black text-gray-400 font-mono tracking-tighter uppercase mb-1">{{ $item->item->code }}</span>
                                                    <span class="text-sm font-black text-gray-900 tracking-tight group-hover:text-[#C62828] transition-colors">{{ $item->item->name }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6 text-center">
                                            <span class="inline-flex items-center px-5 py-2 bg-gray-100 text-gray-900 border border-gray-200 rounded-xl text-xs font-black tracking-widest shadow-inner">
                                                {{ $item->quantity }} {{ $item->item->unit }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-10 p-8 bg-gray-50 rounded-[2rem] border border-dashed border-gray-200">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-[#C62828] shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <p class="text-xs font-medium text-gray-500 leading-relaxed italic">"BOM ini digunakan sebagai acuan pemotongan stok otomatis saat pesanan produksi diselesaikan. Pastikan rasio komponen sudah sesuai dengan standar perakitan."</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
