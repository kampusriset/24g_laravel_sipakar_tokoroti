<div class="bg-white shadow px-6 py-4 flex justify-between">

    <h2 class="text-xl font-bold">

        Dashboard

    </h2>

    <div class="flex items-center gap-4">

        <span>

            {{ Auth::user()->name }}

        </span>

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button
                class="bg-red-500 text-white px-4 py-2 rounded">

                Logout

            </button>

        </form>

    </div>

</div>