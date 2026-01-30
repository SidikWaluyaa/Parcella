<x-app-layout>
    <div class="min-h-screen bg-[#FDFDFD] pb-12">
        <!-- Premium Header Area -->
        <div class="bg-white border-b border-gray-100 mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center space-x-2 text-[#C62828] mb-1">
                            <span class="h-1 w-8 bg-[#C62828] rounded-full"></span>
                            <span class="text-xs font-black uppercase tracking-widest">Buku Besar Stok</span>
                        </div>
                        <h2 class="text-4xl font-black text-gray-900 tracking-tight">
                            Riwayat <span class="text-[#C62828]">Stok</span>
                        </h2>
                        <p class="text-gray-500 text-sm mt-1 font-medium">Log transaksi mutasi barang masuk, keluar, dan penyesuaian.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('gudang.stock-in.create') }}" class="bg-[#C62828] text-white px-6 py-3 rounded-2xl font-bold text-sm transition-all shadow-lg shadow-red-100 flex items-center hover:bg-[#B71C1C]">
                            Stok Masuk
                        </a>
                        <a href="{{ route('gudang.stock-adjustment.create') }}" class="bg-white border-2 border-gray-100 text-gray-600 px-6 py-3 rounded-2xl font-bold text-sm transition-all flex items-center hover:border-[#C62828] hover:text-[#C62828]">
                            Penyesuaian
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-50 bg-gray-50/50">
                                <th class="px-8 py-6">WAKTU TERJADI</th>
                                <th class="px-8 py-6">NAMA BARANG</th>
                                <th class="px-8 py-6">TIPE MUTASI</th>
                                <th class="px-8 py-6 text-right">JUMLAH</th>
                                <th class="px-8 py-6 text-right">SALDO AKHIR</th>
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
                                    @php
                                        $type = $trx->transaction_type;
                                        $color = match(true) {
                                            $type === \App\Enums\StockTransactionTypeEnum::PURCHASE => 'emerald',
                                            $type === \App\Enums\StockTransactionTypeEnum::PRODUCTION_USE => 'orange',
                                            $type === \App\Enums\StockTransactionTypeEnum::ADJUSTMENT => 'blue',
                                            default => 'gray'
                                        };
                                    @endphp
                                    <span class="text-[10px] font-black bg-{{ $color }}-50 text-{{ $color }}-600 px-3 py-1.5 rounded-lg uppercase tracking-tight">
                                        {{ $type->label() }}
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <span class="text-lg font-black {{ $trx->quantity > 0 ? 'text-emerald-600' : 'text-[#C62828]' }}">
                                        {{ $trx->quantity > 0 ? '+' : '' }}{{ number_format($trx->quantity, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[10px] font-bold text-gray-300 uppercase italic">{{ $trx->item->unit }}</span>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <p class="text-sm font-black text-gray-900">{{ number_format($trx->balance_after, 0, ',', '.') }}</p>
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
                                <td colspan="6" class="px-8 py-20 text-center">
                                    <div class="max-w-xs mx-auto">
                                        <div class="w-20 h-20 bg-gray-50 rounded-[2rem] flex items-center justify-center mx-auto mb-6">
                                            <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </div>
                                        <h4 class="text-lg font-black text-gray-900 mb-1">Riwayat Kosong</h4>
                                        <p class="text-sm text-gray-400">Semua aktivitas stok akan tercatat di sini secara otomatis.</p>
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
