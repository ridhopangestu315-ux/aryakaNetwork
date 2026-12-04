<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaketLayanan;
use App\Models\Pendaftaran;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RegistrationAdminController extends Controller
{
    public function updateStatus(Request $request, Pendaftaran $pendaftaran)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Baru,Menunggu,Diproses,Disetujui,Revisi,Ditolak,Sudah Dihubungi,Sudah Pasang,Batal'],
            'return_tab' => ['nullable', 'in:dashboard,pendaftar'],
        ]);

        $pendaftaran->update([
            'status_pendaftaran' => $validated['status'],
            'ditinjau_oleh' => Auth::id(),
            'ditinjau_pada' => now(),
        ]);
        ActivityLogger::record("Mengubah status pendaftar {$pendaftaran->nama_pelanggan} menjadi \"{$validated['status']}\"", null, 'pendaftaran');

        $returnTab = $validated['return_tab'] ?? 'pendaftar';

        return redirect()
            ->route('admin.index', ['tab' => $returnTab, 'detail' => $pendaftaran->id])
            ->with('admin_alert', "Status pendaftar {$pendaftaran->nama_pelanggan} diperbarui menjadi {$validated['status']}.");
    }

    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'hp' => ['required', 'string', 'max:30'],
            'area' => ['required', 'string', 'max:150'],
            'paket' => ['required', 'string', 'max:200'],
            'status' => ['required', 'in:Baru,Menunggu,Diproses,Disetujui,Revisi,Ditolak,Sudah Dihubungi,Sudah Pasang,Batal'],
            'alamat' => ['required', 'string', 'max:1000'],
        ]);

        $matchedPaket = PaketLayanan::where('nilai_formulir', $validated['paket'])->first();

        $pendaftaran->update([
            'nama_pelanggan' => trim($validated['nama']),
            'nomor_telepon' => trim($validated['hp']),
            'wilayah' => trim($validated['area']),
            'paket_label' => trim($validated['paket']),
            'paket_layanan_id' => $matchedPaket?->id ?? $pendaftaran->paket_layanan_id,
            'status_pendaftaran' => $validated['status'],
            'alamat_pemasangan' => trim($validated['alamat']),
            'ditinjau_oleh' => Auth::id(),
            'ditinjau_pada' => now(),
        ]);
        ActivityLogger::record("Mengedit data pendaftar {$pendaftaran->nama_pelanggan}", null, 'pendaftaran');

        return redirect()
            ->route('admin.index', ['tab' => 'pendaftar'])
            ->with('admin_alert', "Data pendaftar {$pendaftaran->nama_pelanggan} berhasil diperbarui.");
    }

    public function destroy(Pendaftaran $pendaftaran)
    {
        $nama = $pendaftaran->nama_pelanggan;
        foreach ($pendaftaran->foto_rumah ?? [] as $photo) {
            if (! str_starts_with($photo, 'http') && ! str_starts_with($photo, 'data:')) {
                Storage::disk('public')->delete($photo);
            }
        }
        $pendaftaran->delete();
        ActivityLogger::record("Menghapus pendaftar {$nama}", null, 'pendaftaran');

        return redirect()
            ->route('admin.index', ['tab' => 'pendaftar'])
            ->with('admin_alert', "Pendaftar {$nama} berhasil dihapus.");
    }

    public function exportCsv()
    {
        $registrations = Pendaftaran::latest('terdaftar_pada')->latest('id')->get();
        ActivityLogger::record('Export data pendaftar ke CSV', null, 'export');

        $filename = 'pendaftar-aryaka-network-' . now('Asia/Jakarta')->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($registrations) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Nomor Pendaftaran', 'Nama Pelanggan', 'Nomor Telepon', 'Wilayah', 'Paket', 'Alamat Pemasangan', 'Tautan Peta', 'Status', 'Waktu']);
            foreach ($registrations as $r) {
                fputcsv($out, [
                    $r->nomor_pendaftaran,
                    $r->nama_pelanggan,
                    $r->nomor_telepon,
                    $r->wilayah,
                    $r->paket_label,
                    $r->alamat_pemasangan,
                    $r->tautan_peta ?? '',
                    $r->status_pendaftaran,
                    $r->waktu_label ?? '',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
