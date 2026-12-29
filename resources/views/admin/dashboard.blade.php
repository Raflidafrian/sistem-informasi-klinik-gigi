<x-admin-layout>

    <x-slot name="header">
        Dashboard Admin
    </x-slot>

    <div class="space-y-8">

        {{-- ================================================== --}}
        {{-- STATISTIK UMUM --}}
        {{-- ================================================== --}}

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">

            {{-- DOKTER --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">
                    Total Dokter
                </p>

                <h3 class="mt-2 text-3xl font-bold text-gray-900">
                    {{ $totalDoctors }}
                </h3>
            </div>

            {{-- PASIEN --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">
                    Total Pasien
                </p>

                <h3 class="mt-2 text-3xl font-bold text-gray-900">
                    {{ $totalPatients }}
                </h3>
            </div>

            {{-- APPOINTMENT --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">
                    Total Janji Temu
                </p>

                <h3 class="mt-2 text-3xl font-bold text-gray-900">
                    {{ $totalAppointments }}
                </h3>
            </div>

            {{-- PENDAPATAN --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">
                    Pendapatan
                </p>

                <h3 class="mt-2 text-2xl font-bold text-gray-900">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </h3>
            </div>

        </div>


        {{-- ================================================== --}}
        {{-- STATUS APPOINTMENT DAN TAGIHAN --}}
        {{-- ================================================== --}}

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

            {{-- STATUS APPOINTMENT --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <h3 class="text-lg font-bold text-gray-900">
                    Status Janji Temu
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Ringkasan appointment pasien.
                </p>

                <div class="mt-6 grid grid-cols-2 gap-4">

                    <div class="rounded-lg bg-yellow-50 p-4">
                        <p class="text-sm text-yellow-700">
                            Pending
                        </p>

                        <p class="mt-1 text-2xl font-bold text-yellow-800">
                            {{ $pendingAppointments }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-blue-50 p-4">
                        <p class="text-sm text-blue-700">
                            Confirmed
                        </p>

                        <p class="mt-1 text-2xl font-bold text-blue-800">
                            {{ $confirmedAppointments }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-green-50 p-4">
                        <p class="text-sm text-green-700">
                            Completed
                        </p>

                        <p class="mt-1 text-2xl font-bold text-green-800">
                            {{ $completedAppointments }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-red-50 p-4">
                        <p class="text-sm text-red-700">
                            Cancelled
                        </p>

                        <p class="mt-1 text-2xl font-bold text-red-800">
                            {{ $cancelledAppointments }}
                        </p>
                    </div>

                </div>

            </div>


            {{-- INFORMASI TAGIHAN --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <h3 class="text-lg font-bold text-gray-900">
                    Informasi Tagihan
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Ringkasan pembayaran pasien.
                </p>

                <div class="mt-6 space-y-4">

                    <div class="flex items-center justify-between rounded-lg bg-green-50 p-4">
                        <span class="text-green-700">
                            Tagihan Lunas
                        </span>

                        <span class="font-bold text-green-800">
                            {{ $paidBillings }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between rounded-lg bg-red-50 p-4">
                        <span class="text-red-700">
                            Belum Dibayar
                        </span>

                        <span class="font-bold text-red-800">
                            {{ $unpaidBillings }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between rounded-lg bg-gray-50 p-4">
                        <span class="text-gray-700">
                            Total Tagihan
                        </span>

                        <span class="font-bold text-gray-900">
                            {{ $totalBillings }}
                        </span>
                    </div>

                </div>

            </div>

        </div>


        {{-- ================================================== --}}
        {{-- LAPORAN KINERJA DOKTER --}}
        {{-- ================================================== --}}

        <section class="space-y-6">

            {{-- HEADER LAPORAN --}}
            <div>
                <h2 class="text-xl font-bold text-gray-900">
                    Laporan Kinerja Dokter
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Analisis jumlah pemeriksaan selesai berdasarkan dokter dan periode.
                </p>
            </div>


            {{-- ================================================== --}}
            {{-- FILTER BULAN DAN TAHUN --}}
            {{-- ================================================== --}}

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm md:p-6">

                <form
                    action="{{ route('admin.dashboard') }}"
                    method="GET"
                    class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end"
                >

                    {{-- PILIH BULAN --}}
                    <div class="md:col-span-4">

                        <label
                            for="month"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Pilih Bulan
                        </label>

                        <select
                            name="month"
                            id="month"
                            class="w-full rounded-lg border border-gray-300 bg-white p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                        >

                            @foreach([
                                1 => 'Januari',
                                2 => 'Februari',
                                3 => 'Maret',
                                4 => 'April',
                                5 => 'Mei',
                                6 => 'Juni',
                                7 => 'Juli',
                                8 => 'Agustus',
                                9 => 'September',
                                10 => 'Oktober',
                                11 => 'November',
                                12 => 'Desember'
                            ] as $number => $name)

                                <option
                                    value="{{ $number }}"
                                    @selected($selectedMonth == $number)
                                >
                                    {{ $name }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- PILIH TAHUN --}}
                    <div class="md:col-span-4">

                        <label
                            for="year"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Pilih Tahun
                        </label>

                        <select
                            name="year"
                            id="year"
                            class="w-full rounded-lg border border-gray-300 bg-white p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                        >

                            @foreach($availableYears as $year)

                                <option
                                    value="{{ $year }}"
                                    @selected($selectedYear == $year)
                                >
                                    {{ $year }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- TOMBOL FILTER --}}
                    <div class="flex flex-wrap gap-2 md:col-span-4">

                        <button
                            type="submit"
                            class="flex-1 rounded-lg bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
                        >
                            Tampilkan
                        </button>

                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                        >
                            Reset
                        </a>

                        <a
                            href="{{ route('admin.reports.doctor-performance.pdf', [
                                'month' => $selectedMonth,
                                'year' => $selectedYear
                            ]) }}"
                            target="_blank"
                            class="flex-1 rounded-lg bg-red-600 px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-red-700"
                        >
                            Cetak PDF
                        </a>

                    </div>

                </form>

            </div>


            {{-- ================================================== --}}
            {{-- RINGKASAN PERIODE --}}
            {{-- ================================================== --}}

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- TOTAL PEMERIKSAAN --}}
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                    <p class="text-sm font-medium text-gray-500">
                        Total Pemeriksaan Selesai
                    </p>

                    <p class="mt-2 text-3xl font-bold text-blue-600">
                        {{ $monthlyCompleted }}
                    </p>

                    <p class="mt-1 text-sm text-gray-500">
                        Periode
                        {{ \Carbon\Carbon::create()->month($selectedMonth)->translatedFormat('F') }}
                        {{ $selectedYear }}
                    </p>

                </div>


                {{-- DOKTER TERAKTIF --}}
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                    <p class="text-sm font-medium text-gray-500">
                        Dokter Teraktif
                    </p>

                    @if($topDoctor)

                        <p class="mt-2 text-xl font-bold text-green-700">
                            {{ $topDoctor->doctor_name }}
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ $topDoctor->total_completed }} pemeriksaan selesai
                        </p>

                    @else

                        <p class="mt-2 text-xl font-bold text-gray-400">
                            Belum tersedia
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            Belum ada pemeriksaan selesai pada periode ini.
                        </p>

                    @endif

                </div>

            </div>


            {{-- ================================================== --}}
            {{-- RANKING PEMERIKSAAN DOKTER --}}
            {{-- ================================================== --}}

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-200 p-6">

                    <h3 class="text-lg font-bold text-gray-900">
                        Ranking Pemeriksaan Dokter
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Urutan dokter berdasarkan jumlah appointment selesai.
                    </p>

                </div>


                @if($doctorRanking->isNotEmpty())

                    <div class="overflow-x-auto">

                        <table class="w-full text-left">

                            <thead class="bg-gray-50">

                                <tr>

                                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">
                                        Peringkat
                                    </th>

                                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">
                                        Nama Dokter
                                    </th>

                                    <th class="px-6 py-4 text-right text-sm font-semibold text-gray-600">
                                        Pemeriksaan Selesai
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-gray-100">

                                @foreach($doctorRanking as $index => $doctor)

                                    <tr class="transition hover:bg-gray-50">

                                        <td class="px-6 py-4">

                                            @if($index === 0)

                                                <span class="font-bold text-yellow-600">
                                                    #1
                                                </span>

                                            @else

                                                <span class="font-medium text-gray-600">
                                                    #{{ $index + 1 }}
                                                </span>

                                            @endif

                                        </td>


                                        <td class="px-6 py-4 font-medium text-gray-900">
                                            {{ $doctor->doctor_name }}
                                        </td>


                                        <td class="px-6 py-4 text-right font-bold text-blue-600">
                                            {{ $doctor->total_completed }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="p-10 text-center">

                        <p class="font-medium text-gray-600">
                            Belum ada data pemeriksaan.
                        </p>

                        <p class="mt-1 text-sm text-gray-400">
                            Coba pilih bulan atau tahun lainnya.
                        </p>

                    </div>

                @endif

            </div>


            {{-- ================================================== --}}
            {{-- GRAFIK TREN PEMERIKSAAN BULANAN --}}
            {{-- ================================================== --}}

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <div class="mb-6">

                    <h3 class="text-lg font-bold text-gray-900">
                        Tren Pemeriksaan Bulanan
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Jumlah appointment selesai sepanjang tahun {{ $selectedYear }}.
                    </p>

                </div>


                @php
                    $maxMonthly = max(1, (int) $monthlyTrend->max('total'));
                @endphp


                <div class="space-y-5">

                    @foreach($monthlyTrend as $month)

                        <div class="grid grid-cols-12 items-center gap-3">

                            {{-- NAMA BULAN --}}
                            <div class="col-span-3 text-xs font-medium text-gray-600 sm:col-span-2 sm:text-sm">
                                {{ $month->month }}
                            </div>


                            {{-- BAR GRAFIK --}}
                            <div class="col-span-7 sm:col-span-9">

                                <div class="h-6 overflow-hidden rounded-full bg-gray-100">

                                    <div
                                        class="h-full rounded-full bg-blue-600 transition-all duration-500"
                                        style="width: {{ $month->total > 0 ? max(2, ($month->total / $maxMonthly) * 100) : 0 }}%"
                                    ></div>

                                </div>

                            </div>


                            {{-- JUMLAH --}}
                            <div class="col-span-2 text-right text-sm font-semibold text-gray-700">
                                {{ $month->total }}
                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </section>

    </div>

</x-admin-layout>
