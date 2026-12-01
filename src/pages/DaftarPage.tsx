import React, { useState, useEffect, useRef } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  ArrowLeft,
  MapPin,
  Search,
  Camera,
  Image as ImageIcon,
  Trash2,
  CheckCircle2,
  Crosshair,
  Ticket,
} from 'lucide-react';
import { useApp } from '../context/AppContext';
import { formatNowWib, parseExpiryToDate, type VoucherItem } from '../lib/storage';

interface UploadedPhoto {
  id: string;
  name: string;
  dataUrl: string;
}

export const DaftarPage: React.FC = () => {
  const { siteConfig, vouchers, addRegistration, preselectedPaket } = useApp();
  const navigate = useNavigate();

  const defaultPaketValue =
    preselectedPaket ||
    siteConfig.pakets[0]?.formValue ||
    'PAKET LITE - 15 Mbps - Rp 150 Ribu / Bulan';

  const [nama, setNama] = useState('');
  const [hp, setHp] = useState('');
  const [area, setArea] = useState('');
  const [paket, setPaket] = useState(defaultPaketValue);
  const [voucherCode, setVoucherCode] = useState('');
  const [appliedVoucher, setAppliedVoucher] = useState<VoucherItem | null>(null);
  const [voucherFeedback, setVoucherFeedback] = useState<{ ok: boolean; text: string } | null>(null);

  const [lat, setLat] = useState(-6.2383);
  const [lng, setLng] = useState(106.9756);
  const [mapSearch, setMapSearch] = useState('');
  const [searchingMap, setSearchingMap] = useState(false);
  const [alamat, setAlamat] = useState('');

  const [photos, setPhotos] = useState<UploadedPhoto[]>([]);
  const [formError, setFormError] = useState('');
  const [submittedWaHref, setSubmittedWaHref] = useState<string | null>(null);

  const cameraRef = useRef<HTMLInputElement>(null);
  const galleryRef = useRef<HTMLInputElement>(null);

  useEffect(() => {
    if (preselectedPaket) {
      setPaket(preselectedPaket);
    }
  }, [preselectedPaket]);

  const googleEmbedUrl = `https://www.google.com/maps?q=${lat.toFixed(6)},${lng.toFixed(6)}&z=15&hl=id&output=embed`;
  const googleLinkUrl = `https://www.google.com/maps?q=${lat.toFixed(6)},${lng.toFixed(6)}&hl=id`;

  const handleUseCurrentLocation = () => {
    if (!navigator.geolocation) {
      setLat(-6.2383);
      setLng(106.9756);
      if (!alamat.trim()) setAlamat('Bekasi, Jawa Barat, Indonesia');
      return;
    }
    navigator.geolocation.getCurrentPosition(
      (pos) => {
        const nextLat = pos.coords.latitude;
        const nextLng = pos.coords.longitude;
        setLat(nextLat);
        setLng(nextLng);
        fetch(
          `https://nominatim.openstreetmap.org/reverse?format=json&lat=${encodeURIComponent(
            nextLat
          )}&lon=${encodeURIComponent(nextLng)}&accept-language=id`
        )
          .then((r) => r.json())
          .then((data) => {
            if (data?.display_name && !alamat.trim()) {
              setAlamat(data.display_name);
            }
          })
          .catch(() => {});
      },
      () => {
        setLat(-6.2383);
        setLng(106.9756);
      }
    );
  };

  const handleSearchMap = () => {
    const q = mapSearch.trim();
    if (!q) return;
    setSearchingMap(true);
    const searchTerm = q.toLowerCase().includes('bekasi')
      ? q
      : `${q}, Bekasi, Jawa Barat, Indonesia`;
    fetch(
      `https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=id&accept-language=id&q=${encodeURIComponent(
        searchTerm
      )}`
    )
      .then((r) => r.json())
      .then((list) => {
        if (Array.isArray(list) && list.length > 0) {
          const item = list[0];
          setLat(Number(item.lat) || -6.2383);
          setLng(Number(item.lon) || 106.9756);
          if (item.display_name && !alamat.trim()) {
            setAlamat(item.display_name);
          }
        }
      })
      .catch(() => {})
      .finally(() => setSearchingMap(false));
  };

  const handleApplyVoucher = () => {
    const code = voucherCode.trim().toUpperCase();
    if (!code) {
      setAppliedVoucher(null);
      setVoucherFeedback({ ok: false, text: 'Voucher tidak valid' });
      return;
    }
    const found = vouchers.find((v) => v.code.toUpperCase() === code);
    const expDate = found ? parseExpiryToDate(found.expiry) : null;
    const isExpired = expDate ? expDate.getTime() < Date.now() : false;

    if (found && found.status === 'aktif' && !isExpired) {
      setAppliedVoucher(found);
      setVoucherFeedback({ ok: true, text: `Voucher ${found.code} aktif: ${found.discount}` });
    } else {
      setAppliedVoucher(null);
      setVoucherFeedback({ ok: false, text: 'Voucher tidak valid' });
    }
  };

  const handlePhotoFiles = (fileList: FileList | null) => {
    if (!fileList || !fileList.length) return;
    const remaining = 3 - photos.length;
    if (remaining <= 0) {
      setFormError('Maksimal 3 foto depan rumah.');
      return;
    }
    const filesToProcess = Array.from(fileList).slice(0, remaining);
    filesToProcess.forEach((file) => {
      const reader = new FileReader();
      reader.onload = (ev) => {
        const dataUrl = String(ev.target?.result || '');
        if (!dataUrl) return;
        setPhotos((prev) => {
          if (prev.length >= 3) return prev;
          return [
            ...prev,
            {
              id: `PHT-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`,
              name: file.name || 'foto-rumah.jpg',
              dataUrl,
            },
          ];
        });
        setFormError('');
      };
      reader.readAsDataURL(file);
    });
  };

  const handleRemovePhoto = (id: string) => {
    setPhotos((prev) => prev.filter((p) => p.id !== id));
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!nama.trim() || !hp.trim() || !area.trim() || !paket.trim() || !alamat.trim()) {
      setFormError('Nama, No HP/WA, Area, Paket, dan Alamat Lengkap wajib diisi.');
      return;
    }
    if (photos.length < 1 || photos.length > 3) {
      setFormError('Wajib mengunggah minimal 1 dan maksimal 3 foto depan rumah.');
      return;
    }
    setFormError('');

    const coords = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
    const finalVoucher = appliedVoucher ? appliedVoucher.code : voucherCode.trim().toUpperCase();
    const photoNames = photos.map((p, idx) => p.name || `Foto ${idx + 1}`);
    const fotoSummary = `${photos.length} foto tersimpan (${photoNames.join(', ')}) - unduh/lihat di Admin`;

    addRegistration({
      id: `REG-${Date.now()}`,
      nama: nama.trim(),
      hp: hp.trim(),
      area: area.trim(),
      paket: paket.trim(),
      voucher: finalVoucher,
      coords,
      mapLink: googleLinkUrl,
      alamat: alamat.trim(),
      photos: photos.map((p) => p.dataUrl),
      photoNames,
      status: 'Baru',
      waktu: formatNowWib(),
      isoDate: new Date().toISOString(),
    });

    const waTarget = siteConfig.contact.waDaftar || '6281298130365';
    const waMessage = [
      'Halo Admin aryaka network, saya mau daftar baru:',
      `Nama: ${nama.trim()}`,
      `No HP/WA: ${hp.trim()}`,
      `Area: ${area.trim()}`,
      `Paket: ${paket.trim()}`,
      `Voucher: ${finalVoucher || '-'}`,
      `Alamat: ${alamat.trim()}`,
      `Link Maps: ${googleLinkUrl}`,
      `Foto: ${fotoSummary}`,
    ].join('\n');

    const waHref = `https://wa.me/${encodeURIComponent(waTarget)}?text=${encodeURIComponent(
      waMessage
    )}`;
    setSubmittedWaHref(waHref);

    try {
      window.open(waHref, '_blank', 'noopener,noreferrer');
    } catch {
      // popup blocked fallback available via button
    }
  };

  // Ensure select options include current preselected paket
  const paketOptions = siteConfig.pakets.map((pk) => pk.formValue);
  if (paket && !paketOptions.includes(paket)) {
    paketOptions.push(paket);
  }

  return (
    <section className="py-10 sm:py-14 px-4 sm:px-6 bg-slate-50 min-h-[75vh]">
      <div className="max-w-3xl mx-auto bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-sm">
        <div className="mb-6 flex items-center justify-between gap-2 flex-wrap">
          <button
            type="button"
            onClick={() => navigate('/')}
            className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 text-navy hover:bg-navy hover:text-white hover:border-navy transition text-xs font-bold cursor-pointer"
          >
            <ArrowLeft className="w-3.5 h-3.5" />
            <span>Kembali ke Beranda</span>
          </button>
          <span className="text-xs text-slate-500 font-semibold">/daftar</span>
        </div>

        <div className="text-center mb-8">
          <h1 className="text-2xl sm:text-3xl font-extrabold text-navy mb-2">
            Formulir Pendaftaran Pelanggan Baru Aryaka Lintas Media
          </h1>
          <p className="text-sm text-slate-600">
            Semua paket aryaka network <strong className="text-brand-blue">GRATIS Biaya Pemasangan</strong>.
          </p>
        </div>

        {submittedWaHref ? (
          <div className="p-6 sm:p-8 rounded-2xl bg-emerald-50 border border-emerald-300 text-navy space-y-5 text-center">
            <CheckCircle2 className="w-12 h-12 text-emerald-600 mx-auto" />
            <p className="font-extrabold text-base sm:text-lg leading-relaxed">
              Pendaftaran terkirim, Admin akan menghubungi Anda via WhatsApp.
            </p>
            <div className="flex flex-wrap justify-center gap-3">
              <button
                type="button"
                onClick={() => navigate('/')}
                className="bg-navy hover:bg-navy-soft text-white font-bold text-xs sm:text-sm px-5 py-2.5 rounded-xl transition cursor-pointer"
              >
                Kembali ke Beranda
              </button>
              <a
                href={submittedWaHref}
                target="_blank"
                rel="noopener noreferrer"
                className="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm px-5 py-2.5 rounded-xl transition"
              >
                Chat WhatsApp Admin
              </a>
            </div>
          </div>
        ) : (
          <form onSubmit={handleSubmit} className="space-y-5">
            {/* 1. Nama Lengkap */}
            <div>
              <label htmlFor="regNama" className="block text-sm font-bold text-navy mb-1.5">
                Nama Lengkap *
              </label>
              <input
                type="text"
                id="regNama"
                required
                value={nama}
                onChange={(e) => setNama(e.target.value)}
                placeholder="Nama lengkap Anda"
                className="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm text-navy focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100"
              />
            </div>

            {/* 2. No HP / WhatsApp */}
            <div>
              <label htmlFor="regHp" className="block text-sm font-bold text-navy mb-1.5">
                No HP / WhatsApp *
              </label>
              <input
                type="tel"
                id="regHp"
                required
                value={hp}
                onChange={(e) => setHp(e.target.value)}
                placeholder="Contoh: 081234567890"
                className="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm text-navy focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100"
              />
            </div>

            {/* 3. Area */}
            <div>
              <label htmlFor="regArea" className="block text-sm font-bold text-navy mb-1.5">
                Area *
              </label>
              <input
                type="text"
                id="regArea"
                required
                value={area}
                onChange={(e) => setArea(e.target.value)}
                placeholder="Contoh: Kodam Mustikajaya"
                className="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm text-navy focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100"
              />
            </div>

            {/* 4. Paket Dipilih */}
            <div>
              <label htmlFor="regPaket" className="block text-sm font-bold text-navy mb-1.5">
                Paket Dipilih *
              </label>
              <select
                id="regPaket"
                value={paket}
                onChange={(e) => setPaket(e.target.value)}
                className="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-navy focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100"
              >
                {paketOptions.map((opt) => (
                  <option key={opt} value={opt}>
                    {opt}
                  </option>
                ))}
              </select>
            </div>

            {/* Kode Voucher (Opsional) */}
            <div>
              <label htmlFor="regVoucher" className="block text-sm font-bold text-navy mb-1.5">
                Kode Voucher (Opsional)
              </label>
              <div className="flex gap-2">
                <input
                  type="text"
                  id="regVoucher"
                  value={voucherCode}
                  onChange={(e) => setVoucherCode(e.target.value)}
                  placeholder="Contoh: MERDEKA50"
                  className="flex-1 min-w-0 px-4 py-2.5 rounded-xl border border-slate-300 text-sm uppercase text-navy focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100"
                />
                <button
                  type="button"
                  onClick={handleApplyVoucher}
                  className="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-brand-blue text-brand-blue hover:bg-brand-blue hover:text-white text-xs sm:text-sm font-bold transition cursor-pointer shrink-0"
                >
                  <Ticket className="w-4 h-4" />
                  <span>Pakai Voucher</span>
                </button>
              </div>
              {voucherFeedback && (
                <p
                  className={`text-xs font-bold mt-1.5 ${
                    voucherFeedback.ok ? 'text-emerald-700' : 'text-red-600'
                  }`}
                >
                  {voucherFeedback.text}
                </p>
              )}
            </div>

            {/* 5. PIN LOKASI RUMAH DI GOOGLE MAPS */}
            <div className="border border-slate-200 rounded-2xl p-4 sm:p-5 bg-slate-50 space-y-3.5">
              <div className="flex flex-wrap items-center justify-between gap-2">
                <div>
                  <h2 className="text-sm font-extrabold text-navy inline-flex items-center gap-1.5">
                    <MapPin className="w-4 h-4 text-brand-blue" />
                    <span>Pin Lokasi Rumah di Google Maps</span>
                  </h2>
                  <p className="text-xs text-slate-500 mt-0.5">
                    Geser atau zoom peta seperti pesan Gojek / Grab untuk menentukan titik lokasi.
                  </p>
                </div>
                <button
                  type="button"
                  onClick={handleUseCurrentLocation}
                  className="inline-flex items-center gap-1.5 bg-navy hover:bg-navy-soft text-white text-xs font-bold px-3.5 py-2 rounded-xl transition cursor-pointer"
                >
                  <Crosshair className="w-3.5 h-3.5" />
                  <span>Gunakan Lokasi Saya Saat Ini</span>
                </button>
              </div>

              <div className="flex gap-2">
                <input
                  type="text"
                  value={mapSearch}
                  onChange={(e) => setMapSearch(e.target.value)}
                  onKeyDown={(e) => {
                    if (e.key === 'Enter') {
                      e.preventDefault();
                      handleSearchMap();
                    }
                  }}
                  placeholder="Cari alamat / ketik nama jalan / patokan"
                  className="flex-1 min-w-0 px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:border-brand-blue"
                />
                <button
                  type="button"
                  onClick={handleSearchMap}
                  disabled={searchingMap}
                  className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-navy text-navy font-bold text-xs hover:bg-navy hover:text-white transition cursor-pointer shrink-0"
                >
                  <Search className="w-3.5 h-3.5" />
                  <span>{searchingMap ? '...' : 'Cari'}</span>
                </button>
              </div>

              <div className="w-full h-64 sm:h-72 rounded-xl overflow-hidden border border-slate-300 bg-white">
                <iframe
                  title="Peta Lokasi Rumah"
                  src={googleEmbedUrl}
                  className="w-full h-full border-0"
                  loading="lazy"
                  referrerPolicy="no-referrer-when-downgrade"
                />
              </div>
            </div>

            {/* 6. Alamat Lengkap */}
            <div>
              <label htmlFor="regAlamat" className="block text-sm font-bold text-navy mb-1.5">
                Alamat Lengkap *
              </label>
              <textarea
                id="regAlamat"
                rows={2}
                required
                value={alamat}
                onChange={(e) => setAlamat(e.target.value)}
                placeholder="Alamat otomatis terisi saat pin dipasang atau ketik alamat manual di sini"
                className="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-navy focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100"
              />
            </div>

            {/* 7. FOTO DEPAN RUMAH - WAJIB DIISI (1-3 FOTO) */}
            <div className="border border-slate-200 rounded-2xl p-4 sm:p-5 bg-slate-50 space-y-3">
              <div>
                <h2 className="text-sm font-extrabold text-navy">
                  Foto Depan Rumah - Wajib Diisi (1 - 3 Foto) *
                </h2>
                <p className="text-xs text-slate-600 mt-0.5">
                  Foto depan rumah untuk mempermudah teknisi menemukan lokasi pemasangan
                </p>
              </div>

              <div className="flex flex-wrap gap-3">
                <button
                  type="button"
                  onClick={() => cameraRef.current?.click()}
                  className="inline-flex items-center gap-1.5 bg-navy hover:bg-navy-soft text-white text-xs font-bold px-4 py-2.5 rounded-xl transition cursor-pointer"
                >
                  <Camera className="w-4 h-4" />
                  <span>Ambil Foto Pakai Kamera</span>
                </button>
                <button
                  type="button"
                  onClick={() => galleryRef.current?.click()}
                  className="inline-flex items-center gap-1.5 border border-navy text-navy bg-white hover:bg-navy hover:text-white text-xs font-bold px-4 py-2.5 rounded-xl transition cursor-pointer"
                >
                  <ImageIcon className="w-4 h-4" />
                  <span>Pilih Dari Galeri</span>
                </button>
              </div>

              <input
                ref={cameraRef}
                type="file"
                accept="image/*"
                capture="environment"
                className="hidden"
                onChange={(e) => handlePhotoFiles(e.target.files)}
              />
              <input
                ref={galleryRef}
                type="file"
                accept="image/*"
                multiple
                className="hidden"
                onChange={(e) => handlePhotoFiles(e.target.files)}
              />

              {formError && <p className="text-xs font-bold text-red-600">{formError}</p>}

              {photos.length > 0 && (
                <div className="grid grid-cols-3 gap-3 pt-1">
                  {photos.map((p) => (
                    <div
                      key={p.id}
                      className="relative rounded-xl overflow-hidden border border-slate-200 bg-white"
                    >
                      <img src={p.dataUrl} alt={p.name} className="w-full h-24 object-cover" />
                      <button
                        type="button"
                        onClick={() => handleRemovePhoto(p.id)}
                        className="absolute top-1.5 right-1.5 inline-flex items-center gap-1 bg-red-600 hover:bg-red-700 text-white text-[10px] font-bold px-2 py-0.5 rounded-md cursor-pointer"
                      >
                        <Trash2 className="w-3 h-3" />
                        <span>Hapus</span>
                      </button>
                    </div>
                  ))}
                </div>
              )}
            </div>

            <p className="text-xs text-slate-600 leading-relaxed text-center px-2">
              Dengan mendaftar, pelanggan menyetujui alat Modem Fiber / ONT + Router WiFi dipinjamkan
              selama berlangganan dan akan dikembalikan jika berhenti berlangganan.
            </p>

            {/* 8. Tombol KIRIM PENDAFTARAN */}
            <button
              type="submit"
              className="w-full bg-brand-blue hover:bg-brand-blue-dark text-white font-bold py-3.5 rounded-xl transition text-sm tracking-wide cursor-pointer shadow-sm"
            >
              KIRIM PENDAFTARAN
            </button>
          </form>
        )}
      </div>
    </section>
  );
};
