import React from 'react';
import { MapPin, Phone, Mail, Clock, ExternalLink } from 'lucide-react';
import { useApp } from '../context/AppContext';

export const Footer: React.FC = () => {
  const { siteConfig } = useApp();
  const { contact } = siteConfig;
  const currentYear = new Date().getFullYear();

  return (
    <footer className="bg-navy-dark text-white pt-14 pb-24 sm:pb-14 px-4 sm:px-6 border-t border-white/10">
      <div className="max-w-6xl mx-auto">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-10 items-start">
          {/* Kolom 1: Identitas Perusahaan */}
          <div className="space-y-3">
            <div>
              <h3 className="text-xl font-extrabold tracking-tight text-white">aryaka network</h3>
              <p className="text-xs font-bold uppercase tracking-wider text-blue-300 mt-0.5">
                PT ARYAKA LINTAS MEDIA
              </p>
            </div>
            <p className="text-sm text-slate-300 leading-relaxed max-w-sm">
              Penyedia layanan internet fiber dan konektivitas cepat, stabil, dan terjangkau untuk
              rumah maupun bisnis.
            </p>
          </div>

          {/* Kolom 2: Alamat Kantor Pusat */}
          <div className="space-y-3 text-sm text-slate-200">
            <p className="font-bold text-white uppercase tracking-wider text-xs">
              Alamat Kantor Pusat
            </p>
            <div className="flex items-start gap-2.5">
              <MapPin className="w-4 h-4 text-blue-300 shrink-0 mt-1" />
              <p className="leading-relaxed text-slate-300">{contact.alamat}</p>
            </div>
            <div className="pt-1">
              <a
                href={contact.mapsUrl}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-2 bg-white text-navy font-bold text-xs px-4 py-2.5 rounded-xl hover:bg-slate-100 transition shadow-xs"
              >
                <span>Buka Google Maps Lokasi Kami</span>
                <ExternalLink className="w-3.5 h-3.5" />
              </a>
            </div>
          </div>

          {/* Kolom 3: Kontak & Operasional */}
          <div className="space-y-2.5 text-sm text-slate-200">
            <p className="font-bold text-white uppercase tracking-wider text-xs mb-3">
              Kontak &amp; Operasional
            </p>
            <p className="flex items-center gap-2.5 text-slate-300">
              <Phone className="w-4 h-4 text-blue-300 shrink-0" />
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
            <p className="flex items-center gap-2.5 text-slate-300">
              <Phone className="w-4 h-4 text-blue-300 shrink-0" />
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
            <p className="flex items-center gap-2.5 text-slate-300">
              <Mail className="w-4 h-4 text-blue-300 shrink-0" />
              <span>
                Email:{' '}
                <a
                  href={`mailto:${contact.email}`}
                  className="text-white font-semibold underline decoration-white/40 hover:decoration-white hover:text-blue-200 transition break-all"
                >
                  {contact.email}
                </a>
              </span>
            </p>
            <p className="flex items-center gap-2.5 text-blue-200 font-semibold pt-1">
              <Clock className="w-4 h-4 text-blue-300 shrink-0" />
              <span>Jam Operasional: {contact.jamLayanan}</span>
            </p>
          </div>
        </div>

        <div className="mt-10 pt-6 border-t border-white/10 text-center text-xs text-slate-400">
          © {currentYear} aryaka network — PT ARYAKA LINTAS MEDIA. Semua hak cipta dilindungi.
        </div>
      </div>
    </footer>
  );
};
