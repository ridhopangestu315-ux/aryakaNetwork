<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Voucher;
use App\Services\ActivityLogger;
use App\Services\SiteConfigService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function __construct(private readonly SiteConfigService $siteConfig)
    {
    }

    public function create(Request $request)
    {
        $pakets = $this->siteConfig->getPackages();
        $preselectedPaket = (string) $request->query('paket', old('paket', $pakets->first()?->form_value ?? 'PAKET LITE - 15 Mbps - Rp 150 Ribu / Bulan'));

        return view('pages.daftar', [
            'pakets' => $pakets,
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

        $voucher = Voucher::whereRaw('UPPER(code) = ?', [$code])->first();
        if ($voucher && $voucher->isCurrentlyValid()) {
            return response()->json([
                'ok' => true,
                'code' => $voucher->code,
                'discount' => $voucher->discount,
                'text' => "Voucher {$voucher->code} aktif: {$voucher->discount}",
            ]);
        }

        return response()->json([
            'ok' => false,
            'text' => 'Voucher tidak valid',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'hp' => ['required', 'string', 'max:30'],
            'area' => ['required', 'string', 'max:150'],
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

        $lat = isset($validated['lat']) ? (float) $validated['lat'] : -6.2383;
        $lng = isset($validated['lng']) ? (float) $validated['lng'] : 106.9756;
        $coords = sprintf('%.6f, %.6f', $lat, $lng);
        $googleLinkUrl = sprintf('https://www.google.com/maps?q=%.6f,%.6f&hl=id', $lat, $lng);

        $voucherInput = strtoupper(trim((string) ($validated['voucher'] ?? '')));
        $finalVoucher = '';
        if ($voucherInput !== '') {
            $voucher = Voucher::whereRaw('UPPER(code) = ?', [$voucherInput])->first();
            $finalVoucher = ($voucher && $voucher->isCurrentlyValid()) ? $voucher->code : $voucherInput;
        }

        $storedPaths = [];
        $photoNames = [];
        foreach ($request->file('photos', []) as $idx => $file) {
            $path = $file->store('registrations', 'public');
            $storedPaths[] = $path;
            $photoNames[] = $file->getClientOriginalName() ?: ('Foto ' . ($idx + 1));
        }

        $registration = DB::transaction(function () use ($validated, $finalVoucher, $coords, $googleLinkUrl, $storedPaths, $photoNames) {
            return Registration::create([
                'reg_code' => 'REG-' . now()->timestamp . random_int(10, 99),
                'nama' => trim($validated['nama']),
                'hp' => trim($validated['hp']),
                'area' => trim($validated['area']),
                'paket' => trim($validated['paket']),
                'voucher' => $finalVoucher ?: null,
                'coords' => $coords,
                'map_link' => $googleLinkUrl,
                'alamat' => trim($validated['alamat']),
                'photos' => $storedPaths,
                'photo_names' => $photoNames,
                'status' => 'Baru',
                'waktu' => ActivityLogger::formatNowWib(),
                'registered_at' => now(),
            ]);
        });

        $cfg = $this->siteConfig->getSiteConfig();
        $waTarget = $cfg['contact']['waDaftar'] ?? '6281298130365';
        $fotoSummary = count($photoNames) . ' foto tersimpan (' . implode(', ', $photoNames) . ') - unduh/lihat di Admin';

        $waMessage = implode("\n", [
            'Halo Admin aryaka network, saya mau daftar baru:',
            'Nama: ' . $registration->nama,
            'No HP/WA: ' . $registration->hp,
            'Area: ' . $registration->area,
            'Paket: ' . $registration->paket,
            'Voucher: ' . ($registration->voucher ?: '-'),
            'Alamat: ' . $registration->alamat,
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
