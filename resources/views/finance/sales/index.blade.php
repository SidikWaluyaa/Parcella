<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <nav class="flex mb-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center text-[10px] font-black text-red-600 uppercase tracking-[0.2em]">
                            <a href="{{ route('finance.dashboard') }}" class="hover:text-red-800 transition-colors">Keuangan</a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Pendapatan Penjualan</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-8 bg-[#C62828] rounded-full"></div>
                    <h2 class="font-black text-3xl text-gray-900 tracking-tight">
                        {{ __('Aliran Pendapatan') }}
                    </h2>
                </div>
            </div>

            <a href="{{ route('finance.sales.create') }}" class="inline-flex items-center px-6 py-3 bg-[#C62828] text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-black transition-all duration-300 shadow-xl shadow-red-900/20">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Posting Penjualan Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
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

            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-100 p-6 rounded-[2rem] flex items-center space-x-4 shadow-sm shadow-red-50">
                    <div class="w-12 h-12 bg-red-500 rounded-2xl flex items-center justify-center flex-shrink-0 text-white shadow-lg shadow-red-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-lg font-black text-red-900 leading-tight">Gagal!</h4>
                        <p class="text-red-600 font-bold text-sm">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-[2.5rem] shadow-premium border border-gray-100 overflow-hidden">
                <div class="p-8 border-b border-gray-100 flex justify-between items-center bg-white">
                    <div class="flex items-center space-x-4">
                        <div class="px-4 py-1 bg-red-50 text-red-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-red-100">
                            Buku Besar Langsung
                        </div>
                        <h3 class="text-sm font-black text-gray-400 uppercase tracking-[0.2em]">Catatan Penjualan Terbaru</h3>
                    </div>
                    
                    <!-- Bulk Delete Action -->
                    <form id="bulk-delete-form" action="{{ route('finance.sales.bulk-destroy') }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                        <!-- Dynamic Inputs will be appended here -->
                        <button type="button" onclick="confirmBulkDelete()" class="bg-red-50 text-[#C62828] border border-red-100 px-6 py-2 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-[#C62828] hover:text-white transition-all shadow-lg flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Hapus (<span id="count-selected">0</span>)
                        </button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="pl-10 py-5 w-16 text-center">
                                    <input type="checkbox" id="select-all" class="w-4 h-4 rounded border-gray-300 text-[#C62828] focus:ring-[#C62828]">
                                </th>
                                <th class="pr-10 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Identitas</th>
                                <th class="px-10 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Aset Parsel</th>
                                <th class="px-10 py-5 text-right text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Volume</th>
                                <th class="px-10 py-5 text-right text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Dampak Keuangan</th>
                                <th class="px-10 py-5 text-right text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($sales as $trx)
                            <tr class="hover:bg-gray-50/50 transition-all duration-200 group">
                                <td class="pl-10 py-6 w-16 text-center">
                                    <input type="checkbox" name="selected_sales[]" value="{{ $trx->id }}" class="sale-checkbox w-4 h-4 rounded border-gray-300 text-[#C62828] focus:ring-[#C62828]">
                                </td>
                                <td class="px-10 py-6">
                                    <div class="flex flex-col">
                                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">{{ $trx->transaction_date->format('d M Y') }}</span>
                                        <span class="font-mono text-xs font-bold text-gray-600 group-hover:text-red-600 transition-colors">{{ $trx->transaction_number }}</span>
                                    </div>
                                </td>
                                <td class="px-10 py-6">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gray-50 rounded-2xl flex items-center justify-center text-red-600 font-black text-xs mr-4 border border-gray-100 group-hover:scale-110 transition-transform">
                                            {{ substr($trx->reference->name ?? '?', 0, 1) }}
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-sm font-black text-gray-900 tracking-tight">
                                                {{ $trx->reference->name ?? '(Data Terarsip)' }}
                                            </span>
                                            <span class="text-[9px] text-gray-400 font-bold uppercase tracking-widest">Unit Pendapatan</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-10 py-6 text-right">
                                    @php
                                        preg_match('/Penjualan (\d+)x/', $trx->description, $matches);
                                        $qty = $matches[1] ?? '1';
                                    @endphp
                                    <span class="text-sm font-black text-gray-700 tracking-tight">{{ $qty }}</span>
                                    <span class="text-[10px] text-gray-400 font-black uppercase tracking-widest ml-1">Unit</span>
                                </td>
                                <td class="px-10 py-6 text-right">
                                    <div class="flex flex-col items-end">
                                        <span class="text-sm font-black text-emerald-600 tracking-tight">+ Rp {{ number_format($trx->amount, 0, ',', '.') }}</span>
                                        <span class="text-[9px] text-emerald-400 font-bold uppercase tracking-widest mt-1 italic">Kredit Terverifikasi</span>
                                    </div>
                                </td>
                                <td class="px-10 py-6 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('finance.transactions.show', $trx) }}" class="inline-flex items-center px-4 py-2 bg-white border-2 border-gray-100 rounded-xl text-[10px] font-black text-gray-400 uppercase tracking-widest hover:border-red-200 hover:text-red-600 transition-all duration-300">
                                            Ringkasan
                                            <svg class="ml-1.5 w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                        </a>
                                        <form action="{{ route('finance.sales.destroy', $trx) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus catatan penjualan ini? Stok tidak akan dikembalikan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center p-2 bg-red-50 text-[#C62828] rounded-xl hover:bg-[#C62828] hover:text-white transition-all duration-300" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-10 py-20 text-center">
                                    <div class="flex flex-col items-center opacity-30">
                                        <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        <h4 class="text-sm font-black text-gray-900 uppercase tracking-[0.2em] mb-1">Tidak Ada Pendapatan Terdaftar</h4>
                                        <p class="text-xs text-gray-500 font-bold">Buku besar penjualan saat ini kosong</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($sales->hasPages())
                <div class="p-8 border-t border-gray-50 bg-gray-50/30">
                    {{ $sales->links() }}
                </div>
                @endif
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const selectAll = document.getElementById('select-all');
                    const checkboxes = document.querySelectorAll('.sale-checkbox');
                    const bulkDeleteForm = document.getElementById('bulk-delete-form');
                    const countSelected = document.getElementById('count-selected');

                    function updateBulkState() {
                        const selected = Array.from(checkboxes).filter(cb => cb.checked).map(cb => cb.value);
                        countSelected.textContent = selected.length;
                        
                        if (selected.length > 0) {
                            bulkDeleteForm.classList.remove('hidden');
                        } else {
                            bulkDeleteForm.classList.add('hidden');
                        }
                    }

                    selectAll.addEventListener('change', function() {
                        checkboxes.forEach(cb => {
                            cb.checked = selectAll.checked;
                        });
                        updateBulkState();
                    });

                    checkboxes.forEach(cb => {
                        cb.addEventListener('change', updateBulkState);
                    });
                });

                function confirmBulkDelete() {
                    const checkboxes = document.querySelectorAll('.sale-checkbox:checked');
                    if (checkboxes.length === 0) return;

                    if (confirm(`Yakin ingin menghapus ${checkboxes.length} catatan penjualan? Stok tidak akan dikembalikan.`)) {
                        const ids = Array.from(checkboxes).map(cb => cb.value);
                        const form = document.getElementById('bulk-delete-form');
                        
                        // Create hidden inputs for each ID
                        const container = document.createElement('div');
                        ids.forEach(id => {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'ids[]';
                            input.value = id;
                            container.appendChild(input);
                        });
                        
                        form.appendChild(container);
                        form.submit();
                    }
                }
            </script>
        </div>
    </div>
</x-app-layout>


