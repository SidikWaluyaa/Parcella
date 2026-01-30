<x-app-layout>
    <div class="min-h-screen bg-[#FDFDFD] pb-12">
        <!-- Premium Header Area -->
        <div class="bg-white border-b border-gray-100 mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center space-x-2 text-[#C62828] mb-1">
                            <span class="h-1 w-8 bg-[#C62828] rounded-full"></span>
                            <span class="text-xs font-black uppercase tracking-widest">Pengadaan Otomatis</span>
                        </div>
                        <h2 class="text-4xl font-black text-gray-900 tracking-tight">
                            Auto <span class="text-[#C62828]">Purchase Order</span>
                        </h2>
                        <p class="text-gray-500 text-sm mt-1 font-medium">Sistem deteksi stok rendah yang menyarankan pembelian otomatis.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-100 p-6 rounded-[2rem] flex items-center space-x-4 shadow-sm shadow-emerald-50">
                    <div class="w-12 h-12 bg-emerald-500 rounded-2xl flex items-center justify-center flex-shrink-0 text-white shadow-lg shadow-emerald-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-lg font-black text-emerald-900 leading-tight">Berhasil!</h4>
                        <p class="text-emerald-600 font-bold text-sm">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                @if($purchaseOrders->isEmpty())
                <div class="p-20 text-center">
                    <div class="max-w-xs mx-auto">
                        <div class="w-20 h-20 bg-gray-50 rounded-[2rem] flex items-center justify-center mx-auto mb-6 text-gray-200">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h4 class="text-lg font-black text-gray-900 mb-1">Stok Aman</h4>
                        <p class="text-sm text-gray-400">Tidak ada item yang berada di bawah limit minimum saat ini.</p>
                    </div>
                </div>
                @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-50 bg-gray-50/50">
                                <th class="px-8 py-6">NAMA BARANG</th>
                                <th class="px-8 py-6">KONDISI STOK</th>
                                <th class="px-8 py-6">USULAN ORDER</th>
                                <th class="px-8 py-6">ESTIMASI BIAYA</th>
                                <th class="px-8 py-6 text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($purchaseOrders as $po)
                            <tr class="group hover:bg-gray-50/50 transition-colors">
                                <td class="px-8 py-6">
                                    <p class="font-black text-gray-900 leading-none mb-1">{{ $po->item->name }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $po->item->code }}</p>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-black text-[#C62828] mb-1">
                                            {{ $po->item->stockBalance?->quantity ?? 0 }} {{ $po->item->unit }}
                                        </span>
                                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Min: {{ $po->item->minimum_stock }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-2xl font-black text-gray-900 tracking-tighter">{{ number_format($po->quantity_suggested, 0, ',', '.') }}</span>
                                        <span class="text-[10px] font-bold text-gray-400 uppercase italic leading-none">{{ $po->item->unit }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="text-sm font-black text-gray-900">Rp {{ number_format($po->item->purchase_price * $po->quantity_suggested, 0, ',', '.') }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">@ Rp {{ number_format($po->item->purchase_price, 0, ',', '.') }}</p>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center justify-end space-x-3">
                                        <form action="{{ route('gudang.auto-purchase.approve', $po) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-[#C62828] hover:bg-[#B71C1C] text-white text-[10px] font-black py-3 px-6 rounded-xl uppercase tracking-widest shadow-lg shadow-red-100 transition-all active:scale-[0.95]" onclick="return confirm('Setujui pembelian ini?')">
                                                SETUJUI
                                            </button>
                                        </form>
                                        <form action="{{ route('gudang.auto-purchase.destroy', $po) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-400 hover:text-[#C62828] transition-colors p-2" onclick="return confirm('Batalkan draf PO ini?')">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-8 border-t border-gray-50">
                    {{ $purchaseOrders->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
