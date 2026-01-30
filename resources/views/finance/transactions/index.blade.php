<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <nav class="flex mb-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center text-[10px] font-black text-red-600 uppercase tracking-[0.2em]">
                            Keuangan
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Buku Besar Transaksi</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-8 bg-[#C62828] rounded-full"></div>
                    <h2 class="font-black text-3xl text-gray-900 tracking-tight">
                        {{ __('Aliran Buku Besar') }}
                    </h2>
                </div>
            </div>

            <div class="flex items-center gap-3 w-full md:w-auto">
                <a href="{{ route('finance.transactions.create-income') }}" class="flex-1 md:flex-none inline-flex items-center justify-center px-6 py-3 bg-emerald-600 border-2 border-emerald-600 rounded-2xl font-black text-xs text-white uppercase tracking-widest hover:bg-emerald-700 transition-all duration-300 shadow-lg shadow-emerald-100">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Pemasukan
                </a>
                <a href="{{ route('finance.transactions.create-expense') }}" class="flex-1 md:flex-none inline-flex items-center justify-center px-6 py-3 bg-[#C62828] border-2 border-[#C62828] rounded-2xl font-black text-xs text-white uppercase tracking-widest hover:bg-red-700 transition-all duration-300 shadow-lg shadow-red-100">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                    Pengeluaran
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2.5rem] shadow-premium border border-gray-100 overflow-hidden">
                <div class="p-10 border-b border-gray-100 flex justify-between items-center">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 w-full">
                        <div>
                            <h3 class="text-xl font-black text-gray-900 tracking-tight">Riwayat Transaksi</h3>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Arsip lengkap catatan keuangan</p>
                        </div>
                        
                        <div class="flex items-center gap-4">
                            <!-- Bulk Delete Action -->
                            <form id="bulk-delete-form" action="{{ route('finance.transactions.bulk-destroy') }}" method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmBulkDelete()" class="bg-red-50 text-[#C62828] border border-red-100 px-6 py-2 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-[#C62828] hover:text-white transition-all shadow-lg flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    Hapus (<span id="count-selected">0</span>)
                                </button>
                            </form>

                            <!-- Potential Search/Filter Bar Placeholder -->
                            <div class="relative w-full md:w-64 group">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-gray-400 group-focus-within:text-red-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </span>
                                <input type="text" placeholder="Cari entri..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border-gray-200 rounded-2xl text-sm focus:ring-red-600 focus:border-red-600 transition-all font-medium">
                            </div>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="mb-6 bg-emerald-50 border border-emerald-100 p-6 mx-10 mt-6 rounded-[2rem] flex items-center space-x-4 shadow-sm shadow-emerald-50">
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
                    <div class="mb-6 bg-red-50 border border-red-100 p-6 mx-10 mt-6 rounded-[2rem] flex items-center space-x-4 shadow-sm shadow-red-50">
                        <div class="w-12 h-12 bg-red-500 rounded-2xl flex items-center justify-center flex-shrink-0 text-white shadow-lg shadow-red-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-black text-red-900 leading-tight">Gagal!</h4>
                            <p class="text-red-600 font-bold text-sm">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="pl-10 py-5 w-16 text-center">
                                    <input type="checkbox" id="select-all" class="w-4 h-4 rounded border-gray-300 text-[#C62828] focus:ring-[#C62828]">
                                </th>
                                <th class="pr-10 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Identitas</th>
                                <th class="px-10 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Tipe Transaksi</th>
                                <th class="px-10 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Klasifikasi</th>
                                <th class="px-10 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Dampak Keuangan</th>
                                <th class="px-10 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Metadata (Keterangan)</th>
                                <th class="px-10 py-5 text-right font-black text-gray-400 uppercase tracking-[0.2em]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($transactions as $trx)
                            <tr class="group hover:bg-red-50/20 transition-all duration-300">
                                <td class="pl-10 py-6 w-16 text-center">
                                    <input type="checkbox" name="selected_transactions[]" value="{{ $trx->id }}" class="trx-checkbox w-4 h-4 rounded border-gray-300 text-[#C62828] focus:ring-[#C62828]">
                                </td>
                                <td class="px-10 py-6">
                                    <div class="flex flex-col">
                                        <span class="font-mono text-xs font-black text-gray-900 tracking-tighter">{{ $trx->transaction_number }}</span>
                                        <span class="text-[9px] text-gray-400 font-black uppercase tracking-widest mt-1">{{ $trx->transaction_date->format('M d, Y') }}</span>
                                    </div>
                                </td>
                                <td class="px-10 py-6">
                                    <span @class([
                                        'px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest border',
                                        'bg-emerald-50 text-emerald-700 border-emerald-100' => $trx->type->color() == 'green',
                                        'bg-red-50 text-red-700 border-red-100' => $trx->type->color() != 'green'
                                    ])>
                                        {{ $trx->type->label() }}
                                    </span>
                                </td>
                                <td class="px-10 py-6">
                                    <span class="text-xs font-bold text-gray-700 uppercase tracking-tight">{{ $trx->category }}</span>
                                </td>
                                <td class="px-10 py-6">
                                    <div class="flex items-center">
                                        <div @class([
                                            'w-1.5 h-6 rounded-full mr-4 shadow-sm',
                                            'bg-emerald-600' => $trx->type->color() == 'green',
                                            'bg-red-600' => $trx->type->color() != 'green'
                                        ])></div>
                                        <span @class([
                                            'text-sm font-black tracking-tight',
                                            'text-emerald-700' => $trx->type->color() == 'green',
                                            'text-red-700' => $trx->type->color() != 'green'
                                        ])>
                                            {{ $trx->type->color() == 'green' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-10 py-6">
                                    <div class="flex flex-col max-w-[200px]">
                                        <span class="text-xs text-gray-500 font-medium truncate italic">"{{ $trx->description }}"</span>
                                        @if($trx->reference_id)
                                            <span class="text-[9px] text-red-600 font-black uppercase tracking-tight mt-1 opacity-60">REF: {{ strtoupper(class_basename($trx->reference_type)) }} #{{ $trx->reference_id }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-10 py-6 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('finance.transactions.show', $trx) }}" class="inline-flex items-center px-4 py-2 bg-white border-2 border-gray-100 rounded-xl text-[10px] font-black text-gray-400 uppercase tracking-widest hover:border-red-200 hover:text-red-600 transition-all duration-300">
                                            Ringkasan
                                            <svg class="ml-1.5 w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                        </a>
                                        <form action="{{ route('finance.transactions.destroy', $trx) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus transaksi ini? Ini akan memengaruhi saldo buku besar.')">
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
                                <td colspan="7" class="px-10 py-20 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 mb-4 border-2 border-dashed border-gray-200">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                        </div>
                                        <h4 class="text-sm font-black text-gray-900 uppercase tracking-widest">Tidak Ada Transaksi Ditemukan</h4>
                                        <p class="text-xs text-gray-400 font-bold mt-1">Awali buku besar Anda dengan mencatat transaksi baru.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-10 py-8 bg-gray-50/50 border-t border-gray-100">
                    {{ $transactions->links() }}
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const selectAll = document.getElementById('select-all');
                    const checkboxes = document.querySelectorAll('.trx-checkbox');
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
                    const checkboxes = document.querySelectorAll('.trx-checkbox:checked');
                    if (checkboxes.length === 0) return;

                    if (confirm(`Yakin ingin menghapus ${checkboxes.length} transaksi? Ini akan memengaruhi saldo buku besar permanen.`)) {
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


