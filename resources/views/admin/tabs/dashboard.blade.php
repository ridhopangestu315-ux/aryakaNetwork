@php
  $statusBadge = function (?string $status): array {
      return match ($status) {
          'Baru' => ['bg-blue-50 text-[#2563EB] border-blue-100', 'Baru'],
          'Menunggu', 'Menunggu Verifikasi' => ['bg-amber-50 text-amber-600 border-amber-100', 'Menunggu'],
          'Diproses', 'Sudah Dihubungi' => ['bg-indigo-50 text-indigo-600 border-indigo-100', $status],
          'Disetujui', 'Sudah Pasang' => ['bg-emerald-50 text-emerald-600 border-emerald-100', $status],
          'Revisi', 'Perlu Revisi' => ['bg-orange-50 text-orange-600 border-orange-100', 'Revisi'],
          'Ditolak', 'Batal' => ['bg-red-50 text-red-600 border-red-100', $status],
          default => ['bg-slate-100 text-slate-600 border-slate-200', $status ?: 'Baru'],
      };
  };
@endphp

<div class="space-y-5">
  {{-- 4 Kartu Statistik dalam 1 Baris --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    {{-- 1. Pendaftaran baru --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 flex items-start gap-3.5">
      <span class="w-10 h-10 rounded-xl bg-blue-50 text-[#2563EB] flex items-center justify-center shrink-0">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      </span>
      <div class="min-w-0">
        <p class="text-xs font-semibold text-slate-500">Pendaftaran baru</p>
        <p class="text-2xl font-extrabold text-navy mt-0.5 tabular-nums">{{ $newRegCount }}</p>
        <p class="text-[11px] text-emerald-600 font-semibold mt-1">Hari ini: {{ $todayCount }} • Bulan ini: {{ $monthCount }}</p>
      </div>
    </div>

    {{-- 2. Menunggu verifikasi --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 flex items-start gap-3.5">
      <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 22h14"/><path d="M5 2h14"/><path d="M17 22v-4.172a2 2 0 0 0-.586-1.414L12 12l-4.414 4.414A2 2 0 0 0 7 17.828V22"/><path d="M7 2v4.172a2 2 0 0 0 .586 1.414L12 12l4.414-4.414A2 2 0 0 0 17 6.172V2"/></svg>
      </span>
      <div class="min-w-0">
        <p class="text-xs font-semibold text-slate-500">Menunggu verifikasi</p>
        <p class="text-2xl font-extrabold text-navy mt-0.5 tabular-nums">{{ $menungguCount }}</p>
      </div>
    </div>

    {{-- 3. Diproses --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 flex items-start gap-3.5">
      <span class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
      </span>
      <div class="min-w-0">
        <p class="text-xs font-semibold text-slate-500">Diproses</p>
        <p class="text-2xl font-extrabold text-navy mt-0.5 tabular-nums">{{ $diprosesCount }}</p>
      </div>
    </div>

    {{-- 4. Disetujui --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 flex items-start gap-3.5">
      <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
      </span>
      <div class="min-w-0">
        <p class="text-xs font-semibold text-slate-500">Disetujui</p>
        <p class="text-2xl font-extrabold text-navy mt-0.5 tabular-nums">{{ $disetujuiCount }}</p>
      </div>
    </div>
  </div>

  {{-- Grid Tengah: Pendaftaran Terbaru + (Perlu Tindakan & Aktivitas Terbaru) --}}
  <div class="grid grid-cols-1 lg:grid-cols-[1.7fr_1fr] gap-5 items-start">
    {{-- Kartu Pendaftaran Terbaru --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
      <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-2 flex-wrap">
        <div class="flex items-center gap-2">
          <svg class="w-4 h-4 text-[#2563EB]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
          <h2 class="text-sm sm:text-base font-extrabold text-navy">Pendaftaran Terbaru</h2>
        </div>
        <a href="{{ route('admin.index', ['tab' => 'pendaftar']) }}" class="text-xs font-bold text-[#2563EB] hover:underline inline-flex items-center gap-1">
          <span>Lihat Semua Pendaftaran</span>
          <span>→</span>
        </a>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="border-b border-slate-100 text-slate-500 bg-slate-50/70">
              <th class="px-4 py-3 font-bold">Kode</th>
              <th class="px-4 py-3 font-bold">Nama pelanggan</th>
              <th class="px-4 py-3 font-bold">Paket</th>
              <th class="px-4 py-3 font-bold">Tanggal</th>
              <th class="px-4 py-3 font-bold">Status</th>
              <th class="px-4 py-3 font-bold text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse($recentRegs as $r)
              @php
                [$badgeClass, $badgeLabel] = $statusBadge($r->status_pendaftaran);
                $isSelected = $detailReg && $detailReg->id === $r->id;
              @endphp
              <tr class="transition {{ $isSelected ? 'bg-blue-50/50' : 'hover:bg-slate-50/80' }}">
                <td class="px-4 py-3 font-bold text-[#2563EB] whitespace-nowrap">{{ $r->nomor_pendaftaran }}</td>
                <td class="px-4 py-3 font-bold text-navy whitespace-nowrap">{{ $r->nama_pelanggan }}</td>
                <td class="px-4 py-3 text-slate-600 max-w-[170px] truncate">{{ $r->paketLayanan?->nama_paket ?? $r->paket_label }}</td>
                <td class="px-4 py-3 text-slate-500 whitespace-nowrap">{{ optional($r->terdaftar_pada ?? $r->created_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') }}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-bold {{ $badgeClass }}">
                    {{ $badgeLabel }}
                  </span>
                </td>
                <td class="px-4 py-3 text-right whitespace-nowrap">
                  <a href="{{ route('admin.index', ['tab' => 'dashboard', 'detail' => $r->id]) }}"
                     class="inline-block px-3 py-1 rounded-lg border border-slate-200 bg-white hover:border-[#2563EB] hover:text-[#2563EB] text-navy font-bold text-[11px] transition">
                    Detail
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-4 py-8 text-center text-xs text-slate-500">
                  Belum ada data pendaftaran pelanggan.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    {{-- Kolom Kanan: Perlu Tindakan & Aktivitas Terbaru --}}
    <div class="space-y-5">
      {{-- Perlu Tindakan --}}
      <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 sm:p-5 space-y-3">
        <div class="flex items-center gap-2">
          <svg class="w-4 h-4 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
          <h2 class="text-sm font-extrabold text-navy">Perlu tindakan</h2>
        </div>

        <div class="space-y-2">
          <a href="{{ route('admin.index', ['tab' => 'pendaftar', 'status' => 'Menunggu']) }}"
             class="flex items-center justify-between gap-2 p-3 rounded-xl bg-amber-50/60 hover:bg-amber-50 border border-amber-100 transition text-xs">
            <span class="text-navy font-semibold">
              <strong class="text-amber-600 mr-1">{{ $menungguCount }}</strong> pendaftaran menunggu verifikasi
            </span>
            <svg class="w-4 h-4 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
          </a>
          <a href="{{ route('admin.index', ['tab' => 'pendaftar', 'status' => 'Revisi']) }}"
             class="flex items-center justify-between gap-2 p-3 rounded-xl bg-orange-50/60 hover:bg-orange-50 border border-orange-100 transition text-xs">
            <span class="text-navy font-semibold">
              <strong class="text-orange-600 mr-1">{{ $revisiCount }}</strong> pendaftaran perlu revisi data
            </span>
            <svg class="w-4 h-4 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
          </a>
        </div>
      </div>

      {{-- Aktivitas Terbaru --}}
      <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 sm:p-5 space-y-4">
        <div class="flex items-center gap-2">
          <svg class="w-4 h-4 text-[#2563EB]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          <h2 class="text-sm font-extrabold text-navy">Aktivitas terbaru</h2>
        </div>

        <div class="relative pl-4 space-y-4 before:content-[''] before:absolute before:left-[5px] before:top-1.5 before:bottom-1.5 before:w-px before:bg-slate-200">
          @forelse($activityLogs->take(5) as $log)
            <div class="relative">
              <span class="absolute -left-[15px] top-1 w-2.5 h-2.5 rounded-full bg-[#2563EB] ring-4 ring-white"></span>
              <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-bold text-navy leading-snug">{{ $log->deskripsi_aktivitas }}</p>
                <span class="text-[10px] font-semibold text-slate-400 shrink-0">{{ optional($log->created_at)->timezone('Asia/Jakarta')->format('H:i') }}</span>
              </div>
              <p class="text-[11px] text-slate-500 mt-0.5">{{ $log->pelaku ?: 'Admin' }}</p>
            </div>
          @empty
            <p class="text-xs text-slate-500">Belum ada aktivitas tercatat.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>
</div>
