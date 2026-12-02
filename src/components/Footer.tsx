import React from 'react';
import { MapPin, Phone, Mail, Clock, ExternalLink } from 'lucide-react';
import { useApp } from '../context/AppContext';
import { FloatingWidgets } from './FloatingWidgets';
import footerLogo from '../assets/images/brand/aryaka-logo-white.png';

export const Footer: React.FC = () => {
  const { siteConfig } = useApp();
  const { contact } = siteConfig;
  const currentYear = new Date().getFullYear();

  return (
    <footer className="bg-navy-dark text-white py-7 md:py-14 px-4 sm:px-6 border-t border-white/10">
      <div className="max-w-6xl mx-auto">
        <div className="grid grid-cols-1 max-md:text-center md:grid-cols-3 gap-5 md:gap-10 items-start">
          {/* Kolom 1: Identitas Perusahaan */}
          <div className="min-w-0 space-y-2 md:space-y-3">
            <img
              src={footerLogo}
              alt="Logo PT ARYAKA LINTAS MEDIA"
              width={1201}
              height={466}
              className="block max-md:mx-auto h-auto w-48 md:w-64 max-w-full mix-blend-screen"
            />
            <p className="text-sm text-slate-300 leading-relaxed max-w-sm max-md:mx-auto max-md:text-pretty">
              Penyedia layanan internet fiber dan konektivitas cepat, stabil, dan terjangkau untuk
              rumah maupun bisnis.
            </p>
          </div>

          {/* Kolom 2: Alamat Kantor Pusat */}
          <div className="min-w-0 max-md:border-t max-md:border-white/10 max-md:pt-5 space-y-2 md:space-y-3 text-sm text-slate-200">
            <p className="font-bold text-white uppercase tracking-wider text-xs">
              Alamat Kantor Pusat
            </p>
            <div className="flex max-md:mx-auto max-md:max-w-sm max-md:flex-col max-md:items-center max-md:gap-1 md:items-start md:gap-2.5">
              <MapPin className="w-4 h-4 text-blue-300 shrink-0 md:mt-1" />
              <p className="leading-relaxed text-slate-300">{contact.alamat}</p>
            </div>
            <div className="pt-1">
              <a
                href={contact.mapsUrl}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex max-w-full items-center gap-2 bg-white text-navy font-bold text-xs px-4 py-2.5 rounded-xl hover:bg-slate-100 transition shadow-xs"
              >
                <span>Buka Google Maps Lokasi Kami</span>
                <ExternalLink className="w-3.5 h-3.5" />
              </a>
            </div>
          </div>

          {/* Kolom 3: Kontak & Operasional */}
          <div className="min-w-0 max-md:border-t max-md:border-white/10 max-md:pt-5 max-md:grid max-md:grid-cols-[minmax(0,max-content)] max-md:justify-center space-y-2 md:space-y-2.5 text-sm text-slate-200">
            <p className="font-bold text-white uppercase tracking-wider text-xs md:mb-3">
              Kontak &amp; Operasional
            </p>
            <p className="flex text-left items-start md:items-center gap-2.5 text-slate-300">
              <Phone className="w-4 h-4 max-md:mt-0.5 text-blue-300 shrink-0" />
              <span>
                WA CS:{' '}
                <a
                  href={`https://wa.me/${contact.waCs}`}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="text-white font-semibold underline decoration-white/40 hover:decoration-white hover:text-blue-200 transition"
                >
                  {contact.waCsDisplay || contact.waCs}
                </a>
              </span>
            </p>
            <p className="flex text-left items-start md:items-center gap-2.5 text-slate-300">
              <Phone className="w-4 h-4 max-md:mt-0.5 text-blue-300 shrink-0" />
              <span>
                WA Pendaftaran:{' '}
                <a
                  href={`https://wa.me/${contact.waDaftar}`}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="text-white font-semibold underline decoration-white/40 hover:decoration-white hover:text-blue-200 transition"
                >
                  {contact.waDaftarDisplay || contact.waDaftar}
                </a>
              </span>
            </p>
            <p className="flex text-left items-start md:items-center gap-2.5 text-slate-300">
              <Mail className="w-4 h-4 max-md:mt-0.5 text-blue-300 shrink-0" />
              <span>
                Email:{' '}
                <a
                  href={`mailto:${contact.email}`}
                  className="text-white font-semibold underline decoration-white/40 hover:decoration-white hover:text-blue-200 transition [overflow-wrap:anywhere]"
                >
                  {contact.email}
                </a>
              </span>
            </p>
            <p className="flex text-left items-start md:items-center gap-2.5 text-blue-200 font-semibold pt-1">
              <Clock className="w-4 h-4 max-md:mt-0.5 text-blue-300 shrink-0" />
              <span>Jam Operasional: {contact.jamLayanan}</span>
            </p>
          </div>
        </div>

        <FloatingWidgets />

        <div className="mt-5 pt-4 md:mt-10 md:pt-6 border-t border-white/10 text-center text-xs text-slate-400">
          © {currentYear} aryaka network — PT ARYAKA LINTAS MEDIA. Semua hak cipta dilindungi.
        </div>
      </div>
    </footer>
  );
};
