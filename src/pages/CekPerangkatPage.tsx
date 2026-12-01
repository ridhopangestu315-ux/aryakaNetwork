import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { Laptop, CheckCircle2, AlertCircle } from 'lucide-react';
import { useApp } from '../context/AppContext';
import { InfoSubNav } from '../components/InfoSubNav';

type CategoryKey = '' | '1-3' | '4-6' | '7+';

export const CekPerangkatPage: React.FC = () => {
  const { setPreselectedPaket } = useApp();
  const navigate = useNavigate();

  const [category, setCategory] = useState<CategoryKey>('');
  const [selectCount, setSelectCount] = useState('');
  const [inputCount, setInputCount] = useState('');
  const [recommendation, setRecommendation] = useState<
    | null
    | { type: 'error' }
    | { type: 'ok'; count: number; paketLabel: string; ringkasan: string }
  >(null);

  const handleSelectChange = (val: string) => {
    setSelectCount(val);
    if (val) {
      setInputCount(val === '11' ? '11' : val);
    }
  };

  const handleInputChange = (val: string) => {
    setInputCount(val);
    const n = parseInt(val, 10);
    if (!Number.isNaN(n) && n >= 1) {
      setSelectCount(n >= 11 ? '11' : String(n));
    } else {
      setSelectCount('');
    }
  };

  const handleCalculate = () => {
    const inpVal = parseInt(inputCount, 10);
    const selVal = parseInt(selectCount, 10);
    let count =
      !Number.isNaN(inpVal) && inpVal > 0
        ? inpVal
        : !Number.isNaN(selVal) && selVal > 0
          ? selVal
          : 0;

    if (!count && category === '1-3') count = 2;
    if (!count && category === '4-6') count = 5;
    if (!count && category === '7+') count = 8;

    if (!count) {
      setRecommendation({ type: 'error' });
      return;
    }

    let paketLabel = 'PAKET LITE - 15 Mbps - Rp 150 Ribu / Bulan';
    let ringkasan = 'Cocok untuk 1-3 perangkat, browsing, media sosial, dan streaming lancar.';
    if (count >= 4 && count <= 6) {
      paketLabel = 'PAKET PLUS - 20 Mbps - Rp 165 Ribu / Bulan';
      ringkasan =
        'Cocok untuk 4-6 perangkat, aktivitas keluarga, belajar online, dan streaming bersama.';
    } else if (count >= 7) {
      paketLabel = 'PAKET PRO - 30 Mbps - Rp 220 Ribu / Bulan';
      ringkasan = 'Cocok untuk 7+ perangkat, gaming, kerja intensif, dan streaming 4K.';
    }

    setRecommendation({ type: 'ok', count, paketLabel, ringkasan });
  };

  const handleDaftarPaket = (paketLabel: string) => {
    setPreselectedPaket(paketLabel);
    navigate('/daftar');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const categories: { key: Exclude<CategoryKey, ''>; title: string; subtitle: string }[] = [
    { key: '1-3', title: '[ 1 - 3 Perangkat ]', subtitle: 'Sosmed & Streaming Ringan' },
    { key: '4-6', title: '[ 4 - 6 Perangkat ]', subtitle: 'Keluarga / Belajar Online' },
    { key: '7+', title: '[ 7+ Perangkat ]', subtitle: 'Banyak Perangkat / Game & 4K' },
  ];

  return (
    <section className="py-10 sm:py-14 px-4 sm:px-6 bg-slate-50 min-h-[75vh]">
      <div className="max-w-4xl mx-auto space-y-6">
        <InfoSubNav />

        <div className="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-sm space-y-6">
          <div className="text-center space-y-2 max-w-2xl mx-auto">
            <span className="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-blue">
              <Laptop className="w-3.5 h-3.5" />
              <span>Cek Perangkat</span>
            </span>
            <h1 className="text-2xl sm:text-3xl font-extrabold text-navy">
              Cek Speed &amp; Jumlah Perangkat
            </h1>
            <p className="text-sm text-slate-600">
              Pilih kategori atau masukkan jumlah perangkat yang digunakan agar kami rekomendasikan
              paket terbaik.
            </p>
          </div>

          <div className="border border-slate-200 rounded-2xl p-5 sm:p-6 bg-slate-50 space-y-5">
            <h2 className="text-lg sm:text-xl font-extrabold text-navy text-center">
              Cek Jumlah Perangkat
            </h2>

            {/* 3 Kotak Kategori */}
            <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 items-stretch">
              {categories.map((cat) => {
                const active = category === cat.key;
                return (
                  <button
                    key={cat.key}
                    type="button"
                    onClick={() => setCategory(cat.key)}
                    className={`p-4 rounded-xl border text-left transition cursor-pointer flex flex-col justify-between gap-1.5 ${
                      active
                        ? 'border-brand-blue bg-blue-50 ring-2 ring-blue-100'
                        : 'border-slate-300 bg-white hover:border-navy'
                    }`}
                  >
                    <span className="block font-bold text-sm text-navy">{cat.title}</span>
                    <span className="block text-xs sm:text-sm text-slate-600">{cat.subtitle}</span>
                  </button>
                );
              })}
            </div>

            {/* Dropdown Jumlah & Input Angka */}
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div className="space-y-1.5">
                <label htmlFor="selectDeviceCount" className="block text-sm font-bold text-navy">
                  -- Pilih Jumlah --
                </label>
                <select
                  id="selectDeviceCount"
                  value={selectCount}
                  onChange={(e) => handleSelectChange(e.target.value)}
                  className="w-full h-11 px-4 rounded-xl border border-slate-300 bg-white text-navy text-sm font-medium focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100"
                >
                  <option value="">-- Pilih Jumlah --</option>
                  {Array.from({ length: 10 }, (_, i) => i + 1).map((n) => (
                    <option key={n} value={String(n)}>
                      {n}
                    </option>
                  ))}
                  <option value="11">10+</option>
                </select>
              </div>
              <div className="space-y-1.5">
                <label htmlFor="inputDeviceCount" className="block text-sm font-bold text-navy">
                  Atau Input Angka
                </label>
                <input
                  type="number"
                  id="inputDeviceCount"
                  min={1}
                  placeholder="Contoh: 5"
                  value={inputCount}
                  onChange={(e) => handleInputChange(e.target.value)}
                  className="w-full h-11 px-4 rounded-xl border border-slate-300 bg-white text-navy text-sm font-medium focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100"
                />
              </div>
            </div>

            <button
              type="button"
              onClick={handleCalculate}
              className="w-full h-11 bg-brand-blue hover:bg-brand-blue-dark text-white font-bold text-sm px-6 rounded-xl transition cursor-pointer shadow-xs"
            >
              Cek Rekomendasi Paket
            </button>

            {recommendation?.type === 'error' && (
              <div className="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-900 font-semibold text-center flex items-center justify-center gap-2">
                <AlertCircle className="w-4 h-4 shrink-0" />
                <span>Pilih kategori perangkat atau masukkan jumlah perangkat terlebih dahulu.</span>
              </div>
            )}

            {recommendation?.type === 'ok' && (
              <div className="p-5 rounded-xl bg-blue-50 border border-brand-blue text-xs sm:text-sm text-navy space-y-2.5 text-center">
                <p className="text-xs text-slate-600">
                  Jumlah perangkat terdeteksi:{' '}
                  <strong>
                    {recommendation.count}
                    {recommendation.count >= 11 ? '+' : ''} perangkat
                  </strong>
                </p>
                <p className="font-extrabold text-brand-blue text-sm sm:text-base inline-flex items-center justify-center gap-1.5">
                  <CheckCircle2 className="w-5 h-5 shrink-0" />
                  <span>Rekomendasi: {recommendation.paketLabel}</span>
                </p>
                <p className="text-slate-600">{recommendation.ringkasan}</p>
                <div className="pt-1">
                  <button
                    type="button"
                    onClick={() => handleDaftarPaket(recommendation.paketLabel)}
                    className="px-5 py-2.5 rounded-xl bg-brand-blue hover:bg-brand-blue-dark text-white font-bold text-xs sm:text-sm transition cursor-pointer"
                  >
                    Daftar Paket Ini
                  </button>
                </div>
              </div>
            )}
          </div>
        </div>
      </div>
    </section>
  );
};
