<x-app-layout>
    <div class="min-h-screen bg-[#FDFDFD] pb-12">
        <!-- Premium Header Area -->
        <div class="bg-white border-b border-gray-100 mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div class="flex items-center space-x-2 text-[#C62828] mb-2">
                            <span class="h-1 w-10 bg-[#C62828] rounded-full"></span>
                            <span class="text-xs font-black uppercase tracking-[0.3em]">Kontrol Manufaktur</span>
                        </div>
                        <h2 class="text-5xl font-black text-gray-900 tracking-tight">
                            Dasbor <span class="text-[#C62828]">Produksi</span>
                        </h2>
                        <p class="text-gray-500 text-sm mt-2 font-medium">Monitoring real-time alur perakitan dan operasional pabrik.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ route('produksi.orders.kanban') }}" class="bg-white text-[#C62828] border-2 border-[#C62828] px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all hover:bg-red-50 flex items-center shadow-sm">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 17V7m3 10V7m3 10V7M6 11h12"></path></svg>
                            Papan Kanban
                        </a>
                        <a href="{{ route('produksi.orders.create') }}" class="bg-[#C62828] text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-red-100 flex items-center hover:bg-[#B71C1C] active:scale-[0.98]">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                            PESANAN BARU
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <!-- Total Active Card -->
                <div class="bg-[#C62828] rounded-[2.5rem] p-8 shadow-2xl shadow-red-200 text-white relative overflow-hidden group">
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <span class="p-3 bg-white/20 rounded-2xl backdrop-blur-md">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            </span>
                            <span class="text-[10px] font-black tracking-widest uppercase opacity-60">Operasi</span>
                        </div>
                        <p class="text-red-100 text-sm font-bold uppercase tracking-wider">Aktif</p>
                        <h3 class="text-5xl font-black mt-1">{{ $stats['total_active'] }}</h3>
                    </div>
                    <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:scale-125 transition-transform"></div>
                </div>

                <!-- In Progress Card -->
                <div class="bg-white rounded-[2.5rem] p-8 shadow-xl shadow-gray-100 border border-red-50 relative overflow-hidden group">
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <span class="p-3 bg-red-50 rounded-2xl">
                                <svg class="w-6 h-6 text-[#C62828]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </span>
                        </div>
                        <p class="text-gray-400 text-sm font-bold uppercase tracking-wider">Berjalan</p>
                        <h3 class="text-5xl font-black mt-1 text-gray-900">{{ $stats['in_progress'] }}</h3>
                    </div>
                </div>

                <!-- Waiting Stock Card -->
                <div class="bg-white rounded-[2.5rem] p-8 shadow-xl shadow-gray-100 border border-red-50 relative overflow-hidden group">
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <span class="p-3 bg-red-50 rounded-2xl">
                                <svg class="w-6 h-6 text-[#C62828]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            </span>
                        </div>
                        <p class="text-gray-400 text-sm font-bold uppercase tracking-wider">Tunda Stok</p>
                        <h3 class="text-5xl font-black mt-1 text-gray-900">{{ $stats['waiting_stock'] }}</h3>
                    </div>
                </div>

                <!-- QC Card -->
                <div class="bg-white rounded-[2.5rem] p-8 shadow-xl shadow-gray-100 border border-red-50 relative overflow-hidden group">
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <span class="p-3 bg-emerald-50 rounded-2xl">
                                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </span>
                        </div>
                        <p class="text-gray-400 text-sm font-bold uppercase tracking-wider">Review QC</p>
                        <h3 class="text-5xl font-black mt-1 text-emerald-600">{{ $stats['under_qc'] }}</h3>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <!-- Left Content: Active Orders -->
                <div class="lg:col-span-2 space-y-10">
                    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-100 border border-red-50 overflow-hidden">
                        <div class="px-8 py-8 border-b border-gray-50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h3 class="text-2xl font-black text-gray-900 tracking-tight">Antrian <span class="text-[#C62828]">Perakitan</span></h3>
                                <p class="text-gray-500 text-sm font-medium">Monitoring progress order spesifik.</p>
                            </div>
                            <a href="{{ route('produksi.orders.index') }}" class="text-xs font-black text-[#C62828] uppercase tracking-widest hover:underline">Semua Pesanan →</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-gray-50/50">
                                    <tr>
                                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Detail Pesanan</th>
                                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Tim PIC</th>
                                        <th class="px-8 py-5"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @forelse($activeOrders as $order)
                                    <tr class="hover:bg-red-50/30 transition-colors group">
                                        <td class="px-8 py-6">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center mr-4 group-hover:bg-[#C62828] transition-colors">
                                                    <svg class="w-5 h-5 text-gray-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                                </div>
                                                <div>
                                                    <span class="block text-sm font-black text-gray-900 mb-0.5 tracking-tight">{{ $order->parcel->name }}</span>
                                                    <div class="flex items-center text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                                        <span class="text-[#C62828] mr-2">{{ $order->order_number }}</span>
                                                        <span>{{ $order->quantity }} Unit</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            @php
                                                $color = $order->status->color();
                                                $cssClass = match($color) {
                                                    'gray' => 'bg-gray-100 text-gray-700',
                                                    'blue' => 'bg-blue-50 text-blue-700 font-black',
                                                    'yellow' => 'bg-amber-50 text-amber-700 font-black',
                                                    'green' => 'bg-emerald-50 text-emerald-700 font-black',
                                                    'red' => 'bg-red-50 text-[#C62828] font-black',
                                                    default => 'bg-gray-100 text-gray-700',
                                                };
                                            @endphp
                                            <span class="px-3 py-1.5 rounded-xl text-[9px] uppercase tracking-widest border border-transparent {{ $cssClass }}">
                                                {{ $order->status->label() }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-6 text-center">
                                            <div class="flex -space-x-3 overflow-hidden">
                                                @foreach($order->assignments->take(3) as $assignment)
                                                    <div class="inline-block h-8 w-8 rounded-full ring-4 ring-white bg-[#C62828] text-white text-[10px] font-black flex items-center justify-center uppercase shadow-sm" title="{{ $assignment->user->name }}">
                                                        {{ substr($assignment->user->name, 0, 1) }}
                                                    </div>
                                                @endforeach
                                                @if($order->assignments->count() > 3)
                                                    <div class="inline-block h-8 w-8 rounded-full ring-4 ring-white bg-gray-100 text-gray-500 text-[10px] font-black flex items-center justify-center shadow-sm">
                                                        +{{ $order->assignments->count() - 3 }}
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-8 py-6 text-right">
                                            <a href="{{ route('produksi.orders.show', $order) }}" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-gray-50 text-gray-400 hover:bg-[#C62828] hover:text-white transition-all">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="px-8 py-20 text-center">
                                            <div class="max-w-xs mx-auto">
                                                <div class="w-20 h-20 bg-gray-50 rounded-[2rem] flex items-center justify-center mx-auto mb-6">
                                                    <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                                </div>
                                                <h4 class="text-gray-900 font-black tracking-tight mb-2">Pabrik Sedang Berhenti</h4>
                                                <p class="text-gray-400 text-sm font-medium leading-relaxed">Saat ini tidak ada antrian perakitan yang aktif.</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Waste Performance Card -->
                    <div class="bg-gradient-to-br from-[#C62828] to-[#B71C1C] rounded-[3rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-red-200">
                        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-8">
                            <div>
                                <h4 class="text-red-100 font-black uppercase text-xs tracking-[0.3em] mb-4">Performa: Tingkat Limbah</h4>
                                <div class="flex items-baseline gap-3">
                                    <span class="text-6xl font-black">{{ number_format($wasteRate, 2) }}%</span>
                                    <div class="bg-white/20 px-4 py-1.5 rounded-full backdrop-blur-md">
                                        <span class="text-[10px] font-black uppercase tracking-widest text-white">Bulan Ini</span>
                                    </div>
                                </div>
                                <p class="text-red-100/70 text-sm mt-4 font-medium max-w-sm">Tingkat kegagalan produksi yang terdeteksi selama proses Quality Control di modul perakitan.</p>
                            </div>
                            <div class="hidden md:block">
                                <div class="w-32 h-32 bg-white/20 rounded-[2.5rem] flex items-center justify-center backdrop-blur-xl border border-white/20">
                                    <svg class="w-14 h-14 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </div>
                            </div>
                        </div>
                        <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-white/10 rounded-full blur-3xl opacity-50"></div>
                    </div>
                </div>

                <!-- Right Sidebar: Stats & Activities -->
                <div class="space-y-10">
                    <!-- Distribution Chart Card -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-gray-100 border border-red-50">
                        <h3 class="text-xl font-black text-gray-900 tracking-tight mb-8">Distribusi <span class="text-[#C62828]">Status</span></h3>
                        <div class="relative h-64 mb-8">
                            <canvas id="statusChart"></canvas>
                        </div>
                        <div class="space-y-4">
                            @foreach($statusDistribution as $label => $count)
                                <div class="flex justify-between items-center group">
                                    <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">{{ $label }}</span>
                                    <span class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center text-sm font-black text-gray-900 group-hover:bg-[#C62828] group-hover:text-white transition-all shadow-sm">
                                        {{ $count }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Trending Products -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-gray-100 border border-red-50">
                        <h3 class="text-xl font-black text-gray-900 tracking-tight mb-8">Produk <span class="text-[#C62828]">Populer</span></h3>
                        <div class="space-y-6">
                            @foreach($topParcels as $parcel)
                            <div class="flex items-center justify-between group">
                                <div class="flex-1">
                                    <span class="block text-sm font-black text-gray-900 tracking-tight group-hover:text-[#C62828] transition-colors">{{ $parcel->name }}</span>
                                    <div class="w-full bg-gray-100 h-1.5 rounded-full mt-2 overflow-hidden">
                                        <div class="bg-[#C62828] h-full rounded-full transition-all duration-1000" style="width: {{ ($parcel->production_orders_count / ($topParcels->max('production_orders_count') ?: 1)) * 100 }}%"></div>
                                    </div>
                                </div>
                                <span class="ml-4 text-[11px] font-black text-gray-900 bg-gray-50 px-3 py-1.5 rounded-xl border border-gray-100">{{ $parcel->production_orders_count }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Recent Activities -->
                    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-100 border border-red-50 overflow-hidden">
                        <div class="px-8 py-8 border-b border-gray-50 bg-white">
                            <h3 class="text-xl font-black text-gray-900 tracking-tight">Log <span class="text-[#C62828]">Aktivitas</span></h3>
                        </div>
                        <div class="px-8 py-8 flex flex-col space-y-8 max-h-[500px] overflow-y-auto custom-scrollbar">
                            @forelse($recentActivities as $log)
                            <div class="flex items-start group">
                                <div class="relative flex items-center justify-center flex-shrink-0 w-10 h-10 mr-4 bg-red-50 rounded-[1rem] group-hover:bg-[#C62828] transition-all">
                                    <div class="w-2 h-2 bg-[#C62828] rounded-full group-hover:bg-white transition-all"></div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-[11px] font-black text-gray-900 leading-tight uppercase tracking-wider mb-1">
                                        {{ $log->user->name }}
                                    </p>
                                    <p class="text-xs text-gray-500 font-medium leading-relaxed mb-1">
                                        {{ $log->action }} <span class="text-[#C62828] font-black">#{{ $log->productionOrder?->order_number ?? 'N/A' }}</span>
                                    </p>
                                    <p class="text-[9px] text-gray-300 font-black uppercase tracking-tighter">
                                        {{ $log->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-10">
                                <p class="text-[10px] text-gray-300 font-black uppercase tracking-widest italic">Belum ada aktivitas.</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('statusChart').getContext('2d');
            const data = {
                labels: @json(array_keys($statusDistribution->toArray())),
                datasets: [{
                    data: @json(array_values($statusDistribution->toArray())),
                    backgroundColor: [
                        '#C62828', // red
                        '#1e293b', // slate
                        '#f59e0b', // amber
                        '#10b981', // emerald
                        '#f87171', // light red
                    ],
                    borderWidth: 0,
                    hoverOffset: 20,
                    borderRadius: 10
                }]
            };
            new Chart(ctx, {
                type: 'doughnut',
                data: data,
                options: {
                    plugins: {
                        legend: { display: false }
                    },
                    cutout: '80%',
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        animateScale: true,
                        animateRotate: true
                    }
                }
            });
        });
    </script>
    @endpush

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #F1F5F9; border-radius: 20px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #E2E8F0; }
        
        /* Premium Shadows */
        .shadow-premium {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.03);
        }
    </style>
</x-app-layout>

