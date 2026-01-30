<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <nav class="flex mb-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center text-[10px] font-black text-red-600 uppercase tracking-[0.2em]">
                            <a href="{{ route('finance.transactions.index') }}" class="hover:text-red-800 transition-colors">Buku Besar</a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Catat Arus Keluar</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-8 bg-red-600 rounded-full"></div>
                    <h2 class="font-black text-3xl text-gray-900 tracking-tight">
                        {{ __('Entri Pengeluaran') }}
                    </h2>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2.5rem] shadow-premium border border-gray-100 overflow-hidden">
                <div class="p-10 bg-red-50/50 border-b border-red-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Arus Kas Keluar</h3>
                        <p class="text-[10px] text-red-600 font-black uppercase tracking-widest mt-1">Debit Langsung dari Buku Besar</p>
                    </div>
                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-red-600 shadow-sm border border-red-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                    </div>
                </div>

                <div class="p-10">
                    <form method="POST" action="{{ route('finance.transactions.store-expense') }}" class="space-y-8">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Date -->
                            <div class="space-y-2">
                                <label for="date" class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Tanggal Transaksi</label>
                                <input id="date" type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required 
                                    class="block w-full px-5 py-4 bg-gray-50 border-gray-100 rounded-2xl text-sm font-bold focus:ring-[#C62828] focus:border-[#C62828] transition-all">
                                <x-input-error :messages="$errors->get('date')" class="mt-2" />
                            </div>

                            <!-- Expense Type -->
                            <div class="space-y-2">
                                <label for="expense_type" class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Klasifikasi Arus Keluar</label>
                                <select id="expense_type" name="expense_type" required 
                                    class="block w-full px-5 py-4 bg-gray-50 border-gray-100 rounded-2xl text-sm font-bold focus:ring-[#C62828] focus:border-[#C62828] transition-all">
                                    @foreach(\App\Enums\ExpenseTypeEnum::cases() as $type)
                                        <option value="{{ $type->value }}">{{ $type->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Amount -->
                        <div class="space-y-2">
                            <label for="amount" class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Jumlah Uang (IDR)</label>
                            <div class="relative group">
                                <span class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-gray-400 font-black text-sm">Rp</span>
                                <input id="amount" type="number" name="amount" value="{{ old('amount') }}" min="0" required placeholder="0"
                                    class="block w-full pl-12 pr-5 py-5 bg-gray-50 border-gray-100 rounded-2xl text-2xl font-black text-red-600 focus:ring-red-600 focus:border-red-600 transition-all placeholder-gray-200">
                            </div>
                            <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                        </div>

                         <!-- Vendor -->
                        <div class="space-y-2">
                            <label for="vendor" class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Vendor Terkait (Opsional)</label>
                            <input id="vendor" type="text" name="vendor" value="{{ old('vendor') }}" placeholder="Masukkan nama vendor atau ID"
                                class="block w-full px-5 py-4 bg-gray-50 border-gray-100 rounded-2xl text-sm font-medium focus:ring-[#C62828] focus:border-[#C62828] transition-all">
                        </div>

                        <!-- Description -->
                        <div class="space-y-2">
                            <label for="description" class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Narasi / Memo Internal</label>
                            <textarea id="description" name="description" required rows="3" placeholder="Jelaskan tujuan pengeluaran ini..."
                                class="block w-full px-5 py-4 bg-gray-50 border-gray-100 rounded-2xl text-sm font-medium focus:ring-[#C62828] focus:border-[#C62828] transition-all">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-between pt-8 border-t border-gray-50">
                            <a href="{{ route('finance.transactions.index') }}" class="text-xs font-black text-gray-400 hover:text-red-600 uppercase tracking-widest transition-colors">Batalkan Entri</a>
                            <button type="submit" class="inline-flex items-center px-10 py-4 bg-red-600 border border-transparent rounded-[1.5rem] font-black text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-100 transition-all duration-300 shadow-xl shadow-red-100">
                                Verifikasi & Posting ke Buku Besar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


