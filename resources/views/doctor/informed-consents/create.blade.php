<x-doctor-layout>
    <div class="mx-auto max-w-4xl space-y-6">

        {{-- Header --}}
        <div>
            <a href="{{ route('dokter.informed-consents.index') }}"
               class="text-sm font-medium text-blue-600 hover:text-blue-800">
                &larr; Kembali ke daftar
            </a>

            <h1 class="mt-3 text-2xl font-bold text-gray-800">
                Buat Informed Consent
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Lengkapi informasi persetujuan tindakan medis pasien.
            </p>
        </div>

        {{-- Error --}}
        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-semibold">Terdapat kesalahan pengisian:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dokter.informed-consents.store') }}"
              method="POST"
              class="space-y-6">

            @csrf

            {{-- Informasi Rekam Medis --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-800">
                    Informasi Rekam Medis
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Pilih rekam medis pasien yang berkaitan dengan tindakan.
                </p>

                <div class="mt-5">
                    <label for="dental_record_id"
                           class="mb-2 block text-sm font-medium text-gray-700">
                        Rekam Medis Pasien <span class="text-red-500">*</span>
                    </label>

                    <select name="dental_record_id"
                            id="dental_record_id"
                            required
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">

                        <option value="">-- Pilih Rekam Medis --</option>

                        @foreach ($records as $record)
                            <option value="{{ $record->id }}"
                                @selected(old('dental_record_id') == $record->id)>
                                {{ $record->patient?->user?->name ?? 'Pasien' }}
                                -
                                {{ $record->appointment?->appointment_date?->format('d/m/Y') ?? 'Tanggal tidak tersedia' }}
                                (ID Rekam Medis: {{ $record->id }})
                            </option>
                        @endforeach
                    </select>

                    @if ($records->isEmpty())
                        <p class="mt-2 text-sm text-red-600">
                            Belum ada rekam medis yang tersedia. Buat rekam medis terlebih dahulu.
                        </p>
                    @endif
                </div>
            </div>

            {{-- Informasi Tindakan --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-800">
                    Informasi Tindakan Medis
                </h2>

                <div class="mt-5 space-y-5">

                    <div>
                        <label for="procedure_name"
                               class="mb-2 block text-sm font-medium text-gray-700">
                            Nama Tindakan Medis <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               name="procedure_name"
                               id="procedure_name"
                               value="{{ old('procedure_name') }}"
                               maxlength="255"
                               required
                               placeholder="Contoh: Pencabutan gigi"
                               class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Keputusan Persetujuan <span class="text-red-500">*</span>
                        </label>

                        <div class="flex flex-wrap gap-6">
                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <input type="radio"
                                       name="decision"
                                       value="approved"
                                       @checked(old('decision', 'approved') === 'approved')
                                       required
                                       class="border-gray-300 text-blue-600 focus:ring-blue-500">
                                Setuju
                            </label>

                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <input type="radio"
                                       name="decision"
                                       value="rejected"
                                       @checked(old('decision') === 'rejected')
                                       required
                                       class="border-gray-300 text-blue-600 focus:ring-blue-500">
                                Menolak
                            </label>
                        </div>

                        <p class="mt-2 text-xs text-gray-500">
                            Keputusan ini merupakan catatan pilihan pasien atau pihak yang berwenang,
                            bukan bukti bahwa persetujuan telah ditandatangani.
                        </p>
                    </div>

                </div>
            </div>

            {{-- Informasi Pemberi Persetujuan --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-800">
                    Identitas Pemberi Persetujuan
                </h2>

                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">

                    <div>
                        <label for="representative_name"
                               class="mb-2 block text-sm font-medium text-gray-700">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               name="representative_name"
                               id="representative_name"
                               value="{{ old('representative_name') }}"
                               maxlength="255"
                               required
                               class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="relationship"
                               class="mb-2 block text-sm font-medium text-gray-700">
                            Hubungan dengan Pasien <span class="text-red-500">*</span>
                        </label>

                        <select name="relationship"
                                id="relationship"
                                required
                                class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">

                            <option value="patient" @selected(old('relationship', 'patient') === 'patient')>
                                Pasien sendiri
                            </option>
                            <option value="husband" @selected(old('relationship') === 'husband')>
                                Suami
                            </option>
                            <option value="wife" @selected(old('relationship') === 'wife')>
                                Istri
                            </option>
                            <option value="father" @selected(old('relationship') === 'father')>
                                Ayah
                            </option>
                            <option value="mother" @selected(old('relationship') === 'mother')>
                                Ibu
                            </option>
                            <option value="child" @selected(old('relationship') === 'child')>
                                Anak
                            </option>
                            <option value="family" @selected(old('relationship') === 'family')>
                                Keluarga
                            </option>
                            <option value="guardian" @selected(old('relationship') === 'guardian')>
                                Wali
                            </option>
                            <option value="other" @selected(old('relationship') === 'other')>
                                Lainnya
                            </option>
                        </select>

                        <p class="mt-2 text-xs text-gray-500">
                            Pilih pihak yang secara hukum berwenang memberikan persetujuan.
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <label for="representative_address"
                               class="mb-2 block text-sm font-medium text-gray-700">
                            Alamat
                        </label>

                        <textarea name="representative_address"
                                  id="representative_address"
                                  rows="3"
                                  class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('representative_address') }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label for="witness_name"
                               class="mb-2 block text-sm font-medium text-gray-700">
                            Nama Saksi
                        </label>

                        <input type="text"
                               name="witness_name"
                               id="witness_name"
                               value="{{ old('witness_name') }}"
                               maxlength="255"
                               class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                </div>
            </div>

            {{-- Catatan --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-800">
                    Catatan Tambahan
                </h2>

                <div class="mt-4">
                    <textarea name="notes"
                              rows="4"
                              maxlength="5000"
                              placeholder="Tambahkan informasi atau catatan jika diperlukan..."
                              class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('notes') }}</textarea>
                </div>
            </div>

            {{-- Informasi Status --}}
            <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
                <p class="text-sm font-semibold text-blue-800">
                    Informasi penyimpanan
                </p>
                <p class="mt-1 text-sm text-blue-700">
                    Dokumen yang disimpan pada tahap ini berstatus Draft.
                    Penandatanganan digital maupun unggah dokumen manual akan
                    dilakukan pada tahap berikutnya.
                </p>
            </div>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
                <a href="{{ route('dokter.informed-consents.index') }}"
                   class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                        @disabled($records->isEmpty())
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">
                    Simpan Draft
                </button>
            </div>

        </form>
    </div>
</x-doctor-layout>
