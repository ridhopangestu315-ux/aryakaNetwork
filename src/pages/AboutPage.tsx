import React from 'react';
import { useNavigate } from 'react-router-dom';
import { ArrowRight, Cable, Headphones, Network, RadioTower, ServerCog, Sparkles } from 'lucide-react';
import { useApp } from '../context/AppContext';

const icons = [RadioTower, Network, Cable, Headphones, Sparkles, ServerCog];

export const AboutPage: React.FC = () => {
  const { siteConfig } = useApp();
  const navigate = useNavigate();
  return <main>
    <section className="hero-wave relative overflow-hidden px-4 py-20 text-white sm:px-6 sm:py-28">
      <div className="relative mx-auto max-w-4xl text-center">
        <p className="mb-4 text-xs font-bold tracking-[.18em] text-blue-200 uppercase">Tentang aryaka network</p>
        <h1 className="text-3xl font-extrabold tracking-tight sm:text-5xl">Konektivitas yang dirancang untuk tumbuh bersama Anda.</h1>
        <p className="mx-auto mt-6 max-w-2xl text-base leading-relaxed text-slate-200">{siteConfig.about.isi}</p>
        <button onClick={() => navigate('/daftar')} className="mt-8 inline-flex items-center gap-2 rounded-xl bg-brand-blue px-6 py-3 font-bold transition hover:-translate-y-0.5 hover:bg-brand-blue-dark">Mulai Berlangganan <ArrowRight className="h-4 w-4" /></button>
      </div>
    </section>
    <section className="surface-glow px-4 py-16 sm:px-6 sm:py-24">
      <div className="mx-auto max-w-6xl">
        <div className="grid gap-8 rounded-3xl border border-blue-100 bg-white p-7 shadow-[0_16px_48px_-28px_rgba(11,25,44,.35)] lg:grid-cols-[.85fr_1.15fr] lg:p-11">
          <div className="rounded-2xl bg-navy p-7 text-white"><span className="text-xs font-bold tracking-widest text-blue-300 uppercase">PT Aryaka Lintas Media</span><h2 className="mt-3 text-2xl font-extrabold">Internet yang terasa sederhana dan dapat diandalkan.</h2><div className="mt-7 h-px bg-white/15" /><p className="mt-6 text-sm leading-relaxed text-slate-300">Kami berfokus menyediakan akses yang jelas, dukungan yang mudah dihubungi, dan pilihan koneksi yang terjangkau untuk kebutuhan digital sehari-hari.</p></div>
          <div><p className="text-xs font-bold tracking-widest text-brand-blue uppercase">Profil perusahaan</p><h2 className="mt-2 text-2xl font-extrabold text-navy sm:text-3xl">{siteConfig.about.judul}</h2><p className="mt-5 leading-relaxed text-slate-600">{siteConfig.about.isi}</p><dl className="mt-8 grid grid-cols-2 gap-4"><div className="rounded-xl bg-blue-50 p-4"><dt className="text-xs font-bold uppercase text-slate-500">Pemasangan</dt><dd className="mt-1 font-extrabold text-navy">Gratis</dd></div><div className="rounded-xl bg-blue-50 p-4"><dt className="text-xs font-bold uppercase text-slate-500">Dukungan</dt><dd className="mt-1 font-extrabold text-navy">Responsif</dd></div></dl></div>
        </div>
      </div>
    </section>
    <section className="px-4 py-16 sm:px-6 sm:py-24">
      <div className="mx-auto max-w-6xl"><div className="mx-auto mb-12 max-w-3xl text-center"><p className="text-xs font-bold tracking-widest text-brand-blue uppercase">Layanan Kami</p><h2 className="mt-2 text-3xl font-extrabold tracking-tight text-navy sm:text-4xl">Solusi untuk koneksi yang lebih baik.</h2><p className="mt-4 text-slate-600">Harga yang Kompetitif, Transparan, dan Terjangkau, Dirancang untuk Sesuai dengan Setiap Anggaran Tanpa Mengorbankan Kualitas dan Keandalan.</p></div><div className="grid gap-5 md:grid-cols-2 lg:grid-cols-3">{siteConfig.services.map((service, i) => { const Icon=icons[i % icons.length]; return <article key={service.title} className="group rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-lg"><span className="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-brand-blue"><Icon className="h-5 w-5" /></span><h3 className="mt-5 text-lg font-extrabold text-navy">{service.title}</h3><p className="mt-3 text-sm leading-relaxed text-slate-600">{service.desc}</p></article>})}</div></div>
    </section>
  </main>;
};
