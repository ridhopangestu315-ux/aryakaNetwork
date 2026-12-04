<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\Layanan;
use App\Models\PaketLayanan;
use App\Models\Pendaftaran;
use App\Models\Pengguna;
use App\Models\Portofolio;
use App\Models\RiwayatChat;
use App\Models\Voucher;
use App\Models\WilayahCakupan;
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

    public function test_seeder_is_idempotent_and_does_not_create_admin_or_fake_registrations(): void
    {
        // Run seeder a second time to verify idempotency
        $this->seed(DatabaseSeeder::class);

        $this->assertEquals(0, Pengguna::count());
        $this->assertEquals(0, Pendaftaran::count());
        $this->assertEquals(3, PaketLayanan::count());
        $this->assertEquals(6, Layanan::count());
        $this->assertEquals(11, WilayahCakupan::count());
        $this->assertEquals(4, Portofolio::count());
        $this->assertEquals(10, Faq::count());
        $this->assertEquals(1, Voucher::count());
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

    public function test_inactive_or_unpublished_records_are_hidden_from_public(): void
    {
        PaketLayanan::where('kode_paket', 'PRO')->update(['status_aktif' => false]);
        Portofolio::where('judul', 'Installation Solutions')->update(['status_publikasi' => false]);
        Faq::where('pertanyaan', 'Berapa biaya pemasangan?')->update(['status_aktif' => false]);
        WilayahCakupan::where('nama_wilayah', 'Jatimulya')->update(['status_aktif' => false]);

        $this->get('/')->assertDontSee('Rp 220 Ribu / Bulan');
        $this->get('/layanan')->assertDontSee('Installation Solutions');
        $this->get('/faq')->assertDontSee('Berapa biaya pemasangan?');
        $this->get('/cek-area?checked=1&area=Jatimulya')->assertSee('Belum Tercover: Jatimulya');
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

    public function test_voucher_check_endpoint_enforces_validity_and_limits(): void
    {
        $this->postJson('/api/voucher/check', ['code' => 'MERDEKA50'])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'code' => 'MERDEKA50']);

        $this->postJson('/api/voucher/check', ['code' => 'TIDAKADA'])
            ->assertStatus(200)
            ->assertJson(['ok' => false]);

        // Over-limit voucher is rejected
        Voucher::create([
            'kode_voucher' => 'HABIS10',
            'deskripsi' => 'Diskon 10 Ribu',
            'batas_penggunaan' => 1,
            'jumlah_penggunaan' => 1,
            'status_label' => 'aktif',
            'status_aktif' => true,
        ]);

        $this->postJson('/api/voucher/check', ['code' => 'HABIS10'])
            ->assertStatus(200)
            ->assertJson(['ok' => false]);
    }

    public function test_registration_form_validation_snapshot_voucher_and_photo_upload(): void
    {
        Storage::fake('public');

        // 1. Validation failure without photos
        $this->post('/daftar', [
            'nama' => 'Siti Rahma',
            'hp' => '08123456789',
            'area' => 'Mustikajaya',
            'paket' => 'PAKET PLUS - 20 Mbps - Rp 165 Ribu / Bulan',
            'alamat' => 'Jl. Mawar No. 5',
        ])->assertSessionHasErrors('photos');

        // 2. Invalid package rejected
        $this->post('/daftar', [
            'nama' => 'Siti Rahma',
            'hp' => '08123456789',
            'area' => 'Mustikajaya',
            'paket' => 'PAKET PALSU - 999 Mbps',
            'alamat' => 'Jl. Mawar No. 5',
            'photos' => [UploadedFile::fake()->image('rumah.jpg', 640, 480)],
        ])->assertSessionHasErrors('paket');

        // 3. Invalid voucher rejected
        $this->post('/daftar', [
            'nama' => 'Siti Rahma',
            'hp' => '08123456789',
            'area' => 'Mustikajaya',
            'paket' => 'PAKET PLUS - 20 Mbps - Rp 165 Ribu / Bulan',
            'voucher' => 'INVALID99',
            'alamat' => 'Jl. Mawar No. 5',
            'photos' => [UploadedFile::fake()->image('rumah.jpg', 640, 480)],
        ])->assertSessionHasErrors('voucher');

        // 4. Valid submission with uploaded image & valid voucher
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
        $this->assertDatabaseHas('pendaftaran', [
            'nama_pelanggan' => 'Siti Rahma',
            'wilayah' => 'Mustikajaya',
            'kode_voucher' => 'MERDEKA50',
            'status_pendaftaran' => 'Baru',
        ]);

        $reg = Pendaftaran::with('paketLayanan')->where('nama_pelanggan', 'Siti Rahma')->first();
        $this->assertNotNull($reg);
        $this->assertNotNull($reg->paketLayanan);
        $this->assertEquals('PAKET PLUS', $reg->paketLayanan->nama_paket);
        $this->assertEquals('165000.00', $reg->harga_paket_snapshot);
        $this->assertStringStartsWith('REG-', $reg->nomor_pendaftaran);
        $this->assertCount(1, $reg->foto_rumah);
        Storage::disk('public')->assertExists($reg->foto_rumah[0]);

        $this->assertEquals(1, Voucher::where('kode_voucher', 'MERDEKA50')->value('jumlah_penggunaan'));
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
        $this->assertDatabaseHas('riwayat_chat', [
            'kanal' => 'CS AI',
            'pesan' => 'Berapa harga paket internet?',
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

    public function test_existing_admin_routes_remain_intact_and_protected(): void
    {
        // Guest is redirected to /admin/login
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertStatus(200)->assertSee('Login Admin aryaka network');

        // Create isolated test-only user (not in DatabaseSeeder)
        $admin = Pengguna::create([
            'nama' => 'Test Admin',
            'nama_pengguna' => 'testadmin',
            'email' => 'testadmin@aryakanetwork.id',
            'kata_sandi' => Hash::make('secret123'),
            'peran' => 'Admin Penuh',
            'admin_utama' => true,
        ]);

        $this->actingAs($admin)->get('/admin')->assertStatus(200);
    }
}
