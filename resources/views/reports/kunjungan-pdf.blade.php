<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kunjungan {{ $jenisRawat }}</title>
    <style>
        @page { margin: 24px; }
        body { color: #24324a; font-family: DejaVu Sans, sans-serif; font-size: 9px; }
        h1 { margin: 0 0 4px; font-size: 18px; }
        .subtitle { margin: 0; color: #58667d; font-size: 11px; }
        .report-header { margin-bottom: 16px; padding-bottom: 10px; border-bottom: 2px solid #4263eb; }
        .report-meta { margin-top: 10px; color: #58667d; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 6px; border: 1px solid #dfe4ed; text-align: left; }
        th { background: #eef1ff; color: #34415a; font-size: 8px; }
        .row-number { width: 24px; text-align: center; }
        .report-footer { margin-top: 10px; color: #78849a; font-size: 8px; text-align: right; }
        .empty-row { padding: 16px; color: #78849a; text-align: center; }
    </style>
</head>
<body>
    <header class="report-header">
        <h1>RSIA Restu Ibu</h1>
        <p class="subtitle">Laporan Kunjungan {{ $jenisRawat }}</p>
        <div class="report-meta">
            @if ($range['from'] || $range['through'])
                <div>Periode tanggal registrasi: {{ $range['from'] ?? 'Awal' }} - {{ $range['through'] ?? 'Sekarang' }}</div>
            @else
                <div>Periode tanggal registrasi: Semua tanggal</div>
            @endif
            @if (!empty($filters['penjamin']))
                <div>Penjamin: {{ $filters['penjamin'] }}</div>
            @endif
        </div>
    </header>

    <table>
        <thead>
            <tr>
                <th class="row-number">No.</th>
                <th>Tanggal Registrasi</th>
                <th>No. RM Pasien</th>
                <th>Nama Pasien</th>
                <th>Poli</th>
                <th>Status Daftar</th>
                <th>Status Poli</th>
                <th>Penjamin</th>
                <th>Umur</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reports as $report)
                <tr>
                    <td class="row-number">{{ $loop->iteration }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($report->tgl_registrasi)->format('d M Y') }}</td>
                    <td>{{ $report->no_rkm_medis_pasien }}</td>
                    <td>{{ $report->nm_pasien }}</td>
                    <td>{{ $report->kd_poli }}</td>
                    <td>{{ $report->stts_daftar }}</td>
                    <td>{{ $report->status_poli }}</td>
                    <td>{{ $report->kd_pj }}</td>
                    <td>{{ $report->umurdaftar }} {{ $report->sttsumur }}</td>
                </tr>
            @empty
                <tr>
                    <td class="empty-row" colspan="9">Tidak ada data untuk filter yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="report-footer">
        Total data: {{ $reports->count() }} |
        Dicetak: {{ now()->format('d/m/Y') }}
    </p>
</body>
</html>
