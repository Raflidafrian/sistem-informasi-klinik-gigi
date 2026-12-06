<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $patient = Patient::where('user_id', Auth::id())->first();

        $appointments = $patient
            ? $patient->appointments()
                ->with('doctor.user')
                ->orderByDesc('appointment_date')
                ->orderByDesc('appointment_time')
                ->get()
            : collect();

        $upcomingAppointments = $appointments
            ->whereIn('status', ['pending', 'confirmed'])
            ->filter(function ($appointment) {
                return $appointment->appointment_date
                    && $appointment->appointment_date->toDateString()
                        >= now()->toDateString();
            })
            ->sortBy(function ($appointment) {
                return $appointment->appointment_date->format('Y-m-d')
                    . ' ' . $appointment->appointment_time;
            });

        $dentalRecords = $patient
            ? $patient->dentalRecords()
                ->with('doctor.user')
                ->latest()
                ->get()
            : collect();

        $billings = $patient
            ? $patient->billings()
                ->latest()
                ->get()
            : collect();

        $appointmentCount = $appointments->count();

        $pendingCount = $appointments
            ->where('status', 'pending')
            ->count();

        $completedCount = $appointments
            ->where('status', 'completed')
            ->count();

        $unpaidCount = $billings
            ->where('status', 'unpaid')
            ->count();

        $unpaidTotal = $billings
            ->where('status', 'unpaid')
            ->sum('total_amount');

        return view('patient.dashboard', compact(
            'patient',
            'appointments',
            'upcomingAppointments',
            'dentalRecords',
            'billings',
            'appointmentCount',
            'pendingCount',
            'completedCount',
            'unpaidCount',
            'unpaidTotal'
        ));
    }
}