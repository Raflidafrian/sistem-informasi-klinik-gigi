<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('informed_consents', function (Blueprint $table) {
            $table->id();

            // Relasi ke rekam medis.
            $table->foreignId('dental_record_id')
                ->constrained('dental_records')
                ->restrictOnDelete();

            // Informasi tindakan medis.
            $table->string('procedure_name');

            // Keputusan pasien atau wali.
            $table->enum('decision', [
                'approved',
                'rejected',
            ])->default('approved');

            // Identitas pemberi persetujuan.
            $table->string('representative_name');
            $table->text('representative_address')->nullable();

            $table->enum('relationship', [
                'patient',
                'husband',
                'wife',
                'father',
                'mother',
                'child',
                'family',
                'guardian',
                'other',
            ])->default('patient');

            // Informasi saksi.
            $table->string('witness_name')->nullable();

            // Metode tanda tangan.
            $table->enum('signature_method', [
                'digital',
                'manual',
            ])->nullable();

            // Lokasi penyimpanan file tanda tangan.
            $table->string('representative_signature_path')->nullable();
            $table->string('doctor_signature_path')->nullable();
            $table->string('witness_signature_path')->nullable();

            // Untuk dokumen hasil tanda tangan manual yang diunggah.
            $table->string('manual_document_path')->nullable();

            // Tanggal dan status dokumen.
            $table->date('consent_date')->nullable();

            $table->enum('status', [
                'draft',
                'signed',
                'cancelled',
            ])->default('draft');

            $table->timestamp('signed_at')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['status', 'consent_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informed_consents');
    }
};