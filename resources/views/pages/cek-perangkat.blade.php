@extends('layouts.app')

@section('title', 'Cek Perangkat — aryaka network')

@section('content')
<section
    x-data="{
        category: '',
        selectCount: '',
        inputCount: '',
        recommendation: null,
        onSelectChange(val) {
            this.selectCount = val;
            if (val) this.inputCount = val === '11' ? '11' : val;
        },
        onInputChange(val) {
            this.inputCount = val;
            const n = parseInt(val, 10);
            if (!Number.isNaN(n) && n >= 1) {
                this.selectCount = n >= 11 ? '11' : String(n);
            } else {
                this.selectCount = '';
            }
        },
        calculate() {
            const inpVal = parseInt(this.inputCount, 10);
            const selVal = parseInt(this.selectCount, 10);
            let count = (!Number.isNaN(inpVal) && inpVal > 0) ? inpVal : ((!Number.isNaN(selVal) && selVal > 0) ? selVal : 0);

            if (!count && this.category === '1-3') count = 2;
            if (!count && this.category === '4-6') count = 5;
            if (!count && this.category === '7+') count = 8;

            if (!count) {
                this.recommendation = { type: 'error' };
                return;
            }

            let paketLabel = 'PAKET LITE - 15 Mbps - Rp 150 Ribu / Bulan';
            let ringkasan = 'Cocok untuk 1-3 perangkat, browsing, media sosial, dan streaming lancar.';
            if (count >= 4 && count <= 6) {
                paketLabel = 'PAKET PLUS - 20 Mbps - Rp 165 Ribu / Bulan';
                ringkasan = 'Cocok untuk 4-6 perangkat, aktivitas keluarga, belajar online, dan streaming bersama.';
            } else if (count >= 7) {
                paketLabel = 'PAKET PRO - 30 Mbps - Rp 220 Ribu / Bulan';
                ringkasan = 'Cocok untuk 7+ perangkat, gaming, kerja intensif, dan streaming 4K.';
            }

            this.recommendation = { type: 'ok', count, paketLabel, ringkasan };
        }
    }"
    class="py-10 sm:py-14 px-4 sm:px-6 bg-slate-50 dark:bg-navy-dark min-h-[75vh]"
