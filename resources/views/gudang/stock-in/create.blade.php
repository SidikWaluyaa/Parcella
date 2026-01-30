<x-app-layout>
    <div class="min-h-screen bg-[#FDFDFD] pb-12">
        <!-- Premium Header Area -->
        <div class="bg-white border-b border-gray-100 mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center space-x-2 text-[#C62828] mb-1">
                            <span class="h-1 w-8 bg-[#C62828] rounded-full"></span>
                            <span class="text-xs font-black uppercase tracking-widest">Manajemen Stok</span>
                        </div>
                        <h2 class="text-4xl font-black text-gray-900 tracking-tight">
                            Stok <span class="text-[#C62828]">Masuk</span>
                        </h2>
                        <p class="text-gray-500 text-sm mt-1 font-medium">Lakukan pencatatan pembelian barang untuk menambah saldo stok gudang.</p>
                    </div>
                    <a href="{{ route('gudang.items.index') }}" class="p-3 bg-white border border-gray-100 text-gray-400 hover:text-[#C62828] hover:border-[#C62828] rounded-2xl transition-all shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
                <div class="p-10">
                    <form method="POST" action="{{ route('gudang.stock-in.store') }}" class="space-y-8">
                        @csrf

                        <!-- Select Item -->
                        <div class="space-y-2">
                            <label for="item_id" class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Pilih Barang Produksi</label>
                            <div class="relative group">
                                <select id="item_id" name="item_id" class="block w-full bg-gray-50 border-gray-100 text-gray-900 text-sm rounded-2xl focus:ring-[#C62828] focus:border-[#C62828] p-4 transition-all appearance-none pr-10 font-bold" required>
                                    <option value="">-- Cari Barang --</option>
                                    @foreach($items as $item)
                                        <option value="{{ $item->id }}" {{ (old('item_id') == $item->id || request('item_id') == $item->id) ? 'selected' : '' }}>
                                            {{ $item->code }} - {{ $item->name }} (Tersedia: {{ $item->stockBalance?->quantity ?? 0 }} {{ $item->unit }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-400 group-hover:text-[#C62828]">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('item_id')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Quantity -->
                            <div class="space-y-2">
                                <label for="quantity" class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Jumlah Stok Masuk</label>
                                <input id="quantity" type="number" name="quantity" value="{{ old('quantity') }}" min="1" class="block w-full bg-gray-50 border-gray-100 text-gray-900 text-lg rounded-2xl focus:ring-[#C62828] focus:border-[#C62828] p-4 font-black transition-all" placeholder="0" required>
                                <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                            </div>

                            <!-- Purchase Price -->
                            <div class="space-y-2">
                                <label for="purchase_price" class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Harga Beli Satuan (Rp)</label>
                                <input id="purchase_price" type="number" name="purchase_price" value="{{ old('purchase_price') }}" min="0" class="block w-full bg-gray-50 border-gray-100 text-gray-900 text-lg rounded-2xl focus:ring-[#C62828] focus:border-[#C62828] p-4 font-black transition-all" placeholder="5.000" required>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tight ml-1 leading-tight">Master harga barang akan diperbarui otomatis.</p>
                                <x-input-error :messages="$errors->get('purchase_price')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Expiry Date -->
                        <div class="space-y-2">
                            <label for="expiry_date" class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Tanggal Kadaluarsa</label>
                            <input id="expiry_date" type="date" name="expiry_date" value="{{ old('expiry_date') }}" min="{{ date('Y-m-d') }}" class="block w-full bg-gray-50 border-gray-100 text-gray-900 text-sm rounded-2xl focus:ring-[#C62828] focus:border-[#C62828] p-4 font-bold transition-all">
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tight ml-1 leading-tight italic">Biarkan kosong jika barang tidak memiliki masa kadaluarsa.</p>
                            <x-input-error :messages="$errors->get('expiry_date')" class="mt-2" />
                        </div>

                        <!-- Notes -->
                        <div class="space-y-2">
                            <label for="notes" class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Keterangan / Supplier</label>
                            <textarea id="notes" name="notes" rows="3" class="block w-full bg-gray-50 border-gray-100 text-gray-900 text-sm rounded-2xl focus:ring-[#C62828] focus:border-[#C62828] p-4 font-medium transition-all" placeholder="Contoh: Nota #INV-990, Supplier Toko Makmur...">{{ old('notes') }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full bg-[#C62828] hover:bg-[#B71C1C] text-white py-5 rounded-2xl font-black text-sm uppercase tracking-[0.2em] transition-all shadow-xl shadow-red-100 active:scale-[0.98]">
                                SIMPAN DATA STOK MASUK
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
