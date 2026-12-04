<div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <h2 class="text-lg font-extrabold text-navy">Kelola Pendaftar Baru</h2>
        <div class="flex flex-col sm:flex-row flex-wrap gap-2">
            <form method="GET" action="{{ route('admin.index') }}" class="flex flex-col sm:flex-row flex-wrap gap-2">
                <input type="hidden" name="tab" value="pendaftar" />
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari Nama / No HP / Area..."
                       class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm text-navy focus:outline-none focus:border-brand-blue" />
                <select name="status" onchange="this.form.submit()"
                        class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-semibold text-navy">
                    @foreach(['ALL' => 'Semua', 'Baru' => 'Baru', 'Sudah Dihubungi' => 'Sudah Dihubungi', 'Sudah Pasang' => 'Sudah Pasang', 'Batal' => 'Batal'] as $val => $lbl)
                        <option value="{{ $val }}" @selected($statusFilter === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-bold text-navy hover:bg-slate-100 cursor-pointer">
                    Filter
                </button>
            </form>
            <a href="{{ route('admin.registrations.export') }}"
               class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold transition">
                <span>Export Excel / CSV</span>
            </a>
        </div>
    </div>

    {{-- Detail Panel --}}
    @if($detailReg)
        <div class="p-5 rounded-2xl bg-blue-50/70 border border-brand-blue space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-sm sm:text-base font-extrabold text-navy">Detail Lengkap Pendaftar ({{ $detailReg->nomor_pendaftaran }})</h3>
                <a href="{{ route('admin.index', ['tab' => 'pendaftar']) }}"
                   class="px-3 py-1 rounded-lg bg-white border border-slate-300 text-xs font-bold text-navy">
                    Tutup Detail
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs sm:text-sm text-navy">
                <div class="space-y-1.5">
                    <p><strong>Nama:</strong> {{ $detailReg->nama_pelanggan }}</p>
                    <p><strong>No HP:</strong> {{ $detailReg->nomor_telepon }}</p>
                    <p><strong>Area:</strong> {{ $detailReg->wilayah }}</p>
                    <p><strong>Paket:</strong> {{ $detailReg->paket_label }}</p>
                    <p><strong>Tanggal Daftar:</strong> {{ $detailReg->waktu_label ?: '-' }}</p>
                    @if($detailReg->kode_voucher)
                        <p><strong>Voucher:</strong> {{ $detailReg->kode_voucher }}</p>
                    @endif
                </div>
                <div class="space-y-1.5">
                    <p><strong>Alamat Lengkap:</strong> {{ $detailReg->alamat_pemasangan }}</p>
                    <p>
                        <strong>Lokasi Map:</strong>
                        @if($detailReg->tautan_peta)
                            <a href="{{ $detailReg->tautan_peta }}" target="_blank" rel="noopener noreferrer" class="font-bold text-brand-blue underline">Buka Google Maps</a>
                        @else
                            -
                        @endif
                    </p>
                    <p class="font-bold pt-1">Foto Depan Rumah:</p>
                    <div class="flex flex-wrap gap-2 pt-1">
                        @forelse($detailReg->foto_url as $src)
                            <a href="{{ $src }}" target="_blank" rel="noopener noreferrer">
                                <img src="{{ $src }}" alt="Foto Depan Rumah" class="w-28 h-20 object-cover rounded-xl border border-slate-300" />
                            </a>
                        @empty
                            <span class="text-xs text-slate-500">Tidak ada foto terlampir</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Edit Form --}}
    @if($editingReg && $isFullAdmin)
        <form method="POST" action="{{ route('admin.registrations.update', $editingReg) }}"
              class="p-4 rounded-2xl bg-slate-50 border border-navy space-y-3">
            @csrf
            @method('PUT')
            <h3 class="text-sm font-extrabold text-navy">
                Edit Data Pendaftar <span class="text-slate-500">({{ $editingReg->nomor_pendaftaran }})</span>
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <input type="text" name="nama" value="{{ $editingReg->nama_pelanggan }}" required placeholder="Nama Lengkap" class="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs text-navy" />
                <input type="text" name="hp" value="{{ $editingReg->nomor_telepon }}" required placeholder="No HP / WA" class="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs text-navy" />
                <input type="text" name="area" value="{{ $editingReg->wilayah }}" required placeholder="Area" class="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs text-navy" />
                <select name="paket" class="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-navy">
                    @foreach($pakets as $pk)
                        <option value="{{ $pk->nilai_formulir }}" @selected($editingReg->paket_label === $pk->nilai_formulir)>{{ $pk->nilai_formulir }}</option>
                    @endforeach
                </select>
                <select name="status" class="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-navy">
                    @foreach(['Baru', 'Sudah Dihubungi', 'Sudah Pasang', 'Batal'] as $st)
                        <option value="{{ $st }}" @selected($editingReg->status_pendaftaran === $st)>{{ $st }}</option>
                    @endforeach
                </select>
                <input type="text" name="alamat" value="{{ $editingReg->alamat_pemasangan }}" required placeholder="Alamat Lengkap" class="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs text-navy" />
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs font-bold px-4 py-2 rounded-xl cursor-pointer">Simpan Perubahan</button>
                <a href="{{ route('admin.index', ['tab' => 'pendaftar']) }}" class="border border-slate-300 bg-white text-navy text-xs font-bold px-4 py-2 rounded-xl hover:bg-slate-100">Batal</a>
            </div>
        </form>
    @endif

    {{-- Data Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs sm:text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-navy bg-slate-50">
                    <th class="p-3 font-bold">Nama &amp; No HP</th>
                    <th class="p-3 font-bold">Area &amp; Paket</th>
                    <th class="p-3 font-bold">Alamat &amp; Lokasi</th>
                    <th class="p-3 font-bold">Tanggal &amp; Status</th>
                    <th class="p-3 font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($registrations as $r)
                    @php
                        $waNum = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $r->nomor_telepon));
                        $waHref = 'https://wa.me/' . ($waNum ?: ($siteConfig['contact']['waDaftar'] ?? '6281298130365')) . '?text=' . rawurlencode("Halo kak {$r->nama_pelanggan}, kami dari tim Aryaka Network terkait pendaftaran paket {$r->paket_label}.");
                    @endphp
                    <tr class="hover:bg-slate-50/80">
                        <td class="p-3 align-top">
                            <p class="font-bold text-navy">{{ $r->nama_pelanggan }}</p>
                            <p class="text-xs text-slate-600">{{ $r->nomor_telepon }}</p>
                        </td>
                        <td class="p-3 align-top">
                            <p class="font-semibold text-navy text-xs">{{ $r->wilayah }}</p>
                            <p class="text-xs text-brand-blue font-bold mt-0.5">{{ $r->paket_label }}</p>
                        </td>
                        <td class="p-3 align-top max-w-xs">
                            <p class="text-xs text-slate-700">{{ $r->alamat_pemasangan }}</p>
                            @if($r->tautan_peta)
                                <a href="{{ $r->tautan_peta }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[11px] font-bold text-brand-blue hover:underline mt-1">
                                    <span>Buka Google Maps</span>
                                </a>
                            @endif
                        </td>
                        <td class="p-3 align-top">
                            <p class="text-[11px] text-slate-500 mb-1">{{ $r->waktu_label ?: '-' }}</p>
                            @if($isFullAdmin)
                                <form method="POST" action="{{ route('admin.registrations.status', $r) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()"
                                            class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white text-xs font-bold text-navy">
                                        @foreach(['Baru', 'Sudah Dihubungi', 'Sudah Pasang', 'Batal'] as $st)
                                            <option value="{{ $st }}" @selected($r->status_pendaftaran === $st)>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            @else
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-xs font-bold">{{ $r->status_pendaftaran }}</span>
                            @endif
                        </td>
                        <td class="p-3 align-top">
                            <div class="flex flex-wrap gap-1.5">
                                <a href="{{ route('admin.index', ['tab' => 'pendaftar', 'detail' => $r->id]) }}"
                                   class="px-2.5 py-1 rounded-lg border border-brand-blue text-brand-blue text-xs font-bold hover:bg-brand-blue hover:text-white">
                                    Lihat Detail
                                </a>
                                <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer"
                                   class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700">
                                    Hubungi WA
                                </a>
                                @if($isFullAdmin)
                                    <a href="{{ route('admin.index', ['tab' => 'pendaftar', 'edit' => $r->id]) }}"
                                       class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white text-navy text-xs font-bold hover:bg-slate-100">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.registrations.destroy', $r) }}" onsubmit="return confirm('Hapus data pendaftar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg border border-red-200 text-red-600 text-xs font-bold hover:bg-red-50 cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-xs sm:text-sm text-slate-500">
                            Tidak ada data pendaftar yang cocok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pt-2">
        {{ $registrations->links() }}
    </div>
</div>
