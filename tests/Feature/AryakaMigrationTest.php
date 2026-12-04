<?php

namespace Tests\Feature;

use App\Models\Registration;
use App\Models\User;
use App\Models\Voucher;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AryakaMigrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_public_pages_render_successfully(): void
    {
        $routes = [
            '/' => 'Internet Fiber Cepat',
            '/tentang-kami' => 'PT Aryaka Lintas Media',
            '/layanan' => 'Dedicated Server Indonesia',
            '/cek-area' => 'Cek Area / Cek Coverage',
            '/cek-perangkat' => 'Cek Speed &amp; Jumlah Perangkat',
            '/speedtest' => 'Speedtest aryaka network',
            '/info' => 'Informasi Lengkap aryaka network',
            '/faq' => 'Pertanyaan Umum Seputar aryaka network',
            '/daftar' => 'Formulir Pendaftaran Pelanggan Baru Aryaka Lintas Media',
        ];

        foreach ($routes as $uri => $expectedText) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee($expectedText, false);
        }
    }

    public function test_unknown_route_returns_custom_404(): void
    {
        $response = $this->get('/halaman-tidak-ada');
        $response->assertStatus(404);
        $response->assertSee('Halaman Tidak Ditemukan');
    }

    public function test_cek_area_handles_empty_covered_and_uncovered(): void
    {
        $this->get('/cek-area?checked=1&area=')
            ->assertStatus(200)
            ->assertSee('Silakan pilih area terlebih dahulu');

        $this->get('/cek-area?checked=1&area=Mustikajaya')
            ->assertStatus(200)
            ->assertSee('Area Tercover: Mustikajaya');

        $this->get('/cek-area?checked=1&area=AreaLainTidakTerdaftar')
            ->assertStatus(200)
            ->assertSee('Belum Tercover: AreaLainTidakTerdaftar');
    }

    public function test_voucher_check_endpoint(): void
    {
        $this->postJson('/api/voucher/check', ['code' => 'MERDEKA50'])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'code' => 'MERDEKA50']);

        $this->postJson('/api/voucher/check', ['code' => 'TIDAKADA'])
            ->assertStatus(200)
            ->assertJson(['ok' => false]);
    }

    public function test_registration_form_validation_and_persistence(): void
    {
        Storage::fake('public');

        // Validation failure without photos
        $this->post('/daftar', [
            'nama' => 'Siti Rahma',
            'hp' => '08123456789',
            'area' => 'Mustikajaya',
            'paket' => 'PAKET PLUS - 20 Mbps - Rp 165 Ribu / Bulan',
            'alamat' => 'Jl. Mawar No. 5',
        ])->assertSessionHasErrors('photos');

        // Valid submission with uploaded image
        $photo = UploadedFile::fake()->image('rumah.jpg', 640, 480);

        $response = $this->post('/daftar', [
            'nama' => 'Siti Rahma',
            'hp' => '08123456789',
            'area' => 'Mustikajaya',
            'paket' => 'PAKET PLUS - 20 Mbps - Rp 165 Ribu / Bulan',
            'voucher' => 'MERDEKA50',
            'lat' => -6.3145,
            'lng' => 107.0185,
            'alamat' => 'Jl. Mawar No. 5, Mustikajaya',
            'photos' => [$photo],
        ]);

        $response->assertRedirect('/daftar');
        $response->assertSessionHas('registration_success', true);
        $this->assertDatabaseHas('registrations', [
            'nama' => 'Siti Rahma',
            'area' => 'Mustikajaya',
            'voucher' => 'MERDEKA50',
            'status' => 'Baru',
        ]);

        $reg = Registration::where('nama', 'Siti Rahma')->first();
        $this->assertCount(1, $reg->photos);
        Storage::disk('public')->assertExists($reg->photos[0]);
    }

    public function test_cs_ai_chat_endpoint_logs_and_replies(): void
    {
        $response = $this->postJson('/api/chat', [
            'question' => 'Berapa harga paket internet?',
        ]);

        $response->assertStatus(200)
            ->assertJson(['ok' => true])
            ->assertJsonStructure(['ok', 'id', 'answer']);

        $this->assertStringContainsString('Rp 150 Ribu', $response->json('answer'));
        $this->assertDatabaseHas('chat_logs', [
            'channel' => 'CS AI',
            'question' => 'Berapa harga paket internet?',
        ]);
    }

    public function test_speedtest_endpoints_work(): void
    {
        $this->get('/api/speedtest/ping')->assertStatus(200)->assertJson(['ok' => true]);
        $dl = $this->get('/api/speedtest/download?size_kb=128');
        $dl->assertStatus(200);
        $this->assertEquals(128 * 1024, strlen($dl->getContent()));

        $this->call('POST', '/api/speedtest/upload', [], [], [], [], str_repeat('A', 2048))
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'received_bytes' => 2048]);
    }

    public function test_admin_auth_and_all_tabs_work(): void
    {
        // Guest is redirected to /admin/login
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertStatus(200)->assertSee('Login Admin aryaka network');

        // Wrong password fails
        $this->post('/admin/login', [
            'login' => 'admin',
            'password' => 'wrongpass',
        ])->assertSessionHasErrors('login');

        // Valid login by username succeeds
        $this->post('/admin/login', [
            'login' => 'admin',
            'password' => 'aryaka123',
        ])->assertRedirect('/admin');

        $tabs = ['dashboard', 'pendaftar', 'chat', 'website', 'promo', 'pengumuman', 'voucher', 'log', 'pengaturan', 'logo'];
        foreach ($tabs as $tab) {
            $this->get('/admin?tab=' . $tab)->assertStatus(200);
        }

        // Export CSV & Backup JSON
        $this->get('/admin/registrations/export')->assertStatus(200);
        $this->get('/admin/backup')->assertStatus(200);

        // Voucher CRUD
        $this->post('/admin/vouchers', [
            'code' => 'PROMO2026',
            'discount' => 'Diskon Rp 25 Ribu',
            'expiry' => '31/12/2026',
            'status' => 'aktif',
        ])->assertRedirect('/admin?tab=voucher');

        $voucher = Voucher::where('code', 'PROMO2026')->first();
        $this->assertNotNull($voucher);

        $this->patch('/admin/vouchers/' . $voucher->id . '/toggle')->assertRedirect();
        $this->assertEquals('nonaktif', $voucher->fresh()->status);

        $this->delete('/admin/vouchers/' . $voucher->id)->assertRedirect();
        $this->assertDatabaseMissing('vouchers', ['code' => 'PROMO2026']);
    }

    public function test_limited_staff_cannot_access_full_admin_mutations(): void
    {
        $staff = User::create([
            'name' => 'Staff View',
            'email' => 'staff@aryakanetwork.id',
            'password' => Hash::make('secret123'),
            'role' => 'Hanya Lihat Pendaftar',
            'is_primary_admin' => false,
        ]);

        $this->actingAs($staff)->get('/admin?tab=pendaftar')->assertStatus(200);
        $this->actingAs($staff)->post('/admin/vouchers', [
            'code' => 'BLOCKED',
            'discount' => 'Test',
            'status' => 'aktif',
        ])->assertStatus(403);
    }
}
