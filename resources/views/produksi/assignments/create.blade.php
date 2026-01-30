<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tugaskan PIC ke Pesanan') }}: {{ $order->order_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('produksi.orders.assign.store', $order) }}">
                        @csrf
                        
                        <h3 class="font-bold text-lg mb-4">Pilih Staf (Dapat memilih lebih dari satu)</h3>

                        <div class="space-y-4 mb-6">
                            @foreach($users as $user)
                                <div class="flex items-center">
                                    <input id="user_{{ $user->id }}" name="user_ids[]" type="checkbox" value="{{ $user->id }}" class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                    <label for="user_{{ $user->id }}" class="ml-3 block text-sm font-medium text-gray-700">
                                        {{ $user->name }} <span class="text-gray-500">({{ $user->email }})</span>
                                    </label>
                                </div>
                            @endforeach

                            @if($users->isEmpty())
                                <p class="text-red-500">Tidak ada pengguna dengan peran 'Produksi'. Silakan buat pengguna terlebih dahulu.</p>
                            @endif
                        </div>

                        <div class="flex items-center justify-end">
                            <a href="{{ route('produksi.orders.show', $order) }}" class="text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                            <x-primary-button>
                                {{ __('Tugaskan PIC Terpilih') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
