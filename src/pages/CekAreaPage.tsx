import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { MapPin, CheckCircle2, AlertCircle, MessageCircle } from 'lucide-react';
import { useApp } from '../context/AppContext';
import { InfoSubNav } from '../components/InfoSubNav';

export const CekAreaPage: React.FC = () => {
  const { siteConfig } = useApp();
  const navigate = useNavigate();
  const [selectedArea, setSelectedArea] = useState('');
  const [result, setResult] = useState<
    | null
    | { type: 'empty' }
    | { type: 'covered'; area: string }
    | { type: 'uncovered'; area: string }
  >(null);

  const handleCheck = () => {
    if (!selectedArea) {
      setResult({ type: 'empty' });
      return;
    }
    const isCovered = siteConfig.areas.some(
      (a) => a.trim().toLowerCase() === selectedArea.trim().toLowerCase()
    );
    setResult(isCovered ? { type: 'covered', area: selectedArea } : { type: 'uncovered', area: selectedArea });
  };

  const waManualHref = `https://wa.me/${siteConfig.contact.waDaftar}?text=${encodeURIComponent(
    'Halo admin, saya mau cek area Aryaka Network'
  )}`;

  return (
    <section className="py-10 sm:py-14 px-4 sm:px-6 bg-slate-50 min-h-[75vh]">
      <div className="max-w-4xl mx-auto space-y-6">
        <InfoSubNav />

        <div className="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-sm space-y-6">
          <div className="text-center space-y-2 max-w-2xl mx-auto">
            <span className="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-blue">
              <MapPin className="w-3.5 h-3.5" />
              <span>Cek Area</span>
            </span>
            <h1 className="text-2xl sm:text-3xl font-extrabold text-navy">
              Cek Area / Cek Coverage
            </h1>
            <p className="text-sm text-slate-600">
              Pilih area Anda pada dropdown di bawah untuk mengecek ketersediaan jaringan aryaka
              network.
            </p>
          </div>

          <div className="border border-slate-200 rounded-2xl p-5 sm:p-6 bg-slate-50 space-y-5">
            <div className="space-y-2">
              <label htmlFor="selectCoverageArea" className="block text-sm font-bold text-navy">
                Pilih Area
              </label>
              <div className="flex flex-col sm:flex-row gap-3">
                <select
                  id="selectCoverageArea"
                  value={selectedArea}
                  onChange={(e) => setSelectedArea(e.target.value)}
                  className="flex-1 h-11 px-4 rounded-xl border border-slate-300 bg-white text-navy font-medium text-sm focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100 min-w-0"
                >
                  <option value="">-- Pilih Area Kamu --</option>
                  {siteConfig.areas.map((area) => (
                    <option key={area} value={area}>
                      {area}
                    </option>
                  ))}
                </select>
                <button
                  type="button"
                  onClick={handleCheck}
                  className="w-full sm:w-auto h-11 bg-brand-blue hover:bg-brand-blue-dark text-white font-bold text-sm px-6 rounded-xl transition cursor-pointer shrink-0 shadow-xs"
                >
                  Cek Area
                </button>
              </div>
            </div>

            {result?.type === 'empty' && (
              <div className="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-900 font-semibold text-center flex items-center justify-center gap-2">
                <AlertCircle className="w-4 h-4 shrink-0" />
                <span>Silakan pilih area terlebih dahulu sebelum mengecek ketersediaan jaringan.</span>
              </div>
            )}

            {result?.type === 'covered' && (
              <div className="p-5 rounded-xl bg-blue-50 border border-brand-blue text-xs sm:text-sm text-navy space-y-2.5 text-center">
                <p className="font-extrabold text-brand-blue inline-flex items-center justify-center gap-1.5 text-sm sm:text-base">
                  <CheckCircle2 className="w-5 h-5" />
                  <span>Area Tercover: {result.area}</span>
                </p>
                <p className="text-slate-700 leading-relaxed">
                  Jaringan aryaka network tersedia di area {result.area}. Semua paket GRATIS Biaya
                  Pemasangan &amp; GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama
                  berlangganan.
                </p>
                <div className="pt-1">
                  <button
                    type="button"
                    onClick={() => navigate('/daftar')}
                    className="px-5 py-2.5 rounded-xl bg-brand-blue hover:bg-brand-blue-dark text-white font-bold text-xs sm:text-sm transition cursor-pointer"
                  >
                    Daftar Sekarang
                  </button>
                </div>
              </div>
            )}

            {result?.type === 'uncovered' && (
              <div className="p-5 rounded-xl bg-amber-50 border border-amber-300 text-xs sm:text-sm text-navy space-y-2.5 text-center">
                <p className="font-extrabold text-amber-900 text-sm sm:text-base">
                  Belum Tercover: {result.area}
                </p>
                <p className="text-slate-700">
                  Area {result.area} belum terdaftar pada coverage otomatis kami. Silakan konfirmasi
                  manual bersama Admin melalui WhatsApp.
                </p>
                <a
                  href={`https://wa.me/${siteConfig.contact.waDaftar}?text=${encodeURIComponent(
                    `Halo Admin aryaka network, saya ingin cek ketersediaan jaringan di area ${result.area}.`
                  )}`}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-block mt-1 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm transition"
                >
                  Hubungi Admin via WhatsApp
                </a>
              </div>
            )}

            <div className="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-slate-600">
              <span>
                Cek manual bersama Admin aryaka network melalui tombol WhatsApp bila area Anda belum
                tercantum.
              </span>
              <a
                href={waManualHref}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shrink-0 transition"
              >
                <MessageCircle className="w-4 h-4" />
                <span>Chat WhatsApp Admin</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};
