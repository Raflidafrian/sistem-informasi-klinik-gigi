<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InformedConsent;
use Illuminate\Http\Request;

class InformedConsentController extends Controller
{
    /**
     * Daftar seluruh informed consent.
     */
    public function index(Request $request)
    {
        $query = InformedConsent::with([
            'dentalRecord.patient.user',
            'dentalRecord.doctor.user',
        ]);

        // Filter berdasarkan status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian pasien atau dokter.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('dentalRecord', function ($recordQuery) use ($search) {
                $recordQuery->whereHas('patient.user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                })->orWhereHas('doctor.user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        $consents = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.informed-consents.index', compact('consents'));
    }

    /**
     * Detail informed consent.
     */
    public function show(InformedConsent $informedConsent)
    {
        $consent = InformedConsent::with([
            'dentalRecord.patient.user',
            'dentalRecord.doctor.user',
        ])->findOrFail($informedConsent->id);

        return view('admin.informed-consents.show', compact('consent'));
    }
}