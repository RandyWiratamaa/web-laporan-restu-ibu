<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Rujukan BPJS</title>
    <style>
        @page { margin: 28px 30px; }
        body { color: #24324a; font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h1 { margin: 0 0 4px; font-size: 18px; }
        .subtitle { margin: 0; color: #58667d; font-size: 11px; }
        .report-header { margin-bottom: 20px; padding-bottom: 12px; border-bottom: 2px solid #4263eb; }
        .report-meta { margin-top: 12px; color: #58667d; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border: 1px solid #dfe4ed; text-align: left; }
        th { background: #eef1ff; color: #34415a; font-size: 9px; }
        td { font-size: 9px; }
        .row-number { width: 30px; text-align: center; }
        .report-footer { margin-top: 12px; color: #78849a; font-size: 9px; text-align: right; }
        .empty-row { padding: 18px; color: #78849a; text-align: center; }
    </style>
</head>
<body>
    <header class="report-header">
        <h1>RSIA Restu Ibu</h1>
        <p class="subtitle">Laporan Rujukan BPJS</p>
        <div class="report-meta">
            <div>Periode tanggal registrasi: {{ $range['from'] }} - {{ $range['through'] }}</div>
            @if (!empty($filters['perujuk']))
                <div>Perujuk: {{ $filters['perujuk'] }}</div>
            @endif
            @if (!empty($filters['status_lanjut']))
                <div>Jenis Rawat: 
                    @if ($filters['status_lanjut'] === 'Ralan')
                        Rawat Jalan
                    @elseif ($filters['status_lanjut'] === 'Ranap')
                        Rawat Inap
                    @else
                        {{ $filters['status_lanjut'] }}
                    @endif
                </div>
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
                <th>No. Rawat</th>
                <th>Jenis Rawat</th>
                <th>Perujuk</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reports as $report)
                <tr>
                    <td class="row-number">{{ $loop->iteration }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($report->tgl_registrasi)->format('d M Y') }}</td>
                    <td>{{ $report->no_rkm_medis_pasien }}</td>
                    <td>{{ $report->nm_pasien }}</td>
                    <td>{{ $report->no_rawat }}</td>
                    <td>
                        @if ($report->status_lanjut === 'Ralan')
                            Rawat Jalan
                        @elseif ($report->status_lanjut === 'Ranap')
                            Rawat Inap
                        @else
                            {{ $report->status_lanjut }}
                        @endif
                    </td>
                    <td>{{ $report->perujuk }}</td>
                </tr>
            @empty
                <tr>
                    <td class="empty-row" colspan="7">Tidak ada data pada rentang tanggal yang dipilih.</td>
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
