<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Billing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ==========================================
        // FILTER BULAN DAN TAHUN
        // ==========================================

        $selectedMonth = (int) $request->input('month', now()->month);
        $selectedYear = (int) $request->input('year', now()->year);

        // Validasi sederhana filter
        if ($selectedMonth < 1 || $selectedMonth > 12) {
            $selectedMonth = now()->month;
        }

        if ($selectedYear < 2000 || $selectedYear > 2100) {
            $selectedYear = now()->year;
        }

        $availableYears = range(
            now()->year - 4,
            now()->year
        );

        // ==========================================
        // STATISTIK UMUM
        // ==========================================

        $totalDoctors = Doctor::count();

        $totalPatients = Patient::count();

        $totalAppointments = Appointment::count();

        $pendingAppointments = Appointment::where('status', 'pending')->count();

        $confirmedAppointments = Appointment::where('status', 'confirmed')->count();

        $completedAppointments = Appointment::where('status', 'completed')->count();

        $cancelledAppointments = Appointment::where('status', 'cancelled')->count();

        $totalBillings = Billing::count();

        $paidBillings = Billing::where('status', 'paid')->count();

        $unpaidBillings = Billing::where('status', 'unpaid')->count();

        $totalRevenue = Billing::where('status', 'paid')
            ->sum('total_amount');

        // ==========================================
        // RANKING DOKTER BERDASARKAN PEMERIKSAAN
        // ==========================================

        $doctorRanking = DB::table('appointments')
            ->join('doctors', 'appointments.doctor_id', '=', 'doctors.id')
            ->join('users', 'doctors.user_id', '=', 'users.id')
            ->where('appointments.status', 'completed')
            ->whereYear('appointments.appointment_date', $selectedYear)
            ->whereMonth('appointments.appointment_date', $selectedMonth)
            ->select(
                'doctors.id as doctor_id',
                'users.name as doctor_name',
                DB::raw('COUNT(appointments.id) as total_completed')
            )
            ->groupBy('doctors.id', 'users.name')
            ->orderByDesc('total_completed')
            ->orderBy('users.name')
            ->get();

        $topDoctor = $doctorRanking->first();

        // Total pemeriksaan selesai pada periode terpilih
        $monthlyCompleted = $doctorRanking->sum('total_completed');

        // ==========================================
        // GRAFIK TREN PEMERIKSAAN JANUARI-DESEMBER
        // ==========================================

        $monthlyTrendData = Appointment::query()
            ->where('status', 'completed')
            ->whereYear('appointment_date', $selectedYear)
            ->selectRaw('MONTH(appointment_date) as month_number')
            ->selectRaw('COUNT(*) as total')
            ->groupByRaw('MONTH(appointment_date)')
            ->orderBy('month_number')
            ->pluck('total', 'month_number');

        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $monthlyTrend = collect($monthNames)->map(function ($name, $number) use ($monthlyTrendData) {
            return (object) [
                'month' => $name,
                'total' => (int) ($monthlyTrendData[$number] ?? 0),
            ];
        });

        return view('admin.dashboard', compact(
            'totalDoctors',
            'totalPatients',
            'totalAppointments',
            'pendingAppointments',
            'confirmedAppointments',
            'completedAppointments',
            'cancelledAppointments',
            'totalBillings',
            'paidBillings',
            'unpaidBillings',
            'totalRevenue',
            'selectedMonth',
            'selectedYear',
            'availableYears',
            'doctorRanking',
            'topDoctor',
            'monthlyCompleted',
            'monthlyTrend'
        ));
    }
    /**
 * Cetak laporan kinerja dokter dalam format PDF.
 */
public function exportPdf(Request $request)
{
    $validated = $request->validate([
        'month' => ['required', 'integer', 'between:1,12'],
        'year' => ['required', 'integer', 'between:2000,2100'],
    ]);

    $selectedMonth = (int) $validated['month'];
    $selectedYear = (int) $validated['year'];

    $monthName = \Carbon\Carbon::create()
        ->month($selectedMonth)
        ->translatedFormat('F');

    // Ranking dokter berdasarkan pemeriksaan selesai.
    $doctorRanking = DB::table('appointments')
        ->join('doctors', 'appointments.doctor_id', '=', 'doctors.id')
        ->join('users', 'doctors.user_id', '=', 'users.id')
        ->where('appointments.status', 'completed')
        ->whereYear('appointments.appointment_date', $selectedYear)
        ->whereMonth('appointments.appointment_date', $selectedMonth)
        ->select(
            'doctors.id as doctor_id',
            'users.name as doctor_name',
            DB::raw('COUNT(appointments.id) as total_completed')
        )
        ->groupBy('doctors.id', 'users.name')
        ->orderByDesc('total_completed')
        ->orderBy('users.name')
        ->get();

    // Detail pemeriksaan pasien.
    $appointments = DB::table('appointments')
        ->join('doctors', 'appointments.doctor_id', '=', 'doctors.id')
        ->join('users as doctor_users', 'doctors.user_id', '=', 'doctor_users.id')
        ->join('patients', 'appointments.patient_id', '=', 'patients.id')
        ->join('users as patient_users', 'patients.user_id', '=', 'patient_users.id')
        ->where('appointments.status', 'completed')
        ->whereYear('appointments.appointment_date', $selectedYear)
        ->whereMonth('appointments.appointment_date', $selectedMonth)
        ->select(
            'appointments.id',
            'appointments.appointment_date',
            'appointments.appointment_time',
            'appointments.complaint',
            'doctor_users.name as doctor_name',
            'patient_users.name as patient_name'
        )
        ->orderBy('appointments.appointment_date')
        ->orderBy('appointments.appointment_time')
        ->get();

    $totalCompleted = $appointments->count();

    $topDoctor = $doctorRanking->first();

    $pdf = Pdf::loadView(
        'admin.reports.doctor-performance-pdf',
        compact(
            'selectedMonth',
            'selectedYear',
            'monthName',
            'doctorRanking',
            'appointments',
            'totalCompleted',
            'topDoctor'
        )
    )->setPaper('a4', 'portrait');

    $fileName = 'Laporan_Kinerja_Dokter_'
        . $monthName . '_' . $selectedYear . '.pdf';

    return $pdf->download($fileName);
}
}