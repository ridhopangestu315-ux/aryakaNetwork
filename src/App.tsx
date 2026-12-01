import React, { useEffect } from 'react';
import { BrowserRouter, Routes, Route, Navigate, useNavigate, useLocation } from 'react-router-dom';
import { AppProvider } from './context/AppContext';
import { Header } from './components/Header';
import { Footer } from './components/Footer';
import { FloatingWidgets } from './components/FloatingWidgets';
import { HomePage } from './pages/HomePage';
import { CekAreaPage } from './pages/CekAreaPage';
import { CekPerangkatPage } from './pages/CekPerangkatPage';
import { SpeedtestPage } from './pages/SpeedtestPage';
import { InfoLengkapPage } from './pages/InfoLengkapPage';
import { FaqPage } from './pages/FaqPage';
import { DaftarPage } from './pages/DaftarPage';
import { AdminPage } from './pages/AdminPage';
import { AboutPage } from './pages/AboutPage';
import { ServicesPage } from './pages/ServicesPage';

/**
 * Supports legacy hash routes from the original site (e.g. #/cek-area, #/daftar, #/admin)
 * so any bookmarked links continue to work without breaking.
 */
const LegacyHashSync: React.FC = () => {
  const navigate = useNavigate();
  const location = useLocation();

  useEffect(() => {
    const handleHash = () => {
      const hash = window.location.hash;
      if (hash.startsWith('#/')) {
        const target = hash.slice(1);
        if (target && target !== location.pathname) {
          navigate(target, { replace: true });
        }
      }
    };
    handleHash();
    window.addEventListener('hashchange', handleHash);
    return () => window.removeEventListener('hashchange', handleHash);
  }, [navigate, location.pathname]);

  return null;
};

export function App() {
  return (
    <AppProvider>
      <BrowserRouter>
        <LegacyHashSync />
        <div className="min-h-screen flex flex-col bg-white text-navy overflow-x-clip">
          <Header />
          <div className="flex-1">
            <Routes>
              <Route path="/" element={<HomePage />} />
              <Route path="/tentang-kami" element={<AboutPage />} />
              <Route path="/layanan" element={<ServicesPage />} />
              <Route path="/cek-area" element={<CekAreaPage />} />
              <Route path="/cek-perangkat" element={<CekPerangkatPage />} />
              <Route path="/speedtest" element={<SpeedtestPage />} />
              <Route path="/info" element={<InfoLengkapPage />} />
              <Route path="/faq" element={<FaqPage />} />
              <Route path="/daftar" element={<DaftarPage />} />
              <Route path="/admin" element={<AdminPage />} />
              <Route path="*" element={<Navigate to="/" replace />} />
            </Routes>
          </div>
          <Footer />
          <FloatingWidgets />
        </div>
      </BrowserRouter>
    </AppProvider>
  );
}

export default App;
