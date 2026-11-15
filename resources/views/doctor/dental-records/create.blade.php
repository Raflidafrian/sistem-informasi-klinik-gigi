<x-doctor-layout>

    <x-slot name="title">

        Rekam Medis & Odontogram

    </x-slot>

    <x-slot name="header">

        Rekam Medis & Odontogram

    </x-slot>

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- =====================================================

             DATA PASIEN

        ====================================================== --}}

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">

            <div class="flex items-center gap-3 mb-5">

                <div class="w-11 h-11 rounded-xl bg-blue-100 flex items-center justify-center text-xl">

                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user preview-icon"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>

                </div>

                <div>

                    <h2 class="text-lg font-bold text-gray-800">

                        Data Pasien

                    </h2>

                    <p class="text-sm text-gray-500">

                        Informasi pasien yang sedang diperiksa

                    </p>

                </div>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                <div>

                    <p class="text-xs font-medium text-gray-500 uppercase">

                        Nama Pasien

                    </p>

                    <p class="mt-1 font-semibold text-gray-800">

                        {{ $appointment->patient->user->name ?? '-' }}

                    </p>

                </div>

                <div>

                    <p class="text-xs font-medium text-gray-500 uppercase">

                        Tanggal Appointment

                    </p>

                    <p class="mt-1 font-semibold text-gray-800">

                        {{ $appointment->appointment_date ?? '-' }}

                    </p>

                </div>

                <div>

                    <p class="text-xs font-medium text-gray-500 uppercase">

                        Keluhan

                    </p>

                    <p class="mt-1 font-semibold text-gray-800">

                        {{ $appointment->complaint ?? '-' }}

                    </p>

                </div>

            </div>

        </div>

        @if ($errors->any())
    <div class="mb-4 rounded-lg border border-red-300
                bg-red-50 p-4 text-red-700">
        <p class="font-semibold">
            Rekam medis gagal disimpan:
        </p>

        <ul class="mt-2 list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
            {{-- =====================================================

             FORM

        ====================================================== --}}

        <form

            method="POST"

            action="{{ route('dokter.dental-records.store') }}"

            id="medicalRecordForm"

        >

            @csrf

            <input

                type="hidden"

                name="appointment_id"

                value="{{ $appointment->id }}"

            >

            {{-- =================================================

                 DIAGNOSIS

            ================================================== --}}

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">

                <div class="mb-5">

                    <h2 class="text-lg font-bold text-gray-800">

                        Pemeriksaan

                    </h2>

                    <p class="text-sm text-gray-500">

                        Masukkan hasil pemeriksaan pasien.

                    </p>

                </div>

                <label class="block text-sm font-semibold text-gray-700 mb-2">

                    Diagnosis

                </label>

                <textarea

                    name="diagnosis"

                    rows="4"

                    class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"

                    placeholder="Contoh: Karies dentin pada gigi 16..."

                >{{ old('diagnosis') }}</textarea>

            </div>

            {{-- =================================================

                 ODONTOGRAM

            ================================================== --}}

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">

                <div class="mb-6">

                    <h2 class="text-xl font-bold text-gray-800">

                        🦷 Odontogram

                    </h2>

                    <p class="text-sm text-gray-500 mt-1">

                        Klik permukaan gigi untuk memilih bagian yang akan diperiksa.

                    </p>

                </div>

                {{-- =====================================================
                                LEGEND ODONTOGRAM
                ====================================================== --}}

<div class="flex flex-wrap gap-2 mb-6">

    <span class="px-3 py-2 rounded-lg bg-green-50 text-green-700 text-xs font-semibold">Sehat</span>
    <span class="px-3 py-2 rounded-lg bg-red-50 text-red-700 text-xs font-semibold">Karies</span>
    <span class="px-3 py-2 rounded-lg bg-yellow-50 text-yellow-700 text-xs font-semibold">Tambalan</span>
    <span class="px-3 py-2 rounded-lg bg-gray-100 text-gray-700 text-xs font-semibold">Hilang</span>
    <span class="px-3 py-2 rounded-lg bg-purple-50 text-purple-700 text-xs font-semibold">Mahkota</span>
    <span class="px-3 py-2 rounded-lg bg-orange-50 text-orange-700 text-xs font-semibold">Pulpitis</span>
    <span class="px-3 py-2 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold">Impaksi</span>
    <span class="px-3 py-2 rounded-lg bg-pink-50 text-pink-700 text-xs font-semibold">Erupsi Sebagian</span>
    <span class="px-3 py-2 rounded-lg bg-cyan-50 text-cyan-700 text-xs font-semibold">GIC</span>
    <span class="px-3 py-2 rounded-lg bg-amber-50 text-amber-700 text-xs font-semibold">Komposit (COF)</span>

