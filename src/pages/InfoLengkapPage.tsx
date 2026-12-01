import React from 'react';
import { Info, Sparkles, Megaphone, Clock, Ticket } from 'lucide-react';
import { useApp } from '../context/AppContext';
import { InfoSubNav } from '../components/InfoSubNav';

export const InfoLengkapPage: React.FC = () => {
  const { siteConfig, vouchers } = useApp();
  const cfg = siteConfig;

  const promoActiveText =
    cfg.promo && cfg.promo.status === 'aktif'
      ? `${cfg.promo.judul || 'Promo'}: ${cfg.promo.isi || ''} (${cfg.promo.mulai || '-'} s/d ${cfg.promo.akhir || '-'})`
      : `${cfg.dashboardInfo?.promoTitle || 'PROMO TERBARU'}: ${cfg.dashboardInfo?.promoBody || ''}`;

  const annText =
    cfg.pengumuman && cfg.pengumuman.status === 'aktif'
      ? `${cfg.pengumuman.judul || 'Pengumuman'}: ${cfg.pengumuman.isi || ''}`
      : `${cfg.dashboardInfo?.announcementTitle || 'PENGUMUMAN LAYANAN'}: ${cfg.dashboardInfo?.announcementBody || ''}`;

  const opText = `${cfg.dashboardInfo?.operationalTitle || 'JAM OPERASIONAL'}: ${cfg.contact?.jamLayanan || '08.00 - 17.00 WIB'} (${cfg.dashboardInfo?.operationalBody || ''})`;
  const instText = `${cfg.dashboardInfo?.installTitle || 'INFO PEMASANGAN'}: ${cfg.dashboardInfo?.installBody || ''}`;

  const voucherSummary = vouchers.length
    ? vouchers
        .map((v) => `${v.code} (${v.discount}) - ${v.status === 'aktif' ? 'Aktif' : 'Nonaktif'}`)
        .join(' | ')
    : 'Belum ada kode voucher aktif.';

  return (
    <section className="py-10 sm:py-14 px-4 sm:px-6 bg-slate-50 min-h-[75vh]">
      <div className="max-w-5xl mx-auto space-y-6">
        <InfoSubNav />

        <div className="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm text-center space-y-2">
          <span className="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-blue">
            <Info className="w-3.5 h-3.5" />
            <span>Pusat Informasi</span>
          </span>
          <h1 className="text-2xl sm:text-3xl font-extrabold text-navy">
            Informasi Lengkap aryaka network
          </h1>
          <p className="text-xs sm:text-sm text-slate-600">
            Promo, Pengumuman, Gangguan, Jam Operasional, Voucher, dan Update Layanan.
          </p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div className="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
            <div className="flex items-center gap-2.5">
              <span className="w-9 h-9 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center shrink-0">
                <Sparkles className="w-4 h-4" />
              </span>
              <h2 className="text-base font-extrabold text-brand-blue">Promo Layanan</h2>
            </div>
            <p className="text-sm text-slate-700 leading-relaxed">{promoActiveText}</p>
          </div>

          <div className="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
            <div className="flex items-center gap-2.5">
              <span className="w-9 h-9 rounded-xl bg-slate-100 text-navy flex items-center justify-center shrink-0">
                <Megaphone className="w-4 h-4" />
              </span>
              <h2 className="text-base font-extrabold text-navy">Pengumuman &amp; Gangguan</h2>
            </div>
            <p className="text-sm text-slate-700 leading-relaxed">{annText}</p>
          </div>

          <div className="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
            <div className="flex items-center gap-2.5">
              <span className="w-9 h-9 rounded-xl bg-slate-100 text-navy flex items-center justify-center shrink-0">
                <Clock className="w-4 h-4" />
              </span>
              <h2 className="text-base font-extrabold text-navy">Jam Operasional &amp; Pemasangan</h2>
            </div>
            <p className="text-sm text-slate-700 leading-relaxed">{opText}</p>
            <p className="text-sm text-slate-700 leading-relaxed">{instText}</p>
          </div>

          <div className="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
            <div className="flex items-center gap-2.5">
              <span className="w-9 h-9 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center shrink-0">
                <Ticket className="w-4 h-4" />
              </span>
              <h2 className="text-base font-extrabold text-brand-blue">
                Voucher &amp; Update Layanan
              </h2>
            </div>
            <p className="text-sm text-slate-700 leading-relaxed">{voucherSummary}</p>
          </div>
        </div>
      </div>
    </section>
  );
};
