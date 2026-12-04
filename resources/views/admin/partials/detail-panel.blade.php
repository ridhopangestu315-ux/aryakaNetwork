@php
  $statusColors = match ($reg->status_pendaftaran) {
      'Baru' => 'bg-blue-50 text-[#2563EB] border-blue-100',
      'Menunggu', 'Menunggu Verifikasi' => 'bg-amber-50 text-amber-600 border-amber-100',
      'Diproses', 'Sudah Dihubungi' => 'bg-indigo-50 text-indigo-600 border-indigo-100',
      'Disetujui', 'Sudah Pasang' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
      'Revisi', 'Perlu Revisi' => 'bg-orange-50 text-orange-600 border-orange-100',
      'Ditolak', 'Batal' => 'bg-red-50 text-red-600 border-red-100',
      default => 'bg-slate-100 text-slate-600 border-slate-200',
  };
  $hargaBulanan = (float) ($reg->harga_paket_snapshot > 0 ? $reg->harga_paket_snapshot : ($reg->paketLayanan?->harga_bulanan ?? 0));
  $biayaPasang = (float) ($reg->paketLayanan?->biaya_pemasangan ?? 0);
  $totalAwal = $hargaBulanan + $biayaPasang;
  $closeUrl = route('admin.index', ['tab' => $activeTab, 'close_detail' => 1]);
@endphp