</div>


                {{-- =================================================

                     SELECTED SURFACE

                ================================================== --}}

                <div

                    id="selectedSurfacePanel"

                    class="mb-6 p-4 rounded-xl border border-blue-200 bg-blue-50"

                >

                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <div>

                            <p class="text-xs text-blue-600 font-semibold uppercase">

                                Permukaan Terpilih

                            </p>

                            <p

                                id="selectedSurfaceText"

                                class="text-lg font-bold text-gray-800 mt-1"

                            >

                                Belum memilih permukaan gigi

                            </p>

                        </div>

                        <div
    id="conditionButtons"
    class="flex flex-wrap gap-2"
>
    <button type="button" data-condition="sehat"
        class="condition-btn px-3 py-2 rounded-lg bg-green-100 text-green-700 text-xs font-semibold hover:bg-green-200">
        Sehat
    </button>

    <button type="button" data-condition="karies"
        class="condition-btn px-3 py-2 rounded-lg bg-red-100 text-red-700 text-xs font-semibold hover:bg-red-200">
        Karies
    </button>

    <button type="button" data-condition="tambalan"
        class="condition-btn px-3 py-2 rounded-lg bg-yellow-100 text-yellow-700 text-xs font-semibold hover:bg-yellow-200">
        Tambalan
    </button>

    <button type="button" data-condition="hilang"
        class="condition-btn px-3 py-2 rounded-lg bg-gray-200 text-gray-700 text-xs font-semibold hover:bg-gray-300">
        Hilang
    </button>

    <button type="button" data-condition="mahkota"
        class="condition-btn px-3 py-2 rounded-lg bg-purple-100 text-purple-700 text-xs font-semibold hover:bg-purple-200">
        Mahkota
    </button>

    <button type="button" data-condition="pulpitis"
        class="condition-btn px-3 py-2 rounded-lg bg-orange-100 text-orange-700 text-xs font-semibold hover:bg-orange-200">
        Pulpitis
    </button>

    <button type="button" data-condition="impaksi"
        class="condition-btn px-3 py-2 rounded-lg bg-indigo-100 text-indigo-700 text-xs font-semibold hover:bg-indigo-200">
        Impaksi
    </button>

    <button type="button" data-condition="erupsi_sebagian"
        class="condition-btn px-3 py-2 rounded-lg bg-pink-100 text-pink-700 text-xs font-semibold hover:bg-pink-200">
        Erupsi Sebagian
    </button>

    <button type="button" data-condition="gic"
        class="condition-btn px-3 py-2 rounded-lg bg-cyan-100 text-cyan-700 text-xs font-semibold hover:bg-cyan-200">
        GIC
    </button>

    <button type="button" data-condition="cof"
        class="condition-btn px-3 py-2 rounded-lg bg-amber-100 text-amber-700 text-xs font-semibold hover:bg-amber-200">
        Komposit (COF)
    </button>
