<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProfileController;

// Dashboard
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;
use App\Http\Controllers\Patient\DashboardController as PatientDashboardController;
use App\Http\Controllers\Doctor\InformedConsentController as DoctorInformedConsentController;
use App\Http\Controllers\Admin\InformedConsentController as AdminInformedConsentController;

// Dokter
use App\Http\Controllers\Doctor\DentalRecordController;
use App\Http\Controllers\Doctor\AppointmentController;
use App\Http\Controllers\Doctor\PrescriptionController;

// Admin
use App\Http\Controllers\Admin\LoginHistoryController;

// Demo
use App\Http\Middleware\DemoReadOnlyMiddleware;


// ======================================================
// HALAMAN UTAMA
// ======================================================

Route::get('/', function () {
    return view('welcome');
});


// ======================================================
// REDIRECT DASHBOARD BERDASARKAN ROLE
// ======================================================

Route::get('/dashboard', function () {

    $user = Auth::user();

    $role = $user?->role;

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($role === 'dokter') {
        return redirect()->route('dokter.dashboard');
    }

    if ($role === 'pasien') {
        return redirect()->route('pasien.dashboard');
    }

    if ($role === 'demo') {
        return redirect()->route('admin.dashboard');
    }

    return view('dashboard');

})->middleware(['auth', 'verified'])->name('dashboard');


// ======================================================
// PROFILE
// ======================================================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


// ======================================================
// ADMIN
// ======================================================

Route::middleware([
    'auth',
    'role:admin,demo',
    DemoReadOnlyMiddleware::class,
])
    ->prefix('admin')
    ->group(function () {

        // ==================================================
        // DASHBOARD ADMIN
        // ==================================================

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');
        
        // ==================================================
        // CETAK LAPORAN KINERJA DOKTER
        // ==================================================
        Route::get('/reports/doctor-performance/pdf', 
        [AdminDashboardController::class, 'exportPdf']
        )->name('admin.reports.doctor-performance.pdf');


        // ==================================================
        // DATA DOKTER
        // ==================================================

        Route::resource(
            'doctors',
            \App\Http\Controllers\Admin\DoctorController::class
        )
            ->except(['show'])
            ->names('admin.doctors');


        // ==================================================
        // DATA PASIEN
        // ==================================================

        Route::resource(
            'patients',
            \App\Http\Controllers\Admin\PatientController::class
        )
            ->except(['show'])
            ->names('admin.patients');

        // Detail pasien beserta riwayatnya
        Route::get(
            '/patients/{patient}',
            [\App\Http\Controllers\Admin\PatientController::class, 'show']
        )->name('admin.patients.show');


        // ==================================================
        // JADWAL PRAKTIK
        // ==================================================

        Route::resource(
            'schedules',
            \App\Http\Controllers\Admin\DoctorScheduleController::class
        )
            ->except(['show'])
            ->names('admin.schedules');


        // ==================================================
        // APPOINTMENT
        // ==================================================

        Route::resource(
            'appointments',
            \App\Http\Controllers\Admin\AppointmentController::class
        )
            ->except(['show'])
            ->names('admin.appointments');


        // ==================================================
        // REKAM MEDIS
        // ==================================================

        Route::get(
            '/dental-records',
            [\App\Http\Controllers\Admin\DentalRecordController::class, 'index']
        )->name('admin.dental-records.index');


        // ==================================================
        // TINDAKAN LAYANAN
        // ==================================================

        Route::resource(
            'treatments',
            \App\Http\Controllers\Admin\TreatmentController::class
        )->names('admin.treatments');


        // ==================================================
        // DATA OBAT
        // ==================================================

        Route::resource(
            'medicines',
            \App\Http\Controllers\Admin\MedicineController::class
        )->names('admin.medicines');


        // ==================================================
        // RESEP OBAT ADMIN
        // ==================================================

        Route::get(
            '/prescriptions',
            [\App\Http\Controllers\Admin\PrescriptionController::class, 'index']
        )->name('admin.prescriptions.index');

        Route::get(
            '/prescriptions/{prescription}',
            [\App\Http\Controllers\Admin\PrescriptionController::class, 'show']
        )->name('admin.prescriptions.show');


        // ==================================================
        // TAGIHAN
        // ==================================================

        // Cetak invoice
        Route::get(
            '/billings/{billing}/invoice',
            [\App\Http\Controllers\Admin\BillingController::class, 'invoice']
        )->name('admin.billings.invoice');

        // CRUD tagihan
        Route::resource(
            'billings',
            \App\Http\Controllers\Admin\BillingController::class
        )->names('admin.billings');


        // ==================================================
        // PEMBAYARAN
        // ==================================================

        Route::resource(
            'payments',
            \App\Http\Controllers\Admin\PaymentController::class
        )
            ->except(['show'])
            ->names('admin.payments');


        // ==================================================
        // RIWAYAT LOGIN
        // ==================================================

        Route::get(
            '/login-histories',
            [LoginHistoryController::class, 'index']
        )->name('admin.login-histories.index');

        // ==================================================
// INFORMED CONSENT ADMIN
// ==================================================

Route::get(
    '/informed-consents',
    [AdminInformedConsentController::class, 'index']
)->name('admin.informed-consents.index');

Route::get(
    '/informed-consents/{informedConsent}',
    [AdminInformedConsentController::class, 'show']
)->name('admin.informed-consents.show');

    });


