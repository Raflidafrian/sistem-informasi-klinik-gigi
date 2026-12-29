<x-doctor-layout>
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Informed Consent
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola dokumen persetujuan tindakan medis pasien.
                </p>
            </div>

            <a href="{{ route('dokter.informed-consents.create') }}"
               class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                + Buat Informed Consent
            </a>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Tabel --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-5 py-4">
                <h2 class="font-semibold text-gray-800">
                    Daftar Persetujuan Tindakan
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                No.
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Pasien
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Tindakan
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Keputusan
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                Status
                            </th>
                            <th class="px-5 py-3 text-center text-xs font-semibold uppercase text-gray-500">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($consents as $consent)
                            <tr class="hover:bg-gray-50">
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ $consents->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="text-sm font-semibold text-gray-800">
                                        {{ $consent->dentalRecord?->patient?->user?->name ?? 'Pasien tidak tersedia' }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $consent->consent_date?->format('d M Y') ?? '-' }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-sm text-gray-700">
                                    {{ $consent->procedure_name }}
                                </td>

                                <td class="px-5 py-4">
                                    @if ($consent->decision === 'approved')
                                        <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">
                                            Disetujui
                                        </span>
                                    @else
                                        <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-medium text-red-700">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    @if ($consent->status === 'signed')
                                        <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">
                                            Ditandatangani
                                        </span>
                                    @elseif ($consent->status === 'cancelled')
                                        <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-medium text-red-700">
                                            Dibatalkan
                                        </span>
                                    @else
                                        <span class="rounded-full bg-yellow-100 px-2.5 py-1 text-xs font-medium text-yellow-700">
                                            Draft
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-center">
    <div class="flex items-center justify-center gap-3">

        {{-- DETAIL --}}
        <a href="{{ route('dokter.informed-consents.show', $consent->id) }}"
           class="text-sm font-semibold text-blue-600 hover:text-blue-800">
            Detail
        </a>

        {{-- HAPUS DRAFT --}}
        @if ($consent->status === 'draft')
            <form
                action="{{ route('dokter.informed-consents.destroy', $consent->id) }}"
                method="POST"
                onsubmit="return confirm('Apakah kamu yakin ingin menghapus draft Informed Consent ini? Data yang dihapus tidak dapat dikembalikan.');"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="text-sm font-semibold text-red-600 hover:text-red-800"
                >
                    Hapus
                </button>
            </form>
        @else
            <span class="text-xs text-gray-400">
                -
            </span>
        @endif

    </div>
</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">
                                    <div class="text-sm font-medium text-gray-600">
                                        Belum ada Informed Consent.
                                    </div>
                                    <p class="mt-1 text-xs text-gray-400">
                                        Silakan buat dokumen persetujuan tindakan medis.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($consents->hasPages())
                <div class="border-t border-gray-200 px-5 py-4">
                    {{ $consents->links() }}
                </div>
            @endif
        </div>
    </div>
</x-doctor-layout>
