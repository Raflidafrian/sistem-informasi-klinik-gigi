<x-doctor-layout>
    <div class="mx-auto max-w-4xl space-y-6">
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

        {{-- Header --}}
        <div>
            <a href="{{ route('dokter.informed-consents.index') }}"
               class="text-sm font-medium text-blue-600 hover:text-blue-800">
                &larr; Kembali ke daftar
            </a>

            <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Detail Informed Consent
                    </h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Informasi dokumen persetujuan tindakan medis.
                    </p>
                </div>

                @if ($consent->status === 'signed')
                    <span class="w-fit rounded-full bg-green-100 px-3 py-1.5 text-sm font-semibold text-green-700">
                        Ditandatangani
                    </span>
                @elseif ($consent->status === 'cancelled')
                    <span class="w-fit rounded-full bg-red-100 px-3 py-1.5 text-sm font-semibold text-red-700">
                        Dibatalkan
                    </span>
                @else
                    <span class="w-fit rounded-full bg-yellow-100 px-3 py-1.5 text-sm font-semibold text-yellow-700">
                        Draft
                    </span>
                @endif
            </div>
        </div>

        {{-- Pasien --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="border-b border-gray-100 pb-3 text-lg font-semibold text-gray-800">
                Informasi Pasien
            </h2>

            <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-gray-500">Nama Pasien</dt>
                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ $consent->dentalRecord?->patient?->user?->name ?? '-' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">ID Rekam Medis</dt>
                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ $consent->dental_record_id }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Tanggal Appointment</dt>
                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ $consent->dentalRecord?->appointment?->appointment_date?->format('d F Y') ?? '-' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Dokter</dt>
                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ $consent->dentalRecord?->doctor?->user?->name ?? '-' }}
                    </dd>
                </div>
            </dl>
        </div>

        {{-- Tindakan --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="border-b border-gray-100 pb-3 text-lg font-semibold text-gray-800">
                Informasi Tindakan Medis
            </h2>

            <div class="mt-4 space-y-4">
                <div>
                    <p class="text-sm text-gray-500">Nama Tindakan</p>
                    <p class="mt-1 font-semibold text-gray-800">
                        {{ $consent->procedure_name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Keputusan Persetujuan</p>

                    @if ($consent->decision === 'approved')
                        <span class="mt-1 inline-block rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-700">
                            Disetujui
                        </span>
                    @else
                        <span class="mt-1 inline-block rounded-full bg-red-100 px-3 py-1 text-sm font-semibold text-red-700">
                            Ditolak
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Pemberi Persetujuan --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="border-b border-gray-100 pb-3 text-lg font-semibold text-gray-800">
                Identitas Pemberi Persetujuan
            </h2>

            <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-gray-500">Nama Lengkap</dt>
                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ $consent->representative_name }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Hubungan dengan Pasien</dt>
                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ [
                            'patient' => 'Pasien sendiri',
                            'husband' => 'Suami',
                            'wife' => 'Istri',
                            'father' => 'Ayah',
                            'mother' => 'Ibu',
                            'child' => 'Anak',
                            'family' => 'Keluarga',
                            'guardian' => 'Wali',
                            'other' => 'Lainnya',
                        ][$consent->relationship] ?? $consent->relationship }}
                    </dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="text-sm text-gray-500">Alamat</dt>
                    <dd class="mt-1 whitespace-pre-line font-medium text-gray-800">
                        {{ $consent->representative_address ?: '-' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Nama Saksi</dt>
                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ $consent->witness_name ?: '-' }}
                    </dd>
                </div>
            </dl>
        </div>

        {{-- Tanda Tangan --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="border-b border-gray-100 pb-3 text-lg font-semibold text-gray-800">
                Informasi Tanda Tangan
            </h2>

            <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-gray-500">Metode Tanda Tangan</dt>
                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ $consent->signature_method
                            ? ($consent->signature_method === 'digital' ? 'Digital' : 'Manual')
                            : 'Belum ditandatangani' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Tanggal Persetujuan</dt>
                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ $consent->consent_date?->format('d F Y') ?? '-' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Waktu Penandatanganan</dt>
                    <dd class="mt-1 font-semibold text-gray-800">
                        {{ $consent->signed_at?->format('d F Y, H:i') ?? '-' }}
                    </dd>
                </div>
            </dl>

            @if ($consent->status === 'draft')
                <div class="mt-5 rounded-lg border border-yellow-200 bg-yellow-50 p-4">
                    <p class="text-sm text-yellow-800">
                        Dokumen ini masih berupa draft dan belum memiliki bukti
                        penandatanganan.
                    </p>
                </div>
            @endif
        </div>


{{-- FORM PENANDATANGANAN --}}
@if ($consent->status === 'draft')

<div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

    <h2 class="border-b border-gray-100 pb-3 text-lg font-semibold text-gray-800">
        Penandatanganan Informed Consent
    </h2>

    <p class="mt-3 text-sm text-gray-600">
        Pilih metode penandatanganan sesuai proses persetujuan pasien.
    </p>

    <form
        id="consent-sign-form"
        action="{{ route('dokter.informed-consents.sign', $consent->id) }}"
        method="POST"
        enctype="multipart/form-data"
        class="mt-5 space-y-5"
    >
        @csrf

        {{-- METODE --}}
        <div>
            <label class="mb-2 block text-sm font-semibold text-gray-700">
                Metode Tanda Tangan
            </label>

            <select
                name="signature_method"
                id="signature_method"
                required
                class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
            >
                <option value="digital">Tanda Tangan Digital</option>
                <option value="manual">Dokumen Tanda Tangan Manual</option>
            </select>
        </div>

        {{-- DIGITAL --}}
        <div id="digital-section" class="space-y-5">

            <div>
                <h3 class="mb-2 font-semibold text-gray-800">
                    Tanda Tangan Pasien / Wakil Berwenang
                </h3>

                <canvas
                    id="representative-canvas"
                    width="700"
                    height="180"
                    class="w-full rounded-lg border border-gray-300 bg-white"
                    style="touch-action: none;"
                ></canvas>

                <input
                    type="hidden"
                    name="representative_signature"
                    id="representative_signature"
                >

                <button
                    type="button"
                    onclick="clearSignature('representative')"
                    class="mt-2 rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50"
                >
                    Hapus Tanda Tangan
                </button>
            </div>

            <div>
                <h3 class="mb-2 font-semibold text-gray-800">
                    Tanda Tangan Dokter
                </h3>

                <canvas
                    id="doctor-canvas"
                    width="700"
                    height="180"
                    class="w-full rounded-lg border border-gray-300 bg-white"
                    style="touch-action: none;"
                ></canvas>

                <input
                    type="hidden"
                    name="doctor_signature"
                    id="doctor_signature"
                >

                <button
                    type="button"
                    onclick="clearSignature('doctor')"
                    class="mt-2 rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50"
                >
                    Hapus Tanda Tangan
                </button>
            </div>

            <div>
                <h3 class="mb-2 font-semibold text-gray-800">
                    Tanda Tangan Saksi (Opsional)
                </h3>

                <canvas
                    id="witness-canvas"
                    width="700"
                    height="180"
                    class="w-full rounded-lg border border-gray-300 bg-white"
                    style="touch-action: none;"
                ></canvas>

                <input
                    type="hidden"
                    name="witness_signature"
                    id="witness_signature"
                >

                <button
                    type="button"
                    onclick="clearSignature('witness')"
                    class="mt-2 rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50"
                >
                    Hapus Tanda Tangan
                </button>
            </div>

            <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800">
                Pastikan identitas pemberi persetujuan sudah diverifikasi
                dan pasien telah menerima penjelasan tindakan medis.
            </div>

        </div>

        {{-- MANUAL --}}
        <div id="manual-section" class="hidden">

            <label class="mb-2 block text-sm font-semibold text-gray-700">
                Unggah Dokumen yang Telah Ditandatangani
            </label>

            <input
                type="file"
                name="manual_document"
                id="manual_document"
                accept=".pdf,.jpg,.jpeg,.png"
                class="block w-full rounded-lg border border-gray-300 p-3 text-sm"
            >

            <p class="mt-2 text-xs text-gray-500">
                Format PDF, JPG, JPEG, atau PNG. Maksimal 10 MB.
            </p>

        </div>

        {{-- PERINGATAN --}}
        <div class="rounded-lg border border-yellow-200 bg-yellow-50 p-4 text-sm text-yellow-800">
            Setelah proses penandatanganan berhasil, dokumen akan berubah
            menjadi status Ditandatangani. Pastikan seluruh informasi dan
            bukti persetujuan sudah benar.
        </div>

        <div class="flex flex-wrap justify-end gap-3">

            <a
                href="{{ route('dokter.informed-consents.index') }}"
                class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50"
            >
                Batal
            </a>

            <button
                type="submit"
                class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-700"
            >
                Simpan Penandatanganan
            </button>

        </div>

    </form>
</div>

@endif

<script>
document.addEventListener('DOMContentLoaded', function () {

    const method = document.getElementById('signature_method');

    if (!method) return;

    const digitalSection = document.getElementById('digital-section');
    const manualSection = document.getElementById('manual-section');
    const manualInput = document.getElementById('manual_document');

    function updateMethod() {
        const digital = method.value === 'digital';

        digitalSection.classList.toggle('hidden', !digital);
        manualSection.classList.toggle('hidden', digital);

        manualInput.required = !digital;
    }

    method.addEventListener('change', updateMethod);

    updateMethod();

    const canvases = {};

    ['representative', 'doctor', 'witness'].forEach(function (type) {

        const canvas = document.getElementById(type + '-canvas');
        const context = canvas.getContext('2d');

        canvases[type] = {
            canvas: canvas,
            context: context,
            drawing: false,
            hasSignature: false
        };

        context.strokeStyle = '#111827';
        context.lineWidth = 2.5;
        context.lineCap = 'round';
        context.lineJoin = 'round';

        function position(event) {
            const rect = canvas.getBoundingClientRect();

            return {
                x: (event.clientX - rect.left) * canvas.width / rect.width,
                y: (event.clientY - rect.top) * canvas.height / rect.height
            };
        }

        canvas.addEventListener('pointerdown', function (event) {
            event.preventDefault();

            canvas.setPointerCapture(event.pointerId);

            const point = position(event);

            canvases[type].drawing = true;
            canvases[type].hasSignature = true;

            context.beginPath();
            context.moveTo(point.x, point.y);
        });

        canvas.addEventListener('pointermove', function (event) {
            if (!canvases[type].drawing) return;

            event.preventDefault();

            const point = position(event);

            context.lineTo(point.x, point.y);
            context.stroke();
        });

        function stopDrawing() {
            canvases[type].drawing = false;
            context.beginPath();
        }

        canvas.addEventListener('pointerup', stopDrawing);
        canvas.addEventListener('pointercancel', stopDrawing);
        canvas.addEventListener('lostpointercapture', stopDrawing);

    });

    window.clearSignature = function (type) {
        const item = canvases[type];

        item.context.clearRect(
            0,
            0,
            item.canvas.width,
            item.canvas.height
        );

        item.hasSignature = false;
    };

    document.getElementById('consent-sign-form')
        .addEventListener('submit', function (event) {

            if (method.value !== 'digital') return;

            if (
                !canvases.representative.hasSignature ||
                !canvases.doctor.hasSignature
            ) {
                event.preventDefault();

                alert(
                    'Tanda tangan pasien/wakil dan dokter wajib diisi.'
                );

                return;
            }

            document.getElementById('representative_signature').value =
                canvases.representative.canvas.toDataURL('image/png');

            document.getElementById('doctor_signature').value =
                canvases.doctor.canvas.toDataURL('image/png');

            document.getElementById('witness_signature').value =
                canvases.witness.hasSignature
                    ? canvases.witness.canvas.toDataURL('image/png')
                    : '';
        });

});
</script>


        {{-- Catatan --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-800">
                Catatan Tambahan
            </h2>

            <p class="mt-3 whitespace-pre-line text-sm text-gray-700">
                {{ $consent->notes ?: 'Tidak ada catatan tambahan.' }}
            </p>
        </div>

    </div>
</x-doctor-layout>
