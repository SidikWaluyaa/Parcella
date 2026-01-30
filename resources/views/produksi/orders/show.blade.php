<x-app-layout>
    <div class="min-h-screen bg-[#FDFDFD] pb-12">
        <!-- Premium Header Area -->
        <div class="bg-white border-b border-gray-100 mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div class="flex items-center space-x-2 text-[#C62828] mb-2">
                            <span class="h-1 w-10 bg-[#C62828] rounded-full"></span>
                            <span class="text-xs font-black uppercase tracking-[0.3em]">Pelacakan Pesanan</span>
                        </div>
                        <h2 class="text-5xl font-black text-gray-900 tracking-tight">
                            Detail <span class="text-[#C62828]">Pesanan</span>
                        </h2>
                        <div class="flex items-center mt-3 space-x-3">
                            <span class="bg-gray-900 text-white px-3 py-1 rounded-xl text-[10px] font-black tracking-widest uppercase shadow-lg shadow-gray-200">#{{ $order->order_number }}</span>
                            <p class="text-gray-500 text-sm font-medium italic">Monitor progress detil perakitan produk.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('produksi.orders.index') }}" class="bg-white text-gray-500 border border-gray-200 px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all hover:bg-gray-50 shadow-sm flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            KEMBALI KE DAFTAR
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Professional Progress Stepper -->
            <div class="bg-white rounded-[3rem] shadow-xl shadow-gray-100 border border-red-50 mb-10 p-12 relative overflow-hidden">
                <div class="relative z-10">
                    <div class="relative pt-4">
                        <!-- Progress Bar Background -->
                        <div class="absolute top-[20px] left-0 w-full h-1 bg-gray-100 rounded-full"></div>
                        
                        @php
                            $statuses = [
                                \App\Enums\ProductionStatusEnum::DRAFT,
                                \App\Enums\ProductionStatusEnum::ASSIGNED,
                                \App\Enums\ProductionStatusEnum::WAITING_STOCK,
                                \App\Enums\ProductionStatusEnum::IN_PROGRESS,
                                \App\Enums\ProductionStatusEnum::UNDER_QC,
                                \App\Enums\ProductionStatusEnum::COMPLETED,
                            ];
                            $currentIndex = array_search($order->status, $statuses);
                        @endphp

                        <!-- Active Progress Bar -->
                        <div class="absolute top-[20px] left-0 h-1 bg-[#C62828] rounded-full transition-all duration-1000 ease-in-out shadow-[0_0_15px_rgba(198,40,40,0.4)]" 
                             style="width: {{ $currentIndex / (count($statuses) - 1) * 100 }}%"></div>

                        <div class="relative flex justify-between">
                            @foreach($statuses as $index => $status)
                                <div class="flex flex-col items-center">
                                    <div class="w-10 h-10 rounded-2xl flex items-center justify-center z-10 
                                        {{ $index <= $currentIndex ? 'bg-[#C62828] text-white shadow-xl shadow-red-200' : 'bg-white border-2 border-gray-100 text-gray-300 shadow-sm shadow-gray-50' }} 
                                        transition-all duration-500 transform {{ $index === $currentIndex ? 'scale-125' : '' }}">
                                        @if($index < $currentIndex || $order->status === \App\Enums\ProductionStatusEnum::COMPLETED && $index === $currentIndex)
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        @else
                                            <span class="text-xs font-black">{{ $index + 1 }}</span>
                                        @endif
                                    </div>
                                    <div class="mt-6 text-[10px] md:text-[11px] font-black uppercase tracking-widest {{ $index <= $currentIndex ? 'text-gray-900' : 'text-gray-400' }} text-center max-w-[80px] leading-tight">
                                        {{ $status->label() }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-red-50/30 rounded-full blur-3xl"></div>
            </div>

            <!-- Workflow Actions Bar -->
            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-100 border border-red-50 mb-10 p-8 flex flex-col md:flex-row md:items-center justify-between gap-6 overflow-hidden relative">
                 <div class="relative z-10 flex flex-wrap items-center gap-6">
                    <div class="flex flex-col">
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Status Saat Ini</span>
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
                        <span class="px-5 py-2.5 rounded-2xl text-[11px] uppercase tracking-widest border border-transparent shadow-sm {{ $cssClass }}">
                            {{ $order->status->label() }}
                        </span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Tingkat Prioritas</span>
                        <span class="px-5 py-2.5 rounded-2xl text-[11px] font-black uppercase tracking-widest bg-{{ $order->priority->color() }}-50 text-{{ $order->priority->color() }}-700 border border-{{ $order->priority->color() }}-100 shadow-sm">
                            {{ $order->priority->label() }}
                        </span>
                    </div>
                 </div>
                 
                 <div class="relative z-10 flex flex-wrap gap-4">
                    <!-- Workflow Buttons Logic -->
                    @if($order->status == \App\Enums\ProductionStatusEnum::DRAFT)
                        <a href="{{ route('produksi.orders.assign', $order) }}" class="bg-[#C62828] text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-red-100 flex items-center hover:bg-[#B71C1C] active:scale-[0.98]">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                            TUGASKAN PIC
                        </a>
                    @endif

                    @if($order->status == \App\Enums\ProductionStatusEnum::ASSIGNED)
                        <a href="{{ route('produksi.orders.assign', $order) }}" class="bg-white text-gray-500 border-2 border-gray-100 px-6 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-gray-50 transition-all">Tugaskan Ulang PIC</a>
                        <form action="{{ route('produksi.orders.request-stock', $order) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-[#C62828] text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-red-100 flex items-center hover:bg-[#B71C1C] active:scale-[0.98]" onclick="return confirm('Minta stok ke gudang?')">
                                MINTA STOK KE GUDANG
                            </button>
                        </form>
                    @endif

                    @if($order->status == \App\Enums\ProductionStatusEnum::WAITING_STOCK)
                         @if(auth()->user()->hasRole('gudang'))
                            <form action="{{ route('gudang.orders.approve', $order) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-emerald-600 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-emerald-100 flex items-center hover:bg-emerald-700 active:scale-[0.98]" onclick="return confirm('Setujui stok?')">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    SETUJUI & MULAI PRODUKSI
                                </button>
                            </form>
                         @else
                            <div class="flex items-center text-amber-600 bg-amber-50 px-8 py-4 rounded-2xl border border-amber-100 shadow-sm animate-pulse">
                                <svg class="w-6 h-6 mr-3 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span class="text-[11px] font-black uppercase tracking-widest">MENUNGGU PERSETUJUAN GUDANG...</span>
                            </div>
                         @endif
                    @endif

                    @if($order->status == \App\Enums\ProductionStatusEnum::IN_PROGRESS)
                        <div class="flex flex-col text-right mr-6 justify-center">
                            <span class="text-[8px] font-black text-emerald-600 uppercase tracking-widest">PROSES BERJALAN</span>
                            <span class="text-xs font-black text-gray-400 font-mono italic">Mulai: {{ $order->started_at?->format('d M H:i') }}</span>
                        </div>
                        <form action="{{ route('produksi.orders.finish', $order) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-[#C62828] text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-red-100 flex items-center hover:bg-[#B71C1C] active:scale-[0.98]" onclick="return confirm('Selesaikan produksi?')">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                SELESAIKAN PRODUKSI
                            </button>
                        </form>
                    @endif

                    @if($order->status == \App\Enums\ProductionStatusEnum::UNDER_QC)
                        <button onclick="document.getElementById('pass-qc-modal').classList.remove('hidden')" class="bg-emerald-600 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-emerald-100 flex items-center hover:bg-emerald-700 active:scale-[0.98]">
                            LULUS QC
                        </button>
                        <button onclick="document.getElementById('fail-qc-modal').classList.remove('hidden')" class="bg-[#C62828] text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-red-100 flex items-center hover:bg-[#B71C1C] active:scale-[0.98]">
                            GAGAL QC
                        </button>
                    @endif
                 </div>
                 <div class="absolute -left-10 -bottom-10 w-48 h-48 bg-gray-50 rounded-full blur-3xl opacity-50"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Order Info -->
                <div class="md:col-span-2 space-y-10">
                    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-100 border border-red-50 p-10 relative overflow-hidden">
                        <div class="relative z-10">
                            <h3 class="text-2xl font-black text-gray-900 tracking-tight mb-8">Informasi <span class="text-[#C62828]">Pesanan</span></h3>
                            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-10">
                                <div>
                                     <dt class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Produk Parcel</dt>
                                     <dd class="flex items-center">
                                         <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center mr-4 text-[#C62828]">
                                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                         </div>
                                         <span class="text-lg font-black text-gray-900 tracking-tight">{{ $order->parcel->name }}</span>
                                     </dd>
                                 </div>
                                 <div>
                                     <dt class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Target Kuantitas</dt>
                                     <dd class="text-3xl font-black text-[#C62828] tracking-tighter">{{ $order->quantity }} <span class="text-xs font-bold text-gray-400 uppercase ml-1">Unit</span></dd>
                                 </div>
                                 <div>
                                     <dt class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Informasi Klien</dt>
                                     <dd class="flex flex-col">
                                         <span class="text-sm font-black text-gray-900">{{ $order->customer_name ?? '-' }}</span>
                                         @if($order->customer_phone)
                                             <span class="text-[11px] font-mono text-[#C62828] mt-1">{{ $order->customer_phone }}</span>
                                         @endif
                                     </dd>
                                 </div>
                                 <div>
                                     <dt class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Jatuh Tempo / Tenggat Waktu</dt>
                                    <dd class="inline-flex items-center px-4 py-2 rounded-xl {{ $order->due_date && $order->due_date->isPast() ? 'bg-red-50 text-red-600 animate-pulse shadow-sm shadow-red-100 border border-red-100' : 'bg-gray-50 text-gray-900 border border-transparent' }}">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <span class="text-sm font-black">{{ $order->due_date ? $order->due_date->format('d M Y, H:i') : 'TIDAK ADA' }}</span>
                                    </dd>
                                </div>
                                @if($order->notes)
                                <div class="col-span-full">
                                    <dt class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Catatan Produksi</dt>
                                    <dd class="text-sm text-gray-600 italic leading-relaxed bg-gray-50/50 p-6 rounded-2xl border border-dashed border-gray-200">"{{ $order->notes }}"</dd>
                                </div>
                                @endif

                                @if($order->qc_passed_at || $order->qc_failed_at)
                                <div class="col-span-full mt-4 bg-gray-900 rounded-[2rem] p-8 text-white relative overflow-hidden shadow-2xl shadow-gray-300">
                                    <div class="relative z-10">
                                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-[0.3em] mb-4">Laporan Inspeksi</p>
                                        <div class="flex items-center mb-4">
                                            @if($order->qc_passed_at)
                                                <div class="w-12 h-12 bg-emerald-500/20 text-emerald-400 rounded-2xl flex items-center justify-center mr-4 backdrop-blur-md shadow-lg shadow-emerald-900/40">
                                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                </div>
                                                <div>
                                                    <h4 class="text-xl font-black tracking-tight text-white uppercase">Lulus Kontrol Kualitas</h4>
                                                    <p class="text-[10px] font-bold text-emerald-400 uppercase tracking-widest mt-1">Diproses pada {{ $order->qc_passed_at->format('d M Y, H:i') }}</p>
                                                </div>
                                            @else
                                                <div class="w-12 h-12 bg-red-500/20 text-red-400 rounded-2xl flex items-center justify-center mr-4 backdrop-blur-md shadow-lg shadow-red-900/40">
                                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                                </div>
                                                <div>
                                                    <h4 class="text-xl font-black tracking-tight text-white uppercase">Gagal Audit</h4>
                                                    <p class="text-[10px] font-bold text-red-400 uppercase tracking-widest mt-1">Ditemukan masalah pada {{ $order->qc_failed_at->format('d M Y, H:i') }}</p>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="bg-white/5 p-5 rounded-2xl border border-white/10 italic text-sm text-gray-300">
                                            "{{ $order->qc_notes }}"
                                        </div>
                                    </div>
                                    <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/5 rounded-full blur-3xl"></div>
                                </div>
                                @endif
                            </dl>
                        </div>
                        <div class="absolute -left-20 -top-20 w-80 h-80 bg-red-50/50 rounded-full blur-3xl opacity-50"></div>
                    </div>

                    <!-- Material Requirements -->
                    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-100 border border-red-50 p-10 overflow-hidden">
                        <div class="flex items-center justify-between mb-8">
                            <h3 class="text-2xl font-black text-gray-900 tracking-tight">Kebutuhan <span class="text-[#C62828]">Material</span></h3>
                            @if($order->wastes->isNotEmpty())
                                <div class="px-5 py-2.5 bg-red-50 text-[#C62828] rounded-[1.2rem] flex items-center shadow-sm shadow-red-100 border border-red-100">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    <span class="text-[10px] font-black uppercase tracking-widest">Peringatan: Temuan Waste</span>
                                </div>
                            @endif
                        </div>
                        <div class="overflow-x-auto -mx-10 px-10">
                            <table class="w-full text-left">
                                <thead class="bg-gray-50/50">
                                    <tr>
                                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Item / Data Batch</th>
                                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Rasio</th>
                                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Kebutuhan Total</th>
                                        @if($order->wastes->isNotEmpty())
                                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest text-[#C62828]">Waste</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach($order->parcel->parcelItems as $item)
                                    <tr class="group">
                                        <td class="px-8 py-6">
                                            <div class="flex flex-col">
                                                <span class="text-sm font-black text-gray-900 group-hover:text-[#C62828] transition-colors tracking-tight">{{ $item->item->name }}</span>
                                                @php 
                                                    $itemBatches = $order->usedBatches->where('item_id', $item->item_id); 
                                                @endphp
                                                @if($itemBatches->isNotEmpty())
                                                    <div class="mt-3 flex flex-wrap gap-2">
                                                        @foreach($itemBatches as $ub)
                                                            <span class="px-2 py-1 bg-gray-50 text-[8px] font-bold text-gray-500 rounded-lg border border-gray-200">
                                                                Batch: {{ $ub->batch_number }} ({{ $ub->pivot->quantity_used }} {{ $item->item->unit }})
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <span class="text-xs font-bold text-gray-400">{{ $item->quantity }} <span class="text-[8px] uppercase font-black">{{ $item->item->unit }}</span> / Unit</span>
                                        </td>
                                        <td class="px-8 py-6">
                                            <span class="inline-flex items-center px-4 py-2 bg-gray-900 text-white rounded-xl text-xs font-black tracking-widest shadow-lg shadow-gray-200">
                                                {{ $item->quantity * $order->quantity }} {{ $item->item->unit }}
                                            </span>
                                        </td>
                                        @if($order->wastes->isNotEmpty())
                                            <td class="px-8 py-6">
                                                @php $w = $order->wastes->where('item_id', $item->item_id)->sum('quantity'); @endphp
                                                @if($w > 0)
                                                    <span class="text-xs text-[#C62828] font-black shadow-[0_0_15px_rgba(198,40,40,0.1)] px-3 py-1 bg-red-50 rounded-lg border border-red-100">
                                                        +{{ $w }} {{ $item->item->unit }}
                                                    </span>
                                                @else
                                                    <span class="text-gray-300 text-[10px] font-black">-</span>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- PID & History -->
                <div class="space-y-10">
                    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-100 border border-red-50 p-8">
                        <h3 class="text-xl font-black text-gray-900 tracking-tight mb-8 text-center uppercase text-xs tracking-[0.3em]">Penugasan Personel</h3>
                        @if($order->assignments->isEmpty())
                            <div class="flex flex-col items-center py-6 text-center">
                                <div class="w-16 h-16 bg-gray-50 rounded-[1.5rem] flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 15.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                </div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest italic">Belum ada tim yang ditugaskan</p>
                            </div>
                        @else
                            <div class="space-y-4">
                                @foreach($order->assignments as $assign)
                                <div class="flex items-center p-3 rounded-2xl hover:bg-gray-50 transition-colors border border-transparent hover:border-gray-100 group">
                                    <div class="h-10 w-10 rounded-2xl bg-gray-900 text-white flex items-center justify-center text-xs font-black shadow-lg shadow-gray-200 group-hover:bg-[#C62828] transition-all">
                                        {{ substr($assign->user->name, 0, 1) }}
                                    </div>
                                    <div class="ml-4 flex flex-col">
                                        <span class="text-sm font-black text-gray-900 tracking-tight">{{ $assign->user->name }}</span>
                                        <span class="text-[9px] font-bold text-gray-400 uppercase tracking-[0.2em]">Staf Produksi</span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-100 border border-red-50 p-8 overflow-hidden relative">
                        <h3 class="text-xl font-black text-gray-900 tracking-tight mb-8 text-center uppercase text-xs tracking-[0.3em]">Timeline Audit</h3>
                        <div class="space-y-10 relative">
                            <!-- Vertical Line decoration -->
                            <div class="absolute left-[19px] top-2 bottom-4 w-0.5 bg-gray-100 rounded-full"></div>
                            
                            @foreach($order->logs->sortByDesc('created_at')->take(10) as $log)
                                <div class="relative pl-12 group">
                                    <div class="absolute left-0 top-1.5 h-10 w-10 rounded-2xl bg-white border-2 border-gray-50 flex items-center justify-center z-10 group-hover:border-[#C62828] transition-all shadow-sm">
                                        <div class="w-2.5 h-2.5 bg-gray-200 rounded-full group-hover:bg-[#C62828] group-hover:animate-pulse transition-all"></div>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1.5">{{ $log->created_at->format('d M, H:i') }}</span>
                                        <p class="text-xs font-black text-gray-900 leading-tight mb-1 group-hover:text-[#C62828] transition-colors">{{ $log->action }}</p>
                                        <p class="text-[10px] text-gray-400 font-bold italic">Oleh {{ $log->user->name }}</p>
                                    </div>
                                </div>
                            @endforeach
                            @if($order->logs->count() > 10)
                                <p class="text-center text-[9px] font-black text-gray-300 uppercase tracking-widest mt-6">+ Log lainnya tersedia di riwayat</p>
                            @endif
                        </div>
                    </div>
                </div>

                @if(auth()->user()->hasRole('finance') || auth()->user()->hasRole('admin') || auth()->user()->hasRole('owner'))
                <!-- Finance Analysis Card -->
                <div class="col-span-full">
                    <div class="bg-gradient-to-br from-gray-900 to-slate-800 rounded-[3rem] p-12 text-white relative overflow-hidden shadow-2xl shadow-gray-300">
                        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-12">
                            <div class="max-w-md">
                                <div class="flex items-center space-x-3 mb-6">
                                    <div class="w-12 h-12 bg-white/10 rounded-[1.2rem] flex items-center justify-center backdrop-blur-md border border-white/20">
                                        <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16V15"></path></svg>
                                    </div>
                                    <h3 class="text-3xl font-black tracking-tight">Analisis <span class="text-[#C62828]">Finansial</span></h3>
                                </div>
                                <p class="text-gray-400 text-sm font-medium leading-relaxed">Estimasi real-time performa laba kotor berdasarkan biaya material dan tingkat waste yang terjadi.</p>
                                <div class="mt-8">
                                    <span class="bg-[#C62828] text-white px-5 py-2 rounded-xl text-[10px] font-black tracking-[0.2em] uppercase">Laporan Rahasia</span>
                                </div>
                            </div>
                            
                            @php
                                $totalCogs = 0;
                                foreach($order->parcel->parcelItems as $pItem) {
                                    $wasteQty = $order->wastes->where('item_id', $pItem->item_id)->sum('quantity');
                                    $totalQtyUsed = ($pItem->quantity * $order->quantity) + $wasteQty;
                                    $totalCogs += $pItem->item->purchase_price * $totalQtyUsed;
                                }
                                $estimatedRevenue = $order->parcel->selling_price * $order->quantity;
                                $grossProfit = $estimatedRevenue - $totalCogs;
                                $margin = $estimatedRevenue > 0 ? ($grossProfit / $estimatedRevenue) * 100 : 0;
                            @endphp

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 flex-1">
                                <div class="bg-white/5 p-8 rounded-[2rem] border border-white/10 backdrop-blur-md hover:bg-white/10 transition-colors">
                                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3">Total HPP (Selesai)</p>
                                    <div class="text-2xl font-black tracking-tight">Rp {{ number_format($totalCogs, 0, ',', '.') }}</div>
                                </div>
                                <div class="bg-white/5 p-8 rounded-[2rem] border border-white/10 backdrop-blur-md hover:bg-white/10 transition-colors">
                                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3">Estimasi Pendapatan</p>
                                    <div class="text-2xl font-black tracking-tight">Rp {{ number_format($estimatedRevenue, 0, ',', '.') }}</div>
                                </div>
                                <div class="bg-white/5 p-8 rounded-[2rem] border border-white/10 backdrop-blur-md hover:bg-white/10 transition-colors">
                                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3">Laba Kotor</p>
                                    <div class="text-3xl font-black tracking-tighter {{ $grossProfit >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                                        Rp {{ number_format($grossProfit, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div class="bg-[#C62828] p-8 rounded-[2rem] border border-white/10 shadow-2xl shadow-red-900/50 group">
                                    <p class="text-[9px] font-black text-white/60 uppercase tracking-[0.2em] mb-3">Margin Laba Bersih</p>
                                    <div class="flex items-baseline gap-2">
                                        <span class="text-4xl font-black tracking-tighter">{{ number_format($margin, 1) }}%</span>
                                        <svg class="w-5 h-5 text-white/40 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-12 text-[10px] text-gray-500 font-bold uppercase tracking-widest flex items-center">
                            <svg class="w-4 h-4 mr-2 text-[#C62828]/50" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                            Penghitungan modal mencakup biaya item x kuantitas + akumulasi waste bahan baku.
                        </div>
                        <div class="absolute -left-20 bottom-0 w-64 h-64 bg-[#C62828]/10 rounded-full blur-3xl"></div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Pass QC Modal -->
    <div id="pass-qc-modal" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-[3rem] shadow-2xl max-w-2xl w-full p-10 animate-in fade-in zoom-in duration-300 border border-emerald-50 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-50 rounded-full -mr-16 -mt-16 opacity-50"></div>
            <div class="relative z-10">
                <div class="flex items-center space-x-4 mb-8">
                    <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-100">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-3xl font-black text-gray-900 tracking-tight leading-none">Konfirmasi Lulus QC</h3>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-2">Alur Persetujuan Kontrol Kualitas</p>
                    </div>
                </div>

                <form action="{{ route('produksi.orders.pass-qc', $order) }}" method="POST">
                    @csrf
                    <p class="text-sm text-gray-500 font-medium leading-relaxed mb-8 italic bg-gray-50 p-6 rounded-2xl border-l-4 border-emerald-500">"Tandai pesanan ini lulus pengecekan kualitas. Jika ada bahan yang rusak/waste selama produksi, wajib dicatat di bawah ini agar stok terpotong akurat."</p>
                    
                    <div class="mb-8">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4">Daftar Bahan Rusak (Waste) - Perkiraan</label>
                        <div class="bg-gray-50 rounded-[2rem] p-4 max-h-64 overflow-y-auto custom-scrollbar border border-gray-100 divide-y divide-gray-200/50">
                            @foreach($order->parcel->parcelItems as $pItem)
                                <div class="py-4 first:pt-0 last:pb-0">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div class="flex-1">
                                            <span class="text-xs font-black text-gray-800 uppercase tracking-tight block">{{ $pItem->item->name }}</span>
                                            <span class="text-[9px] font-bold text-gray-400 uppercase">{{ $pItem->item->unit }}</span>
                                        </div>
                                        <div class="flex items-center gap-3 w-full sm:w-auto">
                                            <div class="flex items-center bg-white border border-gray-200 rounded-xl px-3 group focus-within:border-emerald-500 transition-colors">
                                                <input type="number" name="waste[{{ $pItem->item_id }}]" value="0" min="0" class="w-16 border-none focus:ring-0 text-xs font-black text-gray-900 p-2">
                                                <span class="text-[9px] font-black text-gray-400 uppercase">{{ $pItem->item->unit }}</span>
                                            </div>
                                            <input type="text" name="waste_reason[{{ $pItem->item_id }}]" placeholder="Penyebab kerusakan..." class="flex-grow sm:w-48 text-[11px] font-medium p-3 border border-gray-200 rounded-xl bg-white focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-10">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Catatan Audit (Summary)</label>
                        <textarea name="qc_notes" rows="3" class="w-full bg-gray-50 border-gray-100 rounded-[1.5rem] p-5 text-sm font-medium focus:ring-4 focus:ring-emerald-100 focus:bg-white transition-all" placeholder="Tulis catatan lengkap hasil inspeksi di sini..."></textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <button type="button" onclick="document.getElementById('pass-qc-modal').classList.add('hidden')" class="flex-1 bg-white text-gray-400 border-2 border-gray-100 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-gray-50 transition-all">BATAL</button>
                        <button type="submit" class="flex-[2] bg-emerald-600 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-emerald-100 hover:bg-emerald-700 active:scale-[0.98] transition-all">SETUJUI & SELESAIKAN ORDER</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Fail QC Modal -->
    <div id="fail-qc-modal" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-[3rem] shadow-2xl max-w-lg w-full p-10 animate-in fade-in zoom-in duration-300 border border-red-50 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-red-50 rounded-full -mr-16 -mt-16 opacity-50"></div>
            <div class="relative z-10">
                <div class="flex items-center space-x-4 mb-8">
                    <div class="w-14 h-14 bg-red-100 text-[#C62828] rounded-2xl flex items-center justify-center shadow-lg shadow-red-100">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-3xl font-black text-gray-900 tracking-tight leading-none">Tolak Hasil QC</h3>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-2 uppercase">Kembali ke lini produksi</p>
                    </div>
                </div>

                <form action="{{ route('produksi.orders.fail-qc', $order) }}" method="POST">
                    @csrf
                    <p class="text-sm text-[#C62828] font-black leading-relaxed mb-8 italic bg-red-50 p-6 rounded-2xl border border-red-100">"Pesanan gagal melewati standar kualitas. Harap jelaskan bagian mana yang harus diperbaiki secara mendetail."</p>
                    
                    <div class="mb-10">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Instruksi Perbaikan (Wajib)</label>
                        <textarea name="fail_reason" rows="4" required class="w-full bg-gray-50 border-gray-100 rounded-[1.5rem] p-5 text-sm font-medium focus:ring-4 focus:ring-red-100 focus:bg-white transition-all" placeholder="Contoh: Label nama miring, kotak ada yang penyok di pojok kiri bawah..."></textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <button type="button" onclick="document.getElementById('fail-qc-modal').classList.add('hidden')" class="flex-1 bg-white text-gray-400 border-2 border-gray-100 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-gray-50 transition-all">BATAL</button>
                        <button type="submit" class="flex-[2] bg-[#C62828] text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-red-100 hover:bg-[#B71C1C] active:scale-[0.98] transition-all">KEMBALIKAN KE PRODUKSI</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</x-app-layout>
