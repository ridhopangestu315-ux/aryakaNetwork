import React from 'react';
import { useNavigate } from 'react-router-dom';
import { ArrowRight, BadgeCheck, Headphones, MapPin, Tag, Wifi } from 'lucide-react';
import { useApp } from '../context/AppContext';

const benefits = [{ label: 'Koneksi Stabil', icon: Wifi }, { label: 'Harga Terjangkau', icon: Tag }, { label: 'Dukungan Pelanggan', icon: Headphones }];

export const HomePage: React.FC = () => {
  const { siteConfig, setPreselectedPaket } = useApp();
  const navigate = useNavigate();
  const choose = (formValue: string) => { setPreselectedPaket(formValue); navigate('/daftar'); window.scrollTo({ top: 0, behavior: 'smooth' }); };
  const scrollToPackages = () => document.getElementById('paket')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  return <main>
    <section id="beranda" className="hero-wave relative overflow-hidden px-4 py-16 text-white sm:px-6 sm:py-20 lg:py-24"><div className="relative mx-auto max-w-5xl text-center"><p className="text-xs font-bold tracking-[.14em] text-blue-200 sm:text-sm">PT ARYAKA LINTAS MEDIA <span className="px-1.5">•</span> {siteConfig.contact.jamLayanan}</p><h1 className="mx-auto mt-3 max-w-4xl text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">Internet Fiber Cepat &amp; Stabil <span className="block">Bersama aryaka network</span></h1><p className="mx-auto mt-5 max-w-3xl text-base leading-relaxed text-slate-200 sm:text-lg">Koneksi internet untuk rumah dan usaha. Semua paket GRATIS Biaya Pemasangan.</p><div className="mt-7 flex flex-wrap justify-center gap-3"><button onClick={scrollToPackages} className="inline-flex items-center gap-2 rounded-xl bg-brand-blue px-7 py-3.5 font-bold shadow-lg shadow-blue-700/30 transition hover:-translate-y-0.5 hover:bg-brand-blue-dark">Lihat Paket <ArrowRight className="h-4 w-4" /></button><button onClick={() => navigate('/cek-area')} className="rounded-xl border border-white/60 bg-white/5 px-7 py-3.5 font-bold transition hover:bg-white/15">Cek Area</button></div></div></section>
    <section className="border-b border-slate-100 bg-white px-4 py-6 sm:px-6"><div className="mx-auto grid max-w-6xl gap-4 sm:grid-cols-3 sm:gap-0">{benefits.map(({label,icon:Icon},i)=><div key={label} className={`flex items-center justify-center gap-3 py-2 text-navy ${i!==2?'sm:border-r sm:border-slate-200':''}`}><Icon className="h-8 w-8 text-brand-blue" strokeWidth={2.4}/><span className="font-extrabold">{label}</span></div>)}</div></section>
    <section className="surface-glow px-4 py-10 sm:px-6 sm:py-14"><div className="mx-auto grid max-w-6xl items-center gap-6 rounded-3xl border border-blue-200 bg-[#f7fbff] p-5 shadow-[0_16px_40px_-28px_rgba(11,25,44,.4)] md:grid-cols-[.8fr_1.25fr_auto] md:p-7">
      <div className="flex h-40 min-w-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-50 via-white to-blue-50">
        <img
          src={`${import.meta.env.BASE_URL}favicon.svg?v=2`}
          alt="Simbol AN PT ARYAKA LINTAS MEDIA"
          width={160}
          height={160}
          className="h-full max-w-full object-contain"
        />
      </div>
      <div className="border-l-0 border-blue-500 md:border-l md:pl-7"><p className="text-xs font-bold tracking-widest text-brand-blue uppercase">Mengenal Kami</p><h2 className="mt-1 text-2xl font-extrabold text-navy sm:text-3xl">Tentang Kami</h2><p className="mt-2 max-w-xl text-sm leading-relaxed text-slate-700">{siteConfig.about.isi}</p></div><button onClick={() => navigate('/tentang-kami')} className="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-brand-blue px-5 py-3 font-bold text-white transition hover:bg-brand-blue-dark">Selengkapnya <ArrowRight className="h-4 w-4"/></button></div></section>
    <section id="paket" className="surface-glow scroll-mt-16 px-4 py-12 sm:px-6 sm:py-16"><div className="mx-auto max-w-6xl"><div className="mb-8 text-center"><p className="text-xs font-bold tracking-widest text-brand-blue uppercase">Koneksi untuk setiap kebutuhan</p><h2 className="mt-1 text-3xl font-extrabold tracking-tight text-navy sm:text-4xl">Paket Internet</h2><p className="mt-1 text-slate-600">Pilih paket sesuai kebutuhan Anda</p></div><div className="grid gap-6 md:grid-cols-3">{siteConfig.pakets.map(p=>{const featured=!!p.featured;return <article key={p.id} className={`flex min-h-72 flex-col rounded-2xl border p-7 transition hover:-translate-y-1 ${featured?'border-brand-blue bg-navy text-white shadow-xl shadow-blue-900/20':'border-slate-200 bg-white text-navy shadow-sm'}`}><div>{featured&&<span className="inline-flex items-center gap-1 rounded-full bg-blue-500/20 px-2.5 py-1 text-[10px] font-bold tracking-wider text-blue-200 uppercase"><BadgeCheck className="h-3.5 w-3.5"/> Pilihan populer</span>}<h3 className="mt-3 text-xl font-extrabold">{p.name}</h3><p className={featured?'mt-1 text-blue-200':'mt-1 text-slate-600'}>{p.speed}</p><p className={`mt-3 text-2xl font-extrabold ${featured?'text-blue-300':'text-brand-blue'}`}>{p.price}</p><p className={`mt-3 text-sm font-semibold leading-relaxed ${featured?'text-slate-200':'text-slate-600'}`}>{p.alat}</p></div><button onClick={()=>choose(p.formValue)} className="mt-7 w-full rounded-xl bg-brand-blue py-3 font-bold text-white transition hover:bg-brand-blue-dark">DAFTAR DISINI</button></article>})}</div></div></section>
    <section className="bg-navy px-4 py-12 text-white sm:px-6"><div className="mx-auto flex max-w-6xl flex-col items-center justify-between gap-6 text-center md:flex-row md:text-left"><div><p className="text-xs font-bold tracking-widest text-blue-300 uppercase">Butuh bantuan memilih paket?</p><h2 className="mt-2 text-2xl font-extrabold">Cek jangkauan area Anda lebih dulu.</h2></div><button onClick={()=>navigate('/cek-area')} className="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 font-bold text-navy transition hover:bg-blue-50"><MapPin className="h-4 w-4 text-brand-blue"/> Cek Area</button></div></section>
  </main>;
};
