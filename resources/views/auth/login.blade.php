<x-guest-layout>

<div class="text-center mb-8">

    <div class="logo mx-auto w-24 h-24 rounded-3xl bg-gradient-to-br from-amber-600 to-orange-400 shadow-xl flex items-center justify-center text-5xl">
    🍞
</div>

    <h1 class="mt-5 text-5xl font-bold text-amber-900">
        SmartBakery
    </h1>

    <p class="text-gray-500 mt-2">
        Fresh Bread Everyday
    </p>

</div>

<x-auth-session-status
    class="mb-4"
    :status="session('status')" />

<form method="POST" action="{{ route('login') }}">

    @csrf

    {{-- EMAIL --}}

    <div class="mb-5">

        <label class="block mb-2 font-semibold text-gray-700">
            Email
        </label>

        <div class="relative">

            <span class="absolute left-4 top-3 text-xl">
                📧
            </span>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                class="w-full pl-14 pr-4 py-3 rounded-xl border border-gray-300 focus:border-amber-500 focus:ring-amber-500">

        </div>

        <x-input-error
            :messages="$errors->get('email')"
            class="mt-2"/>

    </div>

    {{-- PASSWORD --}}

    <div class="mb-4">

        <label class="block mb-2 font-semibold text-gray-700">
            Password
        </label>

        <div class="relative">

            <span class="absolute left-4 top-3 text-xl">
                🔒
            </span>

            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                class="w-full pl-14 pr-14 py-3 rounded-xl border border-gray-300 focus:border-amber-500 focus:ring-amber-500">

            <button
                type="button"
                onclick="togglePassword()"
                class="absolute right-4 top-3">

                👁

            </button>

        </div>

        <x-input-error
            :messages="$errors->get('password')"
            class="mt-2"/>

    </div>

    {{-- REMEMBER --}}

    <div class="flex justify-between items-center mb-6">

        <label class="flex items-center">

            <input
                type="checkbox"
                name="remember"
                class="rounded">

            <span class="ml-2">
                Ingat Saya
            </span>

        </label>

        @if(Route::has('password.request'))

        <a
            href="{{ route('password.request') }}"
            class="text-amber-700 hover:underline">

            Lupa Password?

        </a>

        @endif

    </div>

    {{-- LOGIN BUTTON --}}

    <button
        type="submit"
        class="w-full bg-amber-700 hover:bg-amber-800 text-white py-3 rounded-xl font-semibold text-lg shadow-lg transition">

        Masuk

    </button>

    {{-- ATAU --}}

    <div class="flex items-center my-7">

        <div class="flex-1 border-t"></div>

        <span class="mx-4 text-gray-500">

            ATAU

        </span>

        <div class="flex-1 border-t"></div>

    </div>

    {{-- GOOGLE --}}

    <a
        href="{{ route('google.login') }}"
        class="w-full flex items-center justify-center gap-3 border rounded-xl py-3 hover:bg-gray-100 transition">

        <img
            src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
            class="w-6">

        <span class="font-semibold">

            Login dengan Google

        </span>

    </a>

</form>

<div class="text-center mt-8">

    Belum punya akun?

    <a
        href="{{ route('register') }}"
        class="font-bold text-amber-700 hover:underline">

        Daftar Sekarang

    </a>

</div>

<script>

function togglePassword(){

    const password=document.getElementById('password');

    password.type=password.type==='password'
        ?'text'
        :'password';

}

</script>

</x-guest-layout>