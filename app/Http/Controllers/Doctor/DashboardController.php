<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data dokter yang sedang login.
        $doctor = Doctor::where('user_id', Auth::id())
            ->firstOrFail();

        // Ambil seluruh appointment dokter hari ini.
        $todayAppointments = Appointment::with([
            'patient.user'
        ])
            ->where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', today())
            ->orderBy('appointment_time')
            ->get();

        // Statistik appointment.
        $totalToday = $todayAppointments->count();

        $pendingToday = $todayAppointments
            ->where('status', 'pending')
            ->count();

        $confirmedToday = $todayAppointments
            ->where('status', 'confirmed')
            ->count();

        $completedToday = $todayAppointments
            ->where('status', 'completed')
            ->count();

        $cancelledToday = $todayAppointments
            ->where('status', 'cancelled')
            ->count();

        return view('doctor.dashboard', compact(
            'doctor',
            'todayAppointments',
            'totalToday',
            'pendingToday',
            'confirmedToday',
            'completedToday',
            'cancelledToday'
        ));
    }
}