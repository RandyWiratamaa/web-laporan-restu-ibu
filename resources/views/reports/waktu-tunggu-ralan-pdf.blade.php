<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Waktu Tunggu Ralan</title>
    <style>
        @page { margin: 24px 28px; }
        body { color: #24324a; font-family: DejaVu Sans, sans-serif; font-size: 9px; }
        h1 { margin: 0 0 4px; font-size: 18px; }
        .subtitle { margin: 0; color: #58667d; font-size: 11px; }
        .report-header { margin-bottom: 16px; padding-bottom: 10px; border-bottom: 2px solid #4263eb; }
        .report-meta { margin-top: 10px; color: #58667d; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { padding: 6px 5px; border: 1px solid #dfe4ed; text-align: left; overflow-wrap: break-word; }
        th { background: #eef1ff; color: #34415a; font-size: 8px; }
        td { font-size: 8px; }
        .row-number { width: 25px; text-align: center; }
        .report-footer { margin-top: 10px; color: #78849a; font-size: 8px; text-align: right; }
        .empty-row { padding: 18px; color: #78849a; text-align: center; }
    </style>
</head>
<body>
    <header class="report-header">
        <h1>RSIA Restu Ibu</h1>
        <p class="subtitle">Laporan Waktu Tunggu Rawat Jalan</p>
        <div class="report-meta">
            Periode tanggal registrasi:
            {{ $range['from'] ?? 'Semua tanggal' }} - {{ $range['through'] ?? 'Semua tanggal' }}
        </div>
    </header>

    <table>
        <thead>
            <tr>
                <th class="row-number">No.</th>
                <th>No. RM</th>
                <th>Tanggal Registrasi</th>
                <th>Nama Pasien</th>
                <th>Jam Poli Dibuka</th>
                <th>Jam Pasien Datang</th>
                <th>Jam Penanganan Dokter</th>
                <th>Waktu Tunggu (Menit)</th>
                <th>Nama Dokter</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reports as $report)
                <tr>
                    <td class="row-number">{{ $loop->iteration }}</td>
                    <td>{{ $report->no_rkm_medis }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($report->tgl_registrasi)->format('d M Y') }}</td>
                    <td>{{ $report->nm_pasien }}</td>
                    <td>{{ $report->jam_mulai }}</td>z
                    <td>{{ $report->jam_reg }}</td>
                    <td>{{ $report->jam_rawat }}</td>
                    <td>{{ $report->waktu_tunggu_menit }} menit</td>
                    <td>{{ $report->nm_dokter }}</td>
                </tr>
            @empty
                <tr><td class="empty-row" colspan="9">Tidak ada data pada periode yang dipilih.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="report-footer">
        Total data: {{ $reports->count() }} |
        Dicetak: {{ now()->format('d/m/Y') }}
    </p>
</body>
</html>
