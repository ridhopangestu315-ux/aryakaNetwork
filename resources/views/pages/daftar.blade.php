@extends('layouts.app')

@section('title', 'Pendaftaran Pelanggan Baru — aryaka network')

@section('content')
@php
    $paketOptions = $pakets->pluck('form_value')->all();
    if ($preselectedPaket && !in_array($preselectedPaket, $paketOptions, true)) {
        $paketOptions[] = $preselectedPaket;
    }
    $initialArea = old('area', request()->query('area', ''));
@endphp

<section class="py-10 sm:py-14 px-4 sm:px-6 bg-slate-50 dark:bg-navy-dark min-h-[75vh]">
    <div class="max-w-3xl mx-auto bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-6 sm:p-10 shadow-sm">
        <div class="mb-6 flex items-center justify-between gap-2 flex-wrap">
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-navy dark:text-slate-100 hover:bg-navy hover:text-white hover:border-navy dark:hover:bg-brand-blue transition text-xs font-bold">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                <span>Kembali ke Beranda</span>
            </a>
            <span class="text-xs text-slate-500 dark:text-slate-400 font-semibold">/daftar</span>
        </div>

        <div class="text-center mb-8">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-navy dark:text-white mb-2">
                Formulir Pendaftaran Pelanggan Baru Aryaka Lintas Media
            </h1>
            <p class="text-sm text-slate-600 dark:text-slate-300">
                Semua paket aryaka network <strong class="text-brand-blue dark:text-blue-400">GRATIS Biaya Pemasangan</strong>.
            </p>
        </div>

        @if(session('registration_success'))
            <div class="p-6 sm:p-8 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-300 dark:border-emerald-700 text-navy dark:text-slate-100 space-y-5 text-center">
                <svg class="w-12 h-12 text-emerald-600 dark:text-emerald-400 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                <p class="font-extrabold text-base sm:text-lg leading-relaxed">
                    Pendaftaran terkirim, Admin akan menghubungi Anda via WhatsApp.
                </p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('home') }}"
                       class="bg-navy hover:bg-navy-soft text-white font-bold text-xs sm:text-sm px-5 py-2.5 rounded-xl transition">
                        Kembali ke Beranda
                    </a>
                    @if(session('submitted_wa_href'))
                        <a href="{{ session('submitted_wa_href') }}" target="_blank" rel="noopener noreferrer"
                           class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm px-5 py-2.5 rounded-xl transition">
                            Chat WhatsApp Admin
                        </a>
                    @endif
                </div>
            </div>
        @else
            @if($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 text-xs sm:text-sm text-red-700 dark:text-red-300 space-y-1">
                    @foreach($errors->all() as $err)
                        <p class="font-bold">• {{ $err }}</p>
                    @endforeach
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('daftar.store') }}"
                enctype="multipart/form-data"
                x-data="{
                    lat: {{ old('lat', -6.2383) }},
                    lng: {{ old('lng', 106.9756) }},
                    mapSearch: '',
                    searchingMap: false,
                    voucherCode: @js(old('voucher', '')),
                    voucherFeedback: null,
                    previews: [],
                    photoError: '',
                    get embedUrl() {
                        return `https://www.google.com/maps?q=${Number(this.lat).toFixed(6)},${Number(this.lng).toFixed(6)}&z=15&hl=id&output=embed`;
                    },
                    async checkVoucher() {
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
                    },
                    useCurrentLocation() {
                        const alamatEl = document.getElementById('regAlamat');
                        if (!navigator.geolocation) {
                            this.lat = -6.2383;
                            this.lng = 106.9756;
                            if (alamatEl && !alamatEl.value.trim()) alamatEl.value = 'Bekasi, Jawa Barat, Indonesia';
                            return;
                        }
                        navigator.geolocation.getCurrentPosition(
                            (pos) => {
                                this.lat = pos.coords.latitude;
                                this.lng = pos.coords.longitude;
                                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${encodeURIComponent(this.lat)}&lon=${encodeURIComponent(this.lng)}&accept-language=id`)
                                    .then(r => r.json())
                                    .then(data => {
                                        if (data?.display_name && alamatEl && !alamatEl.value.trim()) {
                                            alamatEl.value = data.display_name;
                                        }
                                    }).catch(() => {});
                            },
                            () => {
                                this.lat = -6.2383;
                                this.lng = 106.9756;
                            }
                        );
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
                                    const item = list[0];
                                    this.lat = Number(item.lat) || -6.2383;
                                    this.lng = Number(item.lon) || 106.9756;
                                    const alamatEl = document.getElementById('regAlamat');
                                    if (item.display_name && alamatEl && !alamatEl.value.trim()) {
                                        alamatEl.value = item.display_name;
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
                            const url = URL.createObjectURL(file);
                            this.previews.push({ id: Date.now() + Math.random(), name: file.name, url, file });
                        });
                        this.syncFilesToInput();
                    },
                    removePhoto(idx) {
                        URL.revokeObjectURL(this.previews[idx].url);
                        this.previews.splice(idx, 1);
                        this.syncFilesToInput();
                    }
                }"
                class="space-y-5"
            >
                @csrf
                <input type="hidden" name="lat" :value="lat" />
                <input type="hidden" name="lng" :value="lng" />

                {{-- 1. Nama Lengkap --}}
                <div>
                    <label for="regNama" class="block text-sm font-bold text-navy dark:text-white mb-1.5">Nama Lengkap *</label>
                    <input type="text" id="regNama" name="nama" required value="{{ old('nama') }}" placeholder="Nama lengkap Anda"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100 focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100" />
                </div>

                {{-- 2. No HP / WhatsApp --}}
                <div>
                    <label for="regHp" class="block text-sm font-bold text-navy dark:text-white mb-1.5">No HP / WhatsApp *</label>
                    <input type="tel" id="regHp" name="hp" required value="{{ old('hp') }}" placeholder="Contoh: 081234567890"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100 focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100" />
                </div>

                {{-- 3. Area --}}
                <div>
                    <label for="regArea" class="block text-sm font-bold text-navy dark:text-white mb-1.5">Area *</label>
                    <input type="text" id="regArea" name="area" required value="{{ $initialArea }}" placeholder="Contoh: Kodam Mustikajaya"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100 focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100" />
                </div>

                {{-- 4. Paket Dipilih --}}
                <div>
                    <label for="regPaket" class="block text-sm font-bold text-navy dark:text-white mb-1.5">Paket Dipilih *</label>
                    <select id="regPaket" name="paket"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm font-semibold text-navy dark:text-slate-100 focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100">
                        @foreach($paketOptions as $opt)
                            <option value="{{ $opt }}" @selected($preselectedPaket === $opt)>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Kode Voucher --}}
                <div>
                    <label for="regVoucher" class="block text-sm font-bold text-navy dark:text-white mb-1.5">Kode Voucher (Opsional)</label>
                    <div class="flex gap-2">
                        <input type="text" id="regVoucher" name="voucher" x-model="voucherCode" placeholder="Contoh: MERDEKA50"
                               class="flex-1 min-w-0 px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm uppercase text-navy dark:text-slate-100 focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100" />
                        <button type="button" @click="checkVoucher()"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-brand-blue text-brand-blue dark:text-blue-400 hover:bg-brand-blue hover:text-white text-xs sm:text-sm font-bold transition cursor-pointer shrink-0">
                            <span>Pakai Voucher</span>
                        </button>
                    </div>
                    <template x-if="voucherFeedback">
                        <p class="text-xs font-bold mt-1.5" :class="voucherFeedback.ok ? 'text-emerald-700 dark:text-emerald-400' : 'text-red-600 dark:text-red-400'" x-text="voucherFeedback.text"></p>
                    </template>
                </div>

                {{-- 5. PIN LOKASI RUMAH DI GOOGLE MAPS --}}
                <div class="border border-slate-200 dark:border-slate-700 rounded-2xl p-4 sm:p-5 bg-slate-50 dark:bg-navy-dark space-y-3.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-sm font-extrabold text-navy dark:text-white inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-brand-blue dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>Pin Lokasi Rumah di Google Maps</span>
                            </h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                Geser atau zoom peta seperti pesan Gojek / Grab untuk menentukan titik lokasi.
                            </p>
                        </div>
                        <button type="button" @click="useCurrentLocation()"
                                class="inline-flex items-center gap-1.5 bg-navy hover:bg-navy-soft dark:bg-brand-blue dark:hover:bg-brand-blue-dark text-white text-xs font-bold px-3.5 py-2 rounded-xl transition cursor-pointer">
                            <span>Gunakan Lokasi Saya Saat Ini</span>
                        </button>
                    </div>

                    <div class="flex gap-2">
                        <input type="text" x-model="mapSearch" @keydown.enter.prevent="searchMap()" placeholder="Cari alamat / ketik nama jalan / patokan"
                               class="flex-1 min-w-0 px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-sm text-navy dark:text-slate-100 focus:outline-none focus:border-brand-blue" />
                        <button type="button" @click="searchMap()" :disabled="searchingMap"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-navy dark:border-slate-600 text-navy dark:text-slate-100 font-bold text-xs hover:bg-navy hover:text-white transition cursor-pointer shrink-0">
                            <span x-text="searchingMap ? '...' : 'Cari'">Cari</span>
                        </button>
                    </div>

                    <div class="w-full h-64 sm:h-72 rounded-xl overflow-hidden border border-slate-300 dark:border-slate-700 bg-white">
                        <iframe title="Peta Lokasi Rumah" :src="embedUrl" class="w-full h-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>

                {{-- 6. Alamat Lengkap --}}
                <div>
                    <label for="regAlamat" class="block text-sm font-bold text-navy dark:text-white mb-1.5">Alamat Lengkap *</label>
                    <textarea id="regAlamat" name="alamat" rows="2" required placeholder="Alamat otomatis terisi saat pin dipasang atau ketik alamat manual di sini"
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100 focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100">{{ old('alamat') }}</textarea>
                </div>

                {{-- 7. FOTO DEPAN RUMAH --}}
                <div class="border border-slate-200 dark:border-slate-700 rounded-2xl p-4 sm:p-5 bg-slate-50 dark:bg-navy-dark space-y-3">
                    <div>
                        <h2 class="text-sm font-extrabold text-navy dark:text-white">
                            Foto Depan Rumah - Wajib Diisi (1 - 3 Foto) *
                        </h2>
                        <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">
                            Foto depan rumah untuk mempermudah teknisi menemukan lokasi pemasangan
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button type="button" @click="$refs.cameraInput.click()"
                                class="inline-flex items-center gap-1.5 bg-navy hover:bg-navy-soft dark:bg-brand-blue text-white text-xs font-bold px-4 py-2.5 rounded-xl transition cursor-pointer">
                            <span>Ambil Foto Pakai Kamera</span>
                        </button>
                        <button type="button" @click="$refs.galleryInput.click()"
                                class="inline-flex items-center gap-1.5 border border-navy dark:border-slate-600 text-navy dark:text-slate-100 bg-white dark:bg-navy hover:bg-navy hover:text-white text-xs font-bold px-4 py-2.5 rounded-xl transition cursor-pointer">
                            <span>Pilih Dari Galeri</span>
                        </button>
                    </div>

                    {{-- Real form input submitted to Laravel --}}
                    <input x-ref="mainFileInput" type="file" name="photos[]" accept="image/*" multiple class="hidden" />
                    <input x-ref="cameraInput" type="file" accept="image/*" capture="environment" class="hidden" @change="addFiles($event.target.files); $event.target.value = ''" />
                    <input x-ref="galleryInput" type="file" accept="image/*" multiple class="hidden" @change="addFiles($event.target.files); $event.target.value = ''" />

                    <template x-if="photoError">
                        <p class="text-xs font-bold text-red-600 dark:text-red-400" x-text="photoError"></p>
                    </template>

                    <template x-if="previews.length > 0">
                        <div class="grid grid-cols-3 gap-3 pt-1">
                            <template x-for="(p, idx) in previews" :key="p.id">
                                <div class="relative rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-white">
                                    <img :src="p.url" :alt="p.name" class="w-full h-24 object-cover" />
                                    <button type="button" @click="removePhoto(idx)"
                                            class="absolute top-1.5 right-1.5 inline-flex items-center gap-1 bg-red-600 hover:bg-red-700 text-white text-[10px] font-bold px-2 py-0.5 rounded-md cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed text-center px-2">
                    Dengan mendaftar, pelanggan menyetujui alat Modem Fiber / ONT + Router WiFi dipinjamkan selama berlangganan dan akan dikembalikan jika berhenti berlangganan.
                </p>

                <button type="submit"
                        class="w-full bg-brand-blue hover:bg-brand-blue-dark text-white font-bold py-3.5 rounded-xl transition text-sm tracking-wide cursor-pointer shadow-sm">
                    KIRIM PENDAFTARAN
                </button>
            </form>
        @endif
    </div>
</section>
@endsection
