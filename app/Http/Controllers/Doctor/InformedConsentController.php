<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DentalRecord;
use App\Models\InformedConsent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InformedConsentController extends Controller
{
    /**
     * Mendapatkan dokter yang sedang login.
     */
    private function getDoctor()
    {
        $doctor = Auth::user()->doctor;

        abort_unless($doctor, 403, 'Data dokter tidak ditemukan.');

        return $doctor;
    }


/**
 * Menghapus draft informed consent.
 */
public function destroy(InformedConsent $informedConsent)
{
    $doctor = $this->getDoctor();

    // Pastikan dokumen milik dokter yang sedang login.
    $consent = InformedConsent::whereHas('dentalRecord', function ($query) use ($doctor) {
        $query->where('doctor_id', $doctor->id);
    })->findOrFail($informedConsent->id);

    // Dokumen yang sudah ditandatangani tidak boleh dihapus.
    if ($consent->status !== 'draft') {
        return redirect()
            ->route('dokter.informed-consents.index')
            ->with('error', 'Hanya dokumen berstatus Draft yang dapat dihapus.');
    }

    $consent->delete();

    return redirect()
        ->route('dokter.informed-consents.index')
        ->with('success', 'Draft Informed Consent berhasil dihapus.');
}



/**
 * Memproses penandatanganan informed consent.
 */
public function sign(Request $request, InformedConsent $informedConsent)
{
    $doctor = $this->getDoctor();

    // Pastikan informed consent milik dokter yang login.
    $consent = InformedConsent::whereHas('dentalRecord', function ($query) use ($doctor) {
        $query->where('doctor_id', $doctor->id);
    })->findOrFail($informedConsent->id);

    // Dokumen yang sudah ditandatangani atau dibatalkan tidak boleh diubah.
    if (in_array($consent->status, ['signed', 'cancelled'], true)) {
        return back()->with('error', 'Dokumen ini sudah ditandatangani atau dibatalkan.');
    }

    $validated = $request->validate([
        'signature_method' => [
            'required',
            'in:digital,manual',
        ],

        // Tanda tangan digital pemberi persetujuan.
        'representative_signature' => [
            'required_if:signature_method,digital',
            'nullable',
            'string',
            'max:3000000',
        ],

        // Tanda tangan digital dokter.
        'doctor_signature' => [
            'required_if:signature_method,digital',
            'nullable',
            'string',
            'max:3000000',
        ],

        // Tanda tangan saksi bersifat opsional.
        'witness_signature' => [
            'nullable',
            'string',
            'max:3000000',
        ],

        // Dokumen manual.
        'manual_document' => [
            'required_if:signature_method,manual',
            'nullable',
            'file',
            'mimes:pdf,jpg,jpeg,png',
            'max:10240',
        ],
    ]);

    $paths = [];

    try {
        if ($validated['signature_method'] === 'digital') {
            $paths['representative_signature_path'] =
                $this->saveSignature(
                    $validated['representative_signature'],
                    'representative'
                );

            $paths['doctor_signature_path'] =
                $this->saveSignature(
                    $validated['doctor_signature'],
                    'doctor'
                );

            if (!empty($validated['witness_signature'])) {
                $paths['witness_signature_path'] =
                    $this->saveSignature(
                        $validated['witness_signature'],
                        'witness'
                    );
            }
        }

        if ($validated['signature_method'] === 'manual') {
            $paths['manual_document_path'] =
                $request->file('manual_document')
                    ->store('informed-consents/manual', 'local');
        }

        $consent->update(array_merge($paths, [
            'signature_method' => $validated['signature_method'],
            'consent_date' => now()->toDateString(),
            'signed_at' => now(),
            'status' => 'signed',
        ]));

    } catch (\Throwable $exception) {
        // Bersihkan file yang sempat disimpan jika proses gagal.
        foreach ($paths as $path) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
        }

        report($exception);

        return back()->with(
            'error',
            'Penandatanganan gagal. Silakan coba kembali.'
        );
    }

    return redirect()
        ->route('dokter.informed-consents.show', $consent->id)
        ->with('success', 'Informed Consent berhasil ditandatangani.');
}

/**
 * Menyimpan tanda tangan digital dari canvas.
 */
private function saveSignature(string $data, string $type): string
{
    if (!preg_match(
        '/^data:image\/png;base64,([A-Za-z0-9+\/=]+)$/',
        $data,
        $matches
    )) {
        abort(422, 'Format tanda tangan tidak valid.');
    }

    $image = base64_decode($matches[1], true);

    if ($image === false || strlen($image) > 2 * 1024 * 1024) {
        abort(422, 'Ukuran atau isi tanda tangan tidak valid.');
    }

    $filename = Str::uuid() . '.png';

    $path = "informed-consents/digital/{$type}/{$filename}";

    Storage::disk('local')->put($path, $image);

    return $path;
}


    /**
     * Daftar informed consent milik dokter login.
     */
    public function index()
    {
        $doctor = $this->getDoctor();

        $consents = InformedConsent::with([
            'dentalRecord.patient.user',
        ])
            ->whereHas('dentalRecord', function ($query) use ($doctor) {
                $query->where('doctor_id', $doctor->id);
            })
            ->latest()
            ->paginate(10);

        return view('doctor.informed-consents.index', compact('consents'));
    }

    /**
     * Form membuat informed consent.
     */
    public function create()
    {
        $doctor = $this->getDoctor();

        $records = DentalRecord::with([
            'patient.user',
            'appointment',
        ])
            ->where('doctor_id', $doctor->id)
            ->latest()
            ->get();

        return view('doctor.informed-consents.create', compact('records'));
    }

    /**
     * Menyimpan draft informed consent.
     */
    public function store(Request $request)
    {
        $doctor = $this->getDoctor();

        $validated = $request->validate([
            'dental_record_id' => [
                'required',
                'integer',
                'exists:dental_records,id',
            ],
            'procedure_name' => [
                'required',
                'string',
                'max:255',
            ],
            'decision' => [
                'required',
                'in:approved,rejected',
            ],
            'representative_name' => [
                'required',
                'string',
                'max:255',
            ],
            'representative_address' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'relationship' => [
                'required',
                'in:patient,husband,wife,father,mother,child,family,guardian,other',
            ],
            'witness_name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        // Pastikan rekam medis milik dokter yang login.
        $record = DentalRecord::where('doctor_id', $doctor->id)
            ->findOrFail($validated['dental_record_id']);

        $consent = InformedConsent::create([
            'dental_record_id' => $record->id,
            'procedure_name' => $validated['procedure_name'],
            'decision' => $validated['decision'],
            'representative_name' => $validated['representative_name'],
            'representative_address' => $validated['representative_address'] ?? null,
            'relationship' => $validated['relationship'],
            'witness_name' => $validated['witness_name'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'draft',
        ]);

        return redirect()
            ->route('dokter.informed-consents.index')
            ->with('success', 'Draft informed consent berhasil dibuat.');
    }

    /**
     * Detail informed consent.
     */
    public function show(InformedConsent $informedConsent)
    {
        $doctor = $this->getDoctor();

        $consent = InformedConsent::with([
            'dentalRecord.patient.user',
            'dentalRecord.doctor.user',
        ])
            ->whereHas('dentalRecord', function ($query) use ($doctor) {
                $query->where('doctor_id', $doctor->id);
            })
            ->findOrFail($informedConsent->id);

        return view(
            'doctor.informed-consents.show',
            compact('consent')
        );
    }
}