// ======================================================
// DOKTER
// ======================================================

Route::middleware(['auth', 'role:dokter'])
    ->prefix('dokter')
    ->group(function () {

        // ==================================================
        // DASHBOARD DOKTER
        // ==================================================

        Route::get('/dashboard', [DoctorDashboardController::class, 'index'])
            ->name('dokter.dashboard');


        // ==================================================
        // DATA APPOINTMENT DOKTER
        // ==================================================

        Route::get(
            '/appointments',
            [AppointmentController::class, 'index']
        )->name('dokter.appointments.index');


        // ==================================================
        // REKAM MEDIS
        // ==================================================

        Route::get(
            '/dental-records',
            [DentalRecordController::class, 'index']
        )->name('dokter.dental-records.index');

        // Form tambah rekam medis
        Route::get(
            '/dental-records/create',
            [DentalRecordController::class, 'create']
        )->name('dokter.dental-records.create');

        // Simpan rekam medis
        Route::post(
            '/dental-records',
            [DentalRecordController::class, 'store']
        )->name('dokter.dental-records.store');

        // Update rekam medis
        Route::put(
            '/dental-records/{dentalRecord}',
            [DentalRecordController::class, 'update']
        )->name('dokter.dental-records.update');


        // ==================================================
        // ODONTOGRAM
        // ==================================================

        Route::get(
            '/odontogram',
            [DentalRecordController::class, 'odontogram']
        )->name('dokter.odontogram.index');


        // ==================================================
        // RESEP OBAT DOKTER
        // ==================================================

        // Daftar resep
        Route::get(
            '/prescriptions',
            [PrescriptionController::class, 'index']
        )->name('dokter.prescriptions.index');

        // Form tambah resep
        Route::get(
            '/prescriptions/create',
            [PrescriptionController::class, 'create']
        )->name('dokter.prescriptions.create');

        // Simpan resep
        Route::post(
            '/prescriptions',
            [PrescriptionController::class, 'store']
        )->name('dokter.prescriptions.store');

        // Form edit resep
        Route::get(
            '/prescriptions/{prescription}/edit',
            [PrescriptionController::class, 'edit']
        )->name('dokter.prescriptions.edit');

        // Update resep
        Route::put(
            '/prescriptions/{prescription}',
            [PrescriptionController::class, 'update']
        )->name('dokter.prescriptions.update');

        // Hapus resep
        Route::delete(
            '/prescriptions/{prescription}',
            [PrescriptionController::class, 'destroy']
        )->name('dokter.prescriptions.destroy');

        // Detail resep
        Route::get(
            '/prescriptions/{prescription}',
            [PrescriptionController::class, 'show']
        )->name('dokter.prescriptions.show');

         // ==================================================
// INFORMED CONSENT DOKTER
// ==================================================

Route::get(
    '/informed-consents',
    [DoctorInformedConsentController::class, 'index']
)->name('dokter.informed-consents.index');

Route::get(
    '/informed-consents/create',
    [DoctorInformedConsentController::class, 'create']
)->name('dokter.informed-consents.create');

Route::post(
    '/informed-consents',
    [DoctorInformedConsentController::class, 'store']
)->name('dokter.informed-consents.store');

Route::get(
    '/informed-consents/{informedConsent}',
    [DoctorInformedConsentController::class, 'show']
)->name('dokter.informed-consents.show');

// Hapus draft informed consent
Route::delete(
    '/informed-consents/{informedConsent}',
    [DoctorInformedConsentController::class, 'destroy']
)->name('dokter.informed-consents.destroy');

// ==================================================
// PENANDATANGANAN INFORMED CONSENT
// ==================================================

Route::post(
    '/informed-consents/{informedConsent}/sign',
    [DoctorInformedConsentController::class, 'sign']
)->name('dokter.informed-consents.sign');

    });

// ======================================================
// PASIEN
// ======================================================

Route::middleware(['auth', 'role:pasien'])
    ->prefix('pasien')
    ->group(function () {

        // ==================================================
        // DASHBOARD PASIEN
        // ==================================================

        Route::get(
            '/dashboard',
            [PatientDashboardController::class, 'index']
        )->name('pasien.dashboard');


        // ==================================================
        // APPOINTMENT PASIEN
        // ==================================================

        Route::get(
            '/appointments',
            [\App\Http\Controllers\Patient\AppointmentController::class, 'index']
        )->name('pasien.appointments.index');

        Route::get(
            '/appointments/create',
            [\App\Http\Controllers\Patient\AppointmentController::class, 'create']
        )->name('pasien.appointments.create');

        Route::post(
            '/appointments',
            [\App\Http\Controllers\Patient\AppointmentController::class, 'store']
        )->name('pasien.appointments.store');

        Route::get(
            '/appointments/available-times',
            [\App\Http\Controllers\Patient\AppointmentController::class, 'availableTimes']
        )->name('pasien.appointments.available-times');

    });


// ======================================================
// AUTHENTICATION
// ======================================================

require __DIR__ . '/auth.php';