</div>
                    </div>

                </div>

                {{-- =================================================

                     ODONTOGRAM CONTAINER

                ================================================== --}}

                <div class="overflow-x-auto">

                    <div class="min-w-[1050px]">

                        {{-- RAHANG ATAS --}}

                        <div class="text-center mb-4">

                            <span class="inline-block px-4 py-2 rounded-lg bg-gray-100 text-gray-600 text-xs font-bold">

                                RAHANG ATAS

                            </span>

                        </div>

                        <div

                            id="upperJaw" class="flex flex-nowrap justify-center gap-2"

                        >

                            {{-- Gigi 18 - 11 --}}

                            @foreach([

                                '18','17','16','15','14','13','12','11',

                                '21','22','23','24','25','26','27','28'

                            ] as $tooth)

                                @php

                                    $isAnterior =

                                        in_array(substr($tooth, 1), ['1','2','3']);

                                @endphp

                                <div

                                    class="tooth-wrapper"

                                    data-tooth="{{ $tooth }}"

                                    data-type="{{ $isAnterior ? 'anterior' : 'posterior' }}"

                                >

                                    <div class="text-center text-xs font-bold text-gray-600 mb-1">

                                        {{ $tooth }}

                                    </div>

                                    <div class="tooth-svg-container">

                                        <svg

                                            class="tooth-svg"

                                            viewBox="0 0 100 100"

                                            aria-label="Gigi {{ $tooth }}"

                                        >

                                            {{-- MESIAL --}}

                                            <path

                                                class="tooth-surface"

                                                data-surface="mesial"

                                                d="M10 20 L30 30 L30 70 L10 80 Z"

                                            />

                                            {{-- DISTAL --}}

                                            <path

                                                class="tooth-surface"

                                                data-surface="distal"

                                                d="M70 30 L90 20 L90 80 L70 70 Z"

                                            />

                                            {{-- BUCCAL / LABIAL --}}

                                            <path

                                                class="tooth-surface"

                                                data-surface="{{ $isAnterior ? 'labial' : 'buccal' }}"

                                                d="M10 20 L50 10 L90 20 L70 30 L30 30 Z"

                                            />

                                            {{-- LINGUAL --}}

                                            <path

                                                class="tooth-surface"

                                                data-surface="lingual"

                                                d="M30 70 L70 70 L90 80 L50 90 L10 80 Z"

                                            />

                                            {{-- OCCLUSAL / INCISAL --}}

                                            <path

                                                class="tooth-surface"

                                                data-surface="{{ $isAnterior ? 'incisal' : 'occlusal' }}"

                                                d="M30 30 L70 30 L70 70 L30 70 Z"

                                            />

                                        </svg>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                        {{-- LABEL RAHANG BAWAH --}}
<div class="text-center mt-6 mb-4">
    <span class="inline-block px-4 py-2 rounded-lg bg-gray-100 text-gray-600 text-xs font-bold">
        RAHANG BAWAH
    </span>
</div>

{{-- GIGI RAHANG BAWAH --}}
<div id="lowerJaw" class="flex flex-nowrap justify-center gap-2">

    @foreach([
        '48','47','46','45','44','43','42','41',
        '31','32','33','34','35','36','37','38'
    ] as $tooth)

        @php
            $isAnterior = in_array(substr($tooth, 1), ['1','2','3']);
        @endphp

        <div
            class="tooth-wrapper"
            data-tooth="{{ $tooth }}"
            data-type="{{ $isAnterior ? 'anterior' : 'posterior' }}"
        >
            <div class="text-center text-xs font-bold text-gray-600 mb-1">
                {{ $tooth }}
            </div>

            <div class="tooth-svg-container">
                <svg
                    class="tooth-svg"
                    viewBox="0 0 100 100"
                    aria-label="Gigi {{ $tooth }}"
                >
                    <path
                        class="tooth-surface"
                        data-surface="mesial"
                        d="M10 20 L30 30 L30 70 L10 80 Z"
                    />

                    <path
                        class="tooth-surface"
                        data-surface="distal"
                        d="M70 30 L90 20 L90 80 L70 70 Z"
                    />

                    <path
                        class="tooth-surface"
                        data-surface="{{ $isAnterior ? 'labial' : 'buccal' }}"
                        d="M10 20 L50 10 L90 20 L70 30 L30 30 Z"
                    />

                    <path
                        class="tooth-surface"
                        data-surface="lingual"
                        d="M30 70 L70 70 L90 80 L50 90 L10 80 Z"
                    />

                    <path
                        class="tooth-surface"
                        data-surface="{{ $isAnterior ? 'incisal' : 'occlusal' }}"
                        d="M30 30 L70 30 L70 70 L30 70 Z"
                    />
                </svg>
            </div>
        </div>
