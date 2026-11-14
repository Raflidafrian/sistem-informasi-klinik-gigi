
<x-doctor-layout>

    <div class="space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-wrap items-center justify-between gap-4">

            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    Resep Obat
                </h1>

                <p class="mt-1 text-slate-500">
                    Daftar resep obat yang telah dibuat.
                </p>
            </div>

            <a
                href="{{ route('dokter.prescriptions.create') }}"
                class="rounded-lg bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-700"
            >
                + Buat Resep
            </a>

        </div>

        {{-- PESAN SUKSES --}}
        @if(session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- DAFTAR RESEP --}}
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">

            <table class="w-full min-w-[1100px] table-fixed text-sm">

                {{-- PENGATURAN LEBAR KOLOM --}}
                <colgroup>
                    <col style="width: 5%">
                    <col style="width: 12%">
                    <col style="width: 19%">
                    <col style="width: 29%">
                    <col style="width: 13%">
                    <col style="width: 22%">
                </colgroup>

                <thead class="bg-slate-50 text-slate-600">
                    <tr>

                        <th class="px-4 py-4 text-left font-semibold">
                            No.
                        </th>

                        <th class="px-4 py-4 text-left font-semibold">
                            Tanggal
                        </th>

                        <th class="px-4 py-4 text-left font-semibold">
                            Pasien
                        </th>

                        <th class="px-4 py-4 text-left font-semibold">
                            Diagnosis
                        </th>

                        <th class="px-4 py-4 text-center font-semibold">
                            Jumlah Obat
                        </th>

                        <th class="px-4 py-4 text-center font-semibold">
                            Aksi
                        </th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($prescriptions as $prescription)

                        <tr class="transition hover:bg-slate-50">

                            {{-- NOMOR --}}
                            <td class="px-4 py-4 text-left text-slate-500">
                                {{ $prescriptions->firstItem() + $loop->index }}
                            </td>

                            {{-- TANGGAL --}}
                            <td class="px-4 py-4 whitespace-nowrap text-slate-700">
                                {{ $prescription->created_at?->format('d/m/Y') ?? '-' }}
                            </td>

                            {{-- PASIEN --}}
                            <td class="px-4 py-4 font-medium text-slate-800">
                                <div class="truncate">
                                    {{ $prescription->dentalRecord?->patient?->user?->name ?? '-' }}
                                </div>
                            </td>

                            {{-- DIAGNOSIS --}}
                            <td class="px-4 py-4 text-slate-700">
                                <div class="truncate" title="{{ $prescription->dentalRecord?->diagnosis ?? '-' }}">
                                    {{ $prescription->dentalRecord?->diagnosis ?? '-' }}
                                </div>
                            </td>

                            {{-- JUMLAH OBAT --}}
                            <td class="px-4 py-4 text-center">

                                <div class="flex items-center justify-center">

                                    <span class="inline-flex items-center justify-center whitespace-nowrap rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                        {{ $prescription->items->count() }} Obat
                                    </span>

                                </div>

                            </td>

                            {{-- AKSI --}}
                            <td class="px-4 py-4">

                                <div class="flex items-center justify-center gap-2 whitespace-nowrap">

                                    {{-- DETAIL --}}
                                    <a
                                        href="{{ route('dokter.prescriptions.show', $prescription) }}"
                                        class="inline-flex items-center justify-center rounded-md bg-blue-100 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-200"
                                    >
                                        Detail
                                    </a>

                                    {{-- EDIT --}}
                                    <a
                                        href="{{ route('dokter.prescriptions.edit', $prescription) }}"
                                        class="inline-flex items-center justify-center rounded-md bg-amber-100 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-200"
                                    >
                                        Edit
                                    </a>

                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route('dokter.prescriptions.destroy', $prescription) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus resep ini beserta seluruh obatnya?')"
                                        class="inline-flex"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center rounded-md bg-red-100 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-200"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="p-12 text-center text-slate-500">
                                Belum ada resep obat.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div>
            {{ $prescriptions->links() }}
        </div>

    </div>

</x-doctor-layout>
