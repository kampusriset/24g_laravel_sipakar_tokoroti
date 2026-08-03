<header class="bg-white border-b border-slate-200 shadow-sm h-20 flex items-center justify-between px-8">

    <!-- Judul Halaman -->
    <div>
        <h2 class="text-2xl font-bold text-slate-800">
            @yield('title')
        </h2>

        <p class="text-sm text-slate-500">
            Smart Bakery Management System
        </p>
    </div>

    <!-- Profil -->
    <div class="flex items-center gap-5">

        <div class="text-right">
            <h3 class="text-lg font-semibold text-slate-800">
                Admin
            </h3>

            <p class="text-sm text-slate-500">
                Administrator
            </p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-lg font-medium transition">
                Logout
            </button>
        </form>

    </div>

</header>