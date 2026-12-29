<x-doctor-layout>
    <x-slot name="title">
        Appointment Dokter
    </x-slot>

    <x-slot name="header">
        Data Appointment
    </x-slot>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">
            Appointment Pasien
        </h1>

        <p class="text-slate-500 mt-1">
            Daftar pasien yang memiliki jadwal pemeriksaan dengan Anda.
        </p>
    </div>

    
{{-- FILTER TANGGAL --}}
<div class="bg-white rounded-xl border border-slate-200 p-5 mb-6">

    <form
        method="GET"
        action="{{ route('dokter.appointments.index') }}"
        class="flex flex-col sm:flex-row sm:items-end gap-4"
    >

        {{-- INPUT TANGGAL --}}
        <div class="w-full sm:w-auto">

            <label
                for="date"
                class="block text-sm font-medium text-slate-700 mb-2"
            >
                Tanggal
            </label>

            <input
                type="date"
                name="date"
                id="date"
                value="{{ $date }}"
                class="w-full sm:w-auto rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 focus:outline-none"
            >

        </div>

        {{-- TOMBOL TAMPILKAN --}}
        <button
            type="submit"
            class="inline-flex w-full sm:w-auto min-h-[40px] shrink-0 items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-4 w-4"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M21 21l-5.2-5.2m2.2-5.3a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"
                />
            </svg>

            Tampilkan
        </button>

    </form>

</div>


{{-- RINGKASAN APPOINTMENT --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">

    {{-- TOTAL PASIEN --}}
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-sm text-slate-500">
            Total Appointment
        </p>

        <p class="text-3xl font-bold text-slate-900 mt-2">
            {{ $appointments->count() }}
        </p>
    </div>

    {{-- MENUNGGU KONFIRMASI --}}
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-sm text-slate-500">
            Menunggu Konfirmasi
        </p>

        <p class="text-3xl font-bold text-yellow-600 mt-2">
            {{ $appointments->where('status', 'pending')->count() }}
        </p>
    </div>

    {{-- MENUNGGU PEMERIKSAAN --}}
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-sm text-slate-500">
            Menunggu Pemeriksaan
        </p>

        <p class="text-3xl font-bold text-blue-600 mt-2">
            {{ $appointments->where('status', 'confirmed')->count() }}
        </p>
    </div>

    {{-- SELESAI --}}
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-sm text-slate-500">
            Pemeriksaan Selesai
        </p>

        <p class="text-3xl font-bold text-green-600 mt-2">
            {{ $appointments->where('status', 'completed')->count() }}
        </p>
    </div>

</div>



    {{-- TABLE --}}
    <div class="w-full max-w-full bg-white rounded-xl border border-slate-200">
        <div
            class="w-full overflow-x-auto"
            style="-webkit-overflow-scrolling: touch;"
        >
            <table class="w-full min-w-[850px]">
                <thead class="bg-slate-50 border-b">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold">
                            No. Antrean
                        </th>

                        <th class="px-6 py-4 text-left text-sm font-semibold">
                            Jam
                        </th>

                        <th class="px-6 py-4 text-left text-sm font-semibold">
                            Pasien
                        </th>

                        <th class="px-6 py-4 text-left text-sm font-semibold">
                            Keluhan
                        </th>

                        <th class="px-6 py-4 text-left text-sm font-semibold">
                            Status
                        </th>

                        <th class="px-6 py-4 text-left text-sm font-semibold">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($appointments as $appointment)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4">
                                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold">
                                    {{ $loop->iteration }}
                                </div>
                            </td>

                            <td class="px-6 py-4 font-semibold">
                                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="font-semibold">
                                    {{ $appointment->patient->user->name ?? '-' }}
                                </div>

                                <div class="text-sm text-slate-500">
                                    {{ $appointment->patient->user->phone ?? '-' }}
                                </div>
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $appointment->complaint ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                @if($appointment->status === 'pending')
                                    <span class="px-3 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700">
                                        Menunggu
                                    </span>
                                @elseif($appointment->status === 'confirmed')
                                <span class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-700">
                                    Menunggu Pemeriksaan
                                </span>
                                @elseif($appointment->status === 'completed')
                                    <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                        Selesai
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs bg-red-100 text-red-700">
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                @if($appointment->status === 'confirmed')
                                    <a
                                        href="{{ route('dokter.dental-records.create', ['appointment_id' => $appointment->id]) }}"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm"
                                    >
                                        Mulai Pemeriksaan
                                    </a>
                                @elseif($appointment->status === 'completed')
                                    <span class="text-green-600 text-sm font-medium">
                                        Pemeriksaan selesai
                                    </span>
                                @else
                                    <span class="text-slate-400 text-sm">
                                        Belum dapat diperiksa
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="6"
                                class="px-6 py-12 text-center"
                            >
                                <div class="text-4xl mb-3">
                                </div>

                                <p class="text-slate-500">
                                    Belum ada appointment pada tanggal ini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-doctor-layout>
