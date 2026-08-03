<x-guest-layout>

<div class="text-center mb-8">

    <div class="logo mx-auto w-24 h-24 rounded-3xl bg-gradient-to-br from-amber-600 to-orange-400 shadow-xl flex items-center justify-center text-5xl">
    🍞
</div>

    <h1 class="mt-5 text-5xl font-bold text-amber-900">
        SmartBakery
    </h1>

    <p class="text-gray-500 mt-2">
        Buat Akun Baru
    </p>

</div>

<form method="POST" action="{{ route('register') }}">

    @csrf

    {{-- NAMA --}}

    <div class="mb-4">

        <label class="block mb-2 font-semibold text-gray-700">
            Nama Lengkap
        </label>

        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            required
            autofocus
            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-amber-500 focus:ring-amber-500">

        <x-input-error :messages="$errors->get('name')" class="mt-2"/>

    </div>

    {{-- EMAIL --}}

    <div class="mb-4">

        <label class="block mb-2 font-semibold text-gray-700">
            Email
        </label>

        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-amber-500 focus:ring-amber-500">

        <x-input-error :messages="$errors->get('email')" class="mt-2"/>

    </div>

    {{-- ROLE --}}

    <div class="mb-4">

        <label class="block mb-2 font-semibold text-gray-700">
            Role
        </label>

        <select
            name="role"
            required
            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-amber-500 focus:ring-amber-500">

            <option value="">Pilih Role</option>

            <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>
                👨 Admin
            </option>

            <option value="kasir" {{ old('role')=='kasir' ? 'selected' : '' }}>
                🧾 Kasir
            </option>

        </select>

        <x-input-error :messages="$errors->get('role')" class="mt-2"/>

    </div>

    {{-- PASSWORD --}}

    <div class="mb-4">

        <label class="block mb-2 font-semibold text-gray-700">
            Password
        </label>

        <div class="relative">

            <input
                id="password"
                type="password"
                name="password"
                required
                class="w-full rounded-xl border border-gray-300 px-4 py-3 pr-12 focus:border-amber-500 focus:ring-amber-500">

            <button
                type="button"
                onclick="togglePassword('password')"
                class="absolute right-4 top-3">

                👁

            </button>

        </div>

        <x-input-error :messages="$errors->get('password')" class="mt-2"/>

    </div>

    {{-- KONFIRMASI PASSWORD --}}

    <div class="mb-6">

        <label class="block mb-2 font-semibold text-gray-700">
            Konfirmasi Password
        </label>

        <div class="relative">

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                class="w-full rounded-xl border border-gray-300 px-4 py-3 pr-12 focus:border-amber-500 focus:ring-amber-500">

            <button
                type="button"
                onclick="togglePassword('password_confirmation')"
                class="absolute right-4 top-3">

                👁

            </button>

        </div>

        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2"/>

    </div>

    {{-- REGISTER BUTTON --}}

    <button
        type="submit"
        class="w-full bg-amber-700 hover:bg-amber-800 text-white py-3 rounded-xl font-semibold text-lg shadow-lg transition">

        Daftar

    </button>

    {{-- Divider --}}

    <div class="flex items-center my-7">

        <div class="flex-1 border-t"></div>

        <span class="mx-4 text-gray-500">

            ATAU

        </span>

        <div class="flex-1 border-t"></div>

    </div>

    {{-- GOOGLE REGISTER --}}

    <a
        href="{{ route('google.login') }}"
        class="w-full flex justify-center items-center gap-3 border rounded-xl py-3 hover:bg-gray-100 transition">

        <img
            src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
            class="w-6">

        <span class="font-semibold">

            Daftar dengan Google

        </span>

    </a>

</form>

<div class="text-center mt-8">

    Sudah punya akun?

    <a
        href="{{ route('login') }}"
        class="font-bold text-amber-700 hover:underline">

        Login

    </a>

</div>

<script>

function togglePassword(id){

    let input=document.getElementById(id);

    input.type=input.type==='password'
        ?'text'
        :'password';

}

</script>

</x-guest-layout>