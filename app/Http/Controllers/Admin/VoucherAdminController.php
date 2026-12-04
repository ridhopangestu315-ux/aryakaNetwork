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
        Voucher::updateOrCreate(
            ['code' => $code],
            [
                'discount' => trim($validated['discount']),
                'expiry' => trim((string) ($validated['expiry'] ?? '')),
                'status' => $validated['status'],
            ]
        );

        ActivityLogger::record("Membuat kode voucher {$code} ({$validated['discount']})");

        return redirect()
            ->route('admin.index', ['tab' => $validated['return_tab'] ?? 'voucher'])
            ->with('admin_alert', "Voucher {$code} berhasil disimpan.");
    }

    public function toggle(Request $request, Voucher $voucher)
    {
        $nextStatus = $voucher->status === 'aktif' ? 'nonaktif' : 'aktif';
        $voucher->update(['status' => $nextStatus]);
        ActivityLogger::record("Mengubah status voucher {$voucher->code} menjadi {$nextStatus}");

        return redirect()
            ->route('admin.index', ['tab' => $request->input('return_tab', 'voucher')])
            ->with('admin_alert', "Status voucher {$voucher->code} diperbarui menjadi {$nextStatus}.");
    }

    public function destroy(Request $request, Voucher $voucher)
    {
        $code = $voucher->code;
        $voucher->delete();
        ActivityLogger::record("Menghapus voucher {$code}");

        return redirect()
            ->route('admin.index', ['tab' => $request->input('return_tab', 'voucher')])
            ->with('admin_alert', "Voucher {$code} dihapus.");
    }
}
