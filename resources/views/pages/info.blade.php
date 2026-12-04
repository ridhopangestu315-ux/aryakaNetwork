@extends('layouts.app')

@section('title', 'Informasi Lengkap — aryaka network')

@section('content')
@php
 $cfg = $siteConfig;
 $promoActiveText = (($cfg['promo']['status'] ?? '') === 'aktif')
 ? ($cfg['promo']['judul'] ?? 'Promo') . ': ' . ($cfg['promo']['isi'] ?? '') . ' (' . ($cfg['promo']['mulai'] ?? '-') . ' s/d ' . ($cfg['promo']['akhir'] ?? '-') . ')'
 : ($cfg['dashboardInfo']['promoTitle'] ?? 'PROMO TERBARU') . ': ' . ($cfg['dashboardInfo']['promoBody'] ?? '');

 $annText = (($cfg['pengumuman']['status'] ?? '') === 'aktif')
 ? ($cfg['pengumuman']['judul'] ?? 'Pengumuman') . ': ' . ($cfg['pengumuman']['isi'] ?? '')
 : ($cfg['dashboardInfo']['announcementTitle'] ?? 'PENGUMUMAN LAYANAN') . ': ' . ($cfg['dashboardInfo']['announcementBody'] ?? '');

 $opText = ($cfg['dashboardInfo']['operationalTitle'] ?? 'JAM OPERASIONAL') . ': ' . ($cfg['contact']['jamLayanan'] ?? '08.00 - 17.00 WIB') . ' (' . ($cfg['dashboardInfo']['operationalBody'] ?? '') . ')';
 $instText = ($cfg['dashboardInfo']['installTitle'] ?? 'INFO PEMASANGAN') . ': ' . ($cfg['dashboardInfo']['installBody'] ?? '');

 $voucherSummary = $vouchers->count()
 ? $vouchers->map(fn ($v) => "{$v->kode_voucher} ({$v->deskripsi}) - " . ($v->status_label === 'aktif' ? 'Aktif' : 'Nonaktif'))->implode(' | ')
 : 'Belum ada kode voucher aktif.';
@endphp

<section class="py-10 sm:py-14 px-4 sm:px-6 bg-slate-50 min-h-[75vh]">
 <div class="max-w-5xl mx-auto space-y-6">
 <x-info-sub-nav />

 <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm text-center space-y-2">
 <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-blue ">
 <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
 <span>Pusat Informasi</span>
 </span>
 <h1 class="text-2xl sm:text-3xl font-extrabold text-navy ">
 Informasi Lengkap aryaka network
 </h1>
 <p class="text-xs sm:text-sm text-slate-600 ">
 Promo, Pengumuman, Gangguan, Jam Operasional, Voucher, dan Update Layanan.
 </p>
 </div>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
 <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
 <div class="flex items-center gap-2.5">
 <span class="w-9 h-9 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center shrink-0">
 <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/></svg>
 </span>
 <h2 class="text-base font-extrabold text-brand-blue ">Promo Layanan</h2>
 </div>
 <p class="text-sm text-slate-700 leading-relaxed">{{ $promoActiveText }}</p>
 </div>

 <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
 <div class="flex items-center gap-2.5">
 <span class="w-9 h-9 rounded-xl bg-slate-100 text-navy flex items-center justify-center shrink-0">
 <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
 </span>
 <h2 class="text-base font-extrabold text-navy ">Pengumuman &amp; Gangguan</h2>
 </div>
 <p class="text-sm text-slate-700 leading-relaxed">{{ $annText }}</p>
 </div>

 <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
 <div class="flex items-center gap-2.5">
 <span class="w-9 h-9 rounded-xl bg-slate-100 text-navy flex items-center justify-center shrink-0">
 <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
 </span>
 <h2 class="text-base font-extrabold text-navy ">Jam Operasional &amp; Pemasangan</h2>
 </div>
 <p class="text-sm text-slate-700 leading-relaxed">{{ $opText }}</p>
 <p class="text-sm text-slate-700 leading-relaxed">{{ $instText }}</p>
 </div>

 <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
 <div class="flex items-center gap-2.5">
 <span class="w-9 h-9 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center shrink-0">
 <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/></svg>
 </span>
 <h2 class="text-base font-extrabold text-brand-blue ">Voucher &amp; Update Layanan</h2>
 </div>
 <p class="text-sm text-slate-700 leading-relaxed">{{ $voucherSummary }}</p>
 </div>
 </div>
 </div>
</section>
@endsection
