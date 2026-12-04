<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RegistrationAdminController extends Controller
{
    public function updateStatus(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Baru,Sudah Dihubungi,Sudah Pasang,Batal'],
        ]);

        $registration->update(['status' => $validated['status']]);
        ActivityLogger::record("Mengubah status pendaftar {$registration->nama} menjadi \"{$validated['status']}\"");

        return redirect()
            ->route('admin.index', ['tab' => 'pendaftar'])
            ->with('admin_alert', "Status pendaftar {$registration->nama} diperbarui menjadi {$validated['status']}.");
    }

    public function update(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'hp' => ['required', 'string', 'max:30'],
            'area' => ['required', 'string', 'max:150'],
            'paket' => ['required', 'string', 'max:200'],
            'status' => ['required', 'in:Baru,Sudah Dihubungi,Sudah Pasang,Batal'],
            'alamat' => ['required', 'string', 'max:1000'],
        ]);

        $registration->update($validated);
        ActivityLogger::record("Mengedit data pendaftar {$registration->nama}");

        return redirect()
            ->route('admin.index', ['tab' => 'pendaftar'])
            ->with('admin_alert', "Data pendaftar {$registration->nama} berhasil diperbarui.");
    }

    public function destroy(Registration $registration)
    {
        $nama = $registration->nama;
        foreach ($registration->photos ?? [] as $photo) {
            if (! str_starts_with($photo, 'http') && ! str_starts_with($photo, 'data:')) {
                Storage::disk('public')->delete($photo);
            }
        }
        $registration->delete();
        ActivityLogger::record("Menghapus pendaftar {$nama}");

        return redirect()
            ->route('admin.index', ['tab' => 'pendaftar'])
            ->with('admin_alert', "Pendaftar {$nama} berhasil dihapus.");
    }

    public function exportCsv()
    {
        $registrations = Registration::latest('registered_at')->latest('id')->get();
        ActivityLogger::record('Export data pendaftar ke CSV');

        $filename = 'pendaftar-aryaka-network-' . now('Asia/Jakarta')->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($registrations) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Nama', 'No HP', 'Area', 'Paket', 'Alamat', 'Link Maps', 'Status', 'Waktu']);
            foreach ($registrations as $r) {
                fputcsv($out, [
                    $r->reg_code,
                    $r->nama,
                    $r->hp,
                    $r->area,
                    $r->paket,
                    $r->alamat,
                    $r->map_link ?? '',
                    $r->status,
                    $r->waktu ?? '',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