@endforeach
</div>
</div>
</div>

                {{-- =================================================

                     INPUT ODONTOGRAM

                ================================================== --}}

                <div id="odontogramInputs"></div>

                {{-- =================================================

                     RINGKASAN

                ================================================== --}}

                <div class="mt-8">

                    <h3 class="font-semibold text-gray-800 mb-3">

                        Ringkasan Kondisi Gigi

                    </h3>

                    <div

                        id="odontogramSummary"

                        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3"

                    >

                        <div class="p-4 rounded-xl bg-gray-50 border">

                            <p class="text-xs text-gray-500">

                                Permukaan diperiksa

                            </p>

                            <p

                                id="totalExamined"

                                class="text-xl font-bold text-gray-800"

                            >

                                0

                            </p>

                        </div>

                        <div class="p-4 rounded-xl bg-red-50 border border-red-100">

                            <p class="text-xs text-red-600">

                                Karies

                            </p>
                            <p

                                id="totalCaries"

                                class="text-xl font-bold text-red-700"

                            >

                                0

                            </p>

                        </div>

                        <div class="p-4 rounded-xl bg-yellow-50 border border-yellow-100">

                            <p class="text-xs text-yellow-700">

                                Tambalan

                            </p>

                            <p

                                id="totalFillings"

                                class="text-xl font-bold text-yellow-700"

                            >

                                0

                            </p>

                        </div>

                        <div class="p-4 rounded-xl bg-gray-100 border border-gray-200">

                            <p class="text-xs text-gray-600">

                                Hilang

                            </p>

                            <p

                                id="totalMissing"

                                class="text-xl font-bold text-gray-700"

                            >

                                0

                            </p>

                        </div>

                    </div>

                </div>

            </div>

            {{-- =================================================

                 TREATMENT

            ================================================== --}}

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">

                <h2 class="text-lg font-bold text-gray-800">

                    Tindakan / Treatment

                </h2>

                <p class="text-sm text-gray-500 mb-4">

                    Masukkan tindakan yang dilakukan dokter.

                </p>

                <textarea

                    name="treatment"

                    rows="4"

                    class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"

                    placeholder="Contoh: Restorasi gigi 16 menggunakan resin komposit..."

                >{{ old('treatment') }}</textarea>

            </div>

            {{-- =================================================

                 CATATAN

            ================================================== --}}

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">

                <h2 class="text-lg font-bold text-gray-800">

                    Catatan Dokter

                </h2>

                <p class="text-sm text-gray-500 mb-4">

                    Catatan tambahan mengenai kondisi pasien.

                </p>

                <textarea

                    name="notes"

                    rows="4"

                    class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"

                    placeholder="Masukkan catatan..."

                >{{ old('notes') }}</textarea>

            </div>

            {{-- =================================================

                 BUTTON

            ================================================== --}}

            <div class="flex flex-wrap justify-end gap-3">
                <a href="{{ route('dokter.dental-records.index') }}" class="px-5 py-3 rounded-xl bg-gray-100 text-gray-700 font-semibold">
                    Batal
                </a>
                
                <button type="submit" class="px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold">
                    Simpan Rekam Medis
                </button>
            </div>
        </form>
<style>
    .tooth-wrapper {
    width: 58px;
    min-width: 58px;
    height: auto;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    flex-shrink: 0;
    gap: 2px;
}

