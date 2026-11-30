<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_login_page_is_available_without_database_migrations(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke akun Anda')
            ->assertSee('name="id_user"', false)
            ->assertSee('name="password"', false)
            ->assertDontSee('name="login_aes_key"', false);
    }

    public function test_dashboard_redirects_guests_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_dashboard_displays_the_authenticated_user_name(): void
    {
        Schema::dropIfExists('rujuk_masuk');
        Schema::dropIfExists('reg_periksa');
        Schema::dropIfExists('pasien');
        Schema::dropIfExists('pegawai');

        Schema::create('pasien', function (Blueprint $table): void {
            $table->string('no_rkm_medis');
        });
        Schema::create('reg_periksa', function (Blueprint $table): void {
            $table->string('no_rkm_medis');
            $table->string('no_rawat');
            $table->string('status_lanjut');
        });
        Schema::create('rujuk_masuk', function (Blueprint $table): void {
            $table->string('no_rawat');
        });
        Schema::create('pegawai', function (Blueprint $table): void {
            $table->string('nik');
            $table->string('nama');
        });

        DB::table('pasien')->insert([
            ['no_rkm_medis' => 'RM-001'],
            ['no_rkm_medis' => 'RM-002'],
        ]);
        DB::table('reg_periksa')->insert([
            ['no_rkm_medis' => 'RM-001', 'no_rawat' => 'R-001', 'status_lanjut' => 'Ralan'],
            ['no_rkm_medis' => 'RM-001', 'no_rawat' => 'R-002', 'status_lanjut' => 'Ranap'],
            ['no_rkm_medis' => 'RM-002', 'no_rawat' => 'R-003', 'status_lanjut' => 'Ralan'],
        ]);
        DB::table('rujuk_masuk')->insert([
            ['no_rawat' => 'R-001'],
        ]);
        DB::table('pegawai')->insert([
            'nik' => 'NIK-001',
            'nama' => 'Nama Pegawai',
        ]);

        $user = new User;
        $user->setAttribute('id_user', 'example-user');

        $page = $this->withSession(['nik_pegawai' => 'NIK-001'])
            ->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Nama Pegawai')
            ->assertDontSee('example-user')
            ->assertSee('Dashboard Administrator')
            ->assertSee('Total Kunjungan')
            ->assertSee('Rawat Jalan')
            ->assertSee('Rawat Inap')
            ->assertSee('Rujukan BPJS')
            ->assertSee(route('reports.referrers'), false)
            ->assertSee(route('reports.kunjungan-rajal'), false)
            ->assertSee(route('reports.kunjungan-ranap'), false);

        $content = $page->getContent();
        $this->assertSame(1, substr_count($content, '<strong class="dashboard-stat-value">3</strong>'));
        $this->assertSame(1, substr_count($content, '<strong class="dashboard-stat-value">2</strong>'));
        $this->assertSame(2, substr_count($content, '<strong class="dashboard-stat-value">1</strong>'));

        DB::table('pegawai')->where('nik', 'NIK-001')->update(['nama' => 'Nama Pegawai Terbaru']);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Nama Pegawai Terbaru')
            ->assertDontSee('<strong>Nama Pegawai</strong>', false);

        Schema::dropIfExists('rujuk_masuk');
        Schema::dropIfExists('reg_periksa');
        Schema::dropIfExists('pasien');
        Schema::dropIfExists('pegawai');
    }

    public function test_referrer_report_renders_and_filters_joined_data(): void
    {
        Schema::dropIfExists('rujuk_masuk');
        Schema::dropIfExists('reg_periksa');
        Schema::dropIfExists('pasien');

        Schema::create('pasien', function (Blueprint $table): void {
            $table->string('no_rkm_medis');
            $table->string('nm_pasien');
        });

        Schema::create('reg_periksa', function (Blueprint $table): void {
            $table->string('no_rkm_medis');
            $table->string('no_rawat');
            $table->date('tgl_registrasi');
            $table->string('status_lanjut');
        });

        Schema::create('rujuk_masuk', function (Blueprint $table): void {
            $table->string('no_rawat');
            $table->string('perujuk');
            $table->date('tgl_rujuk');
        });

        DB::table('pasien')->insert([
            ['no_rkm_medis' => 'RM-001', 'nm_pasien' => 'Pasien Satu'],
            ['no_rkm_medis' => 'RM-002', 'nm_pasien' => 'Pasien Dua'],
        ]);
        DB::table('reg_periksa')->insert([
            ['no_rkm_medis' => 'RM-002', 'no_rawat' => 'R-002', 'tgl_registrasi' => '2025-02-01', 'status_lanjut' => 'Ranap'],
            ['no_rkm_medis' => 'RM-001', 'no_rawat' => 'R-001', 'tgl_registrasi' => '2025-01-15', 'status_lanjut' => 'Ralan'],
        ]);
        DB::table('rujuk_masuk')->insert([
            ['no_rawat' => 'R-002', 'perujuk' => 'Klinik B', 'tgl_rujuk' => '2025-02-10'],
            ['no_rawat' => 'R-001', 'perujuk' => 'Klinik A', 'tgl_rujuk' => '2025-01-20'],
        ]);

        $user = new User;
        $user->setAttribute('id_user', 'test-user');

        $page = $this->actingAs($user)->get(route('reports.referrers'));
        $content = $page->getContent();

        $page->assertOk()
            ->assertSee('Pasien Satu')
            ->assertSee('Pasien Dua')
            ->assertSee('Klinik A')
            ->assertSee('Klinik B')
            ->assertSee('Tanggal Registrasi')
            ->assertSee('Status Lanjut')
            ->assertSee('Semua perujuk')
            ->assertSee('Semua status lanjut')
            ->assertDontSee('tgl_rujuk_dari')
            ->assertSee(route('reports.referrers.pdf'), false)
            ->assertDontSee('data-ajax-url', false);

        $this->assertSame(8, preg_match_all('/<th\b/', $content));
        $this->assertSame(2, substr_count($content, 'RM-001'));
        $this->assertLessThan(strpos($content, 'R-002</td>'), strpos($content, 'R-001</td>'));

        $this->actingAs($user)
            ->get(route('reports.referrers', [
                'tgl_registrasi_dari' => '2025-01-01',
                'tgl_registrasi_sampai' => '2025-01-31',
            ]))
            ->assertOk()
            ->assertSee('Pasien Satu')
            ->assertDontSee('Pasien Dua');

        $this->actingAs($user)
            ->get(route('reports.referrers', [
                'perujuk' => 'Klinik B',
                'status_lanjut' => 'Ranap',
            ]))
            ->assertOk()
            ->assertSee('Pasien Dua')
            ->assertDontSee('Pasien Satu');

        $this->actingAs($user)
            ->get(route('reports.referrers', ['status_lanjut' => 'Ralan']))
            ->assertOk()
            ->assertSee('Pasien Satu')
            ->assertDontSee('Pasien Dua');

        $this->actingAs($user)
            ->get(route('reports.referrers', [
                'tgl_registrasi_dari' => '2025-02-01',
                'tgl_registrasi_sampai' => '2025-01-31',
            ]))
            ->assertSessionHasErrors('tgl_registrasi_sampai');

        $pdf = $this->actingAs($user)->get(route('reports.referrers.pdf', [
            'tgl_registrasi_dari' => '2025-01-01',
            'tgl_registrasi_sampai' => '2025-01-31',
        ]));

        $pdf->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
        $this->assertStringContainsString(
            'laporan-rujukan-bpjs-20250101-sampai-20250131.pdf',
            $pdf->headers->get('content-disposition')
        );

        $this->actingAs($user)
            ->get(route('reports.referrers.pdf'))
            ->assertSessionHasErrors(['tgl_registrasi_dari', 'tgl_registrasi_sampai']);

        Schema::dropIfExists('rujuk_masuk');
        Schema::dropIfExists('reg_periksa');
        Schema::dropIfExists('pasien');
    }

    public function test_outpatient_visit_report_renders_datatables_and_returns_server_side_data(): void
    {
        Schema::dropIfExists('reg_periksa');
        Schema::dropIfExists('pasien');
        Schema::dropIfExists('poliklinik');
        Schema::dropIfExists('penjab');

        Schema::create('pasien', function (Blueprint $table): void {
            $table->string('no_rkm_medis');
            $table->string('nm_pasien');
        });

        Schema::create('reg_periksa', function (Blueprint $table): void {
            $table->string('no_rkm_medis');
            $table->string('no_rawat');
            $table->date('tgl_registrasi');
            $table->string('kd_pj');
            $table->string('kd_poli');
            $table->string('stts');
            $table->string('stts_daftar');
            $table->string('status_lanjut');
            $table->unsignedInteger('umurdaftar');
            $table->string('sttsumur');
            $table->string('status_poli');
        });

        Schema::create('poliklinik', function (Blueprint $table): void {
            $table->string('kd_poli');
            $table->string('nm_poli');
        });
        Schema::create('penjab', function (Blueprint $table): void {
            $table->string('kd_pj');
            $table->string('png_jawab');
        });

        DB::table('pasien')->insert([
            ['no_rkm_medis' => 'RM-003', 'nm_pasien' => 'Pasien Rawat Jalan'],
            ['no_rkm_medis' => 'RM-005', 'nm_pasien' => 'Pasien Penjamin Lain'],
            ['no_rkm_medis' => 'RM-006', 'nm_pasien' => 'Pasien Tanggal Lain'],
        ]);
        DB::table('poliklinik')->insert([
            'kd_poli' => 'POLI-01',
            'nm_poli' => 'Poli Rawat Jalan',
        ]);
        DB::table('penjab')->insert([
            ['kd_pj' => 'PJ-01', 'png_jawab' => 'BPJS'],
            ['kd_pj' => 'PJ-03', 'png_jawab' => 'Asuransi Lain'],
            ['kd_pj' => 'PJ-04', 'png_jawab' => 'Penjamin Tanpa Kunjungan'],
        ]);
        DB::table('reg_periksa')->insert([
            [
                'no_rkm_medis' => 'RM-003', 'no_rawat' => 'R-003', 'tgl_registrasi' => '2025-03-01',
                'kd_pj' => 'PJ-01', 'kd_poli' => 'POLI-01', 'stts' => 'Sudah', 'stts_daftar' => 'Lama',
                'status_lanjut' => 'Ralan', 'umurdaftar' => 28, 'sttsumur' => 'Th', 'status_poli' => 'Lama',
            ],
            [
                'no_rkm_medis' => 'RM-005', 'no_rawat' => 'R-005', 'tgl_registrasi' => '2025-03-01',
                'kd_pj' => 'PJ-03', 'kd_poli' => 'POLI-01', 'stts' => 'Sudah', 'stts_daftar' => 'Lama',
                'status_lanjut' => 'Ralan', 'umurdaftar' => 32, 'sttsumur' => 'Th', 'status_poli' => 'Lama',
            ],
            [
                'no_rkm_medis' => 'RM-006', 'no_rawat' => 'R-006', 'tgl_registrasi' => '2025-03-02',
                'kd_pj' => 'PJ-01', 'kd_poli' => 'POLI-01', 'stts' => 'Sudah', 'stts_daftar' => 'Lama',
                'status_lanjut' => 'Ralan', 'umurdaftar' => 34, 'sttsumur' => 'Th', 'status_poli' => 'Lama',
            ],
        ]);

        $user = new User;
        $user->setAttribute('id_user', 'test-user');

        $this->actingAs($user)
            ->get(route('reports.kunjungan-rajal'))
            ->assertOk()
            ->assertSee('DASHBOARD ADMINISTRATOR / LAPORAN')
            ->assertSee('Tanggal Registrasi')
            ->assertSee('Semua penjamin')
            ->assertSee('BPJS')
            ->assertSee('Asuransi Lain')
            ->assertDontSee('Penjamin Tanpa Kunjungan')
            ->assertSee(route('reports.kunjungan-rajal.pdf'), false)
            ->assertSee('id="kunjungan-rajal-table"', false)
            ->assertSee('id="patient-detail-modal"', false)
            ->assertSee('data-patient-field="nm_pasien"', false)
            ->assertSee('https://code.jquery.com/jquery-3.7.1.min.js')
            ->assertSee('https://cdn.datatables.net/2.3.4/js/dataTables.min.js');

        $this->actingAs($user)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->getJson(route('reports.kunjungan-rajal'))
            ->assertOk()
            ->assertJsonPath('data.0.nm_pasien', 'Pasien Rawat Jalan')
            ->assertJsonPath('data.0.tgl_registrasi', '01 Mar 2025')
            ->assertJsonPath('data.0.kd_poli', 'Poli Rawat Jalan')
            ->assertJsonPath('data.0.kd_pj', 'BPJS')
            ->assertJsonPath('data.0.status_lanjut', 'Ralan')
            ->assertJsonPath('data.0.status_poli', 'Lama');

        $this->actingAs($user)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->getJson(route('reports.kunjungan-rajal', [
                'tgl_registrasi_dari' => '2025-03-01',
                'tgl_registrasi_sampai' => '2025-03-01',
                'penjamin' => 'BPJS',
            ]))
            ->assertOk()
            ->assertJsonPath('data.0.nm_pasien', 'Pasien Rawat Jalan')
            ->assertJsonCount(1, 'data');

        $pdf = $this->actingAs($user)
            ->get(route('reports.kunjungan-rajal.pdf', [
                'tgl_registrasi_dari' => '2025-03-01',
                'tgl_registrasi_sampai' => '2025-03-01',
                'penjamin' => 'BPJS',
            ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $pdf->getContent());

        DB::table('reg_periksa')->delete();

        $this->actingAs($user)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->getJson(route('reports.kunjungan-rajal'))
            ->assertOk()
            ->assertJsonPath('data', []);

        Schema::dropIfExists('reg_periksa');
        Schema::dropIfExists('pasien');
        Schema::dropIfExists('poliklinik');
        Schema::dropIfExists('penjab');
    }

    public function test_inpatient_visit_report_includes_patient_detail_modal(): void
    {
        Schema::dropIfExists('reg_periksa');
        Schema::dropIfExists('pasien');
        Schema::dropIfExists('poliklinik');
        Schema::dropIfExists('penjab');

        Schema::create('pasien', function (Blueprint $table): void {
            $table->string('no_rkm_medis');
            $table->string('nm_pasien');
        });

        Schema::create('poliklinik', function (Blueprint $table): void {
            $table->string('kd_poli');
            $table->string('nm_poli');
        });
        Schema::create('penjab', function (Blueprint $table): void {
            $table->string('kd_pj');
            $table->string('png_jawab');
        });

        Schema::create('reg_periksa', function (Blueprint $table): void {
            $table->string('no_rkm_medis');
            $table->string('no_rawat');
            $table->date('tgl_registrasi');
            $table->string('kd_pj');
            $table->string('kd_poli');
            $table->string('stts');
            $table->string('stts_daftar');
            $table->string('status_lanjut');
            $table->unsignedInteger('umurdaftar');
            $table->string('sttsumur');
            $table->string('status_poli');
        });

        DB::table('pasien')->insert([
            'no_rkm_medis' => 'RM-004',
            'nm_pasien' => 'Pasien Rawat Inap',
        ]);
        DB::table('poliklinik')->insert([
            'kd_poli' => 'POLI-02',
            'nm_poli' => 'Melati',
        ]);
        DB::table('penjab')->insert([
            'kd_pj' => 'PJ-02',
            'png_jawab' => 'Asuransi',
        ]);
        DB::table('penjab')->insert([
            'kd_pj' => 'PJ-05',
            'png_jawab' => 'Penjamin Tanpa Kunjungan',
        ]);
        DB::table('reg_periksa')->insert([
            'no_rkm_medis' => 'RM-004',
            'no_rawat' => 'R-004',
            'tgl_registrasi' => '2025-03-02',
            'kd_pj' => 'PJ-02',
            'kd_poli' => 'POLI-02',
            'stts' => 'Sudah',
            'stts_daftar' => 'Lama',
            'status_lanjut' => 'Ranap',
            'umurdaftar' => 42,
            'sttsumur' => 'Th',
            'status_poli' => 'Lama',
        ]);

        $user = new User;
        $user->setAttribute('id_user', 'test-user');

        $this->actingAs($user)
            ->get(route('reports.kunjungan-ranap'))
            ->assertOk()
            ->assertSee('Tanggal Registrasi')
            ->assertSee('Semua penjamin')
            ->assertSee('Asuransi')
            ->assertDontSee('Penjamin Tanpa Kunjungan')
            ->assertSee(route('reports.kunjungan-ranap.pdf'), false)
            ->assertSee('id="kunjungan-ranap-table"', false)
            ->assertSee('id="patient-detail-modal"', false)
            ->assertSee("$('#kunjungan-ranap-table').on('click', '.table-action'", false);

        $this->actingAs($user)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->getJson(route('reports.kunjungan-ranap'))
            ->assertOk()
            ->assertJsonPath('data.0.nm_pasien', 'Pasien Rawat Inap')
            ->assertJsonPath('data.0.no_rawat', 'R-004')
            ->assertJsonPath('data.0.kd_poli', 'Melati')
            ->assertJsonPath('data.0.kd_pj', 'Asuransi');

        $this->actingAs($user)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->getJson(route('reports.kunjungan-ranap', [
                'tgl_registrasi_dari' => '2025-03-02',
                'tgl_registrasi_sampai' => '2025-03-02',
                'penjamin' => 'Asuransi',
            ]))
            ->assertOk()
            ->assertJsonPath('data.0.nm_pasien', 'Pasien Rawat Inap')
            ->assertJsonCount(1, 'data');

        $this->actingAs($user)
            ->get(route('reports.kunjungan-ranap.pdf', [
                'tgl_registrasi_dari' => '2025-03-02',
                'tgl_registrasi_sampai' => '2025-03-02',
                'penjamin' => 'Asuransi',
            ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        Schema::dropIfExists('reg_periksa');
        Schema::dropIfExists('pasien');
        Schema::dropIfExists('poliklinik');
        Schema::dropIfExists('penjab');
    }

    public function test_login_requires_id_and_password(): void
    {
        $this->post('/login')->assertSessionHasErrors(['id_user', 'password']);
    }
}
