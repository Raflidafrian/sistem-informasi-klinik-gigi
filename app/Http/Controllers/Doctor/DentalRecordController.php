<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\DentalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class DentalRecordController extends Controller
{
    /**
     * Form rekam medis
     */

    public function index () {
        $doctor = Auth::user()->doctor()->first();

        if (!$doctor) {
            abort(403, 'Data dokter tidak ditemukan.');
        }

        $dentalRecords = DentalRecord::with(['patient.user'])->where('doctor_id', $doctor->id)->latest()->get();

        return view(
            'doctor.dental-records.index',
            compact('dentalRecords')
        );
    }
    public function create(Request $request)
    {
        $appointmentId = $request->query('appointment_id');

        if (!$appointmentId) {
            return redirect()
                ->route('dokter.appointments.index')
                ->with('error', 'Appointment tidak ditemukan.');
        }

        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            abort(403, 'Data dokter tidak ditemukan.');
        }

        /*
        |--------------------------------------------------------------------------
        | Ambil appointment
        |--------------------------------------------------------------------------
        */

        $appointment = Appointment::with([
            'patient.user',
            'doctor.user',
            'dentalRecord'
        ])
        ->where('id', $appointmentId)
        ->where('doctor_id', $doctor->id)
        ->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | Cek apakah sudah ada rekam medis
        |--------------------------------------------------------------------------
        */

        // Jika rekam medis sudah tersedia, buka halaman edit.
if ($appointment->dentalRecord) {

    return view(
        'doctor.dental-records.edit',
        compact('appointment')
    );
}

// Appointment harus dikonfirmasi sebelum pemeriksaan dimulai.
if ($appointment->status !== 'confirmed') {

    return redirect()
        ->route('dokter.appointments.index')
        ->with(
            'error',
            'Pemeriksaan hanya dapat dilakukan pada appointment yang sudah dikonfirmasi.'
        );
}


        return view(
            'doctor.dental-records.create',
            compact('appointment')
        );
    }


    /**
     * Simpan rekam medis
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'appointment_id' => 'required|exists:appointments,id',

            'diagnosis' => 'nullable|string|max:5000',

            'treatment' => 'nullable|string|max:5000',

            'notes' => 'nullable|string|max:5000',

            'odontogram_data' => 'nullable|array',

            'odontogram_data.*' => 'array',
            
            'odontogram_data.*.*' => ['required','in:sehat,karies,tambalan,hilang,mahkota,pulpitis,impaksi,erupsi_sebagian,gic,cof',
            ],
        ]);


        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            abort(403, 'Data dokter tidak ditemukan.');
        }


        /*
        |--------------------------------------------------------------------------
        | Pastikan appointment memang milik dokter yang login
        |--------------------------------------------------------------------------
        */

        $appointment = Appointment::with([
            'patient',
            'dentalRecord'
            ])
            ->where('id', $validated['appointment_id'])
            ->where('doctor_id', $doctor->id)
            ->firstOrFail();
            
            // Cegah membuat rekam medis dua kali.
if ($appointment->dentalRecord) {

    return back()->withErrors([
        'appointment_id' => 'Rekam medis untuk appointment ini sudah tersedia.'
    ])->withInput();
}

// Pastikan appointment sudah dikonfirmasi.
if ($appointment->status !== 'confirmed') {

    return back()
        ->with(
            'error',
            'Appointment belum dikonfirmasi atau tidak dapat diperiksa.'
        );
}

        /*
        |--------------------------------------------------------------------------
        | Cegah membuat rekam medis dua kali
        |--------------------------------------------------------------------------
        */

        if ($appointment->dentalRecord) {

            return back()->withErrors([
                'appointment_id' => 'Rekam medis untuk appointment ini sudah tersedia.'
                ])->withInput();
            }


        /*
        |--------------------------------------------------------------------------
        | Simpan rekam medis
        |--------------------------------------------------------------------------
        */

        

       DB::transaction(function () use ($validated, $appointment, $doctor) {
        
       DentalRecord::create([
        'appointment_id' => $appointment->id,
        'patient_id' => $appointment->patient_id,
        'doctor_id' => $doctor->id,
        'odontogram_data' => $validated['odontogram_data'] ?? [],
        'diagnosis' => $validated['diagnosis'] ?? null,
        'treatment' => $validated['treatment'] ?? null,
        'notes' => $validated['notes'] ?? null,
    ]);

    $appointment->update([
        'status' => 'completed',
    ]);

});
        /*
        |--------------------------------------------------------------------------
        | Appointment selesai
        |--------------------------------------------------------------------------
        */
        return redirect()
            ->route('dokter.appointments.index')
            ->with(
                'success',
                'Rekam medis berhasil disimpan.'
            );
    }

    public function odontogram()
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            abort(403, 'Data dokter tidak ditemukan.');
        }

        $appointments = Appointment::with([
            'patient.user',
            'dentalRecord'
        ])
        ->where('doctor_id', $doctor->id)
        ->latest()
        ->get();

        return view(
            'doctor.odontogram.index',
            compact('appointments')
        );
    }

    /**
 * Perbarui rekam medis
 */
public function update(Request $request, DentalRecord $dentalRecord)
{
    $doctor = Auth::user()->doctor;

    // Pastikan rekam medis milik dokter yang sedang login.
    if (
        !$doctor ||
        (int) $dentalRecord->doctor_id !== (int) $doctor->id
    ) {
        abort(403, 'Kamu tidak memiliki akses ke rekam medis ini.');
    }

    // Validasi data.
    $validated = $request->validate([
        'diagnosis' => 'nullable|string|max:5000',
        'treatment' => 'nullable|string|max:5000',
        'notes' => 'nullable|string|max:5000',

        'odontogram_data' => 'nullable|array',
        'odontogram_data.*' => 'array',
        'odontogram_data.*.*' => [
            'required',
            'in:sehat,karies,tambalan,hilang,mahkota,pulpitis,impaksi,erupsi_sebagian,gic,cof',
        ],
    ]);

    // Perbarui rekam medis.
    $dentalRecord->update([
        'diagnosis' => $validated['diagnosis'] ?? null,
        'treatment' => $validated['treatment'] ?? null,
        'notes' => $validated['notes'] ?? null,

        'odontogram_data' => array_key_exists(
            'odontogram_data',
            $validated
        )
            ? $validated['odontogram_data']
            : ($dentalRecord->odontogram_data ?? []),
    ]);

    return redirect()
        ->route('dokter.dental-records.index')
        ->with('success', 'Rekam medis berhasil diperbarui.');
}
}