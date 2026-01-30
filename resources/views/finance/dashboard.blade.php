<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <nav class="flex mb-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center text-xs font-semibold text-red-600 uppercase tracking-wider">
                            Parcella Finance
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Ikhtisar Dashboard</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-8 bg-[#C62828] rounded-full"></div>
                    <h2 class="font-black text-3xl text-gray-900 tracking-tight">
                        {{ __('Kendali Keuangan') }}
                    </h2>
                </div>
            </div>
            
            <div class="flex items-center gap-3 w-full md:w-auto">
                <a href="{{ route('finance.transactions.create-income') }}" class="flex-1 md:flex-none inline-flex items-center justify-center px-6 py-3 bg-[#FFFFFF] border-2 border-[#C62828] rounded-2xl font-bold text-sm text-[#C62828] uppercase tracking-widest hover:bg-red-50 transition-all duration-300 shadow-sm hover:shadow-md">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Pemasukan
                </a>
                <a href="{{ route('finance.transactions.create-expense') }}" class="flex-1 md:flex-none inline-flex items-center justify-center px-6 py-3 bg-[#C62828] border-2 border-[#C62828] rounded-2xl font-bold text-sm text-white uppercase tracking-widest hover:bg-red-700 transition-all duration-300 shadow-lg hover:shadow-red-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                    Pengeluaran
                </a>
            </div>
        </div>
    </x-slot>

    <style>
        .shadow-premium {
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.04), 0 4px 10px -2px rgba(0, 0, 0, 0.02);
        }
        .bg-pattern {
            background-color: #ffffff;
            background-image: radial-gradient(#C62828 0.5px, #ffffff 0.5px);
            background-size: 20px 20px;
            background-opacity: 0.05;
        }
        .card-red-gradient {
            background: linear-gradient(135deg, #C62828 0%, #B71C1C 100%);
        }
    </style>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Margin Alerts - Prominent & Premium -->
            @if($marginAlerts->count() > 0)
            <div class="mb-12">
                <div class="bg-white rounded-[2.5rem] p-1 shadow-premium overflow-hidden border border-red-100">
                    <div class="bg-red-50/50 p-8">
                        <div class="flex items-center justify-between mb-8">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-red-600 rounded-2xl flex items-center justify-center text-white shadow-lg animate-pulse">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                </div>
                                <h3 class="text-xl font-black text-gray-900 tracking-tight">Peringatan Akurasi Keuangan</h3>
                            </div>
                            <span class="px-4 py-1.5 bg-red-100 text-red-700 rounded-full text-xs font-black uppercase tracking-widest border border-red-200">
                                {{ $marginAlerts->count() }} Peringatan Mendesak
                            </span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($marginAlerts as $alert)
                            <div class="bg-white p-6 rounded-3xl shadow-sm border border-red-100 group hover:border-red-300 transition-all duration-300">
                                <div class="flex justify-between items-start mb-4">
                                    <p class="text-[10px] font-black text-red-600 uppercase tracking-[0.2em]">{{ $alert->parcel->name }}</p>
                                    <span class="text-2xl font-black text-red-600 tracking-tighter">{{ number_format($alert->current_margin, 1) }}%</span>
                                </div>
                                <p class="text-sm text-gray-600 font-medium leading-relaxed mb-4">{{ $alert->message }}</p>
                                <div class="w-full bg-gray-100 h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-red-600 h-full rounded-full transition-all duration-1000" style="width: {{ min(100, $alert->current_margin) }}%"></div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- High Impact Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                <!-- Income Card (White High Contrast) -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-premium border border-gray-100 group hover:translate-y-[-4px] transition-all duration-300">
                    <div class="flex justify-between items-start mb-6">
                        <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Pemasukan</p>
                    </div>
                    <h3 class="text-3xl font-black text-gray-900 tracking-tight mb-2">Rp {{ number_format($income) }}</h3>
                    <div class="flex items-center text-emerald-600 text-xs font-bold uppercase tracking-wider">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"/></svg>
                        Akumulasi Total
                    </div>
                </div>

                <!-- Expense Card (White High Contrast) -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-premium border border-gray-100 group hover:translate-y-[-4px] transition-all duration-300">
                    <div class="flex justify-between items-start mb-6">
                        <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center text-red-600 group-hover:bg-red-600 group-hover:text-white transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                        </div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Pengeluaran</p>
                    </div>
                    <h3 class="text-3xl font-black text-gray-900 tracking-tight mb-2">Rp {{ number_format($expense) }}</h3>
                    <div class="flex items-center text-red-600 text-xs font-bold uppercase tracking-wider">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12 13a1 1 0 100 2h5a1 1 0 001-1V9a1 1 0 10-2 0v2.586l-4.293-4.293a1 1 0 00-1.414 0L8 9.586 3.707 5.293a1 1 0 00-1.414 1.414l5 5a1 1 0 001.414 0L11 9.414 14.586 13H12z" clip-rule="evenodd"/></svg>
                        Akumulasi Total
                    </div>
                </div>

                <!-- Net Profit (Premium Red Component) -->
                <div class="card-red-gradient p-8 rounded-[2.5rem] shadow-xl text-white relative overflow-hidden group hover:translate-y-[-4px] transition-all duration-300 ring-4 ring-red-50 border border-red-600/20">
                    <div class="relative z-10">
                        <p class="text-[10px] font-black text-red-100 uppercase tracking-widest mb-6 opacity-70">Laba Terhitung</p>
                        <h3 class="text-3xl font-black tracking-tight mb-2">Rp {{ number_format($profit) }}</h3>
                        <div class="flex items-center text-red-100 text-xs font-black uppercase tracking-wider">
                            <div class="w-2 h-2 bg-emerald-400 rounded-full mr-2 shadow-sm animate-pulse"></div>
                            Operasi Sehat
                        </div>
                    </div>
                    <div class="absolute -right-6 -bottom-6 opacity-10 group-hover:scale-110 transition-transform duration-700 rotate-12">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10v2a2 2 0 002 2h2a2 2 0 002-2V6a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                    </div>
                </div>

                <!-- Assets Card (White with Red Border) -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-premium border-2 border-dashed border-red-100 group hover:border-red-600 transition-all duration-300">
                    <div class="flex justify-between items-start mb-6">
                        <div class="w-12 h-12 bg-red-600 rounded-2xl flex items-center justify-center text-white shadow-md">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Aset Inventaris</p>
                    </div>
                    <h3 class="text-3xl font-black text-gray-900 tracking-tight mb-2">Rp {{ number_format($inventoryValue) }}</h3>
                    <div class="text-xs text-gray-400 font-bold uppercase tracking-wider">Total Valuasi Gudang</div>
                </div>
            </div>

            <!-- Visualization Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mb-12">
                <!-- Premium Trend Chart -->
                <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] shadow-premium border border-gray-100">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-10">
                        <div>
                            <h3 class="text-xl font-black text-gray-900 tracking-tight">Tren Likuiditas 30 Hari</h3>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Analisis Arus Kas Harian</p>
                        </div>
                        <div class="flex items-center space-x-6 p-2 bg-gray-50 rounded-2xl border border-gray-100">
                            <div class="flex items-center px-3 py-1 bg-white rounded-xl shadow-sm border border-emerald-50">
                                <span class="w-2.5 h-2.5 bg-emerald-600 rounded-full mr-2.5"></span>
                                <span class="text-[10px] font-black text-gray-700 uppercase tracking-wider">Masuk</span>
                            </div>
                            <div class="flex items-center px-3 py-1 bg-white rounded-xl shadow-sm border border-red-50">
                                <span class="w-2.5 h-2.5 bg-red-600 rounded-full mr-2.5"></span>
                                <span class="text-[10px] font-black text-gray-700 uppercase tracking-wider">Keluar</span>
                            </div>
                        </div>
                    </div>
                    <div class="h-[350px]">
                        <canvas id="cashflowTrendChart"></canvas>
                    </div>
                </div>

                <!-- Operations Summary (Monochromatic Red Style) -->
                <div class="flex flex-col space-y-8">
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-premium border border-gray-100 flex-1">
                        <div class="flex items-center space-x-3 mb-8">
                            <div class="w-2 h-6 bg-red-600 rounded-full"></div>
                            <h3 class="text-lg font-black text-gray-900 tracking-tight">Analisis HPP</h3>
                        </div>
                        
                        <div class="p-6 bg-red-50/50 rounded-3xl border border-red-100 mb-8 group hover:bg-white transition-all duration-300">
                            <p class="text-[10px] text-red-600 font-black uppercase tracking-[0.2em] mb-2">HPP Produksi (Bulan Ini)</p>
                            <p class="text-2xl font-black text-gray-900 tracking-tight">Rp {{ number_format($productionCostTotal) }}</p>
                            <div class="mt-4 pt-4 border-t border-red-100">
                                <p class="text-xs text-gray-500 font-medium leading-relaxed italic">Biaya bahan baku langsung yang diambil dari gudang untuk pesanan yang selesai.</p>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-6">Pemicu Pendapatan Utama</h4>
                            <div class="space-y-4">
                                @foreach($topParcels as $parcel)
                                <div class="flex items-center justify-between group cursor-default">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-2xl bg-gray-50 text-red-600 flex items-center justify-center font-black text-xs mr-3 group-hover:bg-red-600 group-hover:text-white transition-all duration-300 border border-gray-100">
                                            {{ substr($parcel->name, 0, 1) }}
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-sm font-bold text-gray-700 tracking-tight">{{ $parcel->name }}</span>
                                            <span class="text-[10px] text-gray-400 font-black uppercase">Parcel Standar</span>
                                        </div>
                                    </div>
                                    <span class="text-sm font-black text-gray-900 tracking-tight">Rp {{ number_format($parcel->selling_price, 0, ',', '.') }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ledger Preview (High End Table Design) -->
            <div class="bg-white rounded-[2.5rem] shadow-premium border border-gray-100 overflow-hidden">
                <div class="p-10 border-b border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Aktivitas Keuangan Terkini</h3>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Aliran Transaksi Langsung</p>
                    </div>
                    <a href="{{ route('finance.transactions.index') }}" class="px-6 py-2.5 bg-gray-50 text-gray-900 rounded-2xl text-xs font-black uppercase tracking-widest border border-gray-100 hover:bg-red-600 hover:text-white transition-all duration-300">
                        Lihat Buku Besar
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-10 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Identitas</th>
                                <th class="px-10 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Klasifikasi</th>
                                <th class="px-10 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Dampak Keuangan</th>
                                <th class="px-10 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Catatan Tanggal</th>
                                <th class="px-10 py-5 text-right font-black text-gray-400 uppercase"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($latestTransactions as $trx)
                            <tr class="group hover:bg-red-50/20 transition-all duration-300">
                                <td class="px-10 py-6">
                                    <div class="flex flex-col">
                                        <span class="font-mono text-xs font-black text-gray-900 tracking-tighter">{{ $trx->transaction_number }}</span>
                                        @if($trx->reference_type)
                                            <span class="text-[9px] text-red-600 font-black uppercase tracking-tight mt-1 opacity-60">REF: {{ strtoupper(class_basename($trx->reference_type)) }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-10 py-6">
                                    <span class="inline-flex px-3 py-1 bg-white border border-gray-100 rounded-lg text-[10px] font-black text-gray-600 uppercase tracking-widest shadow-sm">
                                        {{ $trx->category }}
                                    </span>
                                </td>
                                <td class="px-10 py-6">
                                    @php $isIncome = $trx->type->value === \App\Enums\TransactionTypeEnum::INCOME->value; @endphp
                                    <div class="flex items-center">
                                        <div @class([
                                            'w-1.5 h-6 rounded-full mr-4 shadow-sm',
                                            'bg-emerald-600' => $isIncome,
                                            'bg-red-600' => !$isIncome
                                        ])></div>
                                        <span @class([
                                            'text-sm font-black tracking-tight',
                                            'text-emerald-600' => $isIncome,
                                            'text-red-600' => !$isIncome
                                        ])>
                                            {{ $isIncome ? '+' : '-' }} Rp {{ number_format($trx->amount) }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-10 py-6">
                                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">{{ $trx->transaction_date->format('M d, Y') }}</span>
                                </td>
                                <td class="px-10 py-6 text-right">
                                    <a href="{{ route('finance.transactions.show', $trx) }}" class="inline-flex w-10 h-10 bg-white border border-gray-100 rounded-xl items-center justify-center text-gray-400 hover:bg-red-600 hover:text-white hover:border-red-600 transition-all duration-300 shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('cashflowTrendChart').getContext('2d');
        const incomeGradient = ctx.createLinearGradient(0, 0, 0, 300);
        incomeGradient.addColorStop(0, 'rgba(5, 150, 105, 0.1)');
        incomeGradient.addColorStop(1, 'rgba(255, 255, 255, 0)');

        const expenseGradient = ctx.createLinearGradient(0, 0, 0, 300);
        expenseGradient.addColorStop(0, 'rgba(198, 40, 40, 0.1)');
        expenseGradient.addColorStop(1, 'rgba(255, 255, 255, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($days),
                datasets: [
                    {
                        label: 'Masuk',
                        data: @json($incomeTrend),
                        borderColor: '#059669',
                        backgroundColor: incomeGradient,
                        fill: true,
                        tension: 0.45,
                        borderWidth: 4,
                        pointRadius: 0,
                        pointHoverRadius: 8,
                        pointHoverBackgroundColor: '#059669',
                        pointHoverBorderColor: '#ffffff',
                        pointHoverBorderWidth: 4,
                    },
                    {
                        label: 'Keluar',
                        data: @json($expenseTrend),
                        borderColor: '#C62828',
                        backgroundColor: expenseGradient,
                        fill: true,
                        tension: 0.45,
                        borderWidth: 4,
                        pointRadius: 0,
                        pointHoverRadius: 8,
                        pointHoverBackgroundColor: '#C62828',
                        pointHoverBorderColor: '#ffffff',
                        pointHoverBorderWidth: 4,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { bottom: 10 } },
                interaction: { intersect: false, mode: 'index' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#111111',
                        titleFont: { family: 'Inter', size: 12, weight: '900' },
                        bodyFont: { family: 'Inter', size: 12, weight: '500' },
                        padding: 16,
                        cornerRadius: 15,
                        displayColors: true,
                        boxWidth: 8,
                        boxHeight: 8,
                        boxPadding: 4,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (context.parsed.y !== null) {
                                    label += ': ' + new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { size: 10, weight: '800' },
                            color: '#9ca3af',
                            maxRotation: 0,
                            autoSkip: true,
                            maxTicksLimit: 7
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(229, 231, 235, 0.4)', borderDash: [5, 5], drawBorder: false },
                        ticks: {
                            font: { size: 10, weight: '800' },
                            color: '#9ca3af',
                            padding: 10,
                            callback: function(value) {
                                if (value >= 1000000) return 'Rp ' + (value/1000000).toFixed(1) + 'M';
                                if (value >= 1000) return 'Rp ' + (value/1000) + 'K';
                                return 'Rp ' + value;
                            }
                        }
                    }
                }
            }
        });
    </script>
    @endpush
</x-app-layout>


