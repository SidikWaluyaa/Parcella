<x-app-layout>
    <div class="min-h-screen bg-[#FDFDFD] pb-12">
        <!-- Premium Header Area -->
        <div class="bg-white border-b border-gray-100 mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center space-x-2 text-[#C62828] mb-1">
                            <span class="h-1 w-8 bg-[#C62828] rounded-full"></span>
                            <span class="text-xs font-black uppercase tracking-widest">Logistik Masuk</span>
                        </div>
                        <h2 class="text-4xl font-black text-gray-900 tracking-tight">
                            Stok <span class="text-[#C62828]">Masuk</span>
                        </h2>
                        <p class="text-gray-500 text-sm mt-1 font-medium">Rekapitulasi pencatatan barang masuk (pembelian) terbaru.</p>
                    </div>
                    <a href="{{ route('gudang.stock-in.create') }}" class="bg-[#C62828] text-white px-8 py-4 rounded-2xl font-black text-sm uppercase tracking-[0.2em] transition-all shadow-xl shadow-red-100 flex items-center hover:bg-[#B71C1C] active:scale-[0.98]">
                        + CATAT PEMBELIAN
                    </a>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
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
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-50 bg-gray-50/50">
                                <th class="px-8 py-6">WAKTU MASUK</th>
                                <th class="px-8 py-6">IDENTITAS BARANG</th>
                                <th class="px-8 py-6">QTY MASUK</th>
                                <th class="px-8 py-6">STOK AKHIR</th>
                                <th class="px-8 py-6">OPERATOR / CATATAN</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($transactions as $trx)
                            <tr class="group hover:bg-gray-50/50 transition-colors">
                                <td class="px-8 py-6">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-black text-gray-900">{{ $trx->created_at->format('d/m/Y') }}</span>
                                        <span class="text-[10px] font-bold text-gray-400">{{ $trx->created_at->format('H:i') }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="font-black text-gray-900 leading-none mb-1">{{ $trx->item->name }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $trx->item->code }}</p>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="text-xl font-black text-emerald-600 tracking-tight">
                                        +{{ number_format($trx->quantity, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[10px] font-bold text-gray-300 uppercase italic leading-none block">{{ $trx->item->unit }}</span>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="text-sm font-black text-gray-900">{{ number_format($trx->balance_after, 0, ',', '.') }}</p>
                                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-tighter italic">Saldo Real-time</span>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="text-xs font-bold text-gray-600 mb-1">
                                        {{ $trx->createdBy->name ?? 'System' }}
                                    </p>
                                    <p class="text-[11px] text-gray-400 italic line-clamp-1 group-hover:line-clamp-none transition-all">
                                        {{ $trx->notes ?? '-' }}
                                    </p>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-8 py-20 text-center">
                                    <div class="max-w-xs mx-auto">
                                        <div class="w-20 h-20 bg-gray-50 rounded-[2rem] flex items-center justify-center mx-auto mb-6 text-gray-200">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                        </div>
                                        <h4 class="text-lg font-black text-gray-900 mb-1">Belum Ada Pembelian</h4>
                                        <p class="text-sm text-gray-400">Semua barang yang masuk lewat form pencatatan akan tampil di sini.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
