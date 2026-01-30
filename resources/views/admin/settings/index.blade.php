<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Pengaturan Sistem') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-8 border-b border-gray-100 bg-indigo-600 text-white">
                    <h3 class="text-lg font-black uppercase tracking-widest">Konfigurasi Global</h3>
                    <p class="text-indigo-100 text-xs mt-1 font-bold">Atur parameter sistem dan ambang batas operasional.</p>
                </div>

                <form action="{{ route('admin.settings.update') }}" method="POST" class="p-8 space-y-8">
                    @csrf
                    @foreach($settings as $setting)
                    <div class="group">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3 group-focus-within:text-indigo-500 transition-colors">
                            {{ str_replace('_', ' ', $setting->key) }}
                        </label>
                        <div class="relative">
                            @if($setting->type === 'boolean')
                                <select name="{{ $setting->key }}" class="w-full rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                                    <option value="1" {{ $setting->value == '1' ? 'selected' : '' }}>AKTIF</option>
                                    <option value="0" {{ $setting->value == '0' ? 'selected' : '' }}>NONAKTIF</option>
                                </select>
                            @elseif($setting->type === 'integer')
                                <input type="number" name="{{ $setting->key }}" value="{{ $setting->value }}" 
                                    class="w-full rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                            @else
                                <textarea name="{{ $setting->key }}" rows="2" 
                                    class="w-full rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">{{ $setting->value }}</textarea>
                            @endif
                        </div>
                        @if($setting->description)
                            <p class="mt-2 text-xs text-gray-400 font-medium italic">{{ $setting->description }}</p>
                        @endif
                    </div>
                    @endforeach

                    <div class="pt-6">
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black uppercase tracking-widest py-4 rounded-2xl shadow-lg shadow-indigo-100 transition-all active:scale-95 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="mt-8 bg-amber-50 rounded-2xl p-6 border border-amber-100 flex items-start">
                <div class="bg-amber-100 p-2 rounded-lg text-amber-600 mr-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-amber-800 uppercase tracking-tighter">Catatan Keamanan</h4>
                    <p class="text-xs text-amber-700 mt-1 leading-relaxed">Perubahan pada pengaturan sistem akan langsung berdampak pada seluruh pengguna. Pastikan nilai yang dimasukkan sudah sesuai dengan kebijakan operasional.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
