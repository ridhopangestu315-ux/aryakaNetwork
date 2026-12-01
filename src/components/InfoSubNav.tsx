import React from 'react';
import { useLocation, useNavigate } from 'react-router-dom';
import { ArrowLeft, MapPin, Laptop, Gauge, Info, HelpCircle } from 'lucide-react';

const SUB_TABS = [
  { label: 'Cek Area', path: '/cek-area', icon: MapPin },
  { label: 'Cek Perangkat', path: '/cek-perangkat', icon: Laptop },
  { label: 'Cek Speed', path: '/speedtest', icon: Gauge },
  { label: 'Info Lengkap', path: '/info', icon: Info },
  { label: 'FAQ', path: '/faq', icon: HelpCircle },
];

export const InfoSubNav: React.FC = () => {
  const navigate = useNavigate();
  const location = useLocation();

  return (
    <div className="space-y-4">
      <div className="flex items-center justify-between gap-2 flex-wrap">
        <button
          type="button"
          onClick={() => navigate('/')}
          className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-navy hover:bg-navy hover:text-white hover:border-navy transition text-xs font-bold cursor-pointer"
        >
          <ArrowLeft className="w-3.5 h-3.5" />
          <span>Kembali ke Beranda</span>
        </button>
        <span className="text-xs text-slate-500 font-semibold">Info Kami • {location.pathname}</span>
      </div>

      {/* Quick switch pills among Info Kami pages */}
      <div className="flex items-center gap-2 overflow-x-auto pb-1 thin-scrollbar">
        {SUB_TABS.map((tab) => {
          const Icon = tab.icon;
          const active = location.pathname === tab.path;
          return (
            <button
              key={tab.path}
              type="button"
              onClick={() => navigate(tab.path)}
              className={`inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold shrink-0 transition cursor-pointer ${
                active
                  ? 'bg-navy text-white shadow-xs'
                  : 'bg-white border border-slate-200 text-slate-700 hover:border-brand-blue hover:text-brand-blue'
              }`}
            >
              <Icon className="w-3.5 h-3.5" />
              <span>{tab.label}</span>
            </button>
          );
        })}
      </div>
    </div>
  );
};
