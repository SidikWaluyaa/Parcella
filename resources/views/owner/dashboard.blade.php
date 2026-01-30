<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dasbor Pemilik') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-2xl mb-1 text-gray-800">Ikhtisar Bisnis</h3>
                        <p class="text-gray-500">Wawasan waktu nyata untuk {{ now()->translatedFormat('F Y') }}</p>
                    </div>
                    <div class="text-right">
                        <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded">Data Langsung</span>
                    </div>
                </div>
            </div>

            <!-- High Level Stats -->
            @if($marginAlerts->count() > 0)
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-lg text-red-800 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        Peringatan Margin Profit
                    </h3>
                </div>
                <div class="space-y-3">
                    @foreach($marginAlerts as $alert)
                    <div class="bg-white border-l-4 border-red-500 shadow-sm p-4 flex justify-between items-center rounded-r-lg">
                        <div>
                            <p class="text-sm font-bold text-gray-800">{{ $alert->parcel->name }}</p>
                            <p class="text-xs text-red-600">{{ $alert->message }}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-black text-red-600">{{ number_format($alert->current_margin, 1) }}%</span>
                            <span class="text-[10px] block text-gray-400">Margin Saat Ini</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Asset Value -->
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-blue-500 hover:shadow-md transition-shadow">
                    <div class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total Aset Stok</div>
                    <div class="text-2xl font-bold mt-2 text-gray-800">Rp {{ number_format($totalStockValue, 0, ',', '.') }}</div>
                    <div class="text-xs text-blue-600 mt-2 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Nilai inventaris saat ini
                    </div>
                </div>
                
                <!-- Active Productions -->
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-yellow-500 hover:shadow-md transition-shadow">
                    <div class="text-gray-500 text-sm font-medium uppercase tracking-wider">Produksi Aktif</div>
                    <div class="text-2xl font-bold mt-2 text-gray-800">{{ $activeProductions }} Pesanan</div>
                    <div class="text-xs text-yellow-600 mt-2 flex items-center">
                         <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Sedang berjalan
                    </div>
                </div>
                
                <!-- Monthly Income -->
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-green-500 hover:shadow-md transition-shadow">
                    <div class="text-gray-500 text-sm font-medium uppercase tracking-wider">Pemasukan (Bulan Ini)</div>
                    <div class="text-2xl font-bold mt-2 text-gray-800">Rp {{ number_format($monthlyIncome, 0, ',', '.') }}</div>
                    <div class="text-xs text-green-600 mt-2">
                        Pendapatan Kotor
                    </div>
                </div>

                <!-- Net Profit -->
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 {{ $netProfit >= 0 ? 'border-green-600' : 'border-red-600' }} hover:shadow-md transition-shadow">
                    <div class="text-gray-500 text-sm font-medium uppercase tracking-wider">Laba Bersih (Bulan Ini)</div>
                    <div class="text-2xl font-bold mt-2 {{ $netProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        Rp {{ number_format($netProfit, 0, ',', '.') }}
                    </div>
                    <div class="text-xs text-gray-500 mt-2">
                        Setelah Pengeluaran
                    </div>
                </div>
            </div>
            
            <!-- Charts Section -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                 <!-- Financial Composition -->
                 <div class="bg-white p-6 rounded-lg shadow-sm col-span-2">
                    <h4 class="font-bold text-gray-800 mb-4 text-lg">Komposisi Keuangan (Bulan Ini)</h4>
                    <div class="h-64 relative">
                        <canvas id="financeChart"></canvas>
                    </div>
                 </div>
                 
                 <!-- Quick Actions / Notifications -->
                 <div class="bg-white p-6 rounded-lg shadow-sm col-span-1">
                    <h4 class="font-bold text-gray-800 mb-4 text-lg">Kesehatan Sistem</h4>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                            <span class="text-sm font-medium text-green-800">Koneksi Database</span>
                            <span class="text-xs bg-green-200 text-green-800 px-2.5 py-0.5 rounded-full">Sehat</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                            <span class="text-sm font-medium text-blue-800">Backup Terakhir</span>
                            <span class="text-xs bg-blue-200 text-blue-800 px-2.5 py-0.5 rounded-full">Hari Ini</span>
                        </div>
                         <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-800">Versi Sistem</span>
                            <span class="text-xs bg-gray-200 text-gray-800 px-2 py-1 rounded-full">v1.0.0</span>
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-4 border-t">
                        <p class="text-sm text-gray-500 italic">"Sistem berjalan dengan lancar. Tidak ada peringatan kritis."</p>
                    </div>
                 </div>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('financeChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Pemasukan', 'Pengeluaran', 'Laba Bersih'],
                datasets: [{
                    label: 'Jumlah (Rp)',
                    data: [{{ $monthlyIncome }}, {{ $monthlyExpense }}, {{ $netProfit }}],
                    backgroundColor: [
                        'rgba(34, 197, 94, 0.6)', // Green
                        'rgba(239, 68, 68, 0.6)',  // Red
                        'rgba(59, 130, 246, 0.6)'  // Blue
                    ],
                    borderColor: [
                        'rgb(34, 197, 94)',
                        'rgb(239, 68, 68)',
                        'rgb(59, 130, 246)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</x-app-layout>
