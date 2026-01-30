<x-app-layout>
    <div class="min-h-screen bg-[#FDFDFD] pb-12">
        <!-- Premium Header Area -->
        <div class="bg-white border-b border-gray-100 mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center space-x-2 text-[#C62828] mb-1">
                            <span class="h-1 w-8 bg-[#C62828] rounded-full"></span>
                            <span class="text-xs font-black uppercase tracking-widest">Permintaan Stok</span>
                        </div>
                        <h2 class="text-4xl font-black text-gray-900 tracking-tight">
                            Permintaan <span class="text-[#C62828]">Tertunda</span>
                        </h2>
                        <p class="text-gray-500 text-sm mt-1 font-medium">Daftar pesanan dari produksi yang menunggu alokasi stok gudang.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                @if($orders->isEmpty())
                <div class="p-20 text-center">
                    <div class="max-w-xs mx-auto">
                        <div class="w-20 h-20 bg-gray-50 rounded-[2rem] flex items-center justify-center mx-auto mb-6 text-gray-200">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h4 class="text-lg font-black text-gray-900 mb-1">Semua Beres!</h4>
                        <p class="text-sm text-gray-400">Tidak ada permintaan stok yang tertunda saat ini.</p>
                    </div>
                </div>
                @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-50 bg-gray-50/50">
                                <th class="px-8 py-6">NOMOR PESANAN</th>
                                <th class="px-8 py-6">DETAIL PARCEL</th>
                                <th class="px-8 py-6">KUANTITAS</th>
                                <th class="px-8 py-6">PEMINTA / TANGGAL</th>
                                <th class="px-8 py-6 text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($orders as $order)
                            <tr class="group hover:bg-gray-50/50 transition-colors">
                                <td class="px-8 py-6">
                                    <span class="text-sm font-black text-blue-600 font-mono tracking-tighter">{{ $order->order_number }}</span>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="font-black text-gray-900 leading-none mb-1">{{ $order->parcel->name }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ count($order->parcel->parcelItems) }} Material di dalamnya</p>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-2xl font-black text-gray-900 leading-none">{{ $order->quantity }}</span>
                                        <span class="text-[10px] font-bold text-gray-400 uppercase italic">Set</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="text-xs font-bold text-gray-900 mb-1">{{ $order->requestedBy->name }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <form action="{{ route('gudang.orders.approve', $order) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-[#C62828] hover:bg-[#B71C1C] text-white text-[10px] font-black py-3 px-8 rounded-xl uppercase tracking-widest shadow-lg shadow-red-100 transition-all active:scale-[0.95]" onclick="return confirm('Setujui dan keluarkan stok untuk pesanan ini?')">
                                            SETUJUI & KELUARKAN
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-8 border-t border-gray-50">
                    {{ $orders->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
