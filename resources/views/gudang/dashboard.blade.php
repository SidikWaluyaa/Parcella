<x-app-layout>
    <div class="min-h-screen bg-[#FDFDFD] pb-12">
        <!-- Premium Header Area -->
        <div class="bg-white border-b border-gray-100 mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center space-x-2 text-[#C62828] mb-1">
                            <span class="h-1 w-8 bg-[#C62828] rounded-full"></span>
                            <span class="text-xs font-black uppercase tracking-widest">Unit Operasional</span>
                        </div>
                        <h2 class="text-4xl font-black text-gray-900 tracking-tight">
                            Dasbor <span class="text-[#C62828]">Gudang</span>
                        </h2>
                        <p class="text-gray-500 text-sm mt-1 font-medium">Monitoring stok barang, masa kadaluarsa, dan logistik produksi.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('gudang.stock-in.create') }}" class="group bg-[#C62828] hover:bg-[#B71C1C] text-white px-6 py-3 rounded-2xl font-bold text-sm transition-all shadow-lg shadow-red-100 flex items-center">
                            <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                            Stok Masuk
                        </a>
                        <a href="{{ route('gudang.stock-adjustment.create') }}" class="bg-white border-2 border-gray-100 hover:border-[#C62828] hover:text-[#C62828] text-gray-600 px-6 py-3 rounded-2xl font-bold text-sm transition-all flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            Penyesuaian
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Red Intense Stats for Alerts -->
                <div class="bg-[#C62828] rounded-[2rem] p-8 text-white relative overflow-hidden shadow-2xl shadow-red-200">
                    <div class="relative z-10">
                        <p class="text-red-100 text-xs font-black uppercase tracking-widest mb-2">Perlu Restock</p>
                        <h3 class="text-5xl font-black mb-1">{{ $lowStockItems->count() }}</h3>
                        <p class="text-sm font-medium text-red-50/80">Barang di bawah batas minimum</p>
                    </div>
                    <svg class="absolute -right-4 -bottom-4 w-32 h-32 text-red-700/30 rotate-12" fill="currentColor" viewBox="0 0 24 24"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                </div>

                <!-- Expiring Warning -->
                <div class="bg-white rounded-[2rem] p-8 border-2 border-orange-50 relative overflow-hidden shadow-sm">
                    <p class="text-orange-500 text-xs font-black uppercase tracking-widest mb-2">Kadaluarsa</p>
                    <h3 class="text-5xl font-black text-gray-900 mb-1">{{ $expiringBatches->count() }}</h3>
                    <p class="text-sm font-medium text-gray-400">Batch mendekati tanggal kadaluarsa</p>
                    <div class="absolute top-8 right-8 w-12 h-12 bg-orange-50 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <!-- Regular Stats -->
                <div class="bg-white rounded-[2rem] p-8 border border-gray-100 relative overflow-hidden shadow-sm">
                    <p class="text-gray-400 text-xs font-black uppercase tracking-widest mb-2">Total Barang</p>
                    <h3 class="text-5xl font-black text-gray-900 mb-1">{{ \App\Models\Item::count() }}</h3>
                    <p class="text-sm font-medium text-gray-400">Barang terdaftar di sistem</p>
                    <div class="absolute top-8 right-8 w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Content Grid: Requests and Inventory Alerts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left: Pending Stock Requests -->
                <div class="flex flex-col gap-6">
                    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-8 border-b border-gray-50 flex justify-between items-center bg-[#C62828]/[0.02]">
                            <div>
                                <h3 class="text-xl font-black text-gray-900 tracking-tight">Permintaan Stok</h3>
                                <p class="text-xs text-[#C62828] font-bold uppercase tracking-tighter mt-0.5">Menunggu Persetujuan Produksi</p>
                            </div>
                            <a href="{{ route('gudang.orders.pending') }}" class="text-[10px] font-black bg-white border border-gray-100 px-4 py-2 rounded-xl text-gray-500 hover:text-[#C62828] hover:border-[#C62828] transition-all shadow-sm">LIHAT SEMUA</a>
                        </div>
                        <div class="p-2">
                            @forelse($pendingOrders as $order)
                            <div class="p-6 hover:bg-gray-50 transition-colors rounded-[2rem]">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-black text-[#C62828] bg-red-50 px-3 py-1 rounded-full">{{ $order->order_number }}</span>
                                    <span class="text-xs font-bold text-gray-400 italic">Oleh {{ $order->requestedBy->name }}</span>
                                </div>
                                <h4 class="font-black text-gray-900 text-lg mb-4">{{ $order->parcel->name }}</h4>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Jumlah Dibutuhkan</p>
                                        <p class="text-2xl font-black text-gray-900">{{ $order->quantity }} <span class="text-sm font-bold text-gray-400 capitalize">Box/Unit</span></p>
                                    </div>
                                    <form action="{{ route('gudang.orders.approve', $order) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-[#C62828] hover:bg-[#B71C1C] text-white px-6 py-3 rounded-2xl font-black text-[11px] uppercase tracking-widest transition-all shadow-md active:scale-95" onclick="return confirm('Proses stok untuk pesanan ini?')">PROSES STOK</button>
                                    </form>
                                </div>
                            </div>
                            @if(!$loop->last) <hr class="mx-6 border-gray-50"> @endif
                            @empty
                            <div class="p-12 text-center text-gray-400">
                                <svg class="w-16 h-16 mx-auto mb-4 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                <p class="text-sm font-bold uppercase tracking-widest">Belum ada antrean</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Right: High Alerts -->
                <div class="flex flex-col gap-8">
                    <!-- Low Stock Detail -->
                    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-8 border-b border-gray-50 bg-[#C62828] text-white">
                            <h3 class="text-xl font-black tracking-tight">Kritikal: Stok Menipis</h3>
                            <p class="text-xs text-red-200 font-bold uppercase tracking-widest mt-0.5">Segera lakukan pembelian stok</p>
                        </div>
                        <div class="p-0">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50">
                                            <th class="px-8 py-5">Barang</th>
                                            <th class="px-8 py-5">Stok</th>
                                            <th class="px-8 py-5 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        @foreach($lowStockItems as $item)
                                        <tr class="group hover:bg-gray-50 transition-colors">
                                            <td class="px-8 py-5">
                                                <p class="font-bold text-gray-900">{{ $item->name }}</p>
                                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">{{ $item->code }}</p>
                                            </td>
                                            <td class="px-8 py-5">
                                                <p class="text-lg font-black text-[#C62828]">{{ $item->stockBalance?->quantity ?? 0 }}</p>
                                                <p class="text-[10px] font-bold text-gray-300 uppercase">Limit: {{ $item->minimum_stock }}</p>
                                            </td>
                                            <td class="px-8 py-5 text-right">
                                                <a href="{{ route('gudang.stock-in.create', ['item_id' => $item->id]) }}" class="text-[#C62828] opacity-0 group-hover:opacity-100 transition-opacity">
                                                    <svg class="w-6 h-6 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Expiring Detail -->
                    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-8 border-b border-gray-50">
                            <h3 class="text-xl font-black text-gray-900 tracking-tight">Batch Kadaluarsa</h3>
                            <p class="text-xs text-orange-500 font-bold uppercase tracking-widest mt-0.5">Monitoring Tanggal Kadaluarsa</p>
                        </div>
                        <div class="p-0">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50">
                                            <th class="px-8 py-5">Item / Batch</th>
                                            <th class="px-8 py-5">Tgl Kadaluarsa</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        @foreach($expiringBatches as $batch)
                                        <tr class="hover:bg-orange-50/30 transition-colors">
                                            <td class="px-8 py-5">
                                                <p class="font-bold text-gray-900">{{ $batch->item->name }}</p>
                                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">{{ $batch->batch_number }}</p>
                                            </td>
                                            <td class="px-8 py-5">
                                                <p class="font-black text-orange-600">{{ $batch->expiry_date->format('d M Y') }}</p>
                                                <p class="text-[10px] font-bold text-orange-400 uppercase">{{ $batch->expiry_date->diffForHumans() }}</p>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
