<x-doctor-layout>

    <div class="mx-auto max-w-5xl space-y-6 p-4 md:p-6">

        {{-- HEADER --}}
        <div class="flex flex-wrap items-center justify-between gap-3">

            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    Detail Resep Obat
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Informasi resep obat dan penggunaan pasien.
                </p>
            </div>

            <div class="flex gap-2">

                <a
                    href="{{ route('dokter.prescriptions.edit', $prescription) }}"
                    class="rounded-lg bg-amber-100 px-4 py-2 text-sm font-semibold text-amber-700 hover:bg-amber-200"
                >
                    Edit
                </a>

                <a
                    href="{{ route('dokter.prescriptions.index') }}"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    ← Kembali
                </a>

            </div>

        </div>

        {{-- INFORMASI PASIEN --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

            <h2 class="mb-5 text-lg font-bold text-slate-900">
                Informasi Resep
            </h2>

            <div class="grid gap-5 sm:grid-cols-2">

                <div>
                    <p class="mb-1 text-sm text-slate-500">
                        Pasien
                    </p>

                    <p class="font-semibold text-slate-800">
                        {{ $prescription->dentalRecord?->patient?->user?->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="mb-1 text-sm text-slate-500">
                        Dokter
                    </p>

                    <p class="font-semibold text-slate-800">
                        {{ $prescription->dentalRecord?->doctor?->user?->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="mb-1 text-sm text-slate-500">
                        Tanggal Resep
                    </p>

                    <p class="font-medium text-slate-800">
                        {{ $prescription->created_at?->format('d/m/Y H:i') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="mb-1 text-sm text-slate-500">
                        Diagnosis
                    </p>

                    <p class="font-medium text-slate-800">
                        {{ $prescription->dentalRecord?->diagnosis ?? '-' }}
                    </p>
                </div>

            </div>

        </div>

        {{-- DAFTAR OBAT --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 p-5">

                <h2 class="text-lg font-bold text-slate-900">
                    Daftar Obat Resep
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Detail dosis, jumlah, aturan pakai, dan waktu minum.
                </p>

            </div>

            @forelse($prescription->items as $item)

                @php
                    $instruction = $item->usage_instruction ?? '';

                    $usageRule = '-';
                    $usageTimes = '-';

                    if (preg_match(
                        '/Aturan pakai:\s*([^;]+)/i',
                        $instruction,
                        $matches
                    )) {
                        $usageRule = trim($matches[1]);
                    }

                    if (preg_match(
                        '/Waktu minum:\s*([^;]+)/i',
                        $instruction,
                        $matches
                    )) {
                        $usageTimes = trim($matches[1]);
                    }
                @endphp

                <div class="border-b border-slate-100 p-5 last:border-b-0">

                    <div class="mb-4 flex items-center justify-between gap-3">

                        <h3 class="font-bold text-slate-900">
                            {{ $item->medicine?->name ?? 'Obat tidak ditemukan' }}
                        </h3>

                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                            Obat {{ $loop->iteration }}
                        </span>

                    </div>

                    <div class="grid grid-cols-2 gap-4 md:grid-cols-4">

                        {{-- DOSIS --}}
                        <div class="rounded-lg bg-slate-50 p-3">
                            <p class="mb-1 text-xs text-slate-500">
                                Dosis
                            </p>

                            <p class="font-semibold text-slate-800">
                                {{ $item->dosage ?: '-' }}
                            </p>
                        </div>

                        {{-- JUMLAH --}}
                        <div class="rounded-lg bg-slate-50 p-3">
                            <p class="mb-1 text-xs text-slate-500">
                                Jumlah
                            </p>

                            <p class="font-semibold text-slate-800">
                                {{ $item->quantity }}
                                {{ $item->medicine?->unit ?? '' }}
                            </p>
                        </div>

                        {{-- ATURAN PAKAI --}}
                        <div class="rounded-lg bg-slate-50 p-3">
                            <p class="mb-1 text-xs text-slate-500">
                                Aturan Pakai
                            </p>

                            <p class="font-semibold text-slate-800">
                                {{ $usageRule }}
                            </p>
                        </div>

                        {{-- WAKTU MINUM --}}
                        <div class="rounded-lg bg-slate-50 p-3">
                            <p class="mb-1 text-xs text-slate-500">
                                Waktu Minum
                            </p>

                            <p class="font-semibold text-slate-800">
                                {{ $usageTimes }}
                            </p>
                        </div>

                    </div>

                </div>

            @empty

                <div class="p-6 text-center text-sm text-slate-500">
                    Belum ada obat dalam resep ini.
                </div>

            @endforelse

        </div>

        {{-- CATATAN DOKTER --}}
        @if($prescription->notes)

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

                <h2 class="mb-3 font-bold text-slate-900">
                    Catatan Dokter
                </h2>

                <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700">
                    {{ $prescription->notes }}
                </p>

            </div>

        @endif

    </div>

</x-doctor-layout>
