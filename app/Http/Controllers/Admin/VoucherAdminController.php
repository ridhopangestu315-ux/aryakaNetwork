<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class VoucherAdminController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'discount' => ['required', 'string', 'max:200'],
            'expiry' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'return_tab' => ['nullable', 'in:promo,voucher'],
        ]);

        $code = strtoupper(trim($validated['code']));
        preg_match('/(\d+)/', $validated['discount'], $m);
        $nilai = isset($m[1]) ? ((int) $m[1] * 1000) : 0;

        Voucher::updateOrCreate(
            ['kode_voucher' => $code],
            [
                'deskripsi' => trim($validated['discount']),
                'jenis_diskon' => 'nominal',
                'nilai_diskon' => $nilai,
                'berlaku_label' => trim((string) ($validated['expiry'] ?? '')),
                'status_label' => $validated['status'],
                'status_aktif' => $validated['status'] === 'aktif',
            ]
        );

        ActivityLogger::record("Membuat kode voucher {$code} ({$validated['discount']})", null, 'voucher');

        return redirect()
            ->route('admin.index', ['tab' => $validated['return_tab'] ?? 'voucher'])
            ->with('admin_alert', "Voucher {$code} berhasil disimpan.");
    }

    public function toggle(Request $request, Voucher $voucher)
    {
        $nextStatus = $voucher->status_label === 'aktif' ? 'nonaktif' : 'aktif';
        $voucher->update([
            'status_label' => $nextStatus,
            'status_aktif' => $nextStatus === 'aktif',
        ]);
        ActivityLogger::record("Mengubah status voucher {$voucher->kode_voucher} menjadi {$nextStatus}", null, 'voucher');

        return redirect()
            ->route('admin.index', ['tab' => $request->input('return_tab', 'voucher')])
            ->with('admin_alert', "Status voucher {$voucher->kode_voucher} diperbarui menjadi {$nextStatus}.");
    }

    public function destroy(Request $request, Voucher $voucher)
    {
        $code = $voucher->kode_voucher;
        $voucher->delete();
        ActivityLogger::record("Menghapus voucher {$code}", null, 'voucher');

        return redirect()
            ->route('admin.index', ['tab' => $request->input('return_tab', 'voucher')])
            ->with('admin_alert', "Voucher {$code} dihapus.");
    }
}
