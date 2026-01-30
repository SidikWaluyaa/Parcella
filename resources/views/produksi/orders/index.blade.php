<x-app-layout>
    <div class="min-h-screen bg-[#FDFDFD] pb-12">
        <!-- Premium Header Area -->
        <div class="bg-white border-b border-gray-100 mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div class="flex items-center space-x-2 text-[#C62828] mb-2">
                            <span class="h-1 w-10 bg-[#C62828] rounded-full"></span>
                            <span class="text-xs font-black uppercase tracking-[0.3em]">Manajemen Perintah Kerja</span>
                        </div>
                        <h2 class="text-5xl font-black text-gray-900 tracking-tight">
                            Pesanan <span class="text-[#C62828]">Produksi</span>
                        </h2>
                        <p class="text-gray-500 text-sm mt-2 font-medium">Manajemen seluruh antrian perakitan di satu tempat.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ route('produksi.orders.kanban') }}" class="bg-white text-[#C62828] border-2 border-[#C62828] px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all hover:bg-red-50 flex items-center shadow-sm">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 17V7m3 10V7m3 10V7M6 11h12"></path></svg>
                            Tampilan Kanban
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
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-100 p-6 rounded-[2rem] flex items-center space-x-4 shadow-sm shadow-emerald-50">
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
                <div class="mb-6 bg-red-50 border border-red-100 p-6 rounded-[2rem] flex items-center space-x-4 shadow-sm shadow-red-50">
                    <div class="w-12 h-12 bg-red-500 rounded-2xl flex items-center justify-center flex-shrink-0 text-white shadow-lg shadow-red-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-lg font-black text-red-900 leading-tight">Gagal!</h4>
                        <p class="text-red-600 font-bold text-sm">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-red-50 border border-red-100 p-6 rounded-[2rem] flex items-center space-x-4 shadow-sm shadow-red-50">
                    <div class="w-12 h-12 bg-red-500 rounded-2xl flex items-center justify-center flex-shrink-0 text-white shadow-lg shadow-red-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-lg font-black text-red-900 leading-tight">Perhatian!</h4>
                        <ul class="list-disc list-inside text-red-600 font-bold text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <!-- Filter & Bulk Actions -->
            <div class="flex items-center justify-between mb-6">
                <!-- Status Filter -->
                <form method="GET" action="{{ route('produksi.orders.index') }}" class="flex items-center">
                    <select name="status" onchange="this.form.submit()" class="bg-white border text-gray-700 text-sm rounded-2xl focus:ring-[#C62828] focus:border-[#C62828] block p-3 pr-10 font-bold border-gray-100 shadow-sm">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                        @foreach(\App\Enums\ProductionStatusEnum::cases() as $status)
                            <option value="{{ $status->value }}" {{ request('status') == $status->value ? 'selected' : '' }}>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <!-- Bulk Delete Action -->
                <form id="bulk-delete-form" action="{{ route('produksi.orders.bulk-destroy') }}" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                    <!-- Dynamic Inputs will be appended here -->
                    <button type="button" onclick="confirmBulkDelete()" class="bg-red-50 text-[#C62828] border border-red-100 px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-[#C62828] hover:text-white transition-all shadow-lg flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        Hapus Terpilih (<span id="count-selected">0</span>)
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-100 border border-red-50 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="pl-8 py-6 w-16 text-center">
                                    <input type="checkbox" id="select-all" class="w-5 h-5 rounded-md border-gray-300 text-[#C62828] focus:ring-[#C62828] focus:ring-offset-0 transition-all cursor-pointer">
                                </th>
                                <th class="pr-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Detail Pesanan</th>
                                <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Produk & Klien</th>
                                <th class="px-8 py-6 text-center text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">QTY</th>
                                <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Status</th>
                                <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Tim PIC</th>
                                <th class="px-8 py-6"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($orders as $order)
                            <tr class="hover:bg-red-50/30 transition-all group">
                                <td class="pl-8 py-8 w-16 text-center">
                                    <input type="checkbox" name="selected_orders[]" value="{{ $order->id }}" class="order-checkbox w-5 h-5 rounded-md border-gray-300 text-[#C62828] focus:ring-[#C62828] focus:ring-offset-0 transition-all cursor-pointer">
                                </td>
                                <td class="pr-8 py-8 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-black text-gray-900 group-hover:text-[#C62828] transition-colors tracking-tight">{{ $order->order_number }}</span>
                                        <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1">{{ $order->created_at->format('d M Y, H:i') }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-8">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 rounded-2xl bg-gray-50 flex items-center justify-center mr-4 group-hover:bg-white transition-colors border border-transparent group-hover:border-red-100 shadow-sm">
                                            <svg class="w-6 h-6 text-gray-400 group-hover:text-[#C62828]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                        </div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="text-sm font-black text-gray-800 truncate tracking-tight">{{ $order->parcel->name }}</span>
                                            <div class="flex items-center text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">
                                                <svg class="w-3 h-3 mr-1.5 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                                                {{ $order->customer_name ?? 'UMUM' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-8 text-center text-sm font-black text-gray-900">
                                    <span class="bg-gray-100 px-3 py-1.5 rounded-xl border border-gray-200 shadow-inner">
                                        {{ $order->quantity }}
                                    </span>
                                </td>
                                <td class="px-8 py-8">
                                    <div class="flex flex-col space-y-2">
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
                                        <span class="w-fit px-3 py-1 rounded-xl text-[9px] font-black uppercase tracking-widest border border-transparent {{ $cssClass }}">
                                            {{ $order->status->label() }}
                                        </span>
                                        <div class="flex items-center text-[9px] font-black uppercase tracking-widest text-{{ $order->priority->color() }}-600">
                                            <span class="flex h-1.5 w-1.5 rounded-full bg-{{ $order->priority->color() }}-500 mr-2 shadow-[0_0_8px_rgba(0,0,0,0.1)]"></span>
                                            {{ $order->priority->label() }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-8">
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
                                        @if($order->assignments->isEmpty())
                                        <span class="text-[9px] text-gray-300 font-black uppercase tracking-widest italic">BELUM DITUGASKAN</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-8 py-8 text-right whitespace-nowrap">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('produksi.orders.show', $order) }}" class="inline-flex items-center px-5 py-2.5 bg-gray-900 shadow-xl shadow-gray-200 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-[#C62828] hover:shadow-red-200 transition-all duration-300 transform hover:-translate-x-1">
                                            Monitor
                                        </a>
                                        <form action="{{ route('produksi.orders.destroy', $order) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus pesanan ini secara permanen?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center p-2.5 bg-red-50 text-[#C62828] rounded-xl hover:bg-[#C62828] hover:text-white transition-all duration-300" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-8 py-24 text-center">
                                    <div class="flex flex-col items-center max-w-xs mx-auto">
                                        <div class="w-24 h-24 bg-gray-50 rounded-[2.5rem] flex items-center justify-center mb-6">
                                            <svg class="w-12 h-12 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        </div>
                                        <h4 class="text-gray-900 font-black tracking-tight mb-2 uppercase text-xs tracking-[0.2em]">Antrian Kosong</h4>
                                        <p class="text-gray-400 text-sm font-medium leading-relaxed italic">Belum ada pesanan produksi yang tercatat di sistem.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($orders->hasPages())
                <div class="px-8 py-6 bg-gray-50/50 border-t border-gray-100">
                    {{ $orders->appends(request()->query())->links() }}
                </div>
                @endif
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const selectAll = document.getElementById('select-all');
                    const checkboxes = document.querySelectorAll('.order-checkbox');
                    const bulkDeleteForm = document.getElementById('bulk-delete-form');
                    const bulkDeleteInput = document.getElementById('bulk-delete-input');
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
                    const checkboxes = document.querySelectorAll('.order-checkbox:checked');
                    if (checkboxes.length === 0) return;

                    if (confirm(`Yakin ingin menghapus ${checkboxes.length} pesanan yang dipilih secara permanen?`)) {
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

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #F1F5F9; border-radius: 20px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #E2E8F0; }
    </style>
</x-app-layout>

