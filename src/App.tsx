import React from 'react';
import { HashRouter, Routes, Route, Navigate } from 'react-router-dom';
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

export function App() {
  return (
    <AppProvider>
      <HashRouter>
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
      </HashRouter>
    </AppProvider>
  );
}

export default App;
