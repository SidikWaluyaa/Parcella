<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Data Integrity Suite') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Health Status -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-black text-gray-800 uppercase tracking-widest">Health Monitor</h3>
                    <p class="text-sm text-gray-500 font-medium">Monitoring system inconsistencies and stuck data.</p>
                </div>
                <div class="flex space-x-4">
                    <div class="px-6 py-3 rounded-2xl bg-rose-50 border border-rose-100">
                        <p class="text-[10px] font-black text-rose-400 uppercase tracking-widest">Stuck Orders</p>
                        <p class="text-2xl font-black text-rose-600">{{ count($stuckOrders) }}</p>
                    </div>
                    <div class="px-6 py-3 rounded-2xl bg-amber-50 border border-amber-100">
                        <p class="text-[10px] font-black text-amber-400 uppercase tracking-widest">Variances</p>
                        <p class="text-2xl font-black text-amber-600">{{ count($variances) }}</p>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- Stuck Orders Section -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-rose-600 text-white flex justify-between items-center">
                        <h3 class="font-black uppercase tracking-widest text-sm">Pesanan Macet (> 3 Hari)</h3>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @forelse($stuckOrders as $order)
                        <div class="p-6 hover:bg-rose-50/30 transition-colors">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold text-gray-900">#{{ $order->order_number }} - {{ $order->parcel->name }}</h4>
                                    <p class="text-xs text-rose-500 font-bold uppercase tracking-tighter mt-1">{{ $order->status->value }} • Terakhir Update {{ $order->updated_at->diffForHumans() }}</p>
                                </div>
                                <div class="flex space-x-2">
                                    <form action="{{ route('produksi.orders.start', $order) }}" method="POST">
                                        @csrf
                                        <button class="text-[10px] font-black bg-white border border-rose-100 px-3 py-1.5 rounded-lg text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm">BUMP</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="p-8 text-center">
                            <div class="w-16 h-16 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="h-8 w-8 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <p class="text-sm font-bold text-gray-400 uppercase">Tidak ada data macet</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Stock Variances Section -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-amber-500 text-white flex justify-between items-center">
                        <h3 class="font-black uppercase tracking-widest text-sm">Ketidaksinkronan Stok</h3>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path></svg>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @forelse($variances as $var)
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 mr-4">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">{{ $var['item']->name }}</h4>
                                        <p class="text-xs text-gray-400">Balance: {{ $var['balance'] }} | Actual (Batches): {{ $var['batch_sum'] }}</p>
                                    </div>
                                </div>
                                <form action="{{ route('admin.integrity.sync-stock') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="item_id" value="{{ $var['item']->id }}">
                                    <button class="bg-amber-100 text-amber-700 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-amber-600 hover:text-white transition-all">SYNC</button>
                                </form>
                            </div>
                        </div>
                        @empty
                        <div class="p-8 text-center text-gray-400">
                             <p class="text-sm font-bold uppercase">Semua stok tersinkronisasi</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Trash Bin (Soft Deleted Data) -->
                <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gray-800 text-white flex justify-between items-center">
                        <h3 class="font-black uppercase tracking-widest text-sm">Tempat Sampah (Soft Deleted)</h3>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </div>
                    <div class="p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            @foreach($deletedData as $type => $records)
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest flex items-center">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400 mr-2"></span>
                                        {{ ucfirst($type) }} ({{ count($records) }})
                                    </h4>
                                    @if(count($records) > 0)
                                    <form action="{{ route('admin.integrity.empty-trash') }}" method="POST" onsubmit="return confirm('PERINGATAN: Yakin ingin MENGOSONGKAN SAMPAH untuk kategori {{ ucfirst($type) }}? Semua data di sini akan hilang permanen!');">
                                        @csrf
                                        <input type="hidden" name="type" value="{{ Str::singular($type) }}">
                                        <button class="text-[10px] font-black text-red-500 bg-red-50 border border-red-100 px-2 py-1 rounded hover:bg-red-600 hover:text-white transition-all uppercase">Hapus Semua</button>
                                    </form>
                                    @endif
                                </div>
                                <div class="space-y-3">
                                    @forelse($records as $rec)
                                    <div class="p-3 rounded-xl border border-gray-100 bg-gray-50/50 flex justify-between items-center group">
                                        <span class="text-xs font-bold text-gray-700 truncate mr-2">{{ $rec->name ?? $rec->order_number ?? $rec->email }}</span>
                                        <div class="flex space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <form action="{{ route('admin.integrity.restore') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="type" value="{{ Str::singular($type) }}">
                                                <input type="hidden" name="id" value="{{ $rec->id }}">
                                                <button class="text-indigo-600 font-bold text-[10px] uppercase hover:underline">RESTORE</button>
                                            </form>
                                            <span class="text-gray-300">|</span>
                                            <form action="{{ route('admin.integrity.force-delete') }}" method="POST" onsubmit="return confirm('PERINGATAN: Data ini akan dihapus PERMANEN dan tidak bisa dikembalikan. Lanjutkan?');">
                                                @csrf
                                                <input type="hidden" name="type" value="{{ Str::singular($type) }}">
                                                <input type="hidden" name="id" value="{{ $rec->id }}">
                                                <button class="text-red-600 font-black text-[10px] uppercase hover:underline">HAPUS PERMANEN</button>
                                            </form>
                                        </div>
                                    </div>
                                    @empty
                                    <p class="text-[10px] text-gray-400 italic">Kosong</p>
                                    @endforelse
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
