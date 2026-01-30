<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Admin Command Center') }}
            </h2>
            <div class="flex space-x-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                    <span class="w-2 h-2 bg-emerald-500 rounded-full mr-2 animate-pulse"></span>
                    Sistem Optimal
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Analytics Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- User Stat -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Pengguna Aktif</p>
                    <div class="flex items-end justify-between">
                        <h3 class="text-3xl font-black text-gray-800">{{ $activeUsers }}</h3>
                        <span class="text-emerald-500 font-bold text-xs mb-1 group flex items-center">
                             Staf Terverifikasi
                        </span>
                    </div>
                </div>

                <!-- Production Stat -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Produksi (Bulan Ini)</p>
                    <div class="flex items-end justify-between">
                        <h3 class="text-3xl font-black text-gray-800">{{ number_format($totalProduction) }}</h3>
                        <span class="text-indigo-500 font-bold text-xs mb-1">Unit Parcel</span>
                    </div>
                </div>

                <!-- QC Stat -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">QC Pass Rate</p>
                    <div class="flex items-end justify-between">
                        <h3 class="text-3xl font-black text-gray-800">{{ number_format($qcRate, 1) }}%</h3>
                        <div class="h-2 w-24 bg-gray-100 rounded-full overflow-hidden mb-2">
                            <div class="h-full bg-emerald-500" style="width: {{ $qcRate }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- System Health -->
                <div class="bg-indigo-600 p-6 rounded-2xl shadow-lg border-none text-white">
                    <p class="text-xs font-bold text-indigo-100 uppercase tracking-widest mb-1">Status Keamanan</p>
                    <h3 class="text-xl font-bold">Semua Aman</h3>
                    <p class="text-[10px] text-indigo-200 mt-2">Enkripsi SSL & Database Aktif</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Revenue Trend -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800 mb-6 font-primary">Analisis Arus Kas (6 Bulan Terakhir)</h3>
                        <div class="h-[350px]">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>

                    <!-- Activity Log -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-100 bg-white">
                            <h3 class="text-lg font-bold text-gray-800">Log Aktivitas Sistem</h3>
                        </div>
                        <div class="divide-y divide-gray-50 max-h-[400px] overflow-y-auto custom-scrollbar">
                            @foreach($recentActivities as $log)
                            <div class="p-4 hover:bg-gray-50 transition-colors">
                                <div class="flex items-start">
                                    <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center mr-3 flex-shrink-0">
                                        <span class="text-[10px] font-black text-gray-500">{{ substr($log->user->name, 0, 1) }}</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm">
                                            <span class="font-bold text-gray-900">{{ $log->user->name }}</span>
                                            <span class="text-gray-500">{{ $log->action }}</span>
                                            <span class="font-semibold text-indigo-600">{{ class_basename($log->model_type) }} #{{ $log->model_id }}</span>
                                        </p>
                                        <p class="text-[10px] text-gray-400 font-medium mt-1 uppercase">
                                            {{ $log->created_at->diffForHumans() }} • IP: {{ $log->ip_address }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Side Panels -->
                <div class="space-y-8">
                    <!-- Stock Distribution -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800 mb-6">Valuasi Stok per Kategori</h3>
                        <div class="h-[250px] relative">
                            <canvas id="stockChart"></canvas>
                        </div>
                        <div class="mt-6 space-y-3">
                            @foreach($stockDistribution as $stock)
                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center">
                                    <span class="w-2 h-2 rounded-full mr-2" style="background-color: {{ ['#10b981', '#3b82f6', '#f59e0b', '#ef4444', '#8b5cf6'][$loop->index % 5] }}"></span>
                                    <span class="font-bold text-gray-600">{{ $stock->category }}</span>
                                </div>
                                <span class="font-black text-gray-900">Rp {{ number_format($stock->total_value/1000000, 1) }}M</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Shortcut Cards -->
                    <div class="grid grid-cols-1 gap-4">
                        <a href="{{ route('admin.users.index') }}" class="group bg-white p-4 rounded-xl border border-gray-100 hover:border-indigo-300 hover:shadow-md transition-all flex items-center">
                            <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center mr-4 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-sm">Kelola Pengguna</h4>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">Edit Role & Izin</p>
                            </div>
                        </a>

                        <a href="{{ route('admin.settings.index') }}" class="group bg-white p-4 rounded-xl border border-gray-100 hover:border-amber-300 hover:shadow-md transition-all flex items-center">
                            <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center mr-4 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-sm">Pengaturan Sistem</h4>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">Konfigurasi Global</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Cashflow Chart
        new Chart(document.getElementById('revenueChart'), {
            type: 'bar',
            data: {
                labels: @json($months),
                datasets: [
                    {
                        label: 'Pendapatan',
                        data: @json($revenueTrend),
                        backgroundColor: '#10b981',
                        borderRadius: 8,
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json($expenseTrend),
                        backgroundColor: '#ef4444',
                        borderRadius: 8,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { grid: { display: false } },
                    y: { 
                        beginAtZero: true, 
                        grid: { color: '#f3f4f6' },
                        ticks: {
                            callback: v => 'Rp ' + (v/1000000) + 'M'
                        }
                    }
                },
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, font: { weight: 'bold' } } }
                }
            }
        });

        // Stock Distribution Chart
        new Chart(document.getElementById('stockChart'), {
            type: 'doughnut',
            data: {
                labels: @json($stockDistribution->pluck('category')),
                datasets: [{
                    data: @json($stockDistribution->pluck('total_value')),
                    backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#ef4444', '#8b5cf6'],
                    borderWidth: 0,
                    hoverOffset: 20
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