.tooth-svg-container {
    width: 58px;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.tooth-svg {
    width: 58px;
    height: 64px;
    overflow: visible;
    display: block;
}

    .tooth-surface {
        fill: #ffffff;
        stroke: #64748b;
        stroke-width: 2;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .tooth-surface:hover {
        fill: #dbeafe;
        stroke: #2563eb;
        stroke-width: 3;
    }

    .tooth-surface.selected {
        stroke: #2563eb;
        stroke-width: 3;
    }

    .tooth-surface.condition-sehat {
        fill: #dcfce7;
        stroke: #16a34a;
    }

    .tooth-surface.condition-karies {
        fill: #fee2e2;
        stroke: #dc2626;
    }

    .tooth-surface.condition-tambalan {
        fill: #fef3c7;
        stroke: #d97706;
    }

    .tooth-surface.condition-hilang {
        fill: #e5e7eb;
        stroke: #6b7280;
    }

    .tooth-surface.condition-mahkota {
        fill: #f3e8ff;
        stroke: #9333ea;
    }

    .tooth-surface.condition-pulpitis {
        fill: #ffedd5;
        stroke: #ea580c;
    }

    .tooth-surface.condition-impaksi {
        fill: #e0e7ff;
        stroke: #4f46e5;
    }

    .tooth-surface.condition-erupsi-sebagian {
        fill: #fce7f3;
        stroke: #db2777;
    }

    .tooth-surface.condition-gic {
        fill: #cffafe;
        stroke: #0891b2;
    }

    .tooth-surface.condition-cof {
        fill: #fef3c7;
        stroke: #b45309;
    }
</style>

{{-- =========================================================

         JAVASCRIPT

    ========================================================== --}}

    <script>
document.addEventListener('DOMContentLoaded', function () {

    // Data lama dari validasi (old), jika tidak ada maka mulai kosong.
    const odontogram = @json(old('odontogram_data', []));

    let selectedTooth = null;
    let selectedSurface = null;

    const surfaces = document.querySelectorAll('.tooth-surface');
    const selectedSurfaceText = document.getElementById('selectedSurfaceText');
    const odontogramInputs = document.getElementById('odontogramInputs');

    // Daftar kondisi dan kelas CSS masing-masing.
    const conditions = {
        sehat: { label: 'Sehat', className: 'condition-sehat' },
        karies: { label: 'Karies', className: 'condition-karies' },
        tambalan: { label: 'Tambalan', className: 'condition-tambalan' },
        hilang: { label: 'Hilang', className: 'condition-hilang' },
        mahkota: { label: 'Mahkota', className: 'condition-mahkota' },
        pulpitis: { label: 'Pulpitis', className: 'condition-pulpitis' },
        impaksi: { label: 'Impaksi', className: 'condition-impaksi' },
        erupsi_sebagian: { label: 'Erupsi Sebagian', className: 'condition-erupsi-sebagian' },
        gic: { label: 'GIC', className: 'condition-gic' },
        cof: { label: 'Komposit (COF)', className: 'condition-cof' }
    };

    // Kondisi yang diterapkan ke seluruh gigi, bukan satu permukaan.
    const toothLevelConditions = [
        'hilang',
        'mahkota',
        'pulpitis',
        'impaksi',
        'erupsi_sebagian'
    ];

    function surfaceLabel(surface) {
    const labels = {
        mesial: 'Mesial',
        distal: 'Distal',
        occlusal: 'Oklusal',
        incisal: 'Insisal',
        buccal: 'Bukal',
        labial: 'Labial',
        lingual: 'Lingual'
    };

    return labels[surface] || surface;
}

function createInput(tooth, surface, condition) {
    const inputName = `odontogram_data[${tooth}][${surface}]`;

    let input = Array.from(
        odontogramInputs.querySelectorAll('input')
    ).find(function (element) {
        return element.name === inputName;
    });

    if (!input) {
        input = document.createElement('input');
        input.type = 'hidden';
        input.name = inputName;
        odontogramInputs.appendChild(input);
    }

    input.value = condition;
}

    function removeInput(tooth, surface) {
        const inputName = `odontogram_data[${tooth}][${surface}]`;

        const input = Array.from(
            odontogramInputs.querySelectorAll('input')
        ).find(function (element) {
            return element.name === inputName;
        });

        if (input) {
            input.remove();
        }
    }

    // Menghapus seluruh hidden input milik satu gigi.
    function removeAllToothInputs(tooth) {
        const prefix = `odontogram_data[${tooth}]`;

        odontogramInputs.querySelectorAll('input').forEach(function (input) {
            if (input.name.startsWith(prefix)) {
                input.remove();
            }
        });
    }

    // Menghapus semua warna kondisi pada satu gigi.
    function clearToothColors(tooth) {
        const wrapper = getToothWrapper(tooth);

        if (!wrapper) return;

        wrapper.querySelectorAll('.tooth-surface').forEach(function (surface) {
            Object.values(conditions).forEach(function (item) {
                surface.classList.remove(item.className);
            });
        });
    }

    function getToothWrapper(tooth) {
    return document.querySelector(
        `.tooth-wrapper[data-tooth="${tooth}"]`
    );
}

    // Mewarnai satu permukaan gigi.
    function paintSurface(tooth, surfaceName, condition) {
        const wrapper = getToothWrapper(tooth);

        if (!wrapper || !conditions[condition]) return;

        const surface = Array.from(
            wrapper.querySelectorAll('.tooth-surface')
        ).find(function (element) {
            return element.dataset.surface === surfaceName;
        });

        if (!surface) return;

        Object.values(conditions).forEach(function (item) {
            surface.classList.remove(item.className);
        });

        surface.classList.add(conditions[condition].className);
    }

    // Mewarnai semua permukaan pada satu gigi.
    function paintWholeTooth(tooth, condition) {
        const wrapper = getToothWrapper(tooth);

        if (!wrapper || !conditions[condition]) return;

        wrapper.querySelectorAll('.tooth-surface').forEach(function (surface) {
            Object.values(conditions).forEach(function (item) {
                surface.classList.remove(item.className);
            });

            surface.classList.add(conditions[condition].className);
        });
    }

    function selectSurface(surfaceElement) {
        surfaces.forEach(function (surface) {
            surface.classList.remove('selected');
        });

        surfaceElement.classList.add('selected');

        const wrapper = surfaceElement.closest('.tooth-wrapper');

        selectedTooth = wrapper.dataset.tooth;
        selectedSurface = surfaceElement.dataset.surface;

        selectedSurfaceText.textContent =
            `Gigi ${selectedTooth} — ${surfaceLabel(selectedSurface)}`;
    }
    // Menerapkan kondisi yang dipilih melalui tombol.
    
function setCondition(condition) {

    // Pastikan dokter sudah memilih salah satu gigi.
    if (!selectedTooth) {
        alert('Silakan pilih gigi terlebih dahulu.');
        return;
    }

    if (!conditions[condition]) return;

    // Kondisi yang berlaku untuk seluruh gigi.
    if (toothLevelConditions.includes(condition)) {

        // Hapus seluruh kondisi permukaan sebelumnya.
        removeAllToothInputs(selectedTooth);
        clearToothColors(selectedTooth);

        // Simpan kondisi pada tingkat gigi.
        odontogram[selectedTooth] = {
            status: condition
        };

        // Buat input tersembunyi untuk dikirim ke Laravel.
        createInput(selectedTooth, 'status', condition);

        // Warnai seluruh permukaan gigi.
        paintWholeTooth(selectedTooth, condition);

    } else {

        // Kondisi permukaan harus memiliki permukaan yang dipilih.
        if (!selectedSurface) {
            alert('Silakan pilih permukaan gigi terlebih dahulu.');
            return;
        }

        if (!odontogram[selectedTooth]) {
            odontogram[selectedTooth] = {};
        }

        // Hapus status seluruh gigi jika sebelumnya ada.
        if (odontogram[selectedTooth].status) {
            delete odontogram[selectedTooth].status;

            removeInput(selectedTooth, 'status');
            clearToothColors(selectedTooth);
        }

        // Simpan kondisi pada permukaan yang dipilih.
        odontogram[selectedTooth][selectedSurface] = condition;

        createInput(
            selectedTooth,
            selectedSurface,
            condition
        );

        // Warnai permukaan yang dipilih.
        paintSurface(
            selectedTooth,
            selectedSurface,
            condition
        );
    }

    // Perbarui ringkasan odontogram.
    updateSummary();
}


    // Event klik pada bagian SVG gigi.
    surfaces.forEach(function (surface) {
        surface.addEventListener('click', function () {
            selectSurface(surface);
        });
    });

    // Event klik pada tombol kondisi.
    document.querySelectorAll('.condition-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            setCondition(button.dataset.condition);
        });
    });

    // Menghitung ringkasan kondisi odontogram.
    function updateSummary() {
        let examined = 0;
        let caries = 0;
        let fillings = 0;
        let missing = 0;

        Object.values(odontogram).forEach(function (toothData) {
            if (!toothData || typeof toothData !== 'object') return;

            Object.values(toothData).forEach(function (condition) {
                if (!conditions[condition]) return;

                examined++;

                if (condition === 'karies') {
                    caries++;
                }

                if (
                    condition === 'tambalan' ||
                    condition === 'gic' ||
                    condition === 'cof'
                ) {
                    fillings++;
                }

                if (condition === 'hilang') {
                    missing++;
                }
            });
        });

        document.getElementById('totalExamined').textContent = examined;
        document.getElementById('totalCaries').textContent = caries;
        document.getElementById('totalFillings').textContent = fillings;
        document.getElementById('totalMissing').textContent = missing;
    }

    // Memuat kembali kondisi dari data lama (jika ada).
    Object.entries(odontogram).forEach(function ([tooth, toothData]) {
        if (!toothData || typeof toothData !== 'object') return;

        // Jika ada status seluruh gigi, warnai seluruh permukaannya.
        if (
            toothData.status &&
            conditions[toothData.status] &&
            toothLevelConditions.includes(toothData.status)
        ) {
            createInput(tooth, 'status', toothData.status);
            paintWholeTooth(tooth, toothData.status);
            return;
        }

        // Jika tidak ada status, pulihkan kondisi per permukaan.
        Object.entries(toothData).forEach(function ([surface, condition]) {
            if (!conditions[condition]) return;

            createInput(tooth, surface, condition);
            paintSurface(tooth, surface, condition);
        });
    });

        updateSummary();
});
</script>
</div>
</x-doctor-layout>