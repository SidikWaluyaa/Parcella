<x-app-layout>
    <div class="min-h-screen bg-[#FDFDFD] pb-12">
        <!-- Premium Header Area -->
        <div class="bg-white border-b border-gray-100 mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center space-x-2 text-[#C62828] mb-1">
                            <span class="h-1 w-8 bg-[#C62828] rounded-full"></span>
                            <span class="text-xs font-black uppercase tracking-widest">Manajemen Inventaris</span>
                        </div>
                        <h2 class="text-4xl font-black text-gray-900 tracking-tight">
                            Master <span class="text-[#C62828]">Barang</span>
                        </h2>
                        <p class="text-gray-500 text-sm mt-1 font-medium">Katalog barang produksi, bahan baku, dan monitoring stok global.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('gudang.items.create') }}" class="group bg-[#C62828] hover:bg-[#B71C1C] text-white px-8 py-3 rounded-2xl font-bold text-sm transition-all shadow-lg shadow-red-100 flex items-center">
                            <svg class="w-5 h-5 mr-2 group-hover:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                            TAMBAH BARANG
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-100 p-6 rounded-[2rem] flex items-center space-x-4 animate-in fade-in slide-in-from-top-4 duration-500">
                <div class="bg-emerald-500 text-white p-2 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <p class="text-emerald-800 font-bold">{{ session('success') }}</p>
            </div>
            @endif

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-50 bg-gray-50/50">
                                <th class="px-8 py-6">IDENTITAS BARANG</th>
                                <th class="px-8 py-6">SATUAN</th>
                                <th class="px-8 py-6">STATUS STOK</th>
                                <th class="px-8 py-6">VALUASI BEP</th>
                                <th class="px-8 py-6 text-right">OPERASI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($items as $item)
                            <tr class="group hover:bg-gray-50/50 transition-colors">
                                <td class="px-8 py-6">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-[#C62828] font-black group-hover:bg-[#C62828] group-hover:text-white transition-all">
                                            {{ substr($item->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="text-base font-black text-gray-900 leading-none mb-1">{{ $item->name }}</p>
                                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $item->code }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="text-xs font-black text-gray-500 bg-gray-100 px-3 py-1.5 rounded-lg uppercase tracking-tighter">{{ $item->unit }}</span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex flex-col">
                                        @php $qty = $item->stockBalance?->quantity ?? 0; @endphp
                                        <span class="text-xl font-black {{ $qty <= $item->minimum_stock ? 'text-[#C62828]' : 'text-gray-900' }}">
                                            {{ number_format($qty, 0, ',', '.') }}
                                        </span>
                                        <span class="text-[10px] font-bold text-gray-400 uppercase">Min. {{ $item->minimum_stock }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex flex-col text-sm">
                                        <span class="font-black text-gray-900">Rp {{ number_format($item->purchase_price, 0, ',', '.') }}</span>
                                        <span class="text-[10px] font-bold text-gray-400 uppercase">Hrg Beli Terakhir</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('gudang.items.edit', $item) }}" class="p-3 bg-white border border-gray-100 text-gray-400 hover:text-[#C62828] hover:border-[#C62828] rounded-2xl transition-all shadow-sm">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        <form action="{{ route('gudang.items.destroy', $item) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus data item ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-3 bg-white border border-gray-100 text-gray-400 hover:bg-[#C62828] hover:text-white hover:border-[#C62828] rounded-2xl transition-all shadow-sm">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-8 py-20 text-center">
                                    <div class="max-w-xs mx-auto">
                                        <div class="w-20 h-20 bg-gray-50 rounded-[2rem] flex items-center justify-center mx-auto mb-6">
                                            <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2 2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        </div>
                                        <h4 class="text-lg font-black text-gray-900 mb-1">Gudang Kosong</h4>
                                        <p class="text-sm text-gray-400 mb-6">Belum ada barang yang didaftarkan. Gunakan tombol di atas untuk menambah.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8">
                {{ $items->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
