<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\PengaturanSitus;
use App\Models\Pengguna;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AccountAdminController extends Controller
{
    public function updatePrimary(Request $request)
    {
        /** @var Pengguna $user */
        $user = Auth::user();

        $validated = $request->validate([
            'email' => ['required', 'string', 'max:150'],
            'old_password' => ['nullable', 'string'],
            'new_password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'new_password.min' => 'Password baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak sama.',
        ]);

        $newEmail = trim($validated['email']);
        $wantsPassChange = filled($validated['old_password'] ?? null) || filled($validated['new_password'] ?? null);

        if (! $wantsPassChange) {
            $user->update(['email' => $newEmail]);
            ActivityLogger::record("Memperbarui akun admin menjadi {$newEmail}", null, 'pengguna');
            return redirect()
                ->route('admin.index', ['tab' => 'pengaturan'])
                ->with('admin_alert', 'Email / Username admin berhasil diperbarui.');
        }

        if (! Hash::check((string) $validated['old_password'], $user->kata_sandi)) {
            return redirect()
                ->route('admin.index', ['tab' => 'pengaturan'])
                ->withErrors(['old_password' => 'Password lama salah.']);
        }

        if (empty($validated['new_password'])) {
            return redirect()
                ->route('admin.index', ['tab' => 'pengaturan'])
                ->withErrors(['new_password' => 'Password baru tidak boleh kosong.']);
        }

        $user->update([
            'email' => $newEmail,
            'kata_sandi' => Hash::make($validated['new_password']),
        ]);

        ActivityLogger::record("Mengubah password admin ({$newEmail})", null, 'pengguna');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('status', 'Password berhasil diganti, silakan login kembali.');
    }

    public function storeStaff(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150', 'unique:pengguna,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:Admin Penuh,Hanya Lihat Pendaftar'],
        ]);

        Pengguna::create([
            'nama' => explode('@', $validated['email'])[0],
            'nama_pengguna' => null,
            'email' => trim($validated['email']),
            'kata_sandi' => Hash::make($validated['password']),
            'peran' => $validated['role'],
            'admin_utama' => false,
        ]);

        ActivityLogger::record("Menambah akun staff {$validated['email']} dengan akses \"{$validated['role']}\"", null, 'pengguna');

        return redirect()
            ->route('admin.index', ['tab' => 'pengaturan'])
            ->with('admin_alert', "Akun staff {$validated['email']} berhasil ditambahkan.");
    }

    public function destroyStaff(Pengguna $pengguna)
    {
        if ($pengguna->admin_utama || $pengguna->id === Auth::id()) {
            return redirect()
                ->route('admin.index', ['tab' => 'pengaturan'])
                ->with('admin_alert', 'Akun admin utama atau akun yang sedang aktif tidak dapat dihapus.');
        }

        $email = $pengguna->email;
        $pengguna->delete();
        ActivityLogger::record("Menghapus akun staff {$email}", null, 'pengguna');

        return redirect()
            ->route('admin.index', ['tab' => 'pengaturan'])
            ->with('admin_alert', "Akun staff {$email} berhasil dihapus.");
    }

    public function clearLogs()
    {
        LogAktivitas::truncate();

        return redirect()
            ->route('admin.index', ['tab' => 'log'])
            ->with('admin_alert', 'Log aktivitas berhasil dibersihkan.');
    }

    public function uploadLogo(Request $request)
    {
        $request->validate([
            'logo' => ['required', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ], [
            'logo.required' => 'Pilih file logo (PNG / JPG, maks. 2 MB) terlebih dahulu.',
            'logo.mimes' => 'Format file harus PNG atau JPG.',
            'logo.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $oldPath = PengaturanSitus::where('kunci_pengaturan', 'brand_logo')->value('nilai_pengaturan');
        if ($oldPath && ! str_starts_with($oldPath, 'http')) {
            Storage::disk('public')->delete($oldPath);
        }

        $path = $request->file('logo')->store('brand', 'public');
        PengaturanSitus::setJson('brand_logo', $path, 'tampilan', 'Logo website kustom');
        ActivityLogger::record('Memperbarui logo website', null, 'logo');

        return redirect()
            ->route('admin.index', ['tab' => 'logo'])
            ->with('admin_alert', 'Logo berhasil disimpan dan diterapkan di seluruh halaman.');
    }

    public function resetLogo()
    {
        $oldPath = PengaturanSitus::where('kunci_pengaturan', 'brand_logo')->value('nilai_pengaturan');
        if ($oldPath && ! str_starts_with($oldPath, 'http')) {
            Storage::disk('public')->delete($oldPath);
        }

        PengaturanSitus::where('kunci_pengaturan', 'brand_logo')->delete();
        ActivityLogger::record('Mengembalikan logo website ke default', null, 'logo');

        return redirect()
            ->route('admin.index', ['tab' => 'logo'])
            ->with('admin_alert', 'Logo dikembalikan ke default.');
    }
}
