<?php

namespace App\Http\Controllers;

use App\Models\PaketLayanan;
use App\Models\Pendaftaran;
use App\Models\Voucher;
use App\Services\ActivityLogger;
use App\Services\SiteConfigService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    public function __construct(private readonly SiteConfigService $siteConfig)
    {
    }

    public function create(Request $request)
    {
        $pakets = $this->siteConfig->getPackages();
        $areas = $this->siteConfig->getAreas();
        $preselectedPaket = (string) $request->query('paket', old('paket', $pakets->first()?->nilai_formulir ?? 'PAKET LITE - 15 Mbps - Rp 150 Ribu / Bulan'));

        return view('pages.daftar', [
            'pakets' => $pakets,
            'areas' => $areas,
            'preselectedPaket' => $preselectedPaket,
        ]);
    }

    public function checkVoucher(Request $request)
    {
        $code = strtoupper(trim((string) $request->input('code', '')));
        if ($code === '') {
            return response()->json([
                'ok' => false,
                'text' => 'Voucher tidak valid',
            ]);
        }

        $voucher = Voucher::whereRaw('UPPER(kode_voucher) = ?', [$code])->first();
        if ($voucher && $voucher->isCurrentlyValid()) {
            return response()->json([
                'ok' => true,
                'code' => $voucher->kode_voucher,
                'discount' => $voucher->deskripsi,
                'text' => "Voucher {$voucher->kode_voucher} aktif: {$voucher->deskripsi}",
            ]);
        }

        return response()->json([
            'ok' => false,
            'text' => 'Voucher tidak valid atau sudah tidak berlaku',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'hp' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'area' => ['required', 'string', 'max:150'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'kelurahan' => ['nullable', 'string', 'max:100'],
            'catatan_pemasangan' => ['nullable', 'string', 'max:500'],
            'paket' => ['required', 'string', 'max:200'],
            'voucher' => ['nullable', 'string', 'max:50'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'alamat' => ['required', 'string', 'max:1000'],
            'photos' => ['required', 'array', 'min:1', 'max:3'],
            'photos.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'nama.required' => 'Nama Lengkap wajib diisi.',
            'hp.required' => 'No HP / WhatsApp wajib diisi.',
            'area.required' => 'Area wajib diisi.',
            'paket.required' => 'Paket wajib dipilih.',
            'alamat.required' => 'Alamat Lengkap wajib diisi.',
            'photos.required' => 'Wajib mengunggah minimal 1 dan maksimal 3 foto depan rumah.',
            'photos.min' => 'Wajib mengunggah minimal 1 foto depan rumah.',
            'photos.max' => 'Maksimal 3 foto depan rumah.',
            'photos.*.image' => 'File yang diunggah harus berupa gambar.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 5 MB.',
        ]);

        // Validasi paket aktif di database
        $paketLabel = trim($validated['paket']);
        $matchedPaket = PaketLayanan::where('status_aktif', true)
            ->where('nilai_formulir', $paketLabel)
            ->first();

        if (! $matchedPaket) {
            throw ValidationException::withMessages([
                'paket' => 'Paket yang dipilih tidak valid atau sudah tidak aktif.',
            ]);
        }

        // Validasi voucher jika diisi (masa berlaku & batas penggunaan)
        $voucherInput = strtoupper(trim((string) ($validated['voucher'] ?? '')));
        $validVoucher = null;
        if ($voucherInput !== '') {
            $voucher = Voucher::whereRaw('UPPER(kode_voucher) = ?', [$voucherInput])->first();
            if (! $voucher || ! $voucher->isCurrentlyValid()) {
                throw ValidationException::withMessages([
                    'voucher' => 'Kode voucher tidak valid, sudah kadaluarsa, atau telah mencapai batas penggunaan.',
                ]);
            }
            $validVoucher = $voucher;
        }

        $lat = isset($validated['lat']) ? (float) $validated['lat'] : -6.2383;
        $lng = isset($validated['lng']) ? (float) $validated['lng'] : 106.9756;
        $coords = sprintf('%.6f, %.6f', $lat, $lng);
        $googleLinkUrl = sprintf('https://www.google.com/maps?q=%.6f,%.6f&hl=id', $lat, $lng);

        $storedPaths = [];
        $photoNames = [];
        foreach ($request->file('photos', []) as $idx => $file) {
            $path = $file->store('registrations', 'public');
            $storedPaths[] = $path;
            $photoNames[] = $file->getClientOriginalName() ?: ('Foto ' . ($idx + 1));
        }

        $pendaftaran = DB::transaction(function () use ($validated, $matchedPaket, $paketLabel, $validVoucher, $coords, $lat, $lng, $googleLinkUrl, $storedPaths, $photoNames) {
            if ($validVoucher) {
                $validVoucher->increment('jumlah_penggunaan');
            }

            do {
                $nomor = 'REG-' . now('Asia/Jakarta')->format('Ymd') . '-' . strtoupper(Str::random(6));
            } while (Pendaftaran::where('nomor_pendaftaran', $nomor)->exists());

            return Pendaftaran::create([
                'nomor_pendaftaran' => $nomor,
                'nama_pelanggan' => trim($validated['nama']),
                'email' => filled($validated['email'] ?? null) ? trim($validated['email']) : null,
                'nomor_telepon' => trim($validated['hp']),
                'paket_layanan_id' => $matchedPaket->id,
                'wilayah' => trim($validated['area']),
                'kecamatan' => filled($validated['kecamatan'] ?? null) ? trim($validated['kecamatan']) : trim($validated['area']),
                'kelurahan' => filled($validated['kelurahan'] ?? null) ? trim($validated['kelurahan']) : null,
                'catatan_pemasangan' => filled($validated['catatan_pemasangan'] ?? null) ? trim($validated['catatan_pemasangan']) : null,
                'paket_label' => $paketLabel,
                'harga_paket_snapshot' => $matchedPaket->harga_bulanan,
                'kode_voucher' => $validVoucher?->kode_voucher,
                'koordinat' => $coords,
                'latitude' => $lat,
                'longitude' => $lng,
                'tautan_peta' => $googleLinkUrl,
                'alamat_pemasangan' => trim($validated['alamat']),
                'foto_rumah' => $storedPaths,
                'nama_foto' => $photoNames,
                'status_pendaftaran' => 'Baru',
                'waktu_label' => ActivityLogger::formatNowWib(),
                'terdaftar_pada' => now(),
            ]);
        });

        $cfg = $this->siteConfig->getSiteConfig();
        $waTarget = $cfg['contact']['waDaftar'] ?? '6281298130365';
        $fotoSummary = count($photoNames) . ' foto tersimpan (' . implode(', ', $photoNames) . ') - unduh/lihat di Admin';

        $waMessage = implode("\n", [
            'Halo Admin aryaka network, saya mau daftar baru:',
            'No. Pendaftaran: ' . $pendaftaran->nomor_pendaftaran,
            'Nama: ' . $pendaftaran->nama_pelanggan,
            'No HP/WA: ' . $pendaftaran->nomor_telepon,
            'Area: ' . $pendaftaran->wilayah,
            'Paket: ' . $pendaftaran->paket_label,
            'Voucher: ' . ($pendaftaran->kode_voucher ?: '-'),
            'Alamat: ' . $pendaftaran->alamat_pemasangan,
            'Link Maps: ' . $googleLinkUrl,
            'Foto: ' . $fotoSummary,
        ]);

        $waHref = 'https://wa.me/' . rawurlencode($waTarget) . '?text=' . rawurlencode($waMessage);

        return redirect()
            ->route('daftar')
            ->with('registration_success', true)
            ->with('submitted_wa_href', $waHref);
    }
}
