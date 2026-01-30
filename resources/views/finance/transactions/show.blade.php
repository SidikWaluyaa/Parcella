<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <nav class="flex mb-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center text-[10px] font-black text-red-600 uppercase tracking-[0.2em]">
                            <a href="{{ route('finance.transactions.index') }}" class="hover:text-red-800 transition-colors">Buku Besar</a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Detail Transaksi</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-8 bg-[#C62828] rounded-full"></div>
                    <h2 class="font-black text-3xl text-gray-900 tracking-tight">
                        {{ $transaction->transaction_number }}
                    </h2>
                </div>
            </div>

            <a href="{{ route('finance.transactions.index') }}" class="inline-flex items-center px-6 py-3 bg-white border-2 border-gray-100 rounded-2xl font-black text-xs text-gray-600 uppercase tracking-widest hover:bg-gray-50 hover:border-gray-200 transition-all duration-300 shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Kembali ke Aliran
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <!-- Transaction Core Details -->
                <div class="md:col-span-2">
                    <div class="bg-white rounded-[2.5rem] shadow-premium border border-gray-100 p-10 h-full relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gray-50 rounded-bl-[100%] z-0"></div>
                        
                        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12">
                            <div>
                                <h3 class="text-xl font-black text-gray-900 tracking-tight">Ringkasan Keuangan</h3>
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">{{ $transaction->category }}</p>
                            </div>
                            <span @class([
                                'px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-[0.2em] border',
                                'bg-emerald-50 text-emerald-700 border-emerald-100' => $transaction->type->color() == 'green',
                                'bg-red-50 text-red-700 border-red-100' => $transaction->type->color() != 'green'
                            ])>
                                {{ $transaction->type->label() }}
                            </span>
                        </div>

                        <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-10">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Identitas Transaksi</label>
                                <p class="font-mono text-lg font-black text-gray-900 tracking-tighter">{{ $transaction->transaction_number }}</p>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Tanggal Efektif</label>
                                <p class="text-lg font-black text-gray-900 tracking-tight">{{ $transaction->transaction_date->format('d F Y') }}</p>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Nilai Total</label>
                                <div class="flex items-center">
                                    <div @class([
                                        'w-2 h-8 rounded-full mr-4 shadow-sm',
                                        'bg-emerald-600' => $transaction->type->color() == 'green',
                                        'bg-red-600' => $transaction->type->color() != 'green'
                                    ])></div>
                                    <p @class([
                                        'text-3xl font-black tracking-tighter',
                                        'text-emerald-600' => $transaction->type->color() == 'green',
                                        'text-red-600' => $transaction->type->color() != 'green'
                                    ])>
                                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Diautentikasi Oleh</label>
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600 text-xs font-black">
                                        {{ substr($transaction->createdBy->name ?? 'Sys', 0, 1) }}
                                    </div>
                                    <p class="text-sm font-bold text-gray-700 italic underline">{{ $transaction->createdBy->name ?? 'Kecerdasan Sistem' }}</p>
                                </div>
                            </div>
                            <div class="md:col-span-2 space-y-4 pt-6 mt-6 border-t border-gray-50">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Instruksi / Memo</label>
                                <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100 shadow-inner">
                                    <p class="text-sm text-gray-600 font-medium leading-relaxed italic">
                                        "{{ $transaction->description }}"
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reference Intelligence -->
                <div class="md:col-span-1">
                    <div class="bg-gray-900 rounded-[2.5rem] shadow-2xl p-10 h-full relative overflow-hidden group">
                        <div class="absolute -top-10 -right-10 w-40 h-40 bg-red-600 rounded-full opacity-10 group-hover:scale-125 transition-transform duration-700"></div>
                        
                        <div class="relative z-10 flex items-center space-x-3 mb-10">
                            <div class="w-2 h-6 bg-red-600 rounded-full"></div>
                            <h3 class="text-lg font-black text-white tracking-tight">Konteks Terkait</h3>
                        </div>

                        @if($transaction->reference_type && $transaction->reference_id)
                            <div class="relative z-10 space-y-8">
                                <div class="p-6 bg-white/5 border border-white/10 rounded-3xl hover:bg-white/10 transition-colors">
                                    <div class="text-[9px] text-gray-500 font-black uppercase tracking-[0.2em] mb-2">Kelas Entitas</div>
                                    <div class="text-sm font-black text-red-500 tracking-widest">{{ strtoupper(class_basename($transaction->reference_type)) }}</div>
                                </div>
                                
                                <div class="p-6 bg-white/5 border border-white/10 rounded-3xl hover:bg-white/10 transition-colors">
                                    <div class="text-[9px] text-gray-500 font-black uppercase tracking-[0.2em] mb-2">Identitas Internal</div>
                                    <div class="font-mono text-sm font-black text-white tracking-tighter">#{{ $transaction->reference_id }}</div>
                                </div>
                                
                                @if($transaction->reference_type == \App\Models\ProductionOrder::class)
                                    <a href="{{ route('produksi.orders.show', $transaction->reference_id) }}" class="inline-flex items-center justify-center w-full px-6 py-4 bg-red-600 hover:bg-red-700 text-white rounded-[1.5rem] text-xs font-black uppercase tracking-widest transition-all duration-300 shadow-xl shadow-red-900/40">
                                        Lihat Pesanan Sumber
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
                                @endif
                            </div>
                        @else
                            <div class="relative z-10 flex flex-col items-center justify-center h-full pb-20 opacity-40">
                                <svg class="w-16 h-16 text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                <p class="text-sm text-gray-500 font-black uppercase tracking-widest text-center">Catatan Berdiri Sendiri</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($transaction->reference_type == \App\Models\ProductionOrder::class)
                @php
                    $order = \App\Models\ProductionOrder::with('costs.item')->find($transaction->reference_id);
                @endphp
                
                @if($order && $order->costs->isNotEmpty())
                <!-- Production Cost Breakdown -->
                <div class="bg-white rounded-[2.5rem] shadow-premium border border-gray-100 overflow-hidden">
                    <div class="p-10 border-b border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                        <div>
                            <h3 class="text-xl font-black text-gray-900 tracking-tight">Pemanfaatan Bahan (HPP)</h3>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Rincian keuangan otomatis untuk biaya produksi</p>
                        </div>
                        <div class="px-4 py-1.5 bg-gray-50 text-gray-400 border border-gray-100 rounded-full text-[10px] font-black uppercase tracking-[0.2em]">
                            Sumber: Buku Besar Utama
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-gray-50/50">
                                    <th class="px-10 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Aset Bahan</th>
                                    <th class="px-10 py-5 text-right text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Jumlah Dikonsumsi</th>
                                    <th class="px-10 py-5 text-right text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Valuasi Unit</th>
                                    <th class="px-10 py-5 text-right text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Dampak Terhitung</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($order->costs as $cost)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-10 py-6">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-gray-50 rounded-2xl flex items-center justify-center text-red-600 font-black text-xs mr-4 border border-gray-100">
                                                {{ substr($cost->item->name, 0, 1) }}
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="text-sm font-black text-gray-900 tracking-tight">{{ $cost->item->name }}</span>
                                                <span class="text-[9px] text-gray-400 font-bold uppercase tracking-widest">{{ $cost->item->code }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-10 py-6 text-right">
                                        <span class="text-sm font-bold text-gray-700">{{ number_format($cost->quantity) }} </span>
                                        <span class="text-[10px] text-gray-400 font-black uppercase tracking-widest ml-1">{{ $cost->item->unit }}</span>
                                    </td>
                                    <td class="px-10 py-6 text-right">
                                        <span class="text-xs font-bold text-gray-400">Rp {{ number_format($cost->unit_cost) }}</span>
                                    </td>
                                    <td class="px-10 py-6 text-right">
                                        <span class="text-sm font-black text-red-600 tracking-tight">Rp {{ number_format($cost->total_cost) }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-gray-50/50 border-t-2 border-dashed border-gray-100">
                                <tr>
                                    <td colspan="3" class="px-10 py-8 text-right">
                                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em]">Total Biaya Bahan (Debit)</span>
                                    </td>
                                    <td class="px-10 py-8 text-right">
                                        <div class="flex items-center justify-end">
                                            <div class="w-1.5 h-8 bg-red-600 rounded-full mr-4"></div>
                                            <span class="text-2xl font-black text-red-600 tracking-tighter">Rp {{ number_format($order->totalCost()) }}</span>
                                        </div>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>


