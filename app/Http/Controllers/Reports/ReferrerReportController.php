<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class ReferrerReportController extends Controller
{
    public function index(Request $request): View
    {
        $registrationEndRules = ['nullable', 'date_format:Y-m-d'];
        if ($request->filled('tgl_registrasi_dari')) {
            $registrationEndRules[] = 'after_or_equal:tgl_registrasi_dari';
        }

        $referralEndRules = ['nullable', 'date_format:Y-m-d'];
        if ($request->filled('tgl_rujuk_dari')) {
            $referralEndRules[] = 'after_or_equal:tgl_rujuk_dari';
        }

        $filters = $request->validate([
            'tgl_registrasi_dari' => ['nullable', 'date_format:Y-m-d'],
            'tgl_registrasi_sampai' => $registrationEndRules,
            'tgl_rujuk_dari' => ['nullable', 'date_format:Y-m-d'],
            'tgl_rujuk_sampai' => $referralEndRules,
            'perujuk' => ['nullable', 'string', 'max:255'],
        ]);

        $reports = DB::table('pasien')
            ->join('reg_periksa', 'pasien.no_rkm_medis', '=', 'reg_periksa.no_rkm_medis')
            ->join('rujuk_masuk', 'reg_periksa.no_rawat', '=', 'rujuk_masuk.no_rawat')
            ->select([
                'pasien.no_rkm_medis as no_rkm_medis_pasien',
                'pasien.nm_pasien',
                'reg_periksa.no_rkm_medis as no_rkm_medis_registrasi',
                'reg_periksa.no_rawat',
                'rujuk_masuk.perujuk',
            ]);

        if (isset($filters['perujuk']) && $filters['perujuk'] !== '') {
            $reports->where('rujuk_masuk.perujuk', $filters['perujuk']);
        }

        $this->applyDateRange(
            $reports,
            'reg_periksa.tgl_registrasi',
            $filters['tgl_registrasi_dari'] ?? null,
            $filters['tgl_registrasi_sampai'] ?? null
        );
        $this->applyDateRange(
            $reports,
            'rujuk_masuk.tgl_rujuk',
            $filters['tgl_rujuk_dari'] ?? null,
            $filters['tgl_rujuk_sampai'] ?? null
        );

        $reports = $reports
            ->orderBy('rujuk_masuk.no_rawat')
            ->simplePaginate(20)
            ->withQueryString();

        $perujukOptions = DB::table('rujuk_masuk')
            ->whereNotNull('perujuk')
            ->where('perujuk', '<>', '')
            ->distinct()
            ->orderBy('perujuk')
            ->pluck('perujuk');

        return view('reports.referrers', compact('reports', 'perujukOptions'));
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
}
