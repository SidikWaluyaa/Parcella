<x-app-layout>
    <div class="min-h-screen bg-[#FDFDFD] pb-12">
        <!-- Premium Header Area -->
        <div class="bg-white border-b border-gray-100 mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 text-center md:text-left">
                    <div class="flex-1">
                        <div class="flex items-center justify-center md:justify-start space-x-2 text-[#C62828] mb-2">
                            <span class="h-1 w-10 bg-[#C62828] rounded-full"></span>
                            <span class="text-xs font-black uppercase tracking-[0.3em]">Pembuatan Katalog</span>
                        </div>
                        <h2 class="text-5xl font-black text-gray-900 tracking-tight">
                            Buat <span class="text-[#C62828]">Parcel Baru</span>
                        </h2>
                        <p class="text-gray-500 text-sm mt-2 font-medium">Definisikan produk baru dan komposisi bahan bakunya.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('produksi.parcels.store') }}">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                    <!-- Parcel Basic Info -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-100 border border-red-50 p-10 sticky top-10">
                            <h3 class="text-xl font-black text-gray-900 tracking-tight mb-8 uppercase text-xs tracking-[0.3em] border-b border-gray-100 pb-6 text-center">Spesifikasi Umum</h3>
                            
                            <div class="space-y-8">
                                <div class="group">
                                    <label for="code" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 group-focus-within:text-[#C62828] transition-colors">Kode Unik Parcel</label>
                                    <input id="code" type="text" name="code" value="{{ old('code') }}" class="block w-full bg-gray-50 border-gray-100 rounded-2xl p-4 text-sm font-black text-gray-900 focus:ring-4 focus:ring-red-50 focus:border-[#C62828] transition-all" required autofocus placeholder="PCL-XXXX" />
                                    <x-input-error :messages="$errors->get('code')" class="mt-2 text-[10px] font-bold text-[#C62828] uppercase tracking-widest" />
                                </div>

                                <div class="group">
                                    <label for="name" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 group-focus-within:text-[#C62828] transition-colors">Nama Katalog</label>
                                    <input id="name" type="text" name="name" value="{{ old('name') }}" class="block w-full bg-gray-50 border-gray-100 rounded-2xl p-4 text-sm font-black text-gray-900 focus:ring-4 focus:ring-red-50 focus:border-[#C62828] transition-all" required placeholder="Contoh: Parcel Lebaran Premium A" />
                                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-[10px] font-bold text-[#C62828] uppercase tracking-widest" />
                                </div>

                                <div class="group">
                                    <label for="selling_price" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 group-focus-within:text-[#C62828] transition-colors">Harga Jual (IDR)</label>
                                    <div class="relative">
                                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[10px] font-black text-gray-400 uppercase">Rp</span>
                                        <input id="selling_price" type="number" name="selling_price" value="{{ old('selling_price') }}" class="block w-full bg-gray-50 border-gray-100 rounded-2xl p-4 pl-12 text-sm font-black text-[#C62828] focus:ring-4 focus:ring-red-50 focus:border-[#C62828] transition-all shadow-inner" required placeholder="0" />
                                    </div>
                                    <x-input-error :messages="$errors->get('selling_price')" class="mt-2 text-[10px] font-bold text-[#C62828] uppercase tracking-widest" />
                                </div>

                                <div class="group">
                                    <label for="description" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 group-focus-within:text-[#C62828] transition-colors">Keterangan Singkat</label>
                                    <textarea id="description" name="description" rows="3" class="block w-full bg-gray-50 border-gray-100 rounded-2xl p-4 text-sm font-medium text-gray-700 focus:ring-4 focus:ring-red-50 focus:border-[#C62828] transition-all" placeholder="Detail paket untuk marketing...">{{ old('description') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BOM Management -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-100 border border-red-50 p-10">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-10 border-b border-gray-100 pb-8">
                                <div>
                                    <h3 class="text-xl font-black text-gray-900 tracking-tight uppercase text-xs tracking-[0.3em]">Bill of Materials (BOM)</h3>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Daftar komponen per 1 unit parcel</p>
                                </div>
                                <button type="button" onclick="addItemRow()" class="bg-gray-900 text-white px-6 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all hover:bg-[#C62828] flex items-center shadow-lg shadow-gray-200 active:scale-[0.98]">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                                    Tambah Komponen
                                </button>
                            </div>

                            <div class="overflow-x-auto -mx-10 px-10">
                                <table class="w-full text-left" id="bom-table">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest w-[65%]">Pilih Item Master</th>
                                            <th class="px-4 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center w-[25%]">Kuantitas</th>
                                            <th class="px-4 py-4 w-[10%]"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="bom-container" class="divide-y divide-gray-50/50">
                                        @if(old('items'))
                                            @foreach(old('items') as $index => $oldItem)
                                                <tr class="bom-row group">
                                                    <td class="py-6 pr-4">
                                                        <div class="relative">
                                                            <select name="items[{{ $index }}][id]" class="w-full bg-gray-50/50 border-gray-100 rounded-xl p-3.5 text-xs font-black text-gray-900 focus:ring-4 focus:ring-red-50 focus:border-[#C62828] transition-all appearance-none cursor-pointer" required>
                                                                <option value="">-- Cari Barang --</option>
                                                                @foreach($items as $item)
                                                                    <option value="{{ $item->id }}" {{ $oldItem['id'] == $item->id ? 'selected' : '' }}>
                                                                        {{ $item->code }} - {{ $item->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                                                                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="py-6 px-4">
                                                        <input type="number" name="items[{{ $index }}][quantity]" value="{{ $oldItem['quantity'] }}" class="w-full bg-gray-100 border-none rounded-xl p-3.5 text-center text-xs font-black text-[#C62828] focus:ring-4 focus:ring-red-50 transition-all shadow-inner" min="1" required>
                                                    </td>
                                                    <td class="py-6 text-right">
                                                        <button type="button" onclick="removeRow(this)" class="p-3 text-gray-300 hover:text-[#C62828] hover:bg-red-50 rounded-xl transition-all">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr class="bom-row group">
                                                <td class="py-6 pr-4">
                                                    <div class="relative">
                                                        <select name="items[0][id]" class="w-full bg-gray-50/50 border-gray-100 rounded-xl p-3.5 text-xs font-black text-gray-900 focus:ring-4 focus:ring-red-50 focus:border-[#C62828] transition-all appearance-none cursor-pointer" required>
                                                            <option value="">-- Cari Barang --</option>
                                                            @foreach($items as $item)
                                                                <option value="{{ $item->id }}">
                                                                    {{ $item->code }} - {{ $item->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                                                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="py-6 px-4">
                                                    <input type="number" name="items[0][quantity]" class="w-full bg-gray-100 border-none rounded-xl p-3.5 text-center text-xs font-black text-[#C62828] focus:ring-4 focus:ring-red-50 transition-all shadow-inner" min="1" value="1" required>
                                                </td>
                                                <td class="py-6 text-right">
                                                    <button type="button" onclick="removeRow(this)" class="p-3 text-gray-300 hover:text-[#C62828] hover:bg-red-50 rounded-xl transition-all">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            <x-input-error :messages="$errors->get('items')" class="mt-4 text-[10px] font-bold text-[#C62828] uppercase tracking-widest" />

                            <div class="mt-12 flex flex-col sm:flex-row items-center justify-between gap-6 pt-10 border-t border-gray-100">
                                <a href="{{ route('produksi.parcels.index') }}" class="text-[10px] font-black text-gray-400 hover:text-gray-900 uppercase tracking-[0.3em] transition-colors">Batal & Kembali</a>
                                <button type="submit" class="w-full sm:w-auto bg-[#C62828] text-white px-12 py-5 rounded-2xl font-black text-xs uppercase tracking-[0.3em] transition-all shadow-xl shadow-red-100 hover:bg-[#B71C1C] hover:scale-[1.05] active:scale-[0.98]">
                                    BUAT MASTER PARCEL
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        let itemIndex = {{ old('items') ? count(old('items')) : 1 }};
        const items = @json($items);

        function addItemRow() {
            const container = document.getElementById('bom-container');
            const row = document.createElement('tr');
            row.className = 'bom-row group transition-all animate-in slide-in-from-top-4 duration-300';
            
            let options = '<option value="">-- Cari Barang --</option>';
            items.forEach(item => {
                options += `<option value="${item.id}">${item.code} - ${item.name}</option>`;
            });

            row.innerHTML = `
                <td class="py-6 pr-4">
                    <div class="relative">
                        <select name="items[${itemIndex}][id]" class="w-full bg-gray-50/50 border-gray-100 rounded-xl p-3.5 text-xs font-black text-gray-900 focus:ring-4 focus:ring-red-50 focus:border-[#C62828] transition-all appearance-none cursor-pointer" required>
                            ${options}
                        </select>
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </td>
                <td class="py-6 px-4">
                    <input type="number" name="items[${itemIndex}][quantity]" value="1" class="w-full bg-gray-100 border-none rounded-xl p-3.5 text-center text-xs font-black text-[#C62828] focus:ring-4 focus:ring-red-50 transition-all shadow-inner" min="1" required>
                </td>
                <td class="py-6 text-right">
                    <button type="button" onclick="removeRow(this)" class="p-3 text-gray-300 hover:text-[#C62828] hover:bg-red-50 rounded-xl transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </td>
            `;

            container.appendChild(row);
            itemIndex++;
        }

        function removeRow(btn) {
            const row = btn.closest('tr');
            if (document.querySelectorAll('.bom-row').length > 1) {
                row.classList.add('opacity-0', '-translate-x-10');
                setTimeout(() => row.remove(), 200);
            } else {
                alert('Minimal harus ada satu komponen (BOM).');
            }
        }
    </script>
</x-app-layout>
