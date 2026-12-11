@extends('layouts.app')

@section('title', 'Laporan Waktu Tunggu Ralan')
@section('page_heading', 'Laporan Waktu Tunggu Ralan')

@section('content')
    <style>
        #waktu-tunggu-ralan-table {
            width: 100% !important;
            min-width: 0 !important;
            table-layout: fixed;
        }

        #waktu-tunggu-ralan-table th,
        #waktu-tunggu-ralan-table td {
            padding: 8px 6px;
            white-space: normal;
            overflow-wrap: anywhere;
            font-size: 11px;
        }

        #waktu-tunggu-ralan-table th:first-child,
        #waktu-tunggu-ralan-table td:first-child {
            width: 34px;
        }

        .report-table-wrap:has(#waktu-tunggu-ralan-table) {
            overflow-x: hidden;
        }
    </style>
    <div class="welcome-banner">
        <div>
            <p class="eyebrow">DASHBOARD ADMINISTRATOR / LAPORAN</p>
            <h1>Laporan Waktu Tunggu Ralan</h1>
            <p>Waktu tunggu dalam menit dihitung dari jam pasien datang sampai jam penanganan dokter.</p>
        </div>
        <div class="welcome-decoration" aria-hidden="true"><span></span><span></span><span></span></div>
    </div>

    <form method="GET" action="{{ route('reports.waktu-tunggu-ralan') }}" class="report-filter-panel" id="waiting-time-filter">
        <div class="filter-panel-heading"><div><p class="eyebrow">Filter Laporan</p></div></div>
        @if ($errors->any())
            <div class="filter-validation-error" role="alert">{{ $errors->first() }}</div>
        @endif
        <div class="report-filter-grid">
            <fieldset class="filter-fieldset">
                <legend>Tanggal Registrasi</legend>
                <div class="filter-date-inputs">
                    <label class="filter-control"><span>Dari</span><input type="date" name="tgl_registrasi_dari" value="{{ old('tgl_registrasi_dari', request('tgl_registrasi_dari')) }}"></label>
                    <label class="filter-control"><span>Sampai</span><input type="date" name="tgl_registrasi_sampai" value="{{ old('tgl_registrasi_sampai', request('tgl_registrasi_sampai')) }}"></label>
                </div>
            </fieldset>
        </div>
        <div class="filter-actions">
            <a class="filter-reset" href="{{ route('reports.waktu-tunggu-ralan') }}">Reset</a>
            <button class="button button-primary filter-submit" type="submit">Terapkan Filter</button>
            <button class="button button-primary filter-submit" type="submit" formaction="{{ route('reports.waktu-tunggu-ralan.pdf') }}">Ekspor PDF</button>
        </div>
    </form>

    <section class="section-block">
        <div class="report-table-card">
            <div class="table-card-heading"><div><p class="eyebrow">DATA LAPORAN</p><h2>Daftar Waktu Tunggu Pasien</h2></div></div>
            <div class="report-table-wrap">
                <table class="report-table display" id="waktu-tunggu-ralan-table">
                    <thead><tr>
                        <th scope="col">No.</th><th scope="col">No. RM</th><th scope="col">Tanggal / Hari</th>
                        <th scope="col">Nama Pasien</th><th scope="col">Jam Poli Dibuka</th><th scope="col">Jam Pasien Datang</th>
                        <th scope="col">Jam Penanganan Dokter</th><th scope="col">Waktu Tunggu / Menit</th>
                        <th scope="col">Nama Dokter</th>
                    </tr></thead>
                </table>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    <script>
        $(function () {
            $('#waktu-tunggu-ralan-table').DataTable({
                language: { search: '', searchPlaceholder: 'Cari data...' },
                layout: { topStart: null, bottom: 'paging', bottomStart: 'info', bottomEnd: null },
                autoWidth: false,
                scrollX: false,
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('reports.waktu-tunggu-ralan') }}',
                    data: function (data) {
                        data.tgl_registrasi_dari = $('input[name="tgl_registrasi_dari"]').val();
                        data.tgl_registrasi_sampai = $('input[name="tgl_registrasi_sampai"]').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'no_rkm_medis', name: 'pasien.no_rkm_medis' },
                    { data: 'tgl_registrasi', name: 'reg_periksa.tgl_registrasi' },
                    { data: 'nm_pasien', name: 'pasien.nm_pasien' },
                    { data: 'jam_mulai', name: 'jam_mulai', defaultContent: '-', orderable: false, searchable: false },
                    { data: 'jam_reg', name: 'reg_periksa.jam_reg', defaultContent: '-' },
                    { data: 'jam_rawat', name: 'pemeriksaan_ralan.jam_rawat', defaultContent: '-' },
                    {
                        data: 'waktu_tunggu_menit',
                        name: 'waktu_tunggu_menit',
                        defaultContent: '-',
                        render: function (data, type) {
                            if (data === null || data === '') {
                                return '-';
                            }

                            return type === 'display' ? `${data} menit` : data;
                        }
                    },
                    { data: 'nm_dokter', name: 'dokter.nm_dokter', defaultContent: '-' }
                ]
            });
        });
    </script>
@endsection
