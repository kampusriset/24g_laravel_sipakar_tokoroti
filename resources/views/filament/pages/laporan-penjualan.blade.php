<x-filament-panels::page>

<div class="space-y-6">

    {{-- Header --}}
    <x-filament::section>

        <div>

            <h1 class="text-3xl font-bold tracking-tight">
                Laporan Penjualan
            </h1>

            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                Rekap transaksi penjualan Smart Bakery berdasarkan periode.
            </p>

        </div>

    </x-filament::section>

    {{-- Filter --}}
    <x-filament::section>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">

            <div>

                <label class="block mb-2 text-sm font-medium">
                    Tanggal Awal
                </label>

                <input
                    type="date"
                    wire:model.live="tanggalAwal"
                    class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900"
                >

            </div>

            <div>

                <label class="block mb-2 text-sm font-medium">
                    Tanggal Akhir
                </label>

                <input
                    type="date"
                    wire:model.live="tanggalAkhir"
                    class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900"
                >

            </div>

            <div class="flex items-end">

                <x-filament::button
                    wire:click="filter"
                    color="warning"
                    class="w-full"
                >
                    Filter
                </x-filament::button>

            </div>

            <div class="flex items-end">

                <x-filament::button
                    wire:click="exportExcel"
                    color="success"
                    class="w-full"
                >
                    Export Excel
                </x-filament::button>

            </div>

            <div class="flex items-end">

                <x-filament::button
                    wire:click="exportPdf"
                    color="danger"
                    class="w-full"
                >
                    Export PDF
                </x-filament::button>

            </div>

        </div>

    </x-filament::section>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <x-filament::section>

            <div>

                <p class="text-sm text-gray-500">
                    Total Transaksi
                </p>

                <h2 class="mt-3 text-4xl font-bold">
                    {{ $this->getTotalTransaksi() }}
                </h2>

            </div>

        </x-filament::section>

        <x-filament::section>

            <div>

                <p class="text-sm text-gray-500">
                    Total Pendapatan
                </p>

                <h2 class="mt-3 text-4xl font-bold text-success-600">
                    Rp {{ number_format($this->getTotalPendapatan(),0,',','.') }}
                </h2>

            </div>

        </x-filament::section>

    </div>

    {{-- Tabel --}}
    <x-filament::section>

        <div class="overflow-x-auto">

            <table class="min-w-full border-collapse">

                <thead>

                    <tr class="border-b border-gray-300 dark:border-gray-700">

                        <th class="px-6 py-4 text-left font-semibold w-16">
                            No
                        </th>

                        <th class="px-6 py-4 text-left font-semibold w-48">
                            Tanggal
                        </th>

                        <th class="px-6 py-4 text-left font-semibold">
                            Kasir
                        </th>

                        <th class="px-6 py-4 text-right font-semibold w-44">
                            Total Bayar
                        </th>

                        <th class="px-6 py-4 text-center font-semibold w-40">
                            Status
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($this->getTransaksi() as $index => $item)

                        <tr class="border-b border-gray-200 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800">

                            <td class="px-6 py-4">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $item->tanggal_transaksi->format('d M Y') }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $item->pegawai->nama_pegawai ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-right font-semibold whitespace-nowrap">
                                Rp {{ number_format($item->total_bayar,0,',','.') }}
                            </td>

                            <td class="px-6 py-4 text-center">

                                @php
                                    $color = match ($item->status_transaksi) {
                                        'Selesai' => 'success',
                                        'Pending' => 'warning',
                                        'Batal' => 'danger',
                                        default => 'gray',
                                    };
                                @endphp

                                <x-filament::badge :color="$color">
                                    {{ $item->status_transaksi }}
                                </x-filament::badge>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="5"
                                class="py-10 text-center text-gray-500"
                            >
                                Tidak ada data transaksi.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </x-filament::section>

</div>

</x-filament-panels::page>