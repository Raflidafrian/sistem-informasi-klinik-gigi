
@php
    $isEdit = isset($prescription);

    $initialItems = old('items', $previousMedicineItems ?? [
        [
            'medicine_id' => '',
            'quantity' => 1,
            'dosage' => '',
            'usage_rule' => '',
            'times' => [],
        ],
    ]);

    $medicineOptions = $medicines->map(function ($medicine) {
        return [
            'id' => $medicine->id,
            'name' => $medicine->name,
            'unit' => $medicine->unit,
        ];
    })->values()->all();
@endphp

<x-doctor-layout>

    <div class="mx-auto max-w-5xl space-y-6 p-4 md:p-6">

        {{-- HEADER --}}
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                {{ $isEdit ? 'Edit Resep Obat' : 'Buat Resep Obat' }}
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                {{ $isEdit
                    ? 'Perbarui informasi dan aturan penggunaan obat.'
                    : 'Pilih pasien dan tambahkan obat beserta aturan penggunaannya.'
                }}
            </p>
        </div>

        {{-- ERROR --}}
        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="mb-2 font-semibold">
                    Resep belum dapat disimpan:
                </p>

                <ul class="list-inside list-disc space-y-1 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ $isEdit
                ? route('dokter.prescriptions.update', $prescription)
                : route('dokter.prescriptions.store') }}"
            method="POST"
            id="prescriptionForm"
            class="space-y-6"
        >
            @csrf

            @if($isEdit)
                @method('PUT')
            @endif

            {{-- INFORMASI PASIEN --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">

                <h2 class="mb-4 font-bold text-slate-900">
                    Informasi Pasien
                </h2>

                @if($isEdit)

                    <div class="grid gap-4 sm:grid-cols-2">

                        <div>
                            <p class="text-sm text-slate-500">Nama Pasien</p>
                            <p class="font-semibold text-slate-800">
                                {{ $prescription->dentalRecord?->patient?->user?->name ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-slate-500">Dokter</p>
                            <p class="font-semibold text-slate-800">
                                {{ $prescription->dentalRecord?->doctor?->user?->name ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-slate-500">Diagnosis</p>
                            <p class="font-semibold text-slate-800">
                                {{ $prescription->dentalRecord?->diagnosis ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-slate-500">Tanggal Resep</p>
                            <p class="font-semibold text-slate-800">
                                {{ $prescription->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </p>
                        </div>

                    </div>

                @else

                    <label for="dental_record_id"
                           class="mb-2 block text-sm font-semibold text-slate-800">
                        Pasien / Rekam Medis
                        <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="dental_record_id"
                        id="dental_record_id"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white p-3 text-sm"
                    >
                        <option value="">Pilih pasien / rekam medis</option>

                        @foreach($records as $record)
                            <option
                                value="{{ $record->id }}"
                                @selected(old('dental_record_id', request('dental_record_id')) == $record->id)
                            >
                                {{ $record->patient?->user?->name ?? 'Pasien' }}
                                — {{ $record->diagnosis ?: 'Tanpa diagnosis' }}
                            </option>
                        @endforeach
                    </select>

                    @if($records->isEmpty())
                        <p class="mt-3 text-sm text-amber-700">
                            Belum ada rekam medis yang dapat dibuatkan resep.
                        </p>
                    @endif

                @endif
            </div>

            {{-- DAFTAR OBAT --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

                    <div>
                        <h2 class="text-lg font-bold text-slate-900">
                            Daftar Obat Resep
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Tambahkan obat sesuai instruksi dokter.
                        </p>
                    </div>

                    <button
                        type="button"
                        id="addMedicineButton"
                        class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"
                    >
                        + Tambah Obat
                    </button>

                </div>

                @if($medicines->isEmpty())
                    <div class="mb-4 rounded-lg bg-amber-50 p-4 text-sm text-amber-800">
                        Data obat belum tersedia. Hubungi admin.
                    </div>
                @endif

                <div id="medicineRows" class="space-y-4"></div>

                <p id="medicineError"
                   class="mt-3 hidden text-sm text-red-600">
                    Tambahkan minimal satu obat.
                </p>

                {{-- KETERANGAN --}}
                <div class="mt-5 rounded-lg border border-blue-100 bg-blue-50 p-4">

                    <p class="mb-2 font-semibold text-blue-900">
                        Keterangan Pengisian
                    </p>

                    <ul class="list-inside list-disc space-y-1 text-sm text-blue-900">
                        <li>Jumlah: total obat yang diberikan.</li>
                        <li>Dosis: takaran obat sesuai instruksi dokter.</li>
                        <li>Aturan pakai: contoh 2x1 berarti dua kali sehari, satu dosis setiap penggunaan.</li>
                        <li>Waktu minum: pilih sesuai instruksi dokter.</li>
                    </ul>

                </div>

            </div>

            {{-- CATATAN --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">

                <label for="notes"
                       class="mb-2 block text-sm font-semibold text-slate-800">
                    Catatan Dokter
                    <span class="font-normal text-slate-400">(Opsional)</span>
                </label>

                <textarea
                    name="notes"
                    id="notes"
                    rows="3"
                    maxlength="5000"
                    class="w-full rounded-lg border border-slate-300 p-3 text-sm"
                    placeholder="Masukkan catatan tambahan..."
                >{{ old('notes', $isEdit ? $prescription->notes : '') }}</textarea>

            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-wrap justify-end gap-3">

                <a
                    href="{{ route('dokter.prescriptions.index') }}"
                    class="rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    id="submitButton"
                    @disabled($medicines->isEmpty() || (!$isEdit && $records->isEmpty()))
                    class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700 disabled:opacity-50"
                >
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Resep' }}
                </button>

            </div>

        </form>

    </div>

    <script>
        const medicines = {{ Illuminate\Support\Js::from($medicineOptions) }};
        const previousItems = {{ Illuminate\Support\Js::from($initialItems) }};

        const predefinedDoses = [
            '50 mg',
            '25 mg',
            '0,5 mg',
            '5 mg',
            '500 mg',
            '150 mg',
            '300 mg'
        ];

        const rules = ['1x1', '2x1', '3x1'];
        const times = ['pagi', 'siang', 'sore', 'malam'];

        let rowIndex = 0;

        function escapeHtml(value) {
            return String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;');
        }

        function addMedicine(item = {}) {

            const index = rowIndex++;

            const medicineOptions = medicines.map(medicine => `
                <option
                    value="${escapeHtml(medicine.id)}"
                    ${String(item.medicine_id ?? '') === String(medicine.id) ? 'selected' : ''}
                >
                    ${escapeHtml(medicine.name)}
                    ${medicine.unit ? '(' + escapeHtml(medicine.unit) + ')' : ''}
                </option>
            `).join('');

            const ruleOptions = rules.map(rule => `
                <option
                    value="${rule}"
                    ${item.usage_rule === rule ? 'selected' : ''}
                >
                    ${rule}
                </option>
            `).join('');

            const selectedTimes = Array.isArray(item.times)
                ? item.times.map(time => String(time).toLowerCase())
                : [];

            const savedDosage = String(item.dosage ?? '');

            let selectedDosage = '';
            let customDosageValue = '';

            if (predefinedDoses.includes(savedDosage)) {
                selectedDosage = savedDosage;
            } else if (savedDosage) {
                selectedDosage = 'lainnya';
                customDosageValue = savedDosage;
            }

            const dosageOptions = predefinedDoses.map(dose => `
                <option
                    value="${dose}"
                    ${selectedDosage === dose ? 'selected' : ''}
                >
                    ${dose}
                </option>
            `).join('');

            const timeOptions = times.map(time => `
                <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-700">
                    <input
                        type="checkbox"
                        name="items[${index}][times][]"
                        value="${time}"
                        ${selectedTimes.includes(time) ? 'checked' : ''}
                        class="h-4 w-4 rounded border-slate-300 text-blue-600"
                    >
                    ${time.charAt(0).toUpperCase() + time.slice(1)}
                </label>
            `).join('');

            const row = document.createElement('div');

            row.className =
                'medicine-row space-y-4 rounded-xl border border-slate-200 p-4';

            row.innerHTML = `
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">

                    <h3 class="font-semibold text-slate-800">
                        Obat
                    </h3>

                    <button
                        type="button"
                        class="remove-medicine text-sm font-medium text-red-600 hover:text-red-800"
                    >
                        Hapus
                    </button>

                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                    <label class="block">
                        <span class="mb-1 block text-sm font-medium text-slate-700">
                            Nama Obat *
                        </span>

                        <select
                            name="items[${index}][medicine_id]"
                            required
                            class="w-full rounded-lg border border-slate-300 bg-white p-3 text-sm"
                        >
                            <option value="">Pilih obat</option>
                            ${medicineOptions}
                        </select>
                    </label>

                    <label class="block">
                        <span class="mb-1 block text-sm font-medium text-slate-700">
                            Jumlah *
                        </span>

                        <input
                            type="number"
                            name="items[${index}][quantity]"
                            value="${escapeHtml(item.quantity ?? 1)}"
                            min="1"
                            step="1"
                            required
                            class="w-full rounded-lg border border-slate-300 p-3 text-sm"
                        >
                    </label>

                    <div class="block">
                        <label class="mb-1 block text-sm font-medium text-slate-700">
                            Dosis *
                        </label>

                        <select
                            class="dosage-select w-full rounded-lg border border-slate-300 bg-white p-3 text-sm"
                            required
                        >
                            <option value="">Pilih dosis</option>
                            ${dosageOptions}
                            <option value="lainnya"
                                ${selectedDosage === 'lainnya' ? 'selected' : ''}>
                                Lainnya (isi manual)
                            </option>
                        </select>

                        <input
                            type="hidden"
                            name="items[${index}][dosage]"
                            class="dosage-value"
                        >

                        <input
                            type="text"
                            value="${escapeHtml(customDosageValue)}"
                            class="custom-dosage mt-2 hidden w-full rounded-lg border border-slate-300 p-3 text-sm"
                            placeholder="Contoh: 125 mg"
                            maxlength="255"
                        >
                    </div>

                    <label class="block">
                        <span class="mb-1 block text-sm font-medium text-slate-700">
                            Aturan Pakai *
                        </span>

                        <select
                            name="items[${index}][usage_rule]"
                            required
                            class="w-full rounded-lg border border-slate-300 bg-white p-3 text-sm"
                        >
                            <option value="">Pilih aturan pakai</option>
                            ${ruleOptions}
                        </select>
                    </label>

                </div>

                <div class="border-t border-slate-100 pt-4">

                    <p class="mb-3 text-sm font-medium text-slate-700">
                        Waktu Minum *
                    </p>

                    <div class="flex flex-wrap gap-5">
                        ${timeOptions}
                    </div>

                </div>
            `;

            document.getElementById('medicineRows').appendChild(row);

            // Dropdown dosis.
            const dosageSelect = row.querySelector('.dosage-select');
            const dosageValue = row.querySelector('.dosage-value');
            const customDosage = row.querySelector('.custom-dosage');

            function updateDosage() {

                const isCustom = dosageSelect.value === 'lainnya';

                customDosage.classList.toggle('hidden', !isCustom);
                customDosage.required = isCustom;

                dosageValue.value = isCustom
                    ? customDosage.value.trim()
                    : dosageSelect.value;
            }

            dosageSelect.addEventListener('change', updateDosage);
            customDosage.addEventListener('input', updateDosage);

            updateDosage();

            // Hapus baris obat.
            row.querySelector('.remove-medicine')
                .addEventListener('click', () => {
                    row.remove();
                    updateMedicineNumbers();
                });

            updateMedicineNumbers();
        }

        function updateMedicineNumbers() {

            document.querySelectorAll('.medicine-row')
                .forEach((row, index) => {
                    row.querySelector('h3').textContent =
                        `Obat ${index + 1}`;
                });
        }

        document.getElementById('addMedicineButton')
            .addEventListener('click', () => addMedicine());

        document.getElementById('prescriptionForm')
            .addEventListener('submit', function(event) {

                const rows = document.querySelectorAll('.medicine-row');
                const error = document.getElementById('medicineError');

                if (rows.length === 0) {
                    event.preventDefault();
                    error.classList.remove('hidden');
                    return;
                }

                // Minimal satu waktu minum untuk setiap obat.
                for (const row of rows) {

                    const selected = row.querySelectorAll(
                        'input[type="checkbox"]:checked'
                    );

                    if (selected.length === 0) {
                        event.preventDefault();
                        alert('Pilih minimal satu waktu minum untuk setiap obat.');
                        return;
                    }

                    const customInput = row.querySelector('.custom-dosage');

                    if (
                        row.querySelector('.dosage-select').value === 'lainnya'
                        && !customInput.value.trim()
                    ) {
                        event.preventDefault();
                        customInput.focus();
                        alert('Silakan masukkan dosis manual.');
                        return;
                    }
                }

                error.classList.add('hidden');

                const button = document.getElementById('submitButton');

                if (this.checkValidity()) {
                    button.disabled = true;
                    button.textContent = 'Menyimpan...';
                }
            });

        // Pulihkan data lama.
        if (Array.isArray(previousItems) && previousItems.length > 0) {
            previousItems.forEach(item => addMedicine(item));
        } else if (medicines.length > 0) {
            addMedicine();
        }

        // Pulihkan tombol setelah browser kembali ke halaman.
        window.addEventListener('pageshow', function() {
            const button = document.getElementById('submitButton');

            if (button) {
                button.disabled = false;
                button.textContent = {{ Illuminate\Support\Js::from($isEdit ? 'Simpan Perubahan' : 'Simpan Resep') }};
            }
        });
    </script>

</x-doctor-layout>
