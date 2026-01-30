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
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Intelijen Keuangan</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-8 bg-[#C62828] rounded-full"></div>
                    <h2 class="font-black text-3xl text-gray-900 tracking-tight">
                        {{ __('Mesin Pelaporan') }}
                    </h2>
                </div>
            </div>

            <div class="bg-white border-2 border-gray-100 rounded-2xl px-6 py-3 flex items-center space-x-4 shadow-sm">
                <div class="flex flex-col items-end">
                    <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Rentang Aktif</span>
                    <span class="text-xs font-black text-gray-900">{{ $startDate->format('M d') }} — {{ $endDate->format('M d, Y') }}</span>
                </div>
                <div class="w-px h-8 bg-gray-100"></div>
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            
            <!-- Filters Strategis -->
            <div class="bg-white rounded-[2.5rem] shadow-premium border border-gray-100 p-8">
                <form method="GET" action="{{ route('finance.reports.index') }}" class="flex flex-col md:flex-row items-end gap-6">
                    <div class="flex-1 w-full space-y-2">
                        <label for="start_date" class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Awal Periode</label>
                        <input id="start_date" type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" 
                            class="block w-full px-5 py-3.5 bg-gray-50 border-gray-100 rounded-2xl text-sm font-bold focus:ring-[#C62828] focus:border-[#C62828] transition-all">
                    </div>
                    <div class="flex-1 w-full space-y-2">
                        <label for="end_date" class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Akhir Periode</label>
                        <input id="end_date" type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" 
                            class="block w-full px-5 py-3.5 bg-gray-50 border-gray-100 rounded-2xl text-sm font-bold focus:ring-[#C62828] focus:border-[#C62828] transition-all">
                    </div>
                    <div class="flex gap-4 w-full md:w-auto">
                        <button type="submit" class="flex-1 px-8 py-3.5 bg-gray-900 border border-transparent rounded-[1.2rem] font-black text-xs text-white uppercase tracking-widest hover:bg-gray-800 focus:outline-none transition-all duration-300 shadow-xl shadow-gray-200">
                            Perbarui
                        </button>
                        <button type="submit" formaction="{{ route('finance.reports.export-pdf') }}" class="flex-1 px-8 py-3.5 bg-red-600 border border-transparent rounded-[1.2rem] font-black text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none transition-all duration-300 shadow-xl shadow-red-200 flex items-center justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            PDF
                        </button>
                    </div>
                </form>
            </div>

            <!-- Macro Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Inflow Card -->
                <div class="bg-white rounded-[2.5rem] shadow-premium border border-gray-100 p-10 relative overflow-hidden group">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-50 rounded-full group-hover:scale-125 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="w-2 h-6 bg-emerald-500 rounded-full"></div>
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Pendapatan Kotor</span>
                        </div>
                        <h3 class="text-3xl font-black text-gray-900 tracking-tighter">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
                        <p class="text-[10px] text-emerald-500 font-black uppercase tracking-widest mt-4">Kredit Terverifikasi</p>
                    </div>
                </div>
                
                <!-- Outflow Card -->
                <div class="bg-white rounded-[2.5rem] shadow-premium border border-gray-100 p-10 relative overflow-hidden group">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-red-50 rounded-full group-hover:scale-125 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="w-2 h-6 bg-[#C62828] rounded-full"></div>
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Beban Operasional</span>
                        </div>
                        <h3 class="text-3xl font-black text-gray-900 tracking-tighter">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
                        <p class="text-[10px] text-red-500 font-black uppercase tracking-widest mt-4">Debit Terverifikasi</p>
                    </div>
                </div>
                
                <!-- Profit Card -->
                <div class="bg-gray-900 rounded-[2.5rem] shadow-2xl p-10 relative overflow-hidden group">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/5 rounded-full group-hover:scale-125 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="w-2 h-6 bg-white rounded-full"></div>
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Likuiditas Bersih</span>
                        </div>
                        <h3 @class([
                            'text-3xl font-black tracking-tighter',
                            'text-emerald-400' => $netProfit >= 0,
                            'text-red-400' => $netProfit < 0
                        ])>
                            Rp {{ number_format($netProfit, 0, ',', '.') }}
                        </h3>
                        <p class="text-[10px] text-gray-500 font-black uppercase tracking-widest mt-4">Performa Periode</p>
                    </div>
                </div>
            </div>

            <!-- Micro Dynamic Breakdown -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Expenses by Category -->
                <div class="bg-white rounded-[2.5rem] shadow-premium border border-gray-100 overflow-hidden h-full">
                    <div class="p-10 border-b border-gray-100 bg-white">
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Rincian Taksonomi</h3>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">Beban yang didistribusikan berdasarkan klasifikasi</p>
                    </div>
                    <div class="p-8">
                        <table class="w-full">
                            <thead>
                                <tr class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em]">
                                    <th class="px-4 py-4 text-left">Kelas Kategori</th>
                                    <th class="px-4 py-4 text-right">Dampak Nilai</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($expenseByCategory as $category => $amount)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-4 py-5 font-bold text-gray-700 text-sm">{{ $category }}</td>
                                    <td class="px-4 py-5 text-right font-black text-[#C62828] text-sm font-mono">Rp {{ number_format($amount, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="px-4 py-10 text-center opacity-40">
                                        <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 italic">Data historis tidak ditemukan untuk rentang ini</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Transactions in Range -->
                <div class="bg-white rounded-[2.5rem] shadow-premium border border-gray-100 overflow-hidden h-full">
                    <div class="p-10 border-b border-gray-100 bg-white">
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Umpan Buku Besar</h3>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">Entri waktu nyata untuk periode yang dipilih</p>
                    </div>
                    <div class="p-8">
                        <div class="overflow-y-auto max-h-[400px] pr-4 scrollbar-thin scrollbar-thumb-gray-100">
                            <ul role="list" class="space-y-6">
                                @forelse($transactions->take(15) as $trx)
                                <li class="p-5 bg-gray-50/50 border border-gray-100 rounded-3xl hover:border-gray-200 transition-all group">
                                    <div class="flex items-center space-x-4">
                                        <div @class([
                                            'w-10 h-10 rounded-2xl flex items-center justify-center font-black text-xs mr-2',
                                            'bg-emerald-50 text-emerald-600' => $trx->type->color() == 'green',
                                            'bg-red-50 text-red-600' => $trx->type->color() != 'green'
                                        ])>
                                            {{ $trx->type->color() == 'green' ? '+' : '-' }}
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-black text-gray-900 truncate tracking-tight uppercase group-hover:text-red-600 transition-colors">
                                                {{ $trx->description }}
                                            </p>
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">
                                                {{ $trx->transaction_date->format('d M — H:i') }}
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <span @class([
                                                'text-sm font-black tracking-tight',
                                                'text-emerald-600' => $trx->type->color() == 'green',
                                                'text-red-600' => $trx->type->color() != 'green'
                                            ])>
                                                Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>
                                </li>
                                @empty
                                <div class="py-20 text-center opacity-40">
                                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Aliran saat ini tidak aktif</p>
                                </div>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