>
    <div class="max-w-4xl mx-auto space-y-6">
        <x-info-sub-nav />

        <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-6 sm:p-10 shadow-sm space-y-6">
            <div class="text-center space-y-2 max-w-2xl mx-auto">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-blue dark:text-blue-400">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 16V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v9m16 0H4m16 0 1.28 2.55a1 1 0 0 1-.9 1.45H3.62a1 1 0 0 1-.9-1.45L4 16"/></svg>
                    <span>Cek Perangkat</span>
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-navy dark:text-white">
                    Cek Speed &amp; Jumlah Perangkat
                </h1>
                <p class="text-sm text-slate-600 dark:text-slate-300">
                    Pilih kategori atau masukkan jumlah perangkat yang digunakan agar kami rekomendasikan paket terbaik.
                </p>
            </div>

            <div class="border border-slate-200 dark:border-slate-700 rounded-2xl p-5 sm:p-6 bg-slate-50 dark:bg-navy-dark space-y-5">
                <h2 class="text-lg sm:text-xl font-extrabold text-navy dark:text-white text-center">
                    Cek Jumlah Perangkat
                </h2>

                {{-- 3 Kotak Kategori --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-stretch">
                    @foreach([
                        ['key' => '1-3', 'title' => '[ 1 - 3 Perangkat ]', 'subtitle' => 'Sosmed & Streaming Ringan'],
                        ['key' => '4-6', 'title' => '[ 4 - 6 Perangkat ]', 'subtitle' => 'Keluarga / Belajar Online'],
                        ['key' => '7+', 'title' => '[ 7+ Perangkat ]', 'subtitle' => 'Banyak Perangkat / Game & 4K'],
                    ] as $cat)
                        <button
                            type="button"
                            @click="category = '{{ $cat['key'] }}'"
                            :class="category === '{{ $cat['key'] }}' ? 'border-brand-blue bg-blue-50 dark:bg-blue-950/50 ring-2 ring-blue-100 dark:ring-blue-900' : 'border-slate-300 dark:border-slate-700 bg-white dark:bg-navy hover:border-navy dark:hover:border-blue-400'"
                            class="p-4 rounded-xl border text-left transition cursor-pointer flex flex-col justify-between gap-1.5"
                        >
                            <span class="block font-bold text-sm text-navy dark:text-white">{{ $cat['title'] }}</span>
                            <span class="block text-xs sm:text-sm text-slate-600 dark:text-slate-300">{{ $cat['subtitle'] }}</span>
                        </button>
                    @endforeach
                </div>

                {{-- Dropdown Jumlah & Input Angka --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="selectDeviceCount" class="block text-sm font-bold text-navy dark:text-white">
                            -- Pilih Jumlah --
                        </label>
                        <select
                            id="selectDeviceCount"
                            :value="selectCount"
                            @change="onSelectChange($event.target.value)"
                            class="w-full h-11 px-4 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-navy dark:text-slate-100 text-sm font-medium focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100"
                        >
                            <option value="">-- Pilih Jumlah --</option>
                            @for($n = 1; $n <= 10; $n++)
                                <option value="{{ $n }}">{{ $n }}</option>
                            @endfor
                            <option value="11">10+</option>
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label for="inputDeviceCount" class="block text-sm font-bold text-navy dark:text-white">
                            Atau Input Angka
                        </label>
                        <input
                            type="number"
                            id="inputDeviceCount"
                            min="1"
                            placeholder="Contoh: 5"
                            :value="inputCount"
                            @input="onInputChange($event.target.value)"
                            class="w-full h-11 px-4 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-navy dark:text-slate-100 text-sm font-medium focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100"
                        />
                    </div>
                </div>

                <button
                    type="button"
                    @click="calculate()"
                    class="w-full h-11 bg-brand-blue hover:bg-brand-blue-dark text-white font-bold text-sm px-6 rounded-xl transition cursor-pointer shadow-xs"
                >
                    Cek Rekomendasi Paket
                </button>

                <template x-if="recommendation && recommendation.type === 'error'">
                    <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-700 text-xs sm:text-sm text-amber-900 dark:text-amber-200 font-semibold text-center flex items-center justify-center gap-2">
                        <span>Pilih kategori perangkat atau masukkan jumlah perangkat terlebih dahulu.</span>
                    </div>
                </template>

                <template x-if="recommendation && recommendation.type === 'ok'">
                    <div class="p-5 rounded-xl bg-blue-50 dark:bg-blue-950/40 border border-brand-blue text-xs sm:text-sm text-navy dark:text-slate-100 space-y-2.5 text-center">
                        <p class="text-xs text-slate-600 dark:text-slate-300">
                            Jumlah perangkat terdeteksi:
                            <strong x-text="recommendation.count + (recommendation.count >= 11 ? '+' : '') + ' perangkat'"></strong>
                        </p>
                        <p class="font-extrabold text-brand-blue dark:text-blue-400 text-sm sm:text-base inline-flex items-center justify-center gap-1.5">
                            <span x-text="'Rekomendasi: ' + recommendation.paketLabel"></span>
                        </p>
                        <p class="text-slate-600 dark:text-slate-300" x-text="recommendation.ringkasan"></p>
                        <div class="pt-1">
                            <a :href="'{{ route('daftar') }}?paket=' + encodeURIComponent(recommendation.paketLabel)"
                               class="inline-block px-5 py-2.5 rounded-xl bg-brand-blue hover:bg-brand-blue-dark text-white font-bold text-xs sm:text-sm transition">
                                Daftar Paket Ini
                            </a>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</section>
@endsection
