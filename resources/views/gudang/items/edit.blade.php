<x-app-layout>
    <div class="min-h-screen bg-[#FDFDFD] pb-12">
        <!-- Premium Header Area -->
        <div class="bg-white border-b border-gray-100 mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center space-x-2 text-[#C62828] mb-1">
                            <span class="h-1 w-8 bg-[#C62828] rounded-full"></span>
                            <span class="text-xs font-black uppercase tracking-widest">Master Inventaris</span>
                        </div>
                        <h2 class="text-4xl font-black text-gray-900 tracking-tight">
                            Edit <span class="text-[#C62828]">Barang</span>
                        </h2>
                        <p class="text-gray-500 text-sm mt-1 font-medium">Modifikasi dokumen atau parameter barang: <span class="text-gray-900 font-bold font-mono">{{ $item->code }}</span></p>
                    </div>
                    <a href="{{ route('gudang.items.index') }}" class="p-3 bg-white border border-gray-100 text-gray-400 hover:text-[#C62828] hover:border-[#C62828] rounded-2xl transition-all shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
                <div class="p-10">
                    <form method="POST" action="{{ route('gudang.items.update', $item) }}" class="space-y-8">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Kode Barang -->
                            <div class="space-y-2">
                                <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Kode Barang (Permanen)</label>
                                <div class="block w-full bg-gray-100 border-gray-50 text-gray-400 text-sm rounded-2xl p-4 font-black">
                                    {{ $item->code }}
                                </div>
                            </div>

                            <!-- Nama Barang -->
                            <div class="space-y-2">
                                <label for="name" class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Nama Barang</label>
                                <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}" class="block w-full bg-gray-50 border-gray-100 text-gray-900 text-sm rounded-2xl focus:ring-[#C62828] focus:border-[#C62828] p-4 font-black transition-all" placeholder="Nama barang..." required>
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="space-y-2">
                            <label for="description" class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Deskripsi Lengkap</label>
                            <textarea id="description" name="description" rows="3" class="block w-full bg-gray-50 border-gray-100 text-gray-900 text-sm rounded-2xl focus:ring-[#C62828] focus:border-[#C62828] p-4 font-medium transition-all" placeholder="Detail barang...">{{ old('description', $item->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Unit -->
                            <div class="space-y-2">
                                <label for="unit" class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Satuan</label>
                                <input id="unit" type="text" name="unit" value="{{ old('unit', $item->unit) }}" class="block w-full bg-gray-50 border-gray-100 text-gray-900 text-sm rounded-2xl focus:ring-[#C62828] focus:border-[#C62828] p-4 font-bold transition-all" placeholder="Pcs/Lbr/Box" required>
                                <x-input-error :messages="$errors->get('unit')" class="mt-2" />
                            </div>

                            <!-- Min Stock -->
                            <div class="space-y-2">
                                <label for="minimum_stock" class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Limit Stok (Alert)</label>
                                <input id="minimum_stock" type="number" name="minimum_stock" value="{{ old('minimum_stock', $item->minimum_stock) }}" class="block w-full bg-gray-50 border-gray-100 text-gray-900 text-sm rounded-2xl focus:ring-[#C62828] focus:border-[#C62828] p-4 font-black transition-all" required>
                                <x-input-error :messages="$errors->get('minimum_stock')" class="mt-2" />
                            </div>

                            <!-- Purchase Price -->
                            <div class="space-y-2">
                                <label for="purchase_price" class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Harga Beli (Rp)</label>
                                <input id="purchase_price" type="number" name="purchase_price" value="{{ old('purchase_price', $item->purchase_price) }}" class="block w-full bg-gray-50 border-gray-100 text-gray-900 text-sm rounded-2xl focus:ring-[#C62828] focus:border-[#C62828] p-4 font-black transition-all" required>
                                <x-input-error :messages="$errors->get('purchase_price')" class="mt-2" />
                            </div>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full bg-[#C62828] hover:bg-[#B71C1C] text-white py-5 rounded-2xl font-black text-sm uppercase tracking-[0.2em] transition-all shadow-xl shadow-red-100 active:scale-[0.98]">
                                SIMPAN PERUBAHAN BARANG
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
