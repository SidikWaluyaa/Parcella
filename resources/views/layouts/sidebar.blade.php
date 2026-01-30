<aside class="w-64 bg-red-800 h-screen fixed left-0 top-0 z-10 text-white transition-all duration-300 flex flex-col overflow-y-auto custom-scrollbar">
    <div class="p-6 border-b border-red-700">
        <h1 class="text-2xl font-bold tracking-wider">PARCELLA</h1>
        <p class="text-xs text-red-200 mt-1">Sistem Enterprise</p>
    </div>

    <nav class="mt-6 px-4 space-y-2">
        @php
            $user = auth()->user();
            $pendingStockCount = \App\Models\ProductionOrder::where('status', \App\Enums\ProductionStatusEnum::WAITING_STOCK)->count();
            $needsPICCount = \App\Models\ProductionOrder::where('status', \App\Enums\ProductionStatusEnum::DRAFT)->count();
            $autoPOCount = \App\Models\PurchaseOrder::where('status', 'draft')->count();
        @endphp

        <!-- Dashboard Link (Dynamic based on role) -->
        <a href="{{ route($user->role->name->value . '.dashboard') }}"
            class="flex items-center px-4 py-3 rounded-lg hover:bg-red-700 transition-colors {{ request()->routeIs('*.dashboard') ? 'bg-red-900 border-l-4 border-white' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                </path>
            </svg>
            Dasbor
        </a>

        @if($user->hasRole('admin'))
            <div class="pt-4 text-xs uppercase text-red-300 font-semibold px-2">Administrator</div>
            <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-red-700 text-sm {{ request()->routeIs('admin.users.*') ? 'bg-red-900 border-l-2 border-white' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                    </path>
                </svg>
                Manajemen Pengguna
            </a>
            <a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-red-700 text-sm {{ request()->routeIs('admin.settings.*') ? 'bg-red-900 border-l-2 border-white' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                    </path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Pengaturan Sistem
            </a>
            <a href="{{ route('admin.integrity.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-red-700 text-sm {{ request()->routeIs('admin.integrity.*') ? 'bg-red-900 border-l-2 border-white' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                Integritas Data
            </a>
        @endif

        @if($user->hasRole('gudang') || $user->hasRole('admin'))
            <div class="pt-4 text-xs uppercase text-red-300 font-semibold px-2">Inventaris</div>
            <a href="{{ route('gudang.dashboard') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-red-700 text-sm {{ request()->routeIs('gudang.dashboard') ? 'bg-red-900 border-l-2 border-white' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Dasbor Gudang
            </a>
            <a href="{{ route('gudang.items.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-red-700 text-sm">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                    </path>
                </svg>
                Master Barang
            </a>
            <a href="{{ route('gudang.stock-in.create') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-red-700 text-sm">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                </svg>
                Stok Masuk
            </a>
            <a href="{{ route('gudang.stock-adjustment.create') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-red-700 text-sm">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Penyesuaian Stok
            </a>
            <a href="{{ route('gudang.stock-history.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-red-700 text-sm">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Riwayat Stok
            </a>
            <a href="{{ route('gudang.orders.pending') }}" class="flex items-center justify-between px-4 py-2 rounded-lg hover:bg-red-700 text-sm {{ request()->routeIs('gudang.orders.pending') ? 'bg-red-900' : '' }}">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                    Permintaan Stok
                </div>
                @if($pendingStockCount > 0)
                    <span class="bg-yellow-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full animate-pulse">{{ $pendingStockCount }}</span>
                @endif
            </a>
            <a href="{{ route('gudang.auto-purchase.index') }}" class="flex items-center justify-between px-4 py-2 rounded-lg hover:bg-red-700 text-sm {{ request()->routeIs('gudang.auto-purchase.*') ? 'bg-red-900' : '' }}">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    Pesanan Otomatis
                </div>
                @if($autoPOCount > 0)
                    <span class="bg-white text-red-800 text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $autoPOCount }}</span>
                @endif
            </a>
        @endif

        @if($user->hasRole('produksi') || $user->hasRole('admin'))
            <div class="pt-4 text-xs uppercase text-red-300 font-semibold px-2">Produksi</div>
            <a href="{{ route('produksi.dashboard') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-red-700 text-sm {{ request()->routeIs('produksi.dashboard') ? 'bg-red-900 border-l-2 border-white' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Dasbor Produksi
            </a>
            <a href="{{ route('produksi.parcels.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-red-700 text-sm">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                    </path>
                </svg>
                Master Parcel
            </a>
            <a href="{{ route('produksi.orders.index') }}" class="flex items-center justify-between px-4 py-2 rounded-lg hover:bg-red-700 text-sm {{ request()->routeIs('produksi.orders.*') ? 'bg-red-900' : '' }}">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                        </path>
                    </svg>
                    Order Produksi
                </div>
                @if($needsPICCount > 0)
                    <span class="bg-white text-red-800 text-[10px] font-bold px-2 py-0.5 rounded-full" title="Draft orders needing PIC">{{ $needsPICCount }}</span>
                @endif
            </a>
        @endif

        @if($user->hasRole('finance') || $user->hasRole('admin'))
            <div class="pt-4 text-xs uppercase text-red-300 font-semibold px-2">Keuangan</div>
            <a href="{{ route('finance.dashboard') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-red-700 text-sm {{ request()->routeIs('finance.dashboard') ? 'bg-red-900 border-l-2 border-white' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Dasbor Keuangan
            </a>
            <a href="{{ route('finance.transactions.create-income') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-red-700 text-sm">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                    </path>
                </svg>
                Pemasukan
            </a>
            <a href="{{ route('finance.transactions.create-expense') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-red-700 text-sm">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z">
                    </path>
                </svg>
                Pengeluaran
            </a>
            <a href="{{ route('finance.sales.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-red-700 text-sm {{ request()->routeIs('finance.sales.*') ? 'bg-red-900' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                Penjualan (Sales)
            </a>
            <a href="{{ route('finance.transactions.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-red-700 text-sm {{ request()->routeIs('finance.transactions.index') ? 'bg-red-900' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                </svg>
                Riwayat Transaksi
            </a>
            <a href="{{ route('finance.reports.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-red-700 text-sm">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Laporan
            </a>
        @endif
    </nav>
</aside>