<div class="p-5 space-y-5 h-full flex flex-col">
  {{-- Header Detail --}}
  <div class="flex items-start justify-between gap-2 pb-3 border-b border-slate-100">
    <div class="space-y-2">
      <h2 class="text-base font-extrabold text-navy">Detail Pendaftaran</h2>
      <div class="flex flex-wrap items-center gap-2">
        <span class="px-2.5 py-0.5 rounded-md bg-blue-50 text-[#2563EB] text-[11px] font-bold">{{ $reg->nomor_pendaftaran }}</span>
        <span class="px-2.5 py-0.5 rounded-full border text-[11px] font-bold {{ $statusColors }}">{{ $reg->status_pendaftaran }}</span>
      </div>
    </div>
    @if(!empty($isMobileDrawer))
      <button type="button" @click="mobileDetail = false" aria-label="Tutup panel detail" class="p-1 text-slate-400 hover:text-navy cursor-pointer">✕</button>
    @else
      <a href="{{ $closeUrl }}" aria-label="Tutup panel detail" class="p-1 text-slate-400 hover:text-navy">✕</a>
    @endif
  </div>

  <div class="flex-1 space-y-5 overflow-y-auto thin-scrollbar text-xs">
    {{-- Data Pelanggan --}}
    <div class="space-y-2">
      <h3 class="font-extrabold text-navy flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-[#2563EB]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        <span>Data Pelanggan</span>
      </h3>
      <dl class="space-y-1.5 text-slate-600">
        <div class="grid grid-cols-[110px_1fr] gap-1"><dt class="text-slate-400">Nama lengkap</dt><dd class="font-semibold text-navy">: {{ $reg->nama_pelanggan }}</dd></div>
        <div class="grid grid-cols-[110px_1fr] gap-1"><dt class="text-slate-400">Nomor WhatsApp</dt><dd class="font-semibold text-navy">: {{ $reg->nomor_telepon }}</dd></div>
        <div class="grid grid-cols-[110px_1fr] gap-1"><dt class="text-slate-400">Email</dt><dd class="font-semibold text-navy break-all">: {{ $reg->email ?: '-' }}</dd></div>
      </dl>
    </div>

    {{-- Alamat Pemasangan --}}
    <div class="space-y-2 pt-3 border-t border-slate-100">
      <h3 class="font-extrabold text-navy flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-[#2563EB]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
        <span>Alamat Pemasangan</span>
      </h3>
      <dl class="space-y-1.5 text-slate-600">
        <div class="grid grid-cols-[110px_1fr] gap-1"><dt class="text-slate-400">Alamat lengkap</dt><dd class="font-semibold text-navy">: {{ $reg->alamat_pemasangan }}</dd></div>
        <div class="grid grid-cols-[110px_1fr] gap-1"><dt class="text-slate-400">Kecamatan</dt><dd class="font-semibold text-navy">: {{ $reg->kecamatan ?: $reg->wilayah }}</dd></div>
        <div class="grid grid-cols-[110px_1fr] gap-1"><dt class="text-slate-400">Kelurahan</dt><dd class="font-semibold text-navy">: {{ $reg->kelurahan ?: '-' }}</dd></div>
        <div class="grid grid-cols-[110px_1fr] gap-1"><dt class="text-slate-400">Patokan lokasi</dt><dd class="font-semibold text-navy">: {{ $reg->catatan_pemasangan ?: '-' }}</dd></div>
      </dl>
    </div>

    {{-- Paket & Pembayaran --}}
    <div class="space-y-2 pt-3 border-t border-slate-100">
      <h3 class="font-extrabold text-navy flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-[#2563EB]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
        <span>Paket &amp; Pembayaran</span>
      </h3>
      <dl class="space-y-1.5 text-slate-600">
        <div class="grid grid-cols-[120px_1fr] gap-1"><dt class="text-slate-400">Paket internet</dt><dd class="font-semibold text-navy">: {{ $reg->paketLayanan?->nama_paket ?? $reg->paket_label }}</dd></div>
        <div class="grid grid-cols-[120px_1fr] gap-1"><dt class="text-slate-400">Kecepatan</dt><dd class="font-semibold text-navy">: {{ $reg->paketLayanan?->label_kecepatan ?? '-' }}</dd></div>
        <div class="grid grid-cols-[120px_1fr] gap-1"><dt class="text-slate-400">Biaya langganan</dt><dd class="font-semibold text-navy">: Rp {{ number_format($hargaBulanan, 0, ',', '.') }}/bulan</dd></div>
        <div class="grid grid-cols-[120px_1fr] gap-1"><dt class="text-slate-400">Biaya pemasangan</dt><dd class="font-semibold text-navy">: Rp {{ number_format($biayaPasang, 0, ',', '.') }}</dd></div>
        <div class="grid grid-cols-[120px_1fr] gap-1 pt-1"><dt class="font-extrabold text-navy">Total pembayaran awal</dt><dd class="font-extrabold text-navy">: Rp {{ number_format($totalAwal, 0, ',', '.') }}</dd></div>
      </dl>
    </div>

    {{-- Foto Lokasi --}}
    <div class="space-y-2.5 pt-3 border-t border-slate-100">
      <h3 class="font-extrabold text-navy flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-[#2563EB]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
        <span>Foto Lokasi ({{ count($reg->foto_url) }} file)</span>
      </h3>
      @if(count($reg->foto_url) > 0)
        <div class="grid grid-cols-2 gap-2.5">
          @foreach($reg->foto_url as $url)
            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="block rounded-xl overflow-hidden border border-slate-200 hover:border-[#2563EB] transition">
              <img src="{{ $url }}" alt="Foto lokasi pelanggan" class="w-full h-24 object-cover" />
            </a>
          @endforeach
        </div>
      @else
        <p class="text-[11px] text-slate-400">Tidak ada foto lokasi terlampir.</p>
      @endif
    </div>
  </div>

  {{-- 3 Tombol Aksi di Bawah Panel --}}
  @if($isFullAdmin)
    <div class="pt-4 border-t border-slate-100 grid grid-cols-3 gap-2">
      <form method="POST" action="{{ route('admin.registrations.status', $reg) }}">
        @csrf
        @method('PATCH')
        <input type="hidden" name="status" value="Disetujui" />
        <input type="hidden" name="return_tab" value="{{ $activeTab === 'pendaftar' ? 'pendaftar' : 'dashboard' }}" />
        <button type="submit" class="w-full py-2 px-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition cursor-pointer">
          ✓ Terima
        </button>
      </form>

      <form method="POST" action="{{ route('admin.registrations.status', $reg) }}">
        @csrf
        @method('PATCH')
        <input type="hidden" name="status" value="Revisi" />
        <input type="hidden" name="return_tab" value="{{ $activeTab === 'pendaftar' ? 'pendaftar' : 'dashboard' }}" />
        <button type="submit" class="w-full py-2 px-2 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-[#2563EB] text-xs font-bold transition cursor-pointer">
          Minta revisi
        </button>
      </form>

      <form method="POST" action="{{ route('admin.registrations.status', $reg) }}">
        @csrf
        @method('PATCH')
        <input type="hidden" name="status" value="Ditolak" />
        <input type="hidden" name="return_tab" value="{{ $activeTab === 'pendaftar' ? 'pendaftar' : 'dashboard' }}" />
        <button type="submit" class="w-full py-2 px-2 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold transition cursor-pointer">
          × Tolak
        </button>
      </form>
    </div>
  @endif
</div>
