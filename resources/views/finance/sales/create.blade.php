<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <nav class="flex mb-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center text-[10px] font-black text-red-600 uppercase tracking-[0.2em]">
                            <a href="{{ route('finance.sales.index') }}" class="hover:text-red-800 transition-colors">Penjualan</a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Catatan Baru</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-8 bg-emerald-600 rounded-full"></div>
                    <h2 class="font-black text-3xl text-gray-900 tracking-tight">
                        {{ __('Daftarkan Penjualan') }}
                    </h2>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2.5rem] shadow-premium border border-gray-100 overflow-hidden">
                <div class="p-10 bg-emerald-50/50 border-b border-emerald-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Pendapatan Penjualan</h3>
                        <p class="text-[10px] text-emerald-600 font-black uppercase tracking-widest mt-1">Pengurangan Inventaris & Kredit Buku Besar</p>
                    </div>
                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-emerald-600 shadow-sm border border-emerald-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <div class="p-10">
                    <form action="{{ route('finance.sales.store') }}" method="POST" class="space-y-8">
                        @csrf
                        
                        <!-- Parcel Selection -->
                        <div class="space-y-2">
                            <label for="parcel_id" class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Pilihan Aset (Parsel)</label>
                            <select name="parcel_id" id="parcel_id" required onchange="updatePrice()"
                                class="block w-full px-5 py-4 bg-gray-50 border-gray-100 rounded-2xl text-sm font-bold focus:ring-[#C62828] focus:border-[#C62828] transition-all">
                                <option value="">-- Pilih Parsel --</option>
                                @foreach($parcels as $parcel)
                                    <option value="{{ $parcel->id }}" data-price="{{ $parcel->selling_price }}" data-stock="{{ $parcel->stock }}">
                                        {{ $parcel->name }} (Stok: {{ $parcel->stock }}) — Rp {{ number_format($parcel->selling_price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('parcel_id')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Quantity -->
                            <div class="space-y-2">
                                <label for="quantity" class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Volume Transaksi</label>
                                <input type="number" name="quantity" id="quantity" min="1" required placeholder="0" oninput="calculateTotal()"
                                    class="block w-full px-5 py-4 bg-gray-50 border-gray-100 rounded-2xl text-sm font-black focus:ring-[#C62828] focus:border-[#C62828] transition-all">
                                <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                            </div>

                            <!-- Single Unit Price -->
                            <div class="space-y-2">
                                <label for="sale_price" class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Valuasi Unit (Rp)</label>
                                <input type="number" name="sale_price" id="sale_price" required placeholder="0" oninput="calculateTotal()"
                                    class="block w-full px-5 py-4 bg-gray-50 border-gray-100 rounded-2xl text-sm font-black focus:ring-[#C62828] focus:border-[#C62828] transition-all">
                                <x-input-error :messages="$errors->get('sale_price')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Impact Summary -->
                        <div class="p-8 bg-gray-900 rounded-[2rem] shadow-2xl relative overflow-hidden group">
                            <div class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-600 rounded-full opacity-10 group-hover:scale-125 transition-transform duration-700"></div>
                            
                            <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-4">
                                <div>
                                    <span class="text-[10px] font-black text-emerald-500 uppercase tracking-[0.3em]">Dampak Nilai Total</span>
                                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest mt-1">Arus masuk bruto terverifikasi</p>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-2 h-10 bg-emerald-600 rounded-full mr-4"></div>
                                    <span id="total_display" class="text-3xl font-black text-white tracking-tighter">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-8 border-t border-gray-50">
                            <a href="{{ route('finance.sales.index') }}" class="text-xs font-black text-gray-400 hover:text-red-600 uppercase tracking-widest transition-colors">Batalkan Penjualan</a>
                            <button type="submit" class="inline-flex items-center px-10 py-4 bg-emerald-600 border border-transparent rounded-[1.5rem] font-black text-xs text-white uppercase tracking-widest hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-100 transition-all duration-300 shadow-xl shadow-emerald-100" 
                                onclick="return confirm('Daftarkan penjualan dan sesuaikan tingkat stok?')">
                                Finalisasi Entri Pendapatan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updatePrice() {
            const select = document.getElementById('parcel_id');
            const option = select.options[select.selectedIndex];
            if (option.value) {
                document.getElementById('sale_price').value = option.getAttribute('data-price');
                document.getElementById('quantity').max = option.getAttribute('data-stock');
                calculateTotal();
            }
        }

        function calculateTotal() {
            const qty = document.getElementById('quantity').value || 0;
            const price = document.getElementById('sale_price').value || 0;
            const total = qty * price;
            
            document.getElementById('total_display').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        }
    </script>
</x-app-layout>


