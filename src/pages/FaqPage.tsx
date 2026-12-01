import React, { useState } from 'react';
import { HelpCircle, ChevronDown } from 'lucide-react';
import { useApp } from '../context/AppContext';
import { InfoSubNav } from '../components/InfoSubNav';

export const FaqPage: React.FC = () => {
  const { siteConfig } = useApp();
  const [openIndices, setOpenIndices] = useState<Record<number, boolean>>({ 0: true });

  const toggleItem = (idx: number) => {
    setOpenIndices((prev) => ({ ...prev, [idx]: !prev[idx] }));
  };

  return (
    <section className="py-10 sm:py-14 px-4 sm:px-6 bg-slate-50 min-h-[75vh]">
      <div className="max-w-4xl mx-auto space-y-6">
        <InfoSubNav />

        <div className="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm text-center space-y-2">
          <span className="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-blue">
            <HelpCircle className="w-3.5 h-3.5" />
            <span>FAQ / Tanya Jawab</span>
          </span>
          <h1 className="text-2xl sm:text-3xl font-extrabold text-navy">
            Pertanyaan Umum Seputar aryaka network
          </h1>
          <p className="text-xs sm:text-sm text-slate-600">
            Klik pertanyaan di bawah untuk membuka atau menutup jawaban.
          </p>
        </div>

        <div className="space-y-3">
          {siteConfig.faq.map((item, idx) => {
            const isOpen = Boolean(openIndices[idx]);
            return (
              <div
                key={`${item.q}-${idx}`}
                className="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-2xs transition"
              >
                <button
                  type="button"
                  onClick={() => toggleItem(idx)}
                  aria-expanded={isOpen}
                  className="w-full px-5 py-4 text-left flex items-center justify-between gap-4 font-bold text-xs sm:text-sm text-navy hover:bg-slate-50 transition cursor-pointer"
                >
                  <span>{item.q}</span>
                  <ChevronDown
                    className={`w-4 h-4 text-brand-blue shrink-0 transition-transform duration-200 ${
                      isOpen ? 'rotate-180' : ''
                    }`}
                  />
                </button>
                {isOpen && (
                  <div className="px-5 pb-4 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                    {item.a}
                  </div>
                )}
              </div>
            );
          })}
        </div>
      </div>
    </section>
  );
};
