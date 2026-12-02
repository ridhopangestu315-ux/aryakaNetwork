import React, { useEffect, useRef, useState } from 'react';
import { useLocation, useNavigate } from 'react-router-dom';
import { ChevronDown, Gauge, HelpCircle, Info, Laptop, MapPin, Menu, ShieldCheck, X } from 'lucide-react';
import { useApp } from '../context/AppContext';

import officialLogo from '../assets/images/brand/aryaka-logo.png';

const infoItems = [['Cek Area', '/cek-area', MapPin], ['Cek Perangkat', '/cek-perangkat', Laptop], ['Cek Speed', '/speedtest', Gauge], ['Info Lengkap', '/info', Info], ['FAQ', '/faq', HelpCircle]] as const;

export const Header: React.FC = () => {
 const { brandLogo } = useApp(); const nav=useNavigate(); const location=useLocation(); const [open,setOpen]=useState(false); const [infoOpen,setInfoOpen]=useState(false); const menuRef=useRef<HTMLDivElement>(null);
 const go=(path:string)=>{setOpen(false);setInfoOpen(false);nav(path);window.scrollTo({top:0,behavior:'smooth'});};
 useEffect(()=>{const dismiss=(e:MouseEvent)=>{if(menuRef.current&&!menuRef.current.contains(e.target as Node))setInfoOpen(false)};document.addEventListener('mousedown',dismiss);return()=>document.removeEventListener('mousedown',dismiss)},[]);
 const isInfo=infoItems.some(([,path])=>path===location.pathname); const links=[['Beranda','/'],['Paket Internet','/#paket'],['Layanan Kami','/layanan'],['Tentang Kami','/tentang-kami']] as const;
 const handleLink=(path:string)=>{if(path==='/#paket'){if(location.pathname!=='/'){nav('/');setTimeout(()=>document.getElementById('paket')?.scrollIntoView({behavior:'smooth'}),100)} else document.getElementById('paket')?.scrollIntoView({behavior:'smooth'});setOpen(false);return;}go(path)};
 return <header className="sticky top-0 z-50 border-b border-slate-200 bg-white">
   <div className="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:h-[72px] sm:px-6">
     <button onClick={() => go('/')} aria-label="Beranda aryaka network" className="min-w-0 max-w-[60%] rounded-sm">
       <img
         src={brandLogo || officialLogo}
         alt="Logo PT ARYAKA LINTAS MEDIA"
         width={1600}
         height={533}
         className="block aspect-[1600/533] h-auto w-40 max-w-full object-contain sm:w-48"
       />
     </button>
     <nav className="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">{links.map(([label,path])=><button key={label} onClick={()=>handleLink(path)} className={`rounded-lg px-3 py-2 text-sm font-bold transition ${location.pathname===path?'bg-blue-50 text-brand-blue':'text-slate-700 hover:bg-slate-100 hover:text-navy'}`}>{label}</button>)}<div className="relative" ref={menuRef}><button onClick={()=>setInfoOpen(!infoOpen)} aria-expanded={infoOpen} className={`inline-flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-bold ${isInfo?'bg-blue-50 text-brand-blue':'text-slate-700 hover:bg-slate-100'}`}>Info Kami <ChevronDown className={`h-4 w-4 transition ${infoOpen?'rotate-180':''}`}/></button>{infoOpen&&<div className="absolute right-0 top-full mt-2 w-60 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">{infoItems.map(([label,path,Icon])=><button key={path} onClick={()=>go(path)} className="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-navy hover:bg-blue-50"><Icon className="h-4 w-4 text-brand-blue"/>{label}</button>)}</div>}</div><button onClick={()=>go('/daftar')} className="ml-1 rounded-xl bg-brand-blue px-4 py-2 text-sm font-bold text-white hover:bg-brand-blue-dark">Daftar</button><button onClick={()=>go('/admin')} className="inline-flex items-center gap-1 rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold text-navy hover:bg-slate-100"><ShieldCheck className="h-4 w-4"/>Admin</button></nav><button onClick={()=>setOpen(!open)} aria-label={open?'Tutup navigasi':'Buka navigasi'} aria-expanded={open} className="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 text-navy lg:hidden">{open?<X className="h-5 w-5"/>:<Menu className="h-5 w-5"/>}</button></div>{open&&<div className="border-t border-slate-200 bg-white px-4 py-3 lg:hidden"><nav className="mx-auto max-w-7xl space-y-1">{links.map(([label,path])=><button key={label} onClick={()=>handleLink(path)} className="block w-full rounded-xl px-3 py-3 text-left text-sm font-bold text-navy hover:bg-slate-100">{label}</button>)}<p className="px-3 pt-2 text-xs font-bold tracking-widest text-slate-400 uppercase">Info Kami</p>{infoItems.map(([label,path,Icon])=><button key={path} onClick={()=>go(path)} className="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-slate-700 hover:bg-slate-100"><Icon className="h-4 w-4 text-brand-blue"/>{label}</button>)}<div className="grid grid-cols-2 gap-3 pt-3"><button onClick={()=>go('/daftar')} className="rounded-xl bg-brand-blue py-3 text-sm font-bold text-white">Daftar</button><button onClick={()=>go('/admin')} className="rounded-xl border border-slate-300 py-3 text-sm font-bold text-navy">Admin</button></div></nav></div>}</header>;
};
