@extends('layouts.app')

@section('title', 'Speedtest — aryaka network')

@section('content')
<section
    x-data="{
        download: '-',
        upload: '-',
        ping: '-',
        jitter: '-',
        progress: 0,
        isRunning: false,
        statusText: 'Klik tombol MULAI TES untuk memulai pengukuran kecepatan.',
        async runSpeedtest() {
            if (this.isRunning) return;
            this.isRunning = true;
            this.progress = 5;
            this.download = '-';
            this.upload = '-';
            this.ping = '-';
            this.jitter = '-';
            this.statusText = 'Mengukur latency (ping & jitter)...';

            try {
                // 1. Real Ping & Jitter (4 samples)
                const pings = [];
                for (let i = 0; i < 4; i++) {
                    const t0 = performance.now();
                    await fetch('{{ route('api.speedtest.ping') }}?_=' + Date.now() + '_' + i, { cache: 'no-store' });
                    pings.push(performance.now() - t0);
                    this.progress = 5 + (i + 1) * 5;
                }
                const avgPing = Math.max(1, Math.round(pings.reduce((a, b) => a + b, 0) / pings.length));
                const diffs = [];
                for (let i = 1; i < pings.length; i++) diffs.push(Math.abs(pings[i] - pings[i - 1]));
                const avgJitter = diffs.length ? (diffs.reduce((a, b) => a + b, 0) / diffs.length).toFixed(1) : '0.0';
                this.ping = String(avgPing);
                this.jitter = String(avgJitter);

                // 2. Real Download Speed (3 rounds x 1024 KB)
                this.statusText = 'Mengukur kecepatan download...';
                let totalDlBytes = 0;
                const dlStart = performance.now();
                for (let i = 0; i < 3; i++) {
                    const res = await fetch('{{ route('api.speedtest.download') }}?size_kb=1024&_=' + Date.now() + '_' + i, { cache: 'no-store' });
                    const buf = await res.arrayBuffer();
                    totalDlBytes += buf.byteLength;
                    const elapsedSec = Math.max(0.001, (performance.now() - dlStart) / 1000);
                    this.download = ((totalDlBytes * 8) / elapsedSec / 1_000_000).toFixed(1);
                    this.progress = 25 + (i + 1) * 15;
                }

                // 3. Real Upload Speed (2 rounds x 512 KB)
                this.statusText = 'Mengukur kecepatan upload...';
                const payload = new Uint8Array(512 * 1024);
                let totalUlBytes = 0;
                const ulStart = performance.now();
                const csrf = document.querySelector('meta[name=csrf-token]').content;
                for (let i = 0; i < 2; i++) {
                    await fetch('{{ route('api.speedtest.upload') }}?_=' + Date.now() + '_' + i, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/octet-stream',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: payload
                    });
                    totalUlBytes += payload.byteLength;
                    const elapsedSec = Math.max(0.001, (performance.now() - ulStart) / 1000);
                    this.upload = ((totalUlBytes * 8) / elapsedSec / 1_000_000).toFixed(1);
                    this.progress = 70 + (i + 1) * 15;
                }

                this.progress = 100;
                this.statusText = `Selesai: Download ${this.download} Mbps • Upload ${this.upload} Mbps • Ping ${this.ping} ms (Jitter ${this.jitter} ms).`;
            } catch (err) {
                this.statusText = 'Gagal menyelesaikan pengukuran kecepatan. Pastikan koneksi internet Anda aktif lalu coba lagi.';
            } finally {
                this.isRunning = false;
            }
        }
    }"
    class="py-10 sm:py-14 px-4 sm:px-6 bg-slate-50 dark:bg-navy-dark min-h-[75vh]"
>
    <div class="max-w-3xl mx-auto space-y-6">
        <x-info-sub-nav />

        <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-6 sm:p-10 shadow-sm space-y-6">
            <div class="text-center space-y-2">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-blue dark:text-blue-400">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 14 4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/></svg>
                    <span>Cek Kecepatan Koneksi</span>
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-navy dark:text-white">
                    Speedtest aryaka network
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                    Uji kecepatan Download, Upload, dan Ping koneksi Anda langsung di halaman ini.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-3 sm:gap-5 text-center">
                <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 dark:bg-navy-dark border border-slate-200 dark:border-slate-700">
                    <p class="text-[11px] sm:text-xs font-bold text-slate-500 dark:text-slate-400 uppercase inline-flex items-center justify-center gap-1">
                        <svg class="w-3.5 h-3.5 text-brand-blue dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg>
                        <span>Download</span>
                    </p>
                    <p class="text-2xl sm:text-4xl font-extrabold text-brand-blue dark:text-blue-400 mt-2 tabular-nums" x-text="download">-</p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 font-semibold">Mbps</p>
                </div>

                <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 dark:bg-navy-dark border border-slate-200 dark:border-slate-700">
                    <p class="text-[11px] sm:text-xs font-bold text-slate-500 dark:text-slate-400 uppercase inline-flex items-center justify-center gap-1">
                        <svg class="w-3.5 h-3.5 text-navy dark:text-slate-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg>
                        <span>Upload</span>
                    </p>
                    <p class="text-2xl sm:text-4xl font-extrabold text-navy dark:text-white mt-2 tabular-nums" x-text="upload">-</p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 font-semibold">Mbps</p>
                </div>

                <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 dark:bg-navy-dark border border-slate-200 dark:border-slate-700">
                    <p class="text-[11px] sm:text-xs font-bold text-slate-500 dark:text-slate-400 uppercase inline-flex items-center justify-center gap-1">
                        <svg class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"/></svg>
                        <span>Ping</span>
                    </p>
                    <p class="text-2xl sm:text-4xl font-extrabold text-navy dark:text-white mt-2 tabular-nums" x-text="ping">-</p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 font-semibold">ms</p>
                </div>
            </div>

            {{-- Live progress bar --}}
            <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                <div class="h-full bg-brand-blue rounded-full transition-all duration-150" :style="'width: ' + progress + '%'"></div>
            </div>

            <p class="text-xs sm:text-sm font-semibold text-slate-600 dark:text-slate-300 text-center" x-text="statusText"></p>

            <div class="text-center space-y-2.5">
                <button
                    type="button"
                    :disabled="isRunning"
                    @click="runSpeedtest()"
                    class="inline-flex items-center gap-2 bg-brand-blue hover:bg-brand-blue-dark disabled:opacity-60 text-white font-extrabold text-sm px-8 py-3.5 rounded-xl transition cursor-pointer shadow-sm"
                >
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><polygon points="6 3 20 12 6 21 6 3"/></svg>
                    <span x-text="isRunning ? 'MENGUKUR...' : 'MULAI TES'">MULAI TES</span>
                </button>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 text-center pt-1">
                    Pengukuran throughput langsung ke server aryaka network
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
