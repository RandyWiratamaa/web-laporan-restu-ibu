@extends('layouts.app')

@section('title', 'Laporan Perujuk')
@section('page_heading', 'Laporan Perujuk')

@section('content')
    <div class="welcome-banner">
        <div>
            <p class="eyebrow">DASHBOARD ADMINISTRATOR / LAPORAN RUJUKAN BPJS</p>
            <h1>Laporan Rujukan BPJS</h1>
            <p>Data kunjungan pasien untuk kebutuhan administrasi dan pemantauan.</p>
        </div>
        <div class="welcome-decoration" aria-hidden="true">
            <span></span><span></span><span></span>
        </div>
    </div>

    <form method="GET" action="{{ route('reports.referrers') }}" class="report-filter-panel">
        <div class="filter-panel-heading">
            <div>
                <p class="eyebrow">Filter Laporan</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="filter-validation-error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="report-filter-grid">
            <fieldset class="filter-fieldset">
                <legend>Tanggal Registrasi</legend>
                <div class="filter-date-inputs">
                    <label class="filter-control">
                        <span>Dari</span>
                        <input
                            type="date"
                            name="tgl_registrasi_dari"
                            value="{{ old('tgl_registrasi_dari', request('tgl_registrasi_dari')) }}"
                        >
                    </label>
                    <label class="filter-control">
                        <span>Sampai</span>
                        <input
                            type="date"
                            name="tgl_registrasi_sampai"
                            value="{{ old('tgl_registrasi_sampai', request('tgl_registrasi_sampai')) }}"
                        >
                    </label>
                </div>
            </fieldset>

            <label class="filter-control filter-referrer">
                <span>Perujuk</span>
                <select name="perujuk">
                    <option value="">Semua perujuk</option>
                    @foreach ($perujukOptions as $perujuk)
                        <option value="{{ $perujuk }}" @selected(old('perujuk', request('perujuk')) === $perujuk)>
                            {{ $perujuk }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="filter-control">
                <span>Jenis Rawat</span>
                <select name="status_lanjut">
                    <option value="">Semua Jenis Rawat</option>
                    @foreach ($statusLanjutOptions as $statusLanjut)
                        <option value="{{ $statusLanjut }}" @selected(old('status_lanjut', request('status_lanjut')) === $statusLanjut)>
                            @if ($statusLanjut === 'Ralan')
                                Rawat Jalan
                            @elseif ($statusLanjut === 'Ranap')
                                Rawat Inap
                            @else
                                {{ $statusLanjut }}
                            @endif
                        </option>
                    @endforeach
                </select>
            </label>
        </div>

        <div class="filter-actions">
            <a class="filter-reset" href="{{ route('reports.referrers') }}">Reset</a>
            <button class="button button-primary filter-submit" type="submit">Terapkan Filter</button>
            <button
                class="button button-primary filter-submit"
                type="submit"
                formaction="{{ route('reports.referrers.pdf') }}"
            >Ekspor PDF</button>
        </div>
    </form>

    <section class="report-table-card">
        <div class="table-card-heading">
            <div>
                <p class="eyebrow">DATA LAPORAN</p>
                <h2>Daftar perujuk pasien</h2>
            </div>
            <span class="table-page-count">{{ $reports->count() }} data di halaman ini</span>
        </div>

        @if ($reports->isNotEmpty())
            <div class="report-table-wrap">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">No. RM Pasien</th>
                            <th scope="col">Nama Pasien</th>
                            <th scope="col">No. RM Registrasi</th>
                            <th scope="col">No. Rawat</th>
                            <th scope="col">Jenis Rawat</th>
                            <th scope="col">Perujuk</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reports as $report)
                            <tr>
                                <td class="table-row-number">{{ ($reports->currentPage() - 1) * $reports->perPage() + $loop->iteration }}</td>
                                <td class="table-mono">{{ $report->no_rkm_medis_pasien }}</td>
                                <td class="table-patient-name">{{ $report->nm_pasien }}</td>
                                <td class="table-mono">{{ $report->no_rkm_medis_registrasi }}</td>
                                <td class="table-mono">{{ $report->no_rawat }}</td>
                                <td class="table-mono">
                                    @if ($report->status_lanjut === 'Ralan')
                                        Rawat Jalan
                                    @elseif ($report->status_lanjut === 'Ranap')
                                        Rawat Inap
                                    @else
                                        {{ $report->status_lanjut }}
                                    @endif
                                </td>
                                <td>{{ $report->perujuk }}</td>
                                <td>
                                    <button
                                        class="table-action"
                                        type="button"
                                        data-copy-value="{{ $report->no_rawat }}"
                                        aria-label="Salin nomor rawat {{ $report->no_rawat }}"
                                    >Salin No. Rawat</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="table-pagination">
                <span>Halaman {{ $reports->currentPage() }}</span>
                <div>
                    @if ($reports->previousPageUrl())
                        <a href="{{ $reports->previousPageUrl() }}">Sebelumnya</a>
                    @endif
                    @if ($reports->nextPageUrl())
                        <a href="{{ $reports->nextPageUrl() }}">Selanjutnya</a>
                    @endif
                </div>
            </div>
        @else
            <div class="table-empty-state">
                <span class="empty-state-icon" aria-hidden="true">LP</span>
                <h2>Belum ada data perujuk</h2>
                <p>Data akan tampil di sini jika cocok pada ketiga tabel sumber.</p>
            </div>
        @endif
    </section>

    <script>
        document.querySelectorAll('[data-copy-value]').forEach((button) => {
            button.addEventListener('click', async () => {
                try {
                    if (!navigator.clipboard) {
                        throw new Error('Clipboard API tidak tersedia.');
                    }

                    await navigator.clipboard.writeText(button.dataset.copyValue);
                    button.textContent = 'Tersalin';
                } catch (error) {
                    button.textContent = 'Gagal menyalin';
                    button.title = 'Izin clipboard tidak tersedia pada browser ini.';
                }
            });
        });
    </script>
@endsection
