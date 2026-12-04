<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="description" content="Daftar layanan internet fiber cepat dan stabil bersama aryaka network — PT ARYAKA LINTAS MEDIA." />
    <title>Daftar Layanan Internet — aryaka network</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}" />
    <link rel="icon" type="image/svg+xml" sizes="any" href="{{ asset('favicon.svg') }}?v=2" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="bg-[#F5F8FD] text-navy antialiased">
    @php
      $logoSrc = $brandLogoUrl ?? asset('images/brand/aryaka-logo.png');
      $waDaftar = $siteConfig['contact']['waDaftar'] ?? '6281298130365';
      $waHelpHref = 'https://wa.me/' . $waDaftar . '?text=' . rawurlencode('Halo admin aryaka network, saya butuh bantuan pendaftaran layanan internet.');
      $initialArea = old('area', request()->query('area', ''));
      $paketPayload = $pakets->map(fn ($p) => [
          'id' => $p->id,
          'name' => $p->nama_paket,
          'speed' => $p->label_kecepatan,
          'desc' => $p->deskripsi ?: $p->perangkat,
          'price' => (float) $p->harga_bulanan,
          'install' => (float) $p->biaya_pemasangan,
          'formValue' => $p->nilai_formulir,
      ])->values();
    @endphp

    <div class="min-h-screen flex flex-col overflow-x-clip">
      {{-- Header Navigasi (sesuai referensi) --}}
      <header x-data="{ open: false, layananOpen: false }" class="sticky top-0 z-40 bg-white border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto h-16 px-4 sm:px-6 flex items-center justify-between gap-4">
          <a href="{{ route('home') }}" aria-label="Beranda aryaka network" class="shrink-0">
            <img src="{{ $logoSrc }}" alt="Logo Aryaka Network" width="1600" height="533" class="h-9 sm:h-10 w-auto object-contain" />
          </a>

          <nav class="hidden md:flex items-center gap-6 text-sm font-semibold text-slate-700" aria-label="Navigasi pendaftaran">
            <a href="{{ route('home') }}" class="hover:text-brand-blue transition">Beranda</a>
            <a href="{{ route('about') }}" class="hover:text-brand-blue transition">Tentang Kami</a>
            <div class="relative" @click.outside="layananOpen = false">
              <button type="button" @click="layananOpen = !layananOpen" class="inline-flex items-center gap-1 hover:text-brand-blue transition cursor-pointer">
                <span>Layanan</span>
                <svg class="w-4 h-4 transition" :class="{ 'rotate-180': layananOpen }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
              </button>
              <div x-show="layananOpen" x-cloak x-transition class="absolute left-0 top-full mt-2 w-52 rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg">
                <a href="{{ route('services') }}" class="block px-3 py-2 rounded-lg text-sm text-navy hover:bg-blue-50 hover:text-brand-blue">Layanan &amp; Portofolio</a>
                <a href="{{ route('cek-perangkat') }}" class="block px-3 py-2 rounded-lg text-sm text-navy hover:bg-blue-50 hover:text-brand-blue">Cek Perangkat</a>
                <a href="{{ route('speedtest') }}" class="block px-3 py-2 rounded-lg text-sm text-navy hover:bg-blue-50 hover:text-brand-blue">Speedtest</a>
                <a href="{{ route('info') }}" class="block px-3 py-2 rounded-lg text-sm text-navy hover:bg-blue-50 hover:text-brand-blue">Informasi Lengkap</a>
              </div>
            </div>
            <a href="{{ route('cek-area') }}" class="hover:text-brand-blue transition">Cek Area</a>
            <a href="{{ route('faq') }}" class="hover:text-brand-blue transition">FAQ</a>
          </nav>

          <div class="hidden md:flex items-center">
            <a href="{{ route('daftar') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#2563EB] hover:bg-[#1D4ED8] px-4 py-2 text-sm font-bold text-white shadow-xs transition">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
              <span>Daftar</span>
            </a>
          </div>

          <button type="button" @click="open = !open" aria-label="Menu" class="md:hidden h-10 w-10 rounded-lg border border-slate-200 flex items-center justify-center text-navy cursor-pointer">
            <svg x-show="!open" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
            <svg x-show="open" x-cloak class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
          </button>
        </div>

        <div x-show="open" x-cloak class="md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1 text-sm font-semibold">
          <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Beranda</a>
          <a href="{{ route('about') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Tentang Kami</a>
          <a href="{{ route('services') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Layanan</a>
          <a href="{{ route('cek-area') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Cek Area</a>
          <a href="{{ route('faq') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">FAQ</a>
        </div>
      </header>

      {{-- Main Registration Workspace --}}
      <main class="flex-1 py-8 sm:py-10 px-4 sm:px-6">
        <div
          class="max-w-6xl mx-auto"
          x-data="{
            pakets: @js($paketPayload),
            selectedPaket: @js($preselectedPaket),
            nama: @js(old('nama', '')),
            hp: @js(old('hp', '')),
            alamat: @js(old('alamat', '')),
            area: @js($initialArea),
            kelurahan: @js(old('kelurahan', '')),
            voucherCode: @js(old('voucher', '')),
            voucherFeedback: null,
            agreed: false,
            showMapTools: false,
            lat: {{ old('lat', -6.2383) }},
            lng: {{ old('lng', 106.9756) }},
            mapSearch: '',
            searchingMap: false,
            previews: [],
            photoError: '',
            get activeStep() {
              if (this.agreed && this.previews.length > 0) return 4;
              if (this.selectedPaket && this.alamat.trim() && this.area.trim()) return 3;
              if (this.nama.trim() && this.hp.trim()) return 2;
              return 1;
            },
            get currentPaket() {
              return this.pakets.find(p => p.formValue === this.selectedPaket) || this.pakets[0] || {
                name: 'PAKET LITE', speed: 'Up to 15 Mbps', desc: 'Internet cepat dan stabil untuk kebutuhan harian.', price: 150000, install: 0
              };
            },
            formatRp(val) {
              const n = Number(val || 0);
              return 'Rp ' + n.toLocaleString('id-ID');
            },
            get embedUrl() {
              return `https://www.google.com/maps?q=${Number(this.lat).toFixed(6)},${Number(this.lng).toFixed(6)}&z=15&hl=id&output=embed`;
            },
            async checkVoucher() {
              if (!this.voucherCode.trim()) {
                this.voucherFeedback = null;
                return;
              }
              try {
                const res = await fetch('{{ route('api.voucher.check') }}', {
                  method: 'POST',
                  headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                  },
                  body: JSON.stringify({ code: this.voucherCode })
                });
                this.voucherFeedback = await res.json();
              } catch (e) {
                this.voucherFeedback = { ok: false, text: 'Gagal memeriksa voucher.' };
              }
            },
            useCurrentLocation() {
              this.showMapTools = true;
              if (!navigator.geolocation) return;
              navigator.geolocation.getCurrentPosition((pos) => {
                this.lat = pos.coords.latitude;
                this.lng = pos.coords.longitude;
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${encodeURIComponent(this.lat)}&lon=${encodeURIComponent(this.lng)}&accept-language=id`)
                  .then(r => r.json())
                  .then(data => {
                    if (data?.display_name && !this.alamat.trim()) {
                      this.alamat = data.display_name;
                    }
                  }).catch(() => {});
              });
            },
            searchMap() {
              const q = this.mapSearch.trim();
              if (!q) return;
              this.searchingMap = true;
              const term = q.toLowerCase().includes('bekasi') ? q : `${q}, Bekasi, Jawa Barat, Indonesia`;
              fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=id&accept-language=id&q=${encodeURIComponent(term)}`)
                .then(r => r.json())
                .then(list => {
                  if (Array.isArray(list) && list.length > 0) {
                    this.lat = Number(list[0].lat) || -6.2383;
                    this.lng = Number(list[0].lon) || 106.9756;
                    if (list[0].display_name && !this.alamat.trim()) {
                      this.alamat = list[0].display_name;
                    }
                  }
                })
                .catch(() => {})
                .finally(() => { this.searchingMap = false; });
            },
            syncFilesToInput() {
              const dt = new DataTransfer();
              this.previews.forEach(p => dt.items.add(p.file));
              this.$refs.mainFileInput.files = dt.files;
            },
            addFiles(fileList) {
              if (!fileList || !fileList.length) return;
              const remaining = 3 - this.previews.length;
              if (remaining <= 0) {
                this.photoError = 'Maksimal 3 foto depan rumah.';
                return;
              }
              this.photoError = '';
              Array.from(fileList).slice(0, remaining).forEach(file => {
                this.previews.push({ id: Date.now() + Math.random(), name: file.name, url: URL.createObjectURL(file), file });
              });
              this.syncFilesToInput();
            },
            removePhoto(idx) {
              URL.revokeObjectURL(this.previews[idx].url);
              this.previews.splice(idx, 1);
              this.syncFilesToInput();
            }
          }"
        >
          {{-- Judul Halaman & Stepper 4 Tahap --}}
          <div class="text-center mb-7">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-navy tracking-tight">Daftar Layanan Internet</h1>
            <p class="text-sm text-slate-600 mt-1">Isi data berikut untuk mulai berlangganan</p>
            <span class="sr-only">Formulir Pendaftaran Pelanggan Baru Aryaka Lintas Media</span>

            {{-- 4-Step Horizontal Indicator --}}
            <div class="mt-6 flex items-center justify-center flex-wrap gap-y-2 gap-x-2 sm:gap-x-3 text-xs sm:text-sm">
              <div class="inline-flex items-center gap-2">
                <span class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-xs transition"
                      :class="activeStep >= 1 ? 'bg-[#2563EB] text-white' : 'bg-slate-200 text-slate-500'">1</span>
                <span class="font-bold" :class="activeStep >= 1 ? 'text-[#2563EB]' : 'text-slate-500'">Data diri</span>
              </div>
              <span class="hidden sm:inline-block w-10 h-px bg-slate-300"></span>
              <div class="inline-flex items-center gap-2">
                <span class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-xs transition"
                      :class="activeStep >= 2 ? 'bg-[#2563EB] text-white' : 'bg-slate-200 text-slate-500'">2</span>
                <span class="font-semibold" :class="activeStep >= 2 ? 'text-[#2563EB] font-bold' : 'text-slate-500'">Alamat pemasangan</span>
              </div>
              <span class="hidden sm:inline-block w-10 h-px bg-slate-300"></span>
              <div class="inline-flex items-center gap-2">
                <span class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-xs transition"
                      :class="activeStep >= 3 ? 'bg-[#2563EB] text-white' : 'bg-slate-200 text-slate-500'">3</span>
                <span class="font-semibold" :class="activeStep >= 3 ? 'text-[#2563EB] font-bold' : 'text-slate-500'">Pilih paket</span>
              </div>
              <span class="hidden sm:inline-block w-10 h-px bg-slate-300"></span>
              <div class="inline-flex items-center gap-2">
                <span class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-xs transition"
                      :class="activeStep >= 4 ? 'bg-[#2563EB] text-white' : 'bg-slate-200 text-slate-500'">4</span>
                <span class="font-semibold" :class="activeStep >= 4 ? 'text-[#2563EB] font-bold' : 'text-slate-500'">Konfirmasi</span>
              </div>
            </div>
          </div>

          @if(session('registration_success'))
            <div class="max-w-2xl mx-auto p-8 rounded-2xl bg-white border border-emerald-200 shadow-sm text-center space-y-5">
              <div class="w-14 h-14 rounded-full bg-emerald-50 text-emerald-600 mx-auto flex items-center justify-center">
                <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
              </div>
              <h2 class="text-xl font-extrabold text-navy">Pendaftaran Berhasil Dikirim!</h2>
              <p class="text-sm text-slate-600 leading-relaxed">
                Pendaftaran terkirim, Admin akan menghubungi Anda via WhatsApp untuk konfirmasi jadwal pemasangan.
              </p>
              <div class="flex flex-wrap justify-center gap-3 pt-2">
                <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-navy font-bold text-sm hover:bg-slate-50 transition">
                  Kembali ke Beranda
                </a>
                @if(session('submitted_wa_href'))
                  <a href="{{ session('submitted_wa_href') }}" target="_blank" rel="noopener noreferrer" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm transition">
                    Konfirmasi via WhatsApp
                  </a>
                @endif
              </div>
            </div>
          @else
            @if($errors->any())
              <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-xs sm:text-sm text-red-700 space-y-1">
                @foreach($errors->all() as $err)
                  <p class="font-semibold">• {{ $err }}</p>
                @endforeach
              </div>
            @endif

            <form id="registrationForm" method="POST" action="{{ route('daftar.store') }}" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="lat" :value="lat" />
              <input type="hidden" name="lng" :value="lng" />

              <div class="grid grid-cols-1 lg:grid-cols-[1.65fr_1fr] gap-6 items-start">
                {{-- KOLOM KIRI: KARTU DATA PENDAFTARAN --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_30px_-18px_rgba(11,25,44,0.18)] p-5 sm:p-7 space-y-5">
                  <div class="flex items-start gap-3 pb-1">
                    <span class="w-9 h-9 rounded-xl bg-blue-50 text-[#2563EB] flex items-center justify-center shrink-0">
                      <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                    </span>
                    <div>
                      <h2 class="text-base sm:text-lg font-extrabold text-navy leading-tight">Data Pendaftaran</h2>
                      <p class="text-xs text-slate-500 mt-0.5">Lengkapi data diri dan informasi pemasangan dengan benar.</p>
                    </div>
                  </div>

                  {{-- Baris 1: Nama lengkap & Nomor WhatsApp --}}
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label for="regNama" class="block text-xs font-bold text-navy mb-1.5">Nama lengkap <span class="text-red-500">*</span></label>
                      <input type="text" id="regNama" name="nama" x-model="nama" required placeholder="Masukkan nama lengkap"
                             class="w-full h-10 px-3.5 rounded-lg border border-slate-200 bg-white text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-100" />
                    </div>
                    <div>
                      <label for="regHp" class="block text-xs font-bold text-navy mb-1.5">Nomor WhatsApp <span class="text-red-500">*</span></label>
                      <div class="flex">
                        <span class="inline-flex items-center px-3 h-10 rounded-l-lg border border-r-0 border-slate-200 bg-slate-50 text-xs font-bold text-slate-600">+62</span>
                        <input type="tel" id="regHp" name="hp" x-model="hp" required placeholder="8xxxxxxxxxxx"
                               class="flex-1 min-w-0 h-10 px-3.5 rounded-r-lg border border-slate-200 bg-white text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-100" />
                      </div>
                    </div>
                  </div>

                  {{-- Baris 2: Email (opsional) & Alamat lengkap --}}
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label for="regEmail" class="block text-xs font-bold text-navy mb-1.5">Email (opsional)</label>
                      <input type="email" id="regEmail" name="email" value="{{ old('email') }}" placeholder="Masukkan alamat email"
                             class="w-full h-10 px-3.5 rounded-lg border border-slate-200 bg-white text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-100" />
                    </div>
                    <div>
                      <label for="regAlamat" class="block text-xs font-bold text-navy mb-1.5">Alamat lengkap <span class="text-red-500">*</span></label>
                      <textarea id="regAlamat" name="alamat" x-model="alamat" rows="2" required placeholder="Contoh: Jl. Melati No. 12, RT 03/RW 05"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-200 bg-white text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-100 resize-y"></textarea>
                    </div>
                  </div>

                  {{-- Baris 3: Kecamatan (Area) & Kelurahan --}}
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label for="regArea" class="block text-xs font-bold text-navy mb-1.5">Kecamatan <span class="text-red-500">*</span></label>
                      <select id="regArea" name="area" x-model="area" required
                              class="w-full h-10 px-3.5 rounded-lg border border-slate-200 bg-white text-sm text-navy focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-100">
                        <option value="">Pilih kecamatan</option>
                        @foreach($areas as $ar)
                          <option value="{{ $ar->nama_wilayah }}">{{ $ar->nama_wilayah }}</option>
                        @endforeach
                      </select>
                      <input type="hidden" name="kecamatan" :value="area" />
                    </div>
                    <div>
                      <label for="regKelurahan" class="block text-xs font-bold text-navy mb-1.5">Kelurahan</label>
                      <input type="text" id="regKelurahan" name="kelurahan" x-model="kelurahan" placeholder="Masukkan kelurahan / desa"
                             class="w-full h-10 px-3.5 rounded-lg border border-slate-200 bg-white text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-100" />
                    </div>
                  </div>

                  {{-- Baris 4: Patokan lokasi, Paket internet, Kode voucher --}}
                  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                      <label for="regPatokan" class="block text-xs font-bold text-navy mb-1.5">Patokan lokasi (opsional)</label>
                      <input type="text" id="regPatokan" name="catatan_pemasangan" value="{{ old('catatan_pemasangan') }}" placeholder="Contoh: Dekat Indomaret / sebelah masjid"
                             class="w-full h-10 px-3.5 rounded-lg border border-slate-200 bg-white text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-100" />
                    </div>
                    <div>
                      <label for="regPaket" class="block text-xs font-bold text-navy mb-1.5">Paket internet <span class="text-red-500">*</span></label>
                      <select id="regPaket" name="paket" x-model="selectedPaket" required
                              class="w-full h-10 px-3 rounded-lg border border-slate-200 bg-white text-sm font-semibold text-navy focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-100">
                        @foreach($pakets as $pk)
                          <option value="{{ $pk->nilai_formulir }}">{{ $pk->nama_paket }} – {{ $pk->label_kecepatan }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div>
                      <label for="regVoucher" class="block text-xs font-bold text-navy mb-1.5">Kode voucher (opsional)</label>
                      <div class="flex gap-1.5">
                        <input type="text" id="regVoucher" name="voucher" x-model="voucherCode" @blur="checkVoucher()" placeholder="Masukkan kode voucher"
                               class="flex-1 min-w-0 h-10 px-3 rounded-lg border border-slate-200 bg-white text-sm uppercase text-navy placeholder:normal-case placeholder:text-slate-400 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-100" />
                        <button type="button" @click="checkVoucher()" class="h-10 px-2.5 rounded-lg border border-slate-200 hover:border-[#2563EB] text-xs font-bold text-[#2563EB] transition cursor-pointer shrink-0">
                          Cek
                        </button>
                      </div>
                      <template x-if="voucherFeedback">
                        <p class="text-[11px] font-bold mt-1" :class="voucherFeedback.ok ? 'text-emerald-600' : 'text-red-600'" x-text="voucherFeedback.text"></p>
                      </template>
                    </div>
                  </div>

                  {{-- Foto Depan Rumah (Wajib 1-3 Foto) & Pin Lokasi Opsional --}}
                  <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                      <div>
                        <p class="text-xs font-bold text-navy">Foto Depan Rumah (1 - 3 Foto) <span class="text-red-500">*</span></p>
                        <p class="text-[11px] text-slate-500">Membantu teknisi menemukan lokasi pemasangan lebih cepat.</p>
                      </div>
                      <div class="flex flex-wrap items-center gap-2">
                        <button type="button" @click="$refs.cameraInput.click()" class="px-3 py-1.5 rounded-lg bg-navy hover:bg-navy-soft text-white text-xs font-semibold transition cursor-pointer">
                          Kamera
                        </button>
                        <button type="button" @click="$refs.galleryInput.click()" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:border-[#2563EB] text-navy text-xs font-semibold transition cursor-pointer">
                          Pilih Foto
                        </button>
                        <button type="button" @click="showMapTools = !showMapTools" class="px-3 py-1.5 rounded-lg border border-blue-200 bg-blue-50 text-[#2563EB] text-xs font-semibold transition cursor-pointer">
                          <span x-text="showMapTools ? 'Tutup Peta' : 'Pin Lokasi Maps'">Pin Lokasi Maps</span>
                        </button>
                      </div>
                    </div>

                    <input x-ref="mainFileInput" type="file" name="photos[]" accept="image/*" multiple class="hidden" />
                    <input x-ref="cameraInput" type="file" accept="image/*" capture="environment" class="hidden" @change="addFiles($event.target.files); $event.target.value = ''" />
                    <input x-ref="galleryInput" type="file" accept="image/*" multiple class="hidden" @change="addFiles($event.target.files); $event.target.value = ''" />

                    <template x-if="photoError">
                      <p class="text-xs font-bold text-red-600" x-text="photoError"></p>
                    </template>

                    <template x-if="previews.length > 0">
                      <div class="grid grid-cols-3 gap-2.5">
                        <template x-for="(p, idx) in previews" :key="p.id">
                          <div class="relative rounded-lg overflow-hidden border border-slate-200 bg-white">
                            <img :src="p.url" :alt="p.name" class="w-full h-20 object-cover" />
                            <button type="button" @click="removePhoto(idx)" class="absolute top-1 right-1 bg-red-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded cursor-pointer">Hapus</button>
                          </div>
                        </template>
                      </div>
                    </template>

                    <div x-show="showMapTools" x-cloak class="pt-2 border-t border-slate-200 space-y-2.5">
                      <div class="flex flex-wrap gap-2">
                        <input type="text" x-model="mapSearch" @keydown.enter.prevent="searchMap()" placeholder="Cari jalan atau patokan di peta..."
                               class="flex-1 min-w-0 h-9 px-3 rounded-lg border border-slate-200 bg-white text-xs text-navy" />
                        <button type="button" @click="searchMap()" class="px-3 h-9 rounded-lg border border-slate-300 bg-white text-xs font-bold text-navy cursor-pointer">Cari</button>
                        <button type="button" @click="useCurrentLocation()" class="px-3 h-9 rounded-lg bg-[#2563EB] text-white text-xs font-bold cursor-pointer">Lokasi Saya</button>
                      </div>
                      <div class="w-full h-48 rounded-lg overflow-hidden border border-slate-200 bg-white">
                        <iframe title="Peta Lokasi Rumah" :src="embedUrl" class="w-full h-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                      </div>
                    </div>
                  </div>

                  {{-- Checkbox Persetujuan --}}
                  <label class="flex items-start gap-2.5 text-xs text-slate-600 cursor-pointer pt-1">
                    <input type="checkbox" x-model="agreed" required class="mt-0.5 w-4 h-4 rounded border-slate-300 text-[#2563EB] focus:ring-[#2563EB]" />
                    <span>
                      Saya menyatakan bahwa data yang diisi adalah benar dan setuju dengan
                      <a href="{{ route('faq') }}" class="text-[#2563EB] font-semibold hover:underline">syarat dan ketentuan</a>
                      berlangganan Aryaka Network. <span class="text-red-500">*</span>
                    </span>
                  </label>
                </div>

                {{-- KOLOM KANAN: RINGKASAN PENDAFTARAN --}}
                <aside class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_30px_-18px_rgba(11,25,44,0.18)] p-5 sm:p-6 space-y-4 lg:sticky lg:top-24">
                  <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-blue-50 text-[#2563EB] flex items-center justify-center shrink-0">
                      <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                    </span>
                    <h2 class="text-base font-extrabold text-navy">Ringkasan pendaftaran</h2>
                  </div>

                  {{-- Kartu Paket Dipilih --}}
                  <div class="rounded-xl bg-[#F0F6FF] border border-blue-100 p-4 space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                      <p class="text-xs font-extrabold uppercase tracking-wide text-navy" x-text="currentPaket.name"></p>
                      <span class="px-2.5 py-0.5 rounded-full bg-blue-100 text-[#2563EB] text-[10px] font-bold">Paket Dipilih</span>
                    </div>
                    <p class="text-2xl font-extrabold text-[#2563EB]" x-text="currentPaket.speed"></p>
                    <p class="text-xs text-slate-600 leading-relaxed" x-text="currentPaket.desc"></p>
                  </div>

                  {{-- Rincian Biaya --}}
                  <div class="space-y-2.5 text-xs sm:text-sm pt-1">
                    <div class="flex items-center justify-between text-slate-600">
                      <span>Biaya langganan (per bulan)</span>
                      <span class="font-bold text-navy" x-text="formatRp(currentPaket.price)"></span>
                    </div>
                    <div class="flex items-center justify-between text-slate-600">
                      <span>Biaya pemasangan (sekali bayar)</span>
                      <span class="font-bold text-navy" x-text="currentPaket.install > 0 ? formatRp(currentPaket.install) : 'GRATIS (Rp 0)'"></span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-[#F0F6FF] px-3.5 py-3">
                      <span class="font-extrabold text-navy">Total pembayaran awal</span>
                      <span class="font-extrabold text-[#2563EB] text-base" x-text="formatRp(Number(currentPaket.price) + Number(currentPaket.install))"></span>
                    </div>
                  </div>

                  {{-- Informasi WhatsApp --}}
                  <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3 flex items-start gap-2.5 text-[11px] text-slate-600 leading-relaxed">
                    <svg class="w-4 h-4 text-[#2563EB] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                    <span>WhatsApp digunakan hanya untuk status pendaftaran dan konfirmasi, bukan satu-satunya cara untuk mendaftar.</span>
                  </div>

                  {{-- Tombol Kirim Pendaftaran --}}
                  <button type="submit"
                          class="w-full h-11 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white font-bold text-sm inline-flex items-center justify-center gap-2 shadow-sm transition cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"/><path d="m21.854 2.147-10.94 10.939"/></svg>
                    <span>Kirim Pendaftaran</span>
                  </button>

                  <div class="text-center pt-0.5">
                    <a href="{{ $waHelpHref }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-[#2563EB] transition">
                      <svg class="w-4 h-4 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                      <span>Butuh bantuan? <strong class="text-[#2563EB]">Hubungi WhatsApp</strong></span>
                    </a>
                  </div>
                </aside>
              </div>
            </form>
          @endif
        </div>
      </main>

      {{-- Footer Ramping (sesuai referensi) --}}
      <footer class="bg-white border-t border-slate-200/80 py-5 px-4 sm:px-6 mt-auto">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
          <div class="flex items-center gap-3">
            <img src="{{ $logoSrc }}" alt="Aryaka Network" class="h-7 w-auto object-contain" />
            <span class="hidden md:inline text-slate-400">• Penyedia layanan internet fiber cepat &amp; stabil.</span>
          </div>
          <p>© {{ date('Y') }} Aryaka Network. Semua hak cipta dilindungi.</p>
          <div class="flex items-center gap-4 font-semibold text-slate-600">
            <a href="{{ route('info') }}" class="hover:text-[#2563EB] transition">Kebijakan Privasi</a>
            <span class="text-slate-300">|</span>
            <a href="{{ route('faq') }}" class="hover:text-[#2563EB] transition">Syarat &amp; Ketentuan</a>
            <span class="text-slate-300">|</span>
            <a href="{{ $waHelpHref }}" target="_blank" rel="noopener noreferrer" class="hover:text-[#2563EB] transition">Kontak</a>
          </div>
        </div>
      </footer>
    </div>
  </body>
</html>
