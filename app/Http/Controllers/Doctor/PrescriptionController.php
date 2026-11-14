<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DentalRecord;
use App\Models\Medicine;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PrescriptionController extends Controller
{
    /**
     * Mendapatkan dokter yang sedang login.
     */
    private function getDoctor()
    {
        $doctor = Auth::user()->doctor;

        abort_unless(
            $doctor,
            403,
            'Data dokter tidak ditemukan.'
        );

        return $doctor;
    }

    /**
     * Query resep yang hanya dimiliki dokter login.
     */
    private function doctorPrescriptions($doctor)
    {
        return Prescription::whereHas(
            'dentalRecord',
            function ($query) use ($doctor) {
                $query->where('doctor_id', $doctor->id);
            }
        );
    }

    /**
     * Daftar resep obat.
     */
    public function index()
    {
        $doctor = $this->getDoctor();

        $prescriptions = $this->doctorPrescriptions($doctor)
            ->with([
                'dentalRecord.patient.user',
                'dentalRecord.doctor.user',
                'items.medicine',
            ])
            ->latest()
            ->paginate(10);

        return view(
            'doctor.prescriptions.index',
            compact('prescriptions')
        );
    }

    /**
     * Form pembuatan resep.
     */
    public function create()
    {
        $doctor = $this->getDoctor();

        $records = DentalRecord::with([
            'patient.user',
        ])
            ->where('doctor_id', $doctor->id)
            ->whereDoesntHave('prescription')
            ->latest()
            ->get();

        $medicines = Medicine::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view(
            'doctor.prescriptions.create',
            compact('records', 'medicines')
        );
    }

    /**
     * Menyimpan resep baru.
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

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.medicine_id' => [
                'required',
                'integer',
                'exists:medicines,id',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'items.*.dosage' => [
                'required',
                'string',
                'max:255',
            ],

            'items.*.usage_rule' => [
                'required',
                'in:1x1,2x1,3x1',
            ],

            'items.*.times' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.times.*' => [
                'required',
                'distinct',
                'in:pagi,siang,sore,malam',
            ],
        ]);

        DB::transaction(function () use ($validated, $doctor) {

            // Pastikan rekam medis milik dokter login.
            $record = DentalRecord::where(
                'doctor_id',
                $doctor->id
            )
                ->lockForUpdate()
                ->findOrFail($validated['dental_record_id']);

            if ($record->prescription()->exists()) {
                throw ValidationException::withMessages([
                    'dental_record_id' =>
                        'Rekam medis ini sudah memiliki resep.',
                ]);
            }

            $prescription = Prescription::create([
                'dental_record_id' => $record->id,
                'notes' => $validated['notes'] ?? null,
            ]);

            $items = $this->prepareItems($validated['items']);

            $prescription->items()->createMany($items);
        });

        return redirect()
            ->route('dokter.prescriptions.index')
            ->with('success', 'Resep obat berhasil disimpan.');
    }

    /**
     * Menyiapkan data item obat.
     */
    private function prepareItems(array $items): array
    {
        $result = [];

        foreach ($items as $item) {

            $medicine = Medicine::where('is_active', true)
                ->find($item['medicine_id']);

            if (!$medicine) {
                throw ValidationException::withMessages([
                    'items' =>
                        'Obat tidak ditemukan atau sudah tidak aktif.',
                ]);
            }

            $times = array_map(
                fn ($time) => ucfirst($time),
                $item['times']
            );

            $result[] = [
                'medicine_id' => $medicine->id,
                'quantity' => $item['quantity'],
                'dosage' => trim($item['dosage']),

                'usage_instruction' => sprintf(
                    'Aturan pakai: %s; Waktu minum: %s',
                    $item['usage_rule'],
                    implode(', ', $times)
                ),
            ];
        }

        return $result;
    }

    /**
     * Detail resep.
     */
    public function show(Prescription $prescription)
    {
        $doctor = $this->getDoctor();

        $prescription = $this->doctorPrescriptions($doctor)
            ->with([
                'dentalRecord.patient.user',
                'dentalRecord.doctor.user',
                'items.medicine',
            ])
            ->findOrFail($prescription->id);

        return view(
            'doctor.prescriptions.show',
            compact('prescription')
        );
    }

    /**
     * Form edit resep.
     */
    public function edit(Prescription $prescription)
    {
        $doctor = $this->getDoctor();

        $prescription = $this->doctorPrescriptions($doctor)
            ->with([
                'dentalRecord.patient.user',
                'dentalRecord.doctor.user',
                'items.medicine',
            ])
            ->findOrFail($prescription->id);

        $medicines = Medicine::where('is_active', true)
            ->orWhereIn(
                'id',
                $prescription->items->pluck('medicine_id')
            )
            ->orderBy('name')
            ->get();

        $previousMedicineItems = $prescription->items
            ->map(function ($item) {

                $instruction = $item->usage_instruction ?? '';

                preg_match(
                    '/Aturan pakai:\s*([^;]+)/i',
                    $instruction,
                    $ruleMatch
                );

                preg_match(
                    '/Waktu minum:\s*([^;]+)/i',
                    $instruction,
                    $timeMatch
                );

                $times = [];

                if (!empty($timeMatch[1])) {
                    $times = array_map(
                        fn ($time) => strtolower(trim($time)),
                        explode(',', $timeMatch[1])
                    );
                }

                return [
                    'medicine_id' => $item->medicine_id,
                    'quantity' => $item->quantity,
                    'dosage' => $item->dosage,
                    'usage_rule' => trim($ruleMatch[1] ?? ''),
                    'times' => $times,
                ];
            })
            ->values()
            ->all();

        return view(
            'doctor.prescriptions.edit',
            compact(
                'prescription',
                'medicines',
                'previousMedicineItems'
            )
        );
    }

    /**
     * Memperbarui resep.
     */
    public function update(
        Request $request,
        Prescription $prescription
    ) {
        $doctor = $this->getDoctor();

        $prescription = $this->doctorPrescriptions($doctor)
            ->findOrFail($prescription->id);

        $validated = $request->validate([
            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.medicine_id' => [
                'required',
                'integer',
                'exists:medicines,id',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'items.*.dosage' => [
                'required',
                'string',
                'max:255',
            ],

            'items.*.usage_rule' => [
                'required',
                'in:1x1,2x1,3x1',
            ],

            'items.*.times' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.times.*' => [
                'required',
                'distinct',
                'in:pagi,siang,sore,malam',
            ],
        ]);

        DB::transaction(function () use (
            $validated,
            $doctor,
            $prescription
        ) {

            $currentPrescription = $this->doctorPrescriptions($doctor)
                ->lockForUpdate()
                ->findOrFail($prescription->id);

            $items = $this->prepareItems($validated['items']);

            $currentPrescription->update([
                'notes' => $validated['notes'] ?? null,
            ]);

            // Hapus item lama.
            $currentPrescription->items()->delete();

            // Simpan item yang baru.
            $currentPrescription->items()->createMany($items);
        });

        return redirect()
            ->route('dokter.prescriptions.index')
            ->with('success', 'Resep obat berhasil diperbarui.');
    }

    /**
     * Menghapus resep.
     */
    public function destroy(Prescription $prescription)
    {
        $doctor = $this->getDoctor();

        $prescription = $this->doctorPrescriptions($doctor)
            ->findOrFail($prescription->id);

        DB::transaction(function () use (
            $doctor,
            $prescription
        ) {

            $currentPrescription = $this->doctorPrescriptions($doctor)
                ->lockForUpdate()
                ->findOrFail($prescription->id);

            // Item terhapus melalui cascadeOnDelete.
            $currentPrescription->delete();
        });

        return redirect()
            ->route('dokter.prescriptions.index')
            ->with('success', 'Resep obat berhasil dihapus.');
    }
}