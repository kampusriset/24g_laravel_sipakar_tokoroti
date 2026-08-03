<div class="fixed left-0 top-0 w-72 h-screen bg-white border-r border-slate-200 shadow-lg">

    <!-- Logo -->
    <div class="px-6 py-6 border-b border-slate-200">

        <h1 class="text-4xl font-extrabold text-blue-700 text-center">
            🍞 Smart Bakery
        </h1>

        <p class="text-center text-slate-500 mt-2 text-sm">
            Bakery Management System
        </p>

    </div>

    <!-- Menu -->
    <nav class="mt-6 px-4 space-y-2">

      <a href="{{ route('dashboard') }}"
class="flex items-center gap-4 px-5 py-4 rounded-xl font-medium transition-all duration-300
{{ request()->routeIs('dashboard')
? 'bg-blue-900 text-white shadow-lg'
: 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">

    <span class="text-xl">🏠</span>
    <span>Dashboard</span>

</a>

</a>
        <a href="{{ route('kategori.index') }}"
            class="flex items-center gap-4 px-5 py-4 rounded-xl font-medium transition-all duration-300
            {{ request()->routeIs('kategori.*')
                ? 'bg-blue-900 text-white shadow-lg'
                : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">

            <span class="text-xl">📂</span>
            <span>Kategori Produk</span>

        </a>

        <a href="{{ route('produk.index') }}"
            class="flex items-center gap-4 px-5 py-4 rounded-xl font-medium transition-all duration-300
            {{ request()->routeIs('produk.*')
                ? 'bg-blue-900 text-white shadow-lg'
                : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">

            <span class="text-xl">🍞</span>
            <span>Produk</span>

        </a>

        <a href="{{ route('stok.index') }}"
            class="flex items-center gap-4 px-5 py-4 rounded-xl font-medium transition-all duration-300
            {{ request()->routeIs('stok.*')
                ? 'bg-blue-900 text-white shadow-lg'
                : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">

            <span class="text-xl">📦</span>
            <span>Stok Produk</span>

        </a>

        <a href="{{ route('pegawai.index') }}"
            class="flex items-center gap-4 px-5 py-4 rounded-xl font-medium transition-all duration-300
            {{ request()->routeIs('pegawai.*')
                ? 'bg-blue-900 text-white shadow-lg'
                : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">

            <span class="text-xl">👨‍🍳</span>
            <span>Pegawai</span>

        </a>

        <a href="{{ route('bahan-baku.index') }}"
            class="flex items-center gap-4 px-5 py-4 rounded-xl font-medium transition-all duration-300
            {{ request()->routeIs('bahan-baku.*')
                ? 'bg-blue-900 text-white shadow-lg'
                : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">

            <span class="text-xl">🥛</span>
            <span>Bahan Baku</span>

        </a>

        <a href="{{ route('transaksi.index') }}"
            class="flex items-center gap-4 px-5 py-4 rounded-xl font-medium transition-all duration-300
            {{ request()->routeIs('transaksi.*')
                ? 'bg-blue-900 text-white shadow-lg'
                : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">

            <span class="text-xl">🛒</span>
            <span>Transaksi</span>

        </a>

        <a href="{{ route('pembayaran.index') }}"
            class="flex items-center gap-4 px-5 py-4 rounded-xl font-medium transition-all duration-300
            {{ request()->routeIs('pembayaran.*')
                ? 'bg-blue-900 text-white shadow-lg'
                : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">

            <span class="text-xl">💳</span>
            <span>Pembayaran</span>

        </a>

    </nav>

</div>