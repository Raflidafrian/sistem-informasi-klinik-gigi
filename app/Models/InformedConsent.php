<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InformedConsent extends Model
{
    protected $fillable = [
        'dental_record_id',
        'procedure_name',
        'decision',
        'representative_name',
        'representative_address',
        'relationship',
        'witness_name',
        'signature_method',
        'representative_signature_path',
        'doctor_signature_path',
        'witness_signature_path',
        'manual_document_path',
        'consent_date',
        'status',
        'signed_at',
        'notes',
    ];

    protected $casts = [
        'consent_date' => 'date',
        'signed_at' => 'datetime',
    ];

    public function dentalRecord(): BelongsTo
    {
        return $this->belongsTo(DentalRecord::class);
    }
}