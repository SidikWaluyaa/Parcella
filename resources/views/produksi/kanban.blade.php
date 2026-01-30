<x-app-layout>
    <div class="min-h-screen bg-[#FDFDFD] pb-12">
        <!-- Premium Header Area -->
        <div class="bg-white border-b border-gray-100 mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div class="flex items-center space-x-2 text-[#C62828] mb-1">
                            <span class="h-1 w-8 bg-[#C62828] rounded-full"></span>
                            <span class="text-xs font-black uppercase tracking-[0.2em]">Alur Kerja Visual</span>
                        </div>
                        <h2 class="text-4xl font-black text-gray-900 tracking-tight">
                            Papan <span class="text-[#C62828]">Kanban</span>
                        </h2>
                        <p class="text-gray-500 text-sm mt-1 font-medium">Manajemen status pesanan produksi secara intuitif.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('produksi.orders.index') }}" class="bg-white text-gray-500 border border-gray-200 px-5 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all hover:bg-gray-50 shadow-sm">
                            Mode Daftar
                        </a>
                        <a href="{{ route('produksi.orders.create') }}" class="bg-[#C62828] text-white px-6 py-3 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] transition-all shadow-lg shadow-red-100 flex items-center hover:bg-[#B71C1C] active:scale-[0.98]">
                            + PESANAN BARU
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="flex space-x-6 overflow-x-auto pb-10 min-h-[800px] custom-scrollbar selection:bg-red-100">
                
                @php
                    $columns = [
                        ['id' => 'draft', 'title' => 'Akan Dikerjakan', 'status' => [\App\Enums\ProductionStatusEnum::DRAFT, \App\Enums\ProductionStatusEnum::ASSIGNED], 'color' => 'slate'],
                        ['id' => 'waiting_stock', 'title' => 'Menunggu Stok', 'status' => [\App\Enums\ProductionStatusEnum::WAITING_STOCK], 'color' => 'amber'],
                        ['id' => 'in_progress', 'title' => 'Sedang Produksi', 'status' => [\App\Enums\ProductionStatusEnum::IN_PROGRESS], 'color' => 'red'],
                        ['id' => 'under_qc', 'title' => 'Audit QC', 'status' => [\App\Enums\ProductionStatusEnum::UNDER_QC], 'color' => 'emerald'],
                        ['id' => 'completed', 'title' => 'Selesai', 'status' => [\App\Enums\ProductionStatusEnum::COMPLETED], 'color' => 'gray', 'subtitle' => '7 Hari Terakhir'],
                    ];
                @endphp

                @foreach($columns as $column)
                <div class="flex-shrink-0 w-[22rem] flex flex-col group/col">
                    <div class="mb-6 flex items-center justify-between px-2">
                        <div class="flex items-center space-x-3">
                            <div class="w-2 h-8 bg-{{ $column['color'] === 'red' ? '[#C62828]' : ($column['color'] === 'slate' ? 'slate-800' : ($column['color'] === 'amber' ? 'amber-500' : 'emerald-500')) }} rounded-full group-hover/col:scale-y-110 transition-transform"></div>
                            <div>
                                <h3 class="font-black text-xs uppercase tracking-[0.2em] text-gray-900 leading-none mb-1">{{ $column['title'] }}</h3>
                                @if(isset($column['subtitle']))
                                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-tighter leading-none">{{ $column['subtitle'] }}</p>
                                @endif
                            </div>
                            <span class="px-2.5 py-1 bg-gray-100 text-gray-500 rounded-lg text-[10px] font-black shadow-inner">
                                @php
                                    $count = 0;
                                    foreach($column['status'] as $s) {
                                        $count += count($orders[$s->value] ?? []);
                                    }
                                @endphp
                                {{ $count }}
                            </span>
                        </div>
                    </div>

                    <div id="column-{{ $column['id'] }}" 
                         data-status-value="{{ $column['status'][0]->value }}"
                         class="kanban-column bg-gray-50/50 border-2 border-dashed border-gray-200/60 rounded-[2rem] p-4 flex-grow space-y-4 transition-colors">
                        
                        @foreach($column['status'] as $s)
                            @foreach($orders[$s->value] ?? [] as $order)
                                <div class="kanban-card bg-white p-6 rounded-[1.5rem] shadow-sm border border-gray-100 hover:shadow-xl hover:shadow-red-900/5 hover:-translate-y-1 transition-all cursor-grab active:cursor-grabbing group"
                                     data-id="{{ $order->id }}"
                                     onclick="window.location.href='{{ route('produksi.orders.show', $order) }}'">
                                    
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="flex flex-col">
                                            <span class="text-[9px] font-black text-[#C62828] font-mono tracking-tighter uppercase mb-1">{{ $order->order_number }}</span>
                                            <h4 class="font-black text-sm text-gray-900 leading-tight">{{ $order->parcel->name }}</h4>
                                        </div>
                                        <span class="px-2 py-0.5 rounded-lg text-[8px] font-black uppercase tracking-widest bg-{{ $order->priority->color() }}-50 text-{{ $order->priority->color() }}-700 border border-{{ $order->priority->color() }}-100">
                                            {{ $order->priority->label() }}
                                        </span>
                                    </div>

                                    <div class="flex items-center mb-5 bg-gray-50/50 p-2 rounded-xl">
                                        <div class="w-8 h-8 rounded-lg bg-[#C62828] flex items-center justify-center text-[10px] font-black text-white shadow-lg shadow-red-100 mr-3">
                                            {{ substr($order->assignments->first()?->user->name ?? '?', 0, 1) }}
                                        </div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="text-[10px] font-black text-gray-900 truncate leading-tight">
                                                {{ $order->assignments->first()?->user->name ?? 'MENUNGGU PIC' }}
                                            </span>
                                            <span class="text-[8px] font-bold text-gray-400 uppercase tracking-tighter">Penanggung Jawab</span>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                                        <div class="flex items-center text-[10px] font-black {{ $order->due_date && $order->due_date->isPast() ? 'text-red-500' : 'text-gray-400' }} uppercase tracking-widest">
                                            <svg class="w-3 h-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ $order->due_date ? $order->due_date->format('d M') : '-' }}
                                        </div>
                                        <div class="bg-gray-900 text-white px-3 py-1 rounded-lg text-[9px] font-black shadow-lg shadow-gray-200">
                                            {{ $order->quantity }} UNIT
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-8 left-1/2 -translate-x-1/2 transform translate-y-20 opacity-0 transition-all duration-500 z-50">
        <div class="bg-gray-900 text-white px-8 py-4 rounded-[1.5rem] shadow-2xl flex items-center border border-white/10 backdrop-blur-md">
            <span id="toast-message" class="text-xs font-black uppercase tracking-widest"></span>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #F1F5F9; border-radius: 20px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #E2E8F0; }
        .kanban-column.drag-over { background-color: #FEF2F2 !important; border-color: #C62828 !important; }
        .shadow-premium { box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.03); }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const columns = document.querySelectorAll('.kanban-column');
            const toast = document.getElementById('toast');
            const toastMsg = document.getElementById('toast-message');

            function showToast(msg, type = 'success') {
                toastMsg.innerText = msg;
                toast.classList.remove('translate-y-20', 'opacity-0');
                if (type === 'error') {
                    toast.querySelector('div').classList.add('bg-red-600');
                    toast.querySelector('div').classList.remove('bg-gray-900');
                } else {
                    toast.querySelector('div').classList.remove('bg-red-600');
                    toast.querySelector('div').classList.add('bg-gray-900');
                }
                
                setTimeout(() => {
                    toast.classList.add('translate-y-20', 'opacity-0');
                }, 3000);
            }

            columns.forEach(col => {
                new Sortable(col, {
                    group: 'production-orders',
                    animation: 250,
                    ghostClass: 'opacity-10',
                    dragClass: 'rotate-2',
                    onStart: function() {
                        document.body.classList.add('dragging');
                    },
                    onEnd: function(evt) {
                        document.body.classList.remove('dragging');
                        const itemEl = evt.item;
                        const targetCol = evt.to;
                        const orderId = itemEl.getAttribute('data-id');
                        const newStatus = targetCol.getAttribute('data-status-value');

                        if (evt.from === targetCol) return;

                        // Send AJAX request
                        fetch(`/produksi/orders/${orderId}/update-status-kanban`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ status: newStatus })
                        })
                        .then(async response => {
                            const data = await response.json();
                            if (!response.ok) throw new Error(data.message || 'Gagal memperbarui status');
                            showToast(data.message);
                            // Optional: reload if needed to update counts, or update DOM manually
                        })
                        .catch(error => {
                            showToast(error.message, 'error');
                            evt.from.appendChild(itemEl); // Move back on error
                        });
                    }
                });
            });
        });
    </script>
</x-app-layout>

