
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Pasien - DentalCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800">

    <!-- NAVBAR -->
    <nav class="sticky top-0 z-50 border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4">

            <a href="{{ url('/') }}"
               class="flex items-center gap-2 text-2xl font-bold text-teal-700">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-100">
                    🦷
                </span>
                DentalCare
            </a>

            <div class="flex items-center gap-4">
                <span class="hidden text-sm font-medium text-slate-600 sm:block">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="mx-auto max-w-7xl space-y-8 px-5 py-8">

        <!-- WELCOME -->
        <section class="rounded-2xl bg-gradient-to-r from-teal-700 to-cyan-600 p-7 text-white shadow-sm md:p-10">

            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">

                <div>
                    <p class="mb-2 text-sm font-medium text-teal-100">
                        DASHBOARD PASIEN
                    </p>

                    <h1 class="text-2xl font-bold md:text-3xl">
                        Selamat Datang, {{ auth()->user()->name }}!
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-teal-50 md:text-base">
                        Pantau jadwal appointment, riwayat pemeriksaan,
                        dan informasi tagihan kesehatan gigi Anda.
                    </p>
                </div>

                <div>
                    <a href="{{ route('pasien.appointments.create') }}"
                       class="inline-flex items-center rounded-xl bg-white px-5 py-3 font-semibold text-teal-700 shadow-sm transition hover:bg-teal-50">
                        + Booking Appointment
                    </a>
                </div>

            </div>

        </section>

        <!-- STATISTICS -->
        <section>

            <div class="mb-4">
                <h2 class="text-xl font-bold text-slate-800">
                    Ringkasan Aktivitas
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Informasi aktivitas akun pasien Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <!-- TOTAL APPOINTMENT -->
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">
                                Total Appointment
                            </p>

                            <h3 class="mt-2 text-3xl font-bold text-slate-800">
                                {{ $appointmentCount }}
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- PENDING -->
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">
                                Menunggu Konfirmasi
                            </p>

                            <h3 class="mt-2 text-3xl font-bold text-amber-600">
                                {{ $pendingCount }}
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- COMPLETED -->
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">
                                Pemeriksaan Selesai
                            </p>

                            <h3 class="mt-2 text-3xl font-bold text-green-600">
                                {{ $completedCount }}
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- UNPAID -->
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">
                                Tagihan Belum Dibayar
                            </p>

                            <h3 class="mt-2 text-3xl font-bold text-red-600">
                                {{ $unpaidCount }}
                            </h3>
                        </div>
                    </div>
                </div>

            </div>

        </section>

        <!-- APPOINTMENT -->
        <section class="rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">

                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Appointment Terdekat
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Jadwal pemeriksaan gigi Anda.
                    </p>
                </div>

                <a href="{{ route('pasien.appointments.index') }}"
                   class="text-sm font-semibold text-teal-700 hover:text-teal-900">
                    Lihat Semua →
                </a>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Dokter</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Waktu</th>
                            <th class="px-6 py-4">Keluhan</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($upcomingAppointments->take(5) as $appointment)

                            <tr class="hover:bg-slate-50">

                                <td class="whitespace-nowrap px-6 py-4 font-medium text-slate-800">
                                    {{ $appointment->doctor?->user?->name ?? 'Dokter belum tersedia' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    {{ $appointment->appointment_date?->format('d-m-Y') ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    {{ substr((string) $appointment->appointment_time, 0, 5) }}
                                </td>

                                <td class="max-w-xs px-6 py-4">
                                    {{ $appointment->complaint ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">

                                    @if ($appointment->status === 'pending')
                                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                            Pending
                                        </span>

                                    @elseif ($appointment->status === 'confirmed')
                                        <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                            Confirmed
                                        </span>

                                    @elseif ($appointment->status === 'completed')
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Completed
                                        </span>

                                    @elseif ($appointment->status === 'cancelled')
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                            Cancelled
                                        </span>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                    Belum ada appointment terjadwal.
                                    <div class="mt-3">
                                        <a href="{{ route('pasien.appointments.create') }}"
                                           class="font-semibold text-teal-700 hover:underline">
                                            Buat appointment sekarang
                                        </a>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        <!-- MEDICAL HISTORY AND BILLING -->
        <section class="grid grid-cols-1 gap-6 xl:grid-cols-2">

            <!-- MEDICAL HISTORY -->
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5">

                    <h2 class="text-lg font-bold text-slate-800">
                        Riwayat Pemeriksaan
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Ringkasan pemeriksaan gigi Anda.
                    </p>

                </div>

                <div class="divide-y divide-slate-100">

                    @forelse ($dentalRecords->take(5) as $record)

                        <div class="px-6 py-4">

                            <div class="flex items-start justify-between gap-3">

                                <div>
                                    <h3 class="font-semibold text-slate-800">
                                        {{ $record->diagnosis ?? 'Diagnosis belum tersedia' }}
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Dokter:
                                        {{ $record->doctor?->user?->name ?? 'Tidak tersedia' }}
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Tindakan:
                                        {{ $record->treatment ?? '-' }}
                                    </p>
                                </div>

                                <span class="whitespace-nowrap text-xs text-slate-400">
                                    {{ $record->created_at?->format('d-m-Y') }}
                                </span>

                            </div>

                        </div>

                    @empty

                        <div class="px-6 py-10 text-center text-sm text-slate-500">
                            Belum ada riwayat pemeriksaan.
                        </div>

                    @endforelse

                </div>

            </div>

            <!-- BILLING -->
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5">

                    <h2 class="text-lg font-bold text-slate-800">
                        Informasi Tagihan
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Informasi tagihan pemeriksaan Anda.
                    </p>

                </div>

                <div class="p-6">

                    <div class="rounded-xl bg-red-50 p-5">

                        <p class="text-sm font-medium text-red-700">
                            Total Tagihan Belum Dibayar
                        </p>

                        <h3 class="mt-2 text-2xl font-bold text-red-700">
                            Rp {{ number_format((float) $unpaidTotal, 0, ',', '.') }}
                        </h3>

                        <p class="mt-1 text-xs text-red-600">
                            {{ $unpaidCount }} tagihan belum dibayar
                        </p>

                    </div>

                    <div class="mt-5 space-y-3">

                        @forelse ($billings->take(5) as $billing)

                            <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">

                                <div>
                                    <p class="font-semibold text-slate-800">
                                        Tagihan #{{ $billing->id }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $billing->created_at?->format('d-m-Y') }}
                                    </p>
                                </div>

                                <div class="text-right">

                                    <p class="font-semibold text-slate-800">
                                        Rp {{ number_format((float) $billing->total_amount, 0, ',', '.') }}
                                    </p>

                                    @if ($billing->status === 'unpaid')
                                        <span class="text-xs font-semibold text-red-600">
                                            Belum Dibayar
                                        </span>

                                    @elseif ($billing->status === 'paid')
                                        <span class="text-xs font-semibold text-green-600">
                                            Lunas
                                        </span>

                                    @elseif ($billing->status === 'cancelled')
                                        <span class="text-xs font-semibold text-slate-500">
                                            Dibatalkan
                                        </span>
                                    @endif

                                </div>

                            </div>

                        @empty

                            <p class="py-5 text-center text-sm text-slate-500">
                                Belum ada informasi tagihan.
                            </p>

                        @endforelse

                    </div>

                    <p class="mt-4 text-xs leading-relaxed text-slate-500">
                        Informasi pembayaran diperbarui oleh admin klinik.
                        Silakan hubungi bagian administrasi untuk konfirmasi pembayaran.
                    </p>

                </div>

            </div>

        </section>

        <!-- QUICK MENU -->
        <section>

            <h2 class="mb-4 text-xl font-bold text-slate-800">
                Menu Pasien
            </h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                <a href="{{ route('pasien.appointments.create') }}"
                   class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-teal-300 hover:shadow-md">

                    <div>
                        <h3 class="font-bold text-slate-800">
                            Booking Appointment
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Buat jadwal pemeriksaan baru.
                        </p>
                    </div>

                </a>

                <a href="{{ route('pasien.appointments.index') }}"
                   class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-teal-300 hover:shadow-md">

                    <div>
                        <h3 class="font-bold text-slate-800">
                            Riwayat Appointment
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Lihat daftar dan status appointment.
                        </p>
                    </div>

                </a>

            </div>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="mt-10 border-t border-slate-200 bg-white px-5 py-6">

        <div class="mx-auto max-w-7xl text-center text-sm text-slate-500">
            © {{ date('Y') }} DentalCare Clinic. All Rights Reserved.
        </div>

    </footer>

</body>
</html>
