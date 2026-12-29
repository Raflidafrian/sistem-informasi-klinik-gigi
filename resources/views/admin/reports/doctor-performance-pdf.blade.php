
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Kinerja Dokter</title>

    <style>
        @page {
            margin: 35px 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1f2937;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #166534;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 21px;
            color: #166534;
            margin: 0 0 5px;
        }

        .header p {
            margin: 3px 0;
            color: #6b7280;
        }

        h2 {
            font-size: 13px;
            margin-top: 22px;
            margin-bottom: 10px;
            color: #166534;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .summary td {
            width: 50%;
            padding: 12px;
            border: 1px solid #d1d5db;
            background: #f9fafb;
        }

        .summary-label {
            color: #6b7280;
            font-size: 9px;
        }

        .summary-value {
            font-size: 17px;
            font-weight: bold;
            margin-top: 5px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #166534;
            color: white;
            padding: 9px 7px;
            text-align: left;
            border: 1px solid #166534;
        }

        table.data td {
            padding: 8px 7px;
            border: 1px solid #d1d5db;
        }

        table.data tr:nth-child(even) {
            background: #f9fafb;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            color: #6b7280;
            font-size: 9px;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #6b7280;
        }

        .signature {
            margin-top: 45px;
            text-align: right;
            padding-right: 35px;
        }
    </style>
</head>

<body>

    {{-- KOP LAPORAN --}}
    <div class="header">
        <h1>DentalCare</h1>
        <p>Klinik Praktik Dokter Gigi</p>
        <p>LAPORAN KINERJA DOKTER</p>
        <p>Periode {{ $monthName }} {{ $selectedYear }}</p>
    </div>


    {{-- RINGKASAN --}}
    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">
                    Total Pemeriksaan Selesai
                </div>

                <div class="summary-value">
                    {{ $totalCompleted }}
                </div>
            </td>

            <td>
                <div class="summary-label">
                    Dokter Teraktif
                </div>

                <div class="summary-value">
                    {{ $topDoctor->doctor_name ?? 'Belum tersedia' }}
                </div>
            </td>
        </tr>
    </table>


    {{-- RANKING DOKTER --}}
    <h2>1. Ranking Pemeriksaan Dokter</h2>

    <table class="data">
        <thead>
            <tr>
                <th width="12%" class="center">Peringkat</th>
                <th>Nama Dokter</th>
                <th width="25%" class="center">
                    Pemeriksaan Selesai
                </th>
            </tr>
        </thead>

        <tbody>
            @forelse($doctorRanking as $index => $doctor)
                <tr>
                    <td class="center">
                        {{ $index + 1 }}
                    </td>

                    <td>
                        {{ $doctor->doctor_name }}
                    </td>

                    <td class="center">
                        {{ $doctor->total_completed }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="empty">
                        Belum ada data pemeriksaan pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>


    {{-- DETAIL PEMERIKSAAN --}}
    <h2>2. Detail Pemeriksaan Pasien</h2>

    <table class="data">
        <thead>
            <tr>
                <th width="6%" class="center">No.</th>
                <th>Nama Pasien</th>
                <th>Dokter</th>
                <th width="17%">Tanggal</th>
                <th width="12%">Jam</th>
            </tr>
        </thead>

        <tbody>
            @forelse($appointments as $index => $appointment)
                <tr>
                    <td class="center">
                        {{ $index + 1 }}
                    </td>

                    <td>
                        {{ $appointment->patient_name }}
                    </td>

                    <td>
                        {{ $appointment->doctor_name }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">
                        Tidak ada pemeriksaan selesai pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>


    {{-- TANDA TANGAN --}}
    <div class="signature">
        <p>
            Dicetak pada:
            {{ now()->format('d/m/Y H:i') }}
        </p>

        <p>Admin DentalCare</p>

        <br><br><br>

        <strong>Administrator</strong>
    </div>


    <div class="footer">
        Dokumen dibuat secara otomatis oleh Sistem Informasi DentalCare.
    </div>

</body>
</html>
