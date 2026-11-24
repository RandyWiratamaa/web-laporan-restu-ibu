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

    public function test_dashboard_displays_the_authenticated_user_id(): void
    {
        $user = new User;
        $user->setAttribute('id_user', 'example-user');

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('example-user');
    }

    public function test_referrer_report_renders_joined_data_in_a_seven_column_table(): void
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
            ['no_rkm_medis' => 'RM-002', 'no_rawat' => 'R-002', 'tgl_registrasi' => '2025-02-01'],
            ['no_rkm_medis' => 'RM-001', 'no_rawat' => 'R-001', 'tgl_registrasi' => '2025-01-15'],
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
            ->assertSee('Tanggal Rujukan')
            ->assertSee('Semua perujuk')
            ->assertDontSee('data-ajax-url', false);

        $this->assertSame(7, preg_match_all('/<th\b/', $content));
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
                'tgl_rujuk_dari' => '2025-02-01',
                'tgl_rujuk_sampai' => '2025-02-28',
                'perujuk' => 'Klinik B',
            ]))
            ->assertOk()
            ->assertSee('Pasien Dua')
            ->assertDontSee('Pasien Satu');

        $this->actingAs($user)
            ->get(route('reports.referrers', [
                'tgl_registrasi_dari' => '2025-02-01',
                'tgl_registrasi_sampai' => '2025-01-31',
            ]))
            ->assertSessionHasErrors('tgl_registrasi_sampai');

        Schema::dropIfExists('rujuk_masuk');
        Schema::dropIfExists('reg_periksa');
        Schema::dropIfExists('pasien');
    }

    public function test_login_requires_id_and_password(): void
    {
        $this->post('/login')->assertSessionHasErrors(['id_user', 'password']);
    }
}
