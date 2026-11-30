<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ReferrerReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedReferrerFilters($request);
        $reports = $this->buildReferrerQuery($filters)
            ->orderBy('rujuk_masuk.no_rawat')
            ->simplePaginate(20)
            ->withQueryString();

        $perujukOptions = DB::table('rujuk_masuk')
            ->whereNotNull('perujuk')
            ->where('perujuk', '<>', '')
            ->distinct()
            ->orderBy('perujuk')
            ->pluck('perujuk');

        $statusLanjutOptions = DB::table('reg_periksa')
            ->whereNotNull('status_lanjut')
            ->where('status_lanjut', '<>', '')
            ->distinct()
            ->orderBy('status_lanjut')
            ->pluck('status_lanjut');

        return view('reports.referrers', compact('reports', 'perujukOptions', 'statusLanjutOptions'));
    }

    public function exportPdf(Request $request): Response
    {
        $filters = $this->validatedReferrerFilters($request, true);
        $reports = $this->buildReferrerQuery($filters)
            ->orderBy('rujuk_masuk.no_rawat')
            ->get();

        $range = [
            'from' => Carbon::parse($filters['tgl_registrasi_dari'])->format('d M Y'),
            'through' => Carbon::parse($filters['tgl_registrasi_sampai'])->format('d M Y'),
        ];
        $filename = sprintf(
            'laporan-rujukan-bpjs-%s-sampai-%s.pdf',
            Carbon::parse($filters['tgl_registrasi_dari'])->format('Ymd'),
            Carbon::parse($filters['tgl_registrasi_sampai'])->format('Ymd')
        );

        return Pdf::loadView('reports.referrers-pdf', compact('reports', 'filters', 'range'))
            ->setPaper('a4', 'landscape')
            ->download($filename);
    }

    private function validatedReferrerFilters(Request $request, bool $requireRegistrationRange = false): array
    {
        $rangeRule = $requireRegistrationRange ? 'required' : 'nullable';
        $registrationEndRules = [$rangeRule, 'date_format:Y-m-d'];
        if ($request->filled('tgl_registrasi_dari')) {
            $registrationEndRules[] = 'after_or_equal:tgl_registrasi_dari';
        }

        return $request->validate([
            'tgl_registrasi_dari' => [$rangeRule, 'date_format:Y-m-d'],
            'tgl_registrasi_sampai' => $registrationEndRules,
            'perujuk' => ['nullable', 'string', 'max:255'],
            'status_lanjut' => ['nullable', 'string', 'max:20'],
        ]);
    }

    private function buildReferrerQuery(array $filters): Builder
    {
        $reports = DB::table('pasien')
            ->join('reg_periksa', 'pasien.no_rkm_medis', '=', 'reg_periksa.no_rkm_medis')
            ->join('rujuk_masuk', 'reg_periksa.no_rawat', '=', 'rujuk_masuk.no_rawat')
            ->select([
                'pasien.no_rkm_medis as no_rkm_medis_pasien',
                'pasien.nm_pasien',
                'reg_periksa.no_rkm_medis as no_rkm_medis_registrasi',
                'reg_periksa.no_rawat',
                'reg_periksa.tgl_registrasi',
                'reg_periksa.status_lanjut',
                'rujuk_masuk.perujuk',
            ])
            ->where('rujuk_masuk.perujuk', '<>', 'RSIA RESTU IBU Padang - KOTA PADANG')
            ->where('rujuk_masuk.perujuk', '<>', '-');

        if (isset($filters['perujuk']) && $filters['perujuk'] !== '') {
            $reports->where('rujuk_masuk.perujuk', $filters['perujuk']);
        }

        if (isset($filters['status_lanjut']) && $filters['status_lanjut'] !== '') {
            $reports->where('reg_periksa.status_lanjut', $filters['status_lanjut']);
        }

        $this->applyDateRange(
            $reports,
            'reg_periksa.tgl_registrasi',
            $filters['tgl_registrasi_dari'] ?? null,
            $filters['tgl_registrasi_sampai'] ?? null
        );

        return $reports;
    }

    private function applyDateRange(Builder $query, string $column, ?string $from, ?string $through): void
    {
        if ($from !== null) {
            $query->where($column, '>=', $from);
        }

        if ($through !== null) {
            $query->where($column, '<', Carbon::parse($through)->addDay()->toDateString());
        }
    }

    public function kunjungan_rajal(Request $request): View|JsonResponse
    {
        $filters = $this->validatedKunjunganFilters($request);

        if ($request->ajax()) {
            $kunjungan_rajal = $this->buildKunjunganQuery('Ralan', $filters);

            return DataTables::of($kunjungan_rajal)
                ->addIndexColumn()
                ->editColumn('tgl_registrasi', function ($row) {
                    return Carbon::parse($row->tgl_registrasi)->format('d M Y');
                })
                ->addColumn('action', function ($row) {
                    return '<a href="#" class="btn btn-sm btn-primary">View</a>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $penjaminOptions = $this->kunjunganPenjaminOptions('Ralan');

        return view('reports.kunjungan-rajal', compact('penjaminOptions'));
    }

    public function kunjungan_ranap(Request $request): View|JsonResponse
    {
        $filters = $this->validatedKunjunganFilters($request);

        if ($request->ajax()) {
            $kunjungan_ranap = $this->buildKunjunganQuery('Ranap', $filters);

            return DataTables::of($kunjungan_ranap)
                ->addIndexColumn()
                ->editColumn('tgl_registrasi', function ($row) {
                    return Carbon::parse($row->tgl_registrasi)->format('d M Y');
                })
                ->addColumn('action', function ($row) {
                    return '<a href="#" class="btn btn-sm btn-primary">View</a>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $penjaminOptions = $this->kunjunganPenjaminOptions('Ranap');

        return view('reports.kunjungan-ranap', compact('penjaminOptions'));
    }

    public function exportKunjunganRajalPdf(Request $request): Response
    {
        return $this->exportKunjunganPdf($request, 'Ralan');
    }

    public function exportKunjunganRanapPdf(Request $request): Response
    {
        return $this->exportKunjunganPdf($request, 'Ranap');
    }

    private function validatedKunjunganFilters(Request $request): array
    {
        return $request->validate([
            'tgl_registrasi_dari' => ['nullable', 'date_format:Y-m-d'],
            'tgl_registrasi_sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:tgl_registrasi_dari'],
            'penjamin' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function kunjunganPenjaminOptions(string $statusLanjut)
    {
        return DB::table('penjab')
            ->join('reg_periksa', 'penjab.kd_pj', '=', 'reg_periksa.kd_pj')
            ->where('reg_periksa.status_lanjut', $statusLanjut)
            ->whereNotNull('png_jawab')
            ->where('png_jawab', '<>', '')
            ->distinct()
            ->orderBy('png_jawab')
            ->pluck('png_jawab');
    }

    private function buildKunjunganQuery(string $statusLanjut, array $filters): Builder
    {
        $query = DB::table('reg_periksa')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('poliklinik', 'reg_periksa.kd_poli', '=', 'poliklinik.kd_poli')
            ->join('penjab', 'reg_periksa.kd_pj', '=', 'penjab.kd_pj')
            ->select([
                'reg_periksa.no_rawat',
                'reg_periksa.tgl_registrasi',
                'pasien.no_rkm_medis as no_rkm_medis_pasien',
                'pasien.nm_pasien',
                'poliklinik.nm_poli as kd_poli',
                'reg_periksa.stts',
                'reg_periksa.stts_daftar',
                'reg_periksa.status_lanjut',
                'reg_periksa.umurdaftar',
                'reg_periksa.sttsumur',
                'reg_periksa.status_poli',
                'penjab.png_jawab as kd_pj',
            ])
            ->where('reg_periksa.status_lanjut', $statusLanjut);

        if (! empty($filters['penjamin'])) {
            $query->where('penjab.png_jawab', $filters['penjamin']);
        }

        $this->applyDateRange(
            $query,
            'reg_periksa.tgl_registrasi',
            $filters['tgl_registrasi_dari'] ?? null,
            $filters['tgl_registrasi_sampai'] ?? null
        );

        return $query;
    }

    private function exportKunjunganPdf(Request $request, string $statusLanjut): Response
    {
        $filters = $this->validatedKunjunganFilters($request);
        $reports = $this->buildKunjunganQuery($statusLanjut, $filters)
            ->orderBy('reg_periksa.tgl_registrasi')
            ->orderBy('reg_periksa.no_rawat')
            ->get();
        $range = [
            'from' => ! empty($filters['tgl_registrasi_dari'])
                ? Carbon::parse($filters['tgl_registrasi_dari'])->format('d M Y')
                : null,
            'through' => ! empty($filters['tgl_registrasi_sampai'])
                ? Carbon::parse($filters['tgl_registrasi_sampai'])->format('d M Y')
                : null,
        ];
        $jenisRawat = $statusLanjut === 'Ralan' ? 'Rawat Jalan' : 'Rawat Inap';
        $filename = sprintf(
            'laporan-kunjungan-%s.pdf',
            $statusLanjut === 'Ralan' ? 'rajal' : 'ranap'
        );

        return Pdf::loadView('reports.kunjungan-pdf', compact('reports', 'filters', 'range', 'jenisRawat'))
            ->setPaper('a4', 'landscape')
            ->download($filename);
    }
}
