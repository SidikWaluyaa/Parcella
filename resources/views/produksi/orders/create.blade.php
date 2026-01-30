<x-app-layout>
    <div class="min-h-screen bg-[#FDFDFD] pb-12">
        <!-- Premium Header Area -->
        <div class="bg-white border-b border-gray-100 mb-8">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 text-center">
                <div class="flex flex-col items-center">
                    <div class="flex items-center space-x-2 text-[#C62828] mb-3">
                        <span class="h-1 w-8 bg-[#C62828] rounded-full"></span>
                        <span class="text-xs font-black uppercase tracking-[0.3em]">Fase Awal</span>
                        <span class="h-1 w-8 bg-[#C62828] rounded-full"></span>
                    </div>
                    <h2 class="text-5xl font-black text-gray-900 tracking-tight">
                        Buat <span class="text-[#C62828]">Order</span> Baru
                    </h2>
                    <p class="text-gray-500 text-sm mt-3 font-medium max-w-sm mx-auto leading-relaxed">Inisiasi antrean perakitan parcel baru dengan parameter yang presisi.</p>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[3rem] shadow-2xl shadow-gray-100 border border-red-50 p-10 md:p-16 relative overflow-hidden">
                <form method="POST" action="{{ route('produksi.orders.store') }}" class="relative z-10">
                    @csrf

                    <div class="space-y-10">
                        <!-- Select Parcel -->
                        <div class="group">
                            <label for="parcel_id" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 group-focus-within:text-[#C62828] transition-colors">Pilih Katalog Parcel</label>
                            <div class="relative">
                                <select id="parcel_id" name="parcel_id" class="block w-full bg-gray-50 border-gray-100 rounded-2xl p-4 text-sm font-black text-gray-900 focus:ring-4 focus:ring-red-50 focus:border-[#C62828] transition-all appearance-none cursor-pointer" required>
                                    <option value="" disabled selected>-- Pilih Paket Parcel --</option>
                                    @foreach($parcels as $parcel)
                                        <option value="{{ $parcel->id }}" {{ old('parcel_id') == $parcel->id ? 'selected' : '' }}>
                                            {{ $parcel->code }} - {{ $parcel->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('parcel_id')" class="mt-2 text-[10px] font-bold uppercase tracking-widest text-[#C62828]" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Customer Name -->
                            <div class="group">
                                <label for="customer_name" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 group-focus-within:text-[#C62828] transition-colors">Identitas Klien (Opsional)</label>
                                <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" class="block w-full bg-gray-50 border-gray-100 rounded-2xl p-4 text-sm font-black text-gray-900 focus:ring-4 focus:ring-red-50 focus:border-[#C62828] transition-all placeholder-gray-300" placeholder="Nama Pemesan/Instansi" />
                                <x-input-error :messages="$errors->get('customer_name')" class="mt-2 text-[10px] font-bold uppercase tracking-widest text-[#C62828]" />
                            </div>

                            <!-- Customer Phone -->
                            <div class="group">
                                <label for="customer_phone" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 group-focus-within:text-[#C62828] transition-colors">Kontak WhatsApp (Opsional)</label>
                                <input id="customer_phone" type="text" name="customer_phone" value="{{ old('customer_phone') }}" class="block w-full bg-gray-50 border-gray-100 rounded-2xl p-4 text-sm font-black text-gray-900 focus:ring-4 focus:ring-red-50 focus:border-[#C62828] transition-all placeholder-gray-300" placeholder="Contoh: 628..." />
                                <x-input-error :messages="$errors->get('customer_phone')" class="mt-2 text-[10px] font-bold uppercase tracking-widest text-[#C62828]" />
                            </div>
                        </div>

                        <!-- Quantity -->
                        <div class="group">
                            <label for="quantity" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 group-focus-within:text-[#C62828] transition-colors">Jumlah Produksi (Unit)</label>
                            <div class="relative">
                                <input id="quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" class="block w-full bg-gray-50 border-gray-100 rounded-2xl p-4 text-xl font-black text-[#C62828] focus:ring-4 focus:ring-red-50 focus:border-[#C62828] transition-all" required />
                                <div class="absolute inset-y-0 right-4 flex items-center pr-1">
                                    <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest">BOX/UNIT</span>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('quantity')" class="mt-2 text-[10px] font-bold uppercase tracking-widest text-[#C62828]" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Priority -->
                            <div class="group">
                                <label for="priority" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 group-focus-within:text-[#C62828] transition-colors">Skala Prioritas</label>
                                <div class="relative">
                                    <select id="priority" name="priority" class="block w-full bg-gray-50 border-gray-100 rounded-2xl p-4 text-sm font-black text-gray-900 focus:ring-4 focus:ring-red-50 focus:border-[#C62828] transition-all appearance-none cursor-pointer" required>
                                        @foreach(\App\Enums\ProductionPriorityEnum::cases() as $priority)
                                            <option value="{{ $priority->value }}" {{ old('priority') == $priority->value ? 'selected' : '' }}>
                                                {{ $priority->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                                    </div>
                                </div>
                                <x-input-error :messages="$errors->get('priority')" class="mt-2 text-[10px] font-bold uppercase tracking-widest text-[#C62828]" />
                            </div>

                            <!-- Due Date -->
                            <div class="group">
                                <label for="due_date" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 group-focus-within:text-[#C62828] transition-colors">Target Deadline</label>
                                <input id="due_date" type="datetime-local" name="due_date" value="{{ old('due_date') }}" class="block w-full bg-gray-50 border-gray-100 rounded-2xl p-4 text-sm font-black text-gray-900 focus:ring-4 focus:ring-red-50 focus:border-[#C62828] transition-all cursor-text" />
                                <x-input-error :messages="$errors->get('due_date')" class="mt-2 text-[10px] font-bold uppercase tracking-widest text-[#C62828]" />
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="group">
                            <label for="notes" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 group-focus-within:text-[#C62828] transition-colors">Instruksi Khusus (Opsional)</label>
                            <textarea id="notes" name="notes" rows="4" class="block w-full bg-gray-50 border-gray-100 rounded-[2rem] p-6 text-sm font-medium text-gray-700 focus:ring-4 focus:ring-red-50 focus:border-[#C62828] transition-all placeholder-gray-300" placeholder="Tulis catatan atau instruksi khusus untuk tim perakitan/produksi...">{{ old('notes') }}</textarea>
                        </div>

                        <div class="flex flex-col sm:flex-row items-center justify-between gap-6 pt-10 border-t border-gray-100">
                             <a href="{{ route('produksi.orders.index') }}" class="text-[10px] font-black text-gray-400 hover:text-gray-900 uppercase tracking-widest transition-colors tracking-[0.2em]">Batalkan & Kembali</a>
                            <button type="submit" class="w-full sm:w-auto bg-[#C62828] text-white px-10 py-5 rounded-2xl font-black text-xs uppercase tracking-[0.3em] transition-all shadow-xl shadow-red-100 hover:bg-[#B71C1C] hover:scale-[1.02] active:scale-[0.98]">
                                SIMPAN SEBAGAI DRAFT
                            </button>
                        </div>
                    </div>
                </form>
                <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-red-50/30 rounded-full blur-3xl opacity-30"></div>
            </div>
        </div>
    </div>
</x-app-layout>
