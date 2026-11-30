@extends('layouts.app')

@section('title', 'Laporan Kunjungan Rawat Jalan')
@section('page_heading', 'Laporan Kunjungan Rawat Jalan')

@section('content')
    <div class="welcome-banner">
        <div>
            <p class="eyebrow">DASHBOARD ADMINISTRATOR / LAPORAN</p>
            <h1>Laporan Kunjungan Rawat Jalan</h1>
            <p>Data kunjungan pasien untuk kebutuhan administrasi dan pemantauan.</p>
        </div>
        <div class="welcome-decoration" aria-hidden="true">
            <span></span><span></span><span></span>
        </div>
    </div>

    <form method="GET" action="{{ route('reports.kunjungan-rajal') }}" class="report-filter-panel">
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
                        <input type="date" name="tgl_registrasi_dari" value="{{ old('tgl_registrasi_dari', request('tgl_registrasi_dari')) }}">
                    </label>
                    <label class="filter-control">
                        <span>Sampai</span>
                        <input type="date" name="tgl_registrasi_sampai" value="{{ old('tgl_registrasi_sampai', request('tgl_registrasi_sampai')) }}">
                    </label>
                </div>
            </fieldset>

            <label class="filter-control">
                <span>Penjamin</span>
                <select name="penjamin">
                    <option value="">Semua penjamin</option>
                    @foreach ($penjaminOptions as $penjamin)
                        <option value="{{ $penjamin }}" @selected(old('penjamin', request('penjamin')) === $penjamin)>
                            {{ $penjamin }}
                        </option>
                    @endforeach
                </select>
            </label>
        </div>

        <div class="filter-actions">
            <a class="filter-reset" href="{{ route('reports.kunjungan-rajal') }}">Reset</a>
            <button class="button button-primary filter-submit" type="submit">Terapkan Filter</button>
            <button class="button button-primary filter-submit" type="submit" formaction="{{ route('reports.kunjungan-rajal.pdf') }}">
                Ekspor PDF
            </button>
        </div>
    </form>

    <section class="section-block">
        <div class="report-table-card">
            <div class="table-card-heading">
                <div>
                    <p class="eyebrow">DATA LAPORAN</p>
                    <h2>Daftar Kunjungan Pasien Rawat Jalan</h2>
                </div>
                {{-- <span class="table-page-count">{{ $kunjungan_rajal->count() }} data di halaman ini</span> --}}
            </div>

            <div class="report-table-wrap">
                <table class="report-table display" id="kunjungan-rajal-table">
                    <thead>
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">Tgl Registrasi</th>
                            <th scope="col">No. RM Pasien</th>
                            <th scope="col">Nama Pasien</th>
                            <th scope="col">Poli</th>
                            <th scope="col">Status Daftar</th>
                            <th scope="col">Status Poli</th>
                            <th scope="col">Penjamin</th>
                            <th scope="col">Umur</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </section>
    @include('reports.modal-kunjungan-rajal')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            const visitTable = $('#kunjungan-rajal-table').DataTable({
                language: {
                    search: "", // Removes the "Search:" label
                    searchPlaceholder: "Cari data...", // Adds placeholder text
                    paginate: {
                        first: '«',
                        previous: '‹ Prev',
                        next: 'Next ›',
                        last: '»'
                    }
                },
                layout: {
                    topStart: null,
                    bottom: 'paging',
                    bottomStart: 'info',
                    bottomEnd: null
                },
                searching:false,
                pagingType: 'full_numbers',
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('reports.kunjungan-rajal') }}',
                    data: function(request) {
                        request.tgl_registrasi_dari = $('input[name="tgl_registrasi_dari"]').val();
                        request.tgl_registrasi_sampai = $('input[name="tgl_registrasi_sampai"]').val();
                        request.penjamin = $('select[name="penjamin"]').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'tgl_registrasi', name: 'tgl_registrasi' },
                    { data: 'no_rkm_medis_pasien', name: 'no_rkm_medis_pasien' },
                    { data: 'nm_pasien', name: 'nm_pasien' },
                    { data: 'kd_poli', name: 'kd_poli' },
                    { data: 'stts_daftar', name: 'stts_daftar' },
                    { data: 'status_poli', name: 'status_poli' },
                    { data: 'kd_pj', name: 'kd_pj' },
                    {
                        data: 'umurdaftar',
                        name: 'umurdaftar',
                        render: function(data, type, row) {
                            return data + ' ' + row.sttsumur;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function() {
                            return '<button class="table-action" type="button" aria-label="Tampilkan detail pasien">Tampilkan</button>';
                        }
                    }
                ]
            });

            const patientModal = document.querySelector('#patient-detail-modal');

            $('#kunjungan-rajal-table').on('click', '.table-action', function() {
                const patient = visitTable.row($(this).closest('tr')).data();

                if (!patient) {
                    throw new Error('Data pasien untuk baris ini tidak ditemukan.');
                }

                const details = {
                    no_rkm_medis_pasien: patient.no_rkm_medis_pasien,
                    nm_pasien: patient.nm_pasien,
                    no_rawat: patient.no_rawat,
                    tgl_registrasi: patient.tgl_registrasi,
                    kd_poli: patient.kd_poli,
                    stts: patient.stts,
                    stts_daftar: patient.stts_daftar,
                    status_lanjut: patient.status_lanjut,
                    status_poli: patient.status_poli,
                    umur: `${patient.umurdaftar} ${patient.sttsumur}`,
                };

                Object.entries(details).forEach(([field, value]) => {
                    const target = patientModal.querySelector(`[data-patient-field="${field}"]`);
                    target.textContent = value === null || value === undefined || value === ''
                        ? '-'
                        : String(value);
                });

                patientModal.showModal();
            });

            patientModal.querySelector('.patient-modal-close').addEventListener('click', () => {
                patientModal.close();
            });

            patientModal.addEventListener('click', (event) => {
                if (event.target === patientModal) {
                    patientModal.close();
                }
            });
        });
    </script>
@endsection
