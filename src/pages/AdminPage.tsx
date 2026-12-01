import React, { useState, useEffect, useRef } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  ArrowLeft,
  LogOut,
  Eye,
  EyeOff,
  Download,
  Upload,
  Trash2,
  Plus,
  ExternalLink,
  Bell,
  ShieldCheck,
} from 'lucide-react';
import { useApp } from '../context/AppContext';
import {
  DEFAULT_AI_SETTINGS,
  formatNowWib,
  type RegistrationItem,
  type SiteConfig,
} from '../lib/storage';

type AdminTab =
  | 'dashboard'
  | 'pendaftar'
  | 'chat'
  | 'website'
  | 'promo'
  | 'pengumuman'
  | 'voucher'
  | 'log'
  | 'pengaturan'
  | 'logo';

const QUICK_TEMPLATES = [
  {
    label: 'Promo Terbaru',
    text: 'Halo kak, promo terbaru aryaka network saat ini GRATIS Biaya Pemasangan dan GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.',
  },
  {
    label: 'Jadwal Pemasangan',
    text: 'Halo kak, jadwal pemasangan layanan aryaka network akan dikonfirmasi tim kami dalam 1x24 jam setelah verifikasi area & lokasi.',
  },
  {
    label: 'Teknisi OTW',
    text: 'Halo kak, teknisi aryaka network sedang OTW menuju lokasi pemasangan/pengecekan. Mohon siapkan akses titik kabel & modem.',
  },
];

export const AdminPage: React.FC = () => {
  const {
    siteConfig,
    updateSiteConfig,
    aiSettings,
    updateAiSettings,
    adminCreds,
    updateAdminCreds,
    staffAccounts,
    updateStaffAccounts,
    vouchers,
    updateVouchers,
    registrations,
    updateRegistrations,
    chatLogs,
    updateChatLogs,
    addChatLog,
    activityLogs,
    recordActivity,
    clearActivityLogs,
    brandLogo,
    updateBrandLogo,
    isAdminLoggedIn,
    activeAdminEmail,
    loginAdmin,
    logoutAdmin,
    adminAlert,
    triggerAdminAlert,
    dismissAdminAlert,
  } = useApp();

  const navigate = useNavigate();

  // Login form
  const [loginUser, setLoginUser] = useState('');
  const [loginPass, setLoginPass] = useState('');
  const [loginError, setLoginError] = useState('');

  // Tabs
  const [activeTab, setActiveTab] = useState<AdminTab>('dashboard');
  const [chartPeriod, setChartPeriod] = useState<'minggu' | 'bulan'>('minggu');

  // Pendaftar filters & edit/detail
  const [searchPendaftar, setSearchPendaftar] = useState('');
  const [statusFilter, setStatusFilter] = useState('ALL');
  const [detailReg, setDetailReg] = useState<RegistrationItem | null>(null);
  const [editingReg, setEditingReg] = useState<RegistrationItem | null>(null);

  // Chat tab
  const [chatChannel, setChatChannel] = useState<'WhatsApp' | 'CS AI'>('WhatsApp');
  const [chatSender, setChatSender] = useState('');
  const [chatQuestion, setChatQuestion] = useState('');
  const [replyDrafts, setReplyDrafts] = useState<Record<string, string>>({});

  // Website & AI draft state
  const [cfgDraft, setCfgDraft] = useState<SiteConfig>(siteConfig);
  const [newServiceTitle, setNewServiceTitle] = useState('');
  const [newServiceDesc, setNewServiceDesc] = useState('');
  const [newPaket, setNewPaket] = useState({
    name: '',
    speed: '',
    price: '',
    desc: '',
    alat: 'GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.',
  });
  const [newAreaInput, setNewAreaInput] = useState('');

  const [aiDraft, setAiDraft] = useState(aiSettings);
  const [aiSaveMsg, setAiSaveMsg] = useState('');

  // Promo / Pengumuman / Voucher
  const [promoDraft, setPromoDraft] = useState(siteConfig.promo);
  const [pengumumanDraft, setPengumumanDraft] = useState(siteConfig.pengumuman);
  const [pengumumanMsg, setPengumumanMsg] = useState<{ ok: boolean; text: string } | null>(null);
  const [newVoucher, setNewVoucher] = useState({
    code: '',
    discount: '',
    expiry: '',
    status: 'aktif' as 'aktif' | 'nonaktif',
  });
  const [voucherMsg, setVoucherMsg] = useState<{ ok: boolean; text: string } | null>(null);

  // Admin account & staff
  const [settingEmail, setSettingEmail] = useState(adminCreds.email);
  const [oldPass, setOldPass] = useState('');
  const [newPass, setNewPass] = useState('');
  const [confirmPass, setConfirmPass] = useState('');
  const [showPass, setShowPass] = useState({ old: false, next: false, confirm: false });
  const [settingMsg, setSettingMsg] = useState<{ ok: boolean; text: string } | null>(null);

  const [newStaff, setNewStaff] = useState({
    email: '',
    password: '',
    role: 'Admin Penuh' as 'Admin Penuh' | 'Hanya Lihat Pendaftar',
  });

  // Logo upload
  const [pendingLogoUrl, setPendingLogoUrl] = useState('');
  const [pendingLogoName, setPendingLogoName] = useState('');
  const [logoMsg, setLogoMsg] = useState<{ type: 'error' | 'info' | 'ok'; text: string } | null>(
    null
  );
  const logoFileRef = useRef<HTMLInputElement>(null);

  useEffect(() => {
    setCfgDraft(siteConfig);
    setPromoDraft(siteConfig.promo);
    setPengumumanDraft(siteConfig.pengumuman);
  }, [siteConfig]);

  useEffect(() => {
    setAiDraft(aiSettings);
  }, [aiSettings]);

  useEffect(() => {
    setSettingEmail(adminCreds.email);
  }, [adminCreds.email]);

  const handleLoginSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const ok = loginAdmin(loginUser, loginPass);
    if (!ok) {
      setLoginError('Email / Username atau Password salah.');
    } else {
      setLoginError('');
      setLoginPass('');
    }
  };

  // ==================== LOGIN SCREEN ====================
  if (!isAdminLoggedIn) {
    return (
      <section className="py-14 sm:py-20 px-4 sm:px-6 bg-slate-50 min-h-[75vh] flex items-center">
        <div className="w-full max-w-md mx-auto bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm">
          <div className="mb-5">
            <button
              type="button"
              onClick={() => navigate('/')}
              className="inline-flex items-center gap-1.5 text-xs font-bold text-navy hover:text-brand-blue transition cursor-pointer"
            >
              <ArrowLeft className="w-3.5 h-3.5" />
              <span>Kembali ke Beranda</span>
            </button>
          </div>

          <div className="text-center mb-6">
            <div className="w-12 h-12 rounded-2xl bg-navy text-white mx-auto flex items-center justify-center mb-3">
              <ShieldCheck className="w-6 h-6" />
            </div>
            <h1 className="text-2xl font-extrabold text-navy">Login Admin aryaka network</h1>
            <p className="text-xs text-slate-500 mt-1">
              PT ARYAKA LINTAS MEDIA • Panel Pengelolaan
            </p>
          </div>

          <form onSubmit={handleLoginSubmit} className="space-y-4">
            <div>
              <label htmlFor="adminUserInput" className="block text-xs font-bold text-navy mb-1">
                Email / Username Admin
              </label>
              <input
                type="text"
                id="adminUserInput"
                required
                value={loginUser}
                onChange={(e) => setLoginUser(e.target.value)}
                placeholder="Username"
                className="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100"
              />
            </div>

            <div>
              <label htmlFor="adminPassInput" className="block text-xs font-bold text-navy mb-1">
                Password
              </label>
              <input
                type="password"
                id="adminPassInput"
                required
                value={loginPass}
                onChange={(e) => setLoginPass(e.target.value)}
                placeholder="Password"
                className="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100"
              />
            </div>

            {loginError && <p className="text-xs font-bold text-red-600">{loginError}</p>}

            <button
              type="submit"
              className="w-full bg-navy hover:bg-navy-soft text-white font-bold py-3 rounded-xl transition text-sm cursor-pointer"
            >
              Masuk Dashboard
            </button>
          </form>
        </div>
      </section>
    );
  }

  // ==================== DASHBOARD STATS COMPUTATION ====================
  const now = new Date();
  const todayKey = now.toISOString().slice(0, 10);
  const monthKey = now.toISOString().slice(0, 7);
  const todayCount = registrations.filter((r) => (r.isoDate || '').slice(0, 10) === todayKey).length;
  const monthCount = registrations.filter((r) => (r.isoDate || '').slice(0, 7) === monthKey).length;

  const paketMap: Record<string, number> = {};
  const areaMap: Record<string, number> = {};
  registrations.forEach((r) => {
    if (r.paket) paketMap[r.paket] = (paketMap[r.paket] || 0) + 1;
    if (r.area) areaMap[r.area] = (areaMap[r.area] || 0) + 1;
  });
  const topPaketEntry = Object.entries(paketMap).sort((a, b) => b[1] - a[1])[0];
  const topAreaEntry = Object.entries(areaMap).sort((a, b) => b[1] - a[1])[0];

  const newRegCount = registrations.filter((r) => r.status === 'Baru').length;
  const unreadChatCount = chatLogs.filter((c) => !c.replied).length;

  const periodBuckets =
    chartPeriod === 'bulan' ? ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'] : ['Mg 1', 'Mg 2', 'Mg 3', 'Mg 4'];
  const periodCounts = periodBuckets.map((_, idx) => {
    if (chartPeriod === 'bulan') {
      const targetMonth = idx + 6;
      return registrations.filter((r) => new Date(r.isoDate || now).getMonth() === targetMonth).length;
    }
    return registrations.filter((r) => {
      const d = new Date(r.isoDate || now);
      return Math.min(3, Math.floor((d.getDate() - 1) / 7)) === idx;
    }).length;
  });
  const maxPeriodCount = Math.max(1, ...periodCounts);

  const paketChartItems = siteConfig.pakets.map((pk) => {
    const val = pk.formValue || `${pk.name} - ${pk.price}`;
    const count = registrations.filter(
      (r) => r.paket === val || (r.paket || '').includes(pk.name)
    ).length;
    return { label: pk.name, count };
  });
  const maxPaketCount = Math.max(1, ...paketChartItems.map((x) => x.count));

  // ==================== HANDLERS ====================
  const filteredRegs = registrations.filter((r) => {
    const matchStatus = statusFilter === 'ALL' || r.status === statusFilter;
    const q = searchPendaftar.trim().toLowerCase();
    const hay = `${r.nama} ${r.hp} ${r.area} ${r.paket}`.toLowerCase();
    return matchStatus && (!q || hay.includes(q));
  });

  const handleUpdateRegStatus = (id: string, newStatus: string) => {
    const target = registrations.find((r) => r.id === id);
    updateRegistrations(registrations.map((r) => (r.id === id ? { ...r, status: newStatus } : r)));
    if (target) recordActivity(`Mengubah status pendaftar ${target.nama} menjadi "${newStatus}"`);
  };

  const handleSaveEditedReg = () => {
    if (!editingReg) return;
    updateRegistrations(registrations.map((r) => (r.id === editingReg.id ? editingReg : r)));
    recordActivity(`Mengedit data pendaftar ${editingReg.nama}`);
    setEditingReg(null);
  };

  const handleDeleteReg = (id: string) => {
    const target = registrations.find((r) => r.id === id);
    updateRegistrations(registrations.filter((r) => r.id !== id));
    if (detailReg?.id === id) setDetailReg(null);
    if (target) recordActivity(`Menghapus pendaftar ${target.nama}`);
  };

  const handleExportCsv = () => {
    const headers = ['ID', 'Nama', 'No HP', 'Area', 'Paket', 'Alamat', 'Link Maps', 'Status', 'Waktu'];
    const lines = [headers.join(',')];
    registrations.forEach((r) => {
      const vals = [r.id, r.nama, r.hp, r.area, r.paket, r.alamat, r.mapLink || '', r.status, r.waktu || ''].map(
        (v) => `"${String(v || '').replace(/"/g, '""')}"`
      );
      lines.push(vals.join(','));
    });
    const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `pendaftar-aryaka-network-${new Date().toISOString().slice(0, 10)}.csv`;
    a.click();
    URL.revokeObjectURL(url);
    recordActivity('Export data pendaftar ke CSV');
  };

  const handleAddChat = (e: React.FormEvent) => {
    e.preventDefault();
    if (!chatSender.trim() || !chatQuestion.trim()) return;
    addChatLog({
      id: `CHAT-${Date.now()}`,
      channel: chatChannel,
      sender: chatSender.trim(),
      question: chatQuestion.trim(),
      answer: '',
      replied: false,
      adminReply: '',
      waktu: formatNowWib(),
    });
    setChatSender('');
    setChatQuestion('');
  };

  const handleReplyChat = (id: string) => {
    const replyText = (replyDrafts[id] || '').trim();
    if (!replyText) return;
    const target = chatLogs.find((c) => c.id === id);
    updateChatLogs(
      chatLogs.map((c) => (c.id === id ? { ...c, adminReply: replyText, replied: true } : c))
    );
    setReplyDrafts((prev) => ({ ...prev, [id]: '' }));
    if (target) recordActivity(`Membalas chat dari ${target.sender}`);
  };

  const handleToggleChatReplied = (id: string) => {
    updateChatLogs(chatLogs.map((c) => (c.id === id ? { ...c, replied: !c.replied } : c)));
  };

  const handleSaveAboutServices = () => {
    updateSiteConfig({ ...siteConfig, about: cfgDraft.about, services: cfgDraft.services });
    recordActivity('Memperbarui Tentang Kami & Services');
    triggerAdminAlert('Tentang Kami & Services berhasil disimpan.');
  };

  const handleAddService = () => {
    if (!newServiceTitle.trim() || !newServiceDesc.trim()) return;
    const nextServices = [
      ...cfgDraft.services,
      { title: newServiceTitle.trim(), desc: newServiceDesc.trim() },
    ];
    const nextCfg = { ...siteConfig, services: nextServices };
    updateSiteConfig(nextCfg);
    setNewServiceTitle('');
    setNewServiceDesc('');
    recordActivity(`Menambah layanan "${newServiceTitle.trim()}"`);
  };

  const handleDeleteService = (idx: number) => {
    const removed = cfgDraft.services[idx]?.title || 'Layanan';
    const nextServices = cfgDraft.services.filter((_, i) => i !== idx);
    updateSiteConfig({ ...siteConfig, services: nextServices });
    recordActivity(`Menghapus layanan "${removed}"`);
  };

  const handleSavePakets = () => {
    const normalized = cfgDraft.pakets.map((pk) => {
      const mbpsClean = pk.speed.replace(/^Up to\s+/i, '');
      return {
        ...pk,
        formValue: `${pk.name} - ${mbpsClean} - ${pk.price}`,
      };
    });
    updateSiteConfig({ ...siteConfig, pakets: normalized });
    recordActivity('Memperbarui daftar Paket & Harga');
    triggerAdminAlert('Perubahan paket berhasil disimpan.');
  };

  const handleAddPaket = () => {
    if (!newPaket.name.trim()) return;
    const speed = newPaket.speed.trim() || 'Up to 15 Mbps';
    const price = newPaket.price.trim() || 'Rp 150 Ribu / Bulan';
    const mbpsClean = speed.replace(/^Up to\s+/i, '');
    const added = {
      id: `PK-${Date.now()}`,
      name: newPaket.name.trim(),
      speed,
      price,
      desc: newPaket.desc.trim() || 'Paket internet fiber cepat dan stabil.',
      alat:
        newPaket.alat.trim() ||
        'GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.',
      formValue: `${newPaket.name.trim()} - ${mbpsClean} - ${price}`,
      featured: false,
    };
    updateSiteConfig({ ...siteConfig, pakets: [...siteConfig.pakets, added] });
    setNewPaket({
      name: '',
      speed: '',
      price: '',
      desc: '',
      alat: 'GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.',
    });
    recordActivity(`Menambah paket "${added.name}" (${added.price})`);
  };

  const handleDeletePaket = (idx: number) => {
    const removed = siteConfig.pakets[idx]?.name || 'Paket';
    updateSiteConfig({ ...siteConfig, pakets: siteConfig.pakets.filter((_, i) => i !== idx) });
    recordActivity(`Menghapus paket "${removed}"`);
  };

  const handleAddArea = () => {
    const val = newAreaInput.trim();
    if (!val || siteConfig.areas.includes(val)) return;
    updateSiteConfig({ ...siteConfig, areas: [...siteConfig.areas, val] });
    setNewAreaInput('');
    recordActivity(`Menambah area coverage "${val}"`);
  };

  const handleDeleteArea = (idx: number) => {
    const removed = siteConfig.areas[idx] || 'Area';
    updateSiteConfig({ ...siteConfig, areas: siteConfig.areas.filter((_, i) => i !== idx) });
    recordActivity(`Menghapus area coverage "${removed}"`);
  };

  const handlePortfolioPhoto = (idx: number, files: FileList | null) => {
    if (!files || !files[0]) return;
    const reader = new FileReader();
    reader.onload = (ev) => {
      const nextPortfolio = cfgDraft.portfolio.map((p, i) =>
        i === idx ? { ...p, photo: String(ev.target?.result || '') } : p
      );
      updateSiteConfig({ ...siteConfig, portfolio: nextPortfolio });
      recordActivity(`Mengunggah foto pada portfolio "${cfgDraft.portfolio[idx]?.title || ''}"`);
    };
    reader.readAsDataURL(files[0]);
  };

  const handleRemovePortfolioPhoto = (idx: number) => {
    const nextPortfolio = cfgDraft.portfolio.map((p, i) => (i === idx ? { ...p, photo: '' } : p));
    updateSiteConfig({ ...siteConfig, portfolio: nextPortfolio });
    recordActivity(`Menghapus foto pada portfolio "${cfgDraft.portfolio[idx]?.title || ''}"`);
  };

  const handleSavePortfolio = () => {
    updateSiteConfig({ ...siteConfig, portfolio: cfgDraft.portfolio });
    recordActivity('Memperbarui judul & detail Portfolio');
    triggerAdminAlert('Perubahan portfolio berhasil disimpan.');
  };

  const handleSaveContact = () => {
    const waDaftar = cfgDraft.contact.waDaftar.replace(/[^0-9]/g, '') || siteConfig.contact.waDaftar;
    const waCs = cfgDraft.contact.waCs.replace(/[^0-9]/g, '') || siteConfig.contact.waCs;
    updateSiteConfig({
      ...siteConfig,
      contact: {
        ...cfgDraft.contact,
        waDaftar,
        waDaftarDisplay: waDaftar === '6281298130365' ? '0812-9813-0365' : waDaftar,
        waCs,
        waCsDisplay: waCs === '6285772299332' ? '085772299332' : waCs,
      },
    });
    recordActivity('Memperbarui Kontak & Footer');
    triggerAdminAlert('Kontak & Footer berhasil disimpan.');
  };

  const handleSaveAi = () => {
    updateAiSettings({
      systemPrompt: aiDraft.systemPrompt.trim() || DEFAULT_AI_SETTINGS.systemPrompt,
      ansPaket: aiDraft.ansPaket.trim() || DEFAULT_AI_SETTINGS.ansPaket,
      ansHarga: aiDraft.ansHarga.trim() || DEFAULT_AI_SETTINGS.ansHarga,
      ansCoverage: aiDraft.ansCoverage.trim() || DEFAULT_AI_SETTINGS.ansCoverage,
      ansDaftar: aiDraft.ansDaftar.trim() || DEFAULT_AI_SETTINGS.ansDaftar,
      ansAlat: aiDraft.ansAlat.trim() || DEFAULT_AI_SETTINGS.ansAlat,
    });
    setAiSaveMsg('Pengaturan CS AI berhasil disimpan.');
    recordActivity('Memperbarui jawaban otomatis CS AI');
  };

  const handleSavePromo = () => {
    if (!promoDraft.judul.trim() || !promoDraft.isi.trim()) {
      triggerAdminAlert('Judul dan isi promo beranda wajib diisi.');
      return;
    }
    updateSiteConfig({ ...siteConfig, promo: promoDraft });
    triggerAdminAlert('Promo Beranda berhasil disimpan');
    recordActivity(`Memperbarui Promo Beranda (${promoDraft.judul})`);
  };

  const handleSavePengumuman = () => {
    if (!pengumumanDraft.judul.trim() || !pengumumanDraft.isi.trim()) {
      setPengumumanMsg({ ok: false, text: 'Judul dan isi pengumuman wajib diisi.' });
      return;
    }
    updateSiteConfig({ ...siteConfig, pengumuman: pengumumanDraft });
    setPengumumanMsg({ ok: true, text: 'Pengumuman berhasil disimpan' });
    triggerAdminAlert('Pengumuman berhasil disimpan');
    recordActivity(`Memperbarui Pengumuman (${pengumumanDraft.judul})`);
  };

  const handleAddVoucher = () => {
    const code = newVoucher.code.trim().toUpperCase();
    const discount = newVoucher.discount.trim();
    if (!code || !discount) {
      setVoucherMsg({ ok: false, text: 'Kode voucher dan nominal/keterangan diskon wajib diisi.' });
      return;
    }
    updateVouchers([{ ...newVoucher, code, discount }, ...vouchers]);
    setNewVoucher({ code: '', discount: '', expiry: '', status: 'aktif' });
    setVoucherMsg({ ok: true, text: `Voucher ${code} berhasil disimpan.` });
    triggerAdminAlert(`Voucher ${code} berhasil disimpan`);
    recordActivity(`Membuat kode voucher ${code} (${discount})`);
  };

  const handleToggleVoucher = (code: string) => {
    const next = vouchers.map((v) =>
      v.code === code
        ? { ...v, status: (v.status === 'aktif' ? 'nonaktif' : 'aktif') as 'aktif' | 'nonaktif' }
        : v
    );
    updateVouchers(next);
    const updated = next.find((v) => v.code === code);
    if (updated) {
      triggerAdminAlert(`Status voucher ${code} diperbarui menjadi ${updated.status}`);
      recordActivity(`Mengubah status voucher ${code} menjadi ${updated.status}`);
    }
  };

  const handleDeleteVoucher = (code: string) => {
    updateVouchers(vouchers.filter((v) => v.code !== code));
    triggerAdminAlert(`Voucher ${code} dihapus`);
    recordActivity(`Menghapus voucher ${code}`);
  };

  const handleSaveAdminCreds = () => {
    if (!settingEmail.trim()) {
      setSettingMsg({ ok: false, text: 'Email / Username admin tidak boleh kosong.' });
      return;
    }
    if (!oldPass && !newPass && !confirmPass) {
      updateAdminCreds({ ...adminCreds, email: settingEmail.trim() });
      setSettingMsg({ ok: true, text: 'Email / Username admin berhasil diperbarui.' });
      recordActivity(`Memperbarui akun admin menjadi ${settingEmail.trim()}`);
      return;
    }
    if (oldPass !== adminCreds.password) {
      setSettingMsg({ ok: false, text: 'Password lama salah' });
      return;
    }
    if (newPass !== confirmPass) {
      setSettingMsg({ ok: false, text: 'Password baru tidak sama' });
      return;
    }
    if (!newPass) {
      setSettingMsg({ ok: false, text: 'Password baru tidak boleh kosong.' });
      return;
    }
    updateAdminCreds({ ...adminCreds, email: settingEmail.trim(), password: newPass });
    recordActivity(`Mengubah password admin (${settingEmail.trim()})`);
    setSettingMsg({ ok: true, text: 'Password berhasil diganti, silakan login kembali' });
    setTimeout(() => {
      setOldPass('');
      setNewPass('');
      setConfirmPass('');
      logoutAdmin();
    }, 900);
  };

  const handleAddStaff = () => {
    if (!newStaff.email.trim() || !newStaff.password) return;
    updateStaffAccounts([
      ...staffAccounts,
      {
        id: `STF-${Date.now()}`,
        email: newStaff.email.trim(),
        password: newStaff.password,
        role: newStaff.role,
      },
    ]);
    recordActivity(`Menambah akun staff ${newStaff.email.trim()} dengan akses "${newStaff.role}"`);
    setNewStaff({ email: '', password: '', role: 'Admin Penuh' });
  };

  const handleDeleteStaff = (id: string) => {
    const target = staffAccounts.find((s) => s.id === id);
    updateStaffAccounts(staffAccounts.filter((s) => s.id !== id));
    if (target) recordActivity(`Menghapus akun staff ${target.email}`);
  };

  const handleDownloadBackup = () => {
    const payload = {
      exportedAt: new Date().toISOString(),
      registrations,
      chatLogs,
      siteConfig,
      aiSettings,
      vouchers,
      activityLogs,
    };
    const blob = new Blob([JSON.stringify(payload, null, 2)], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `backup-aryaka-network-${new Date().toISOString().slice(0, 10)}.json`;
    a.click();
    URL.revokeObjectURL(url);
    recordActivity('Mengunduh backup data pendaftar & pengaturan website');
  };

  const handleLogoFileSelect = (files: FileList | null) => {
    if (!files || !files[0]) return;
    const file = files[0];
    if (!['image/png', 'image/jpeg', 'image/jpg'].includes(file.type)) {
      setLogoMsg({ type: 'error', text: 'Format file harus PNG atau JPG.' });
      return;
    }
    if (file.size > 2 * 1024 * 1024) {
      setLogoMsg({ type: 'error', text: 'Ukuran file maksimal 2 MB.' });
      return;
    }
    const reader = new FileReader();
    reader.onload = (ev) => {
      setPendingLogoUrl(String(ev.target?.result || ''));
      setPendingLogoName(file.name || 'logo.png');
      setLogoMsg({
        type: 'info',
        text: `Logo "${file.name}" siap disimpan. Klik "Simpan Logo" untuk menerapkan.`,
      });
    };
    reader.readAsDataURL(file);
  };

  const handleSaveLogo = () => {
    const toSave = pendingLogoUrl || brandLogo;
    if (!toSave) {
      setLogoMsg({ type: 'error', text: 'Pilih file logo (PNG / JPG, maks. 2 MB) terlebih dahulu.' });
      return;
    }
    updateBrandLogo(toSave);
    setPendingLogoUrl('');
    setPendingLogoName('');
    setLogoMsg({ type: 'ok', text: 'Logo berhasil disimpan dan diterapkan di seluruh halaman.' });
    triggerAdminAlert('Logo website berhasil disimpan.');
    recordActivity('Memperbarui logo website');
  };

  const handleResetLogo = () => {
    if (logoFileRef.current) logoFileRef.current.value = '';
    setPendingLogoUrl('');
    setPendingLogoName('');
    updateBrandLogo('');
    setLogoMsg({ type: 'info', text: 'Logo dikembalikan ke default.' });
    triggerAdminAlert('Logo dikembalikan ke default.');
    recordActivity('Mengembalikan logo website ke default');
  };

  const tabs: { key: AdminTab; label: string; badge?: number }[] = [
    { key: 'dashboard', label: 'Dashboard & Statistik' },
    { key: 'pendaftar', label: 'Pendaftar Baru', badge: newRegCount },
    { key: 'chat', label: 'Chat Pelanggan', badge: unreadChatCount },
    { key: 'website', label: 'Pengaturan Website & AI' },
    { key: 'promo', label: 'Promo & Voucher' },
    { key: 'pengumuman', label: 'Pengumuman' },
    { key: 'voucher', label: 'Kelola Kode Voucher' },
    { key: 'log', label: 'Log Aktivitas' },
    { key: 'pengaturan', label: 'Admin, Akses & Backup' },
    { key: 'logo', label: 'Pengaturan Logo' },
  ];

  const previewLogoSrc = pendingLogoUrl || brandLogo;

  return (
    <section className="py-8 sm:py-12 px-4 sm:px-6 bg-slate-50 min-h-[80vh]">
      <div className="max-w-6xl mx-auto space-y-6">
        {/* Live Alert */}
        {adminAlert && (
          <div className="p-4 rounded-2xl bg-blue-50 border border-brand-blue text-navy flex items-center justify-between gap-3 shadow-xs">
            <p className="text-xs sm:text-sm font-bold inline-flex items-center gap-2">
              <Bell className="w-4 h-4 text-brand-blue shrink-0" />
              <span>{adminAlert}</span>
            </p>
            <button
              type="button"
              onClick={dismissAdminAlert}
              className="text-xs font-extrabold text-brand-blue hover:underline cursor-pointer shrink-0"
            >
              Tutup
            </button>
          </div>
        )}

        {/* Header Bar */}
        <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 flex flex-wrap items-center justify-between gap-4 shadow-sm">
          <div>
            <span className="text-xs font-bold uppercase tracking-wider text-brand-blue">
              Dashboard Admin
            </span>
            <h1 className="text-xl sm:text-2xl font-extrabold text-navy">
              aryaka network — PT ARYAKA LINTAS MEDIA
            </h1>
            <p className="text-xs text-slate-500 mt-0.5">Masuk sebagai: {activeAdminEmail}</p>
          </div>
          <div className="flex flex-wrap items-center gap-2">
            <button
              type="button"
              onClick={() => navigate('/')}
              className="px-3.5 py-2 rounded-xl border border-slate-300 text-navy text-xs font-bold hover:bg-slate-100 transition cursor-pointer"
            >
              Lihat Beranda
            </button>
            <button
              type="button"
              onClick={logoutAdmin}
              className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-navy hover:bg-navy-soft text-white text-xs font-bold transition cursor-pointer"
            >
              <LogOut className="w-3.5 h-3.5" />
              <span>Logout</span>
            </button>
          </div>
        </div>

        {/* Navigation Tabs */}
        <div className="flex flex-wrap gap-2">
          {tabs.map((t) => {
            const active = activeTab === t.key;
            return (
              <button
                key={t.key}
                type="button"
                onClick={() => setActiveTab(t.key)}
                className={`px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold transition cursor-pointer inline-flex items-center gap-1.5 ${
                  active
                    ? 'bg-navy text-white shadow-xs'
                    : 'bg-white border border-slate-200 text-navy hover:bg-slate-100'
                }`}
              >
                <span>{t.label}</span>
                {t.badge !== undefined && t.badge > 0 && (
                  <span className="px-1.5 py-0.5 text-[10px] font-extrabold rounded-full bg-red-600 text-white">
                    {t.badge}
                  </span>
                )}
              </button>
            );
          })}
        </div>

        {/* ==================== TAB 1: DASHBOARD & STATISTIK ==================== */}
        {activeTab === 'dashboard' && (
          <div className="space-y-6">
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
              <div className="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <p className="text-xs font-bold text-slate-500 uppercase">Pendaftar Hari Ini</p>
                <p className="text-3xl font-extrabold text-brand-blue mt-1">{todayCount}</p>
              </div>
              <div className="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <p className="text-xs font-bold text-slate-500 uppercase">Pendaftar Bulan Ini</p>
                <p className="text-3xl font-extrabold text-navy mt-1">{monthCount}</p>
              </div>
              <div className="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <p className="text-xs font-bold text-slate-500 uppercase">
                  Paket Paling Banyak Dipilih
                </p>
                <p className="text-sm font-extrabold text-navy mt-2">
                  {topPaketEntry ? `${topPaketEntry[0]} (${topPaketEntry[1]})` : '-'}
                </p>
              </div>
              <div className="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <p className="text-xs font-bold text-slate-500 uppercase">
                  Area Paling Banyak Daftar
                </p>
                <p className="text-sm font-extrabold text-navy mt-2">
                  {topAreaEntry ? `${topAreaEntry[0]} (${topAreaEntry[1]})` : '-'}
                </p>
              </div>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
              <div className="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
                <div className="flex items-center justify-between gap-2 flex-wrap">
                  <h2 className="text-base sm:text-lg font-extrabold text-navy">Grafik Pendaftar</h2>
                  <div className="flex gap-1.5">
                    <button
                      type="button"
                      onClick={() => setChartPeriod('minggu')}
                      className={`px-3 py-1.5 rounded-lg text-xs font-bold cursor-pointer ${
                        chartPeriod === 'minggu'
                          ? 'bg-brand-blue text-white'
                          : 'border border-slate-300 bg-white text-navy'
                      }`}
                    >
                      Per Minggu
                    </button>
                    <button
                      type="button"
                      onClick={() => setChartPeriod('bulan')}
                      className={`px-3 py-1.5 rounded-lg text-xs font-bold cursor-pointer ${
                        chartPeriod === 'bulan'
                          ? 'bg-brand-blue text-white'
                          : 'border border-slate-300 bg-white text-navy'
                      }`}
                    >
                      Per Bulan
                    </button>
                  </div>
                </div>
                <div className="space-y-3 pt-1">
                  {periodBuckets.map((lbl, idx) => {
                    const pct = Math.round((periodCounts[idx] / maxPeriodCount) * 100);
                    return (
                      <div key={lbl} className="space-y-1">
                        <div className="flex justify-between text-xs font-bold text-navy">
                          <span>{lbl}</span>
                          <span>{periodCounts[idx]} pendaftar</span>
                        </div>
                        <div className="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                          <div
                            className="h-full bg-brand-blue rounded-full transition-all duration-300"
                            style={{ width: `${pct}%` }}
                          />
                        </div>
                      </div>
                    );
                  })}
                </div>
              </div>

              <div className="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
                <h2 className="text-base sm:text-lg font-extrabold text-navy">
                  Grafik Paket Paling Laris
                </h2>
                <div className="space-y-3 pt-1">
                  {paketChartItems.map((item) => {
                    const pct = Math.round((item.count / maxPaketCount) * 100);
                    return (
                      <div key={item.label} className="space-y-1">
                        <div className="flex justify-between text-xs font-bold text-navy">
                          <span>{item.label}</span>
                          <span>{item.count} pendaftar</span>
                        </div>
                        <div className="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                          <div
                            className="h-full bg-navy rounded-full transition-all duration-300"
                            style={{ width: `${pct}%` }}
                          />
                        </div>
                      </div>
                    );
                  })}
                </div>
              </div>
            </div>
          </div>
        )}

        {/* ==================== TAB 2: PENDAFTAR BARU ==================== */}
        {activeTab === 'pendaftar' && (
          <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
            <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
              <h2 className="text-lg font-extrabold text-navy">Kelola Pendaftar Baru</h2>
              <div className="flex flex-col sm:flex-row flex-wrap gap-2">
                <input
                  type="text"
                  value={searchPendaftar}
                  onChange={(e) => setSearchPendaftar(e.target.value)}
                  placeholder="Cari Nama / No HP / Area..."
                  className="px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:outline-none focus:border-brand-blue"
                />
                <select
                  value={statusFilter}
                  onChange={(e) => setStatusFilter(e.target.value)}
                  className="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-semibold text-navy"
                >
                  <option value="ALL">Semua</option>
                  <option value="Baru">Baru</option>
                  <option value="Sudah Dihubungi">Sudah Dihubungi</option>
                  <option value="Sudah Pasang">Sudah Pasang</option>
                  <option value="Batal">Batal</option>
                </select>
                <button
                  type="button"
                  onClick={handleExportCsv}
                  className="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold transition cursor-pointer"
                >
                  <Download className="w-3.5 h-3.5" />
                  <span>Export Excel / CSV</span>
                </button>
              </div>
            </div>

            {detailReg && (
              <div className="p-5 rounded-2xl bg-blue-50/70 border border-brand-blue space-y-3">
                <div className="flex items-center justify-between gap-2">
                  <h3 className="text-sm sm:text-base font-extrabold text-navy">
                    Detail Lengkap Pendaftar
                  </h3>
                  <button
                    type="button"
                    onClick={() => setDetailReg(null)}
                    className="px-3 py-1 rounded-lg bg-white border border-slate-300 text-xs font-bold text-navy cursor-pointer"
                  >
                    Tutup Detail
                  </button>
                </div>
                <div className="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs sm:text-sm text-navy">
                  <div className="space-y-1.5">
                    <p><strong>Nama:</strong> {detailReg.nama}</p>
                    <p><strong>No HP:</strong> {detailReg.hp}</p>
                    <p><strong>Area:</strong> {detailReg.area}</p>
                    <p><strong>Paket:</strong> {detailReg.paket}</p>
                    <p><strong>Tanggal Daftar:</strong> {detailReg.waktu || '-'}</p>
                    {detailReg.voucher && <p><strong>Voucher:</strong> {detailReg.voucher}</p>}
                  </div>
                  <div className="space-y-1.5">
                    <p><strong>Alamat Lengkap:</strong> {detailReg.alamat}</p>
                    <p>
                      <strong>Lokasi Map:</strong>{' '}
                      {detailReg.mapLink ? (
                        <a
                          href={detailReg.mapLink}
                          target="_blank"
                          rel="noopener noreferrer"
                          className="font-bold text-brand-blue underline"
                        >
                          Buka Google Maps
                        </a>
                      ) : (
                        '-'
                      )}
                    </p>
                    <p className="font-bold pt-1">Foto Depan Rumah:</p>
                    <div className="flex flex-wrap gap-2 pt-1">
                      {detailReg.photos && detailReg.photos.length > 0 ? (
                        detailReg.photos.map((src, i) => (
                          <img
                            key={i}
                            src={src}
                            alt="Foto Depan Rumah"
                            className="w-28 h-20 object-cover rounded-xl border border-slate-300"
                          />
                        ))
                      ) : (
                        <span className="text-xs text-slate-500">Tidak ada foto terlampir</span>
                      )}
                    </div>
                  </div>
                </div>
              </div>
            )}

            {editingReg && (
              <div className="p-4 rounded-2xl bg-slate-50 border border-navy space-y-3">
                <h3 className="text-sm font-extrabold text-navy">
                  Edit Data Pendaftar <span className="text-slate-500">({editingReg.id})</span>
                </h3>
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                  <input
                    type="text"
                    value={editingReg.nama}
                    onChange={(e) => setEditingReg({ ...editingReg, nama: e.target.value })}
                    placeholder="Nama Lengkap"
                    className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs"
                  />
                  <input
                    type="text"
                    value={editingReg.hp}
                    onChange={(e) => setEditingReg({ ...editingReg, hp: e.target.value })}
                    placeholder="No HP / WA"
                    className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs"
                  />
                  <input
                    type="text"
                    value={editingReg.area}
                    onChange={(e) => setEditingReg({ ...editingReg, area: e.target.value })}
                    placeholder="Area"
                    className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs"
                  />
                  <select
                    value={editingReg.paket}
                    onChange={(e) => setEditingReg({ ...editingReg, paket: e.target.value })}
                    className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-navy"
                  >
                    {siteConfig.pakets.map((pk) => (
                      <option key={pk.id} value={pk.formValue}>
                        {pk.formValue}
                      </option>
                    ))}
                  </select>
                  <select
                    value={editingReg.status}
                    onChange={(e) => setEditingReg({ ...editingReg, status: e.target.value })}
                    className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-navy"
                  >
                    <option value="Baru">Baru</option>
                    <option value="Sudah Dihubungi">Sudah Dihubungi</option>
                    <option value="Sudah Pasang">Sudah Pasang</option>
                    <option value="Batal">Batal</option>
                  </select>
                  <input
                    type="text"
                    value={editingReg.alamat}
                    onChange={(e) => setEditingReg({ ...editingReg, alamat: e.target.value })}
                    placeholder="Alamat Lengkap"
                    className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs"
                  />
                </div>
                <div className="flex gap-2">
                  <button
                    type="button"
                    onClick={handleSaveEditedReg}
                    className="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs font-bold px-4 py-2 rounded-xl cursor-pointer"
                  >
                    Simpan Perubahan
                  </button>
                  <button
                    type="button"
                    onClick={() => setEditingReg(null)}
                    className="border border-slate-300 bg-white text-navy text-xs font-bold px-4 py-2 rounded-xl hover:bg-slate-100 cursor-pointer"
                  >
                    Batal
                  </button>
                </div>
              </div>
            )}

            <div className="overflow-x-auto">
              <table className="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                  <tr className="border-b border-slate-200 text-navy bg-slate-50">
                    <th className="p-3 font-bold">Nama &amp; No HP</th>
                    <th className="p-3 font-bold">Area &amp; Paket</th>
                    <th className="p-3 font-bold">Alamat &amp; Lokasi</th>
                    <th className="p-3 font-bold">Tanggal &amp; Status</th>
                    <th className="p-3 font-bold">Aksi</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100">
                  {filteredRegs.length === 0 ? (
                    <tr>
                      <td colSpan={5} className="p-6 text-center text-xs sm:text-sm text-slate-500">
                        Tidak ada data pendaftar yang cocok.
                      </td>
                    </tr>
                  ) : (
                    filteredRegs.map((r) => {
                      const waNum = (r.hp || '').replace(/[^0-9]/g, '').replace(/^0/, '62');
                      const waHref = `https://wa.me/${waNum || siteConfig.contact.waDaftar}?text=${encodeURIComponent(
                        `Halo kak ${r.nama}, kami dari tim Aryaka Network terkait pendaftaran paket ${r.paket}.`
                      )}`;
                      return (
                        <tr key={r.id} className="hover:bg-slate-50/80">
                          <td className="p-3 align-top">
                            <p className="font-bold text-navy">{r.nama}</p>
                            <p className="text-xs text-slate-600">{r.hp}</p>
                          </td>
                          <td className="p-3 align-top">
                            <p className="font-semibold text-navy text-xs">{r.area}</p>
                            <p className="text-xs text-brand-blue font-bold mt-0.5">{r.paket}</p>
                          </td>
                          <td className="p-3 align-top max-w-xs">
                            <p className="text-xs text-slate-700">{r.alamat}</p>
                            {r.mapLink && (
                              <a
                                href={r.mapLink}
                                target="_blank"
                                rel="noopener noreferrer"
                                className="inline-flex items-center gap-1 text-[11px] font-bold text-brand-blue hover:underline mt-1"
                              >
                                <span>Buka Google Maps</span>
                                <ExternalLink className="w-3 h-3" />
                              </a>
                            )}
                          </td>
                          <td className="p-3 align-top">
                            <p className="text-[11px] text-slate-500 mb-1">{r.waktu || '-'}</p>
                            <select
                              value={r.status}
                              onChange={(e) => handleUpdateRegStatus(r.id, e.target.value)}
                              className="px-2.5 py-1 rounded-lg border border-slate-300 bg-white text-xs font-bold text-navy"
                            >
                              <option value="Baru">Baru</option>
                              <option value="Sudah Dihubungi">Sudah Dihubungi</option>
                              <option value="Sudah Pasang">Sudah Pasang</option>
                              <option value="Batal">Batal</option>
                            </select>
                          </td>
                          <td className="p-3 align-top">
                            <div className="flex flex-wrap gap-1.5">
                              <button
                                type="button"
                                onClick={() => setDetailReg(r)}
                                className="px-2.5 py-1 rounded-lg border border-brand-blue text-brand-blue text-xs font-bold hover:bg-brand-blue hover:text-white cursor-pointer"
                              >
                                Lihat Detail
                              </button>
                              <a
                                href={waHref}
                                target="_blank"
                                rel="noopener noreferrer"
                                className="px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700"
                              >
                                Hubungi WA
                              </a>
                              <button
                                type="button"
                                onClick={() => setEditingReg(r)}
                                className="px-2.5 py-1 rounded-lg border border-slate-300 bg-white text-navy text-xs font-bold hover:bg-slate-100 cursor-pointer"
                              >
                                Edit
                              </button>
                              <button
                                type="button"
                                onClick={() => handleDeleteReg(r.id)}
                                className="px-2.5 py-1 rounded-lg border border-red-200 text-red-600 text-xs font-bold hover:bg-red-50 cursor-pointer"
                              >
                                Hapus
                              </button>
                            </div>
                          </td>
                        </tr>
                      );
                    })
                  )}
                </tbody>
              </table>
            </div>
          </div>
        )}

        {/* ==================== TAB 3: CHAT PELANGGAN ==================== */}
        {activeTab === 'chat' && (
          <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-5">
            <div className="flex flex-wrap items-center justify-between gap-2">
              <div>
                <h2 className="text-lg font-extrabold text-navy">
                  Kelola Chat Pelanggan (CS AI &amp; WhatsApp)
                </h2>
                <p className="text-xs text-slate-500">
                  Balas chat langsung dari Admin, tandai status balasan, dan gunakan template pesan
                  cepat.
                </p>
              </div>
              <button
                type="button"
                onClick={() => updateChatLogs([])}
                className="px-3.5 py-2 rounded-xl border border-red-200 text-red-600 text-xs font-bold hover:bg-red-50 transition cursor-pointer"
              >
                Hapus Riwayat Chat
              </button>
            </div>

            <div className="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
              <div className="flex flex-wrap gap-2 items-center">
                <span className="text-xs font-bold text-navy">Template Pesan Cepat:</span>
                {QUICK_TEMPLATES.map((tpl) => (
                  <button
                    key={tpl.label}
                    type="button"
                    onClick={() => setChatQuestion(tpl.text)}
                    className="px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs font-semibold text-navy hover:border-brand-blue cursor-pointer"
                  >
                    {tpl.label}
                  </button>
                ))}
              </div>

              <form onSubmit={handleAddChat} className="grid grid-cols-1 sm:grid-cols-4 gap-2.5">
                <select
                  value={chatChannel}
                  onChange={(e) => setChatChannel(e.target.value as 'WhatsApp' | 'CS AI')}
                  className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold text-navy"
                >
                  <option value="WhatsApp">WhatsApp</option>
                  <option value="CS AI">CS AI</option>
                </select>
                <input
                  type="text"
                  required
                  value={chatSender}
                  onChange={(e) => setChatSender(e.target.value)}
                  placeholder="Nama / No WA Pelanggan"
                  className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs"
                />
                <input
                  type="text"
                  required
                  value={chatQuestion}
                  onChange={(e) => setChatQuestion(e.target.value)}
                  placeholder="Pesan / Pertanyaan Pelanggan"
                  className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs"
                />
                <button
                  type="submit"
                  className="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs font-bold px-4 py-2 rounded-xl cursor-pointer"
                >
                  Catat Pesan Masuk
                </button>
              </form>
            </div>

            <div className="space-y-3">
              {chatLogs.length === 0 ? (
                <p className="text-xs sm:text-sm text-slate-500">Belum ada riwayat chat pelanggan.</p>
              ) : (
                chatLogs.map((c) => (
                  <div
                    key={c.id}
                    className="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2.5 text-xs sm:text-sm"
                  >
                    <div className="flex flex-wrap items-center justify-between gap-2">
                      <div className="flex items-center gap-2">
                        <span className="px-2.5 py-0.5 rounded-full bg-navy text-white text-[11px] font-bold">
                          {c.channel || 'CS AI'}
                        </span>
                        <span className="font-extrabold text-navy">{c.sender || 'Pelanggan'}</span>
                        <span className="text-[11px] text-slate-500">{c.waktu}</span>
                      </div>
                      <button
                        type="button"
                        onClick={() => handleToggleChatReplied(c.id)}
                        className={`px-2.5 py-1 rounded-lg text-[11px] font-bold cursor-pointer ${
                          c.replied
                            ? 'bg-emerald-100 text-emerald-800'
                            : 'bg-amber-100 text-amber-800'
                        }`}
                      >
                        {c.replied ? 'Sudah Dibalas' : 'Belum Dibalas'}
                      </button>
                    </div>
                    <p className="text-navy"><strong>Pesan:</strong> {c.question}</p>
                    {c.answer && (
                      <p className="text-slate-600"><strong>Balasan Otomatis:</strong> {c.answer}</p>
                    )}
                    {c.adminReply && (
                      <p className="text-brand-blue font-semibold">
                        <strong>Balasan Admin:</strong> {c.adminReply}
                      </p>
                    )}
                    <div className="flex gap-2 pt-1">
                      <input
                        type="text"
                        value={replyDrafts[c.id] || ''}
                        onChange={(e) =>
                          setReplyDrafts((prev) => ({ ...prev, [c.id]: e.target.value }))
                        }
                        placeholder="Tulis balasan Admin..."
                        className="flex-1 px-3 py-1.5 rounded-xl border border-slate-300 bg-white text-xs"
                      />
                      <button
                        type="button"
                        onClick={() => handleReplyChat(c.id)}
                        className="px-3.5 py-1.5 rounded-xl bg-brand-blue hover:bg-brand-blue-dark text-white text-xs font-bold cursor-pointer"
                      >
                        Kirim Balasan
                      </button>
                    </div>
                  </div>
                ))
              )}
            </div>
          </div>
        )}

        {/* ==================== TAB 4: PENGATURAN WEBSITE & AI ==================== */}
        {activeTab === 'website' && (
          <div className="space-y-6">
            {/* Tentang Kami & Services */}
            <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
              <h2 className="text-lg font-extrabold text-navy">Edit Tentang Kami &amp; Services</h2>
              <div>
                <label className="block text-xs font-bold text-navy mb-1">Judul Tentang Kami</label>
                <input
                  type="text"
                  value={cfgDraft.about.judul}
                  onChange={(e) =>
                    setCfgDraft({ ...cfgDraft, about: { ...cfgDraft.about, judul: e.target.value } })
                  }
                  className="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm"
                />
              </div>
              <div>
                <label className="block text-xs font-bold text-navy mb-1">Isi Tentang Kami</label>
                <textarea
                  rows={3}
                  value={cfgDraft.about.isi}
                  onChange={(e) =>
                    setCfgDraft({ ...cfgDraft, about: { ...cfgDraft.about, isi: e.target.value } })
                  }
                  className="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm"
                />
              </div>
              <div className="space-y-2">
                <p className="text-xs font-bold text-navy">Daftar Layanan (Services)</p>
                {cfgDraft.services.map((s, i) => (
                  <div
                    key={i}
                    className="p-3 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-4 gap-2 items-center"
                  >
                    <input
                      type="text"
                      value={s.title}
                      onChange={(e) => {
                        const next = [...cfgDraft.services];
                        next[i] = { ...next[i], title: e.target.value };
                        setCfgDraft({ ...cfgDraft, services: next });
                      }}
                      className="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-bold"
                    />
                    <input
                      type="text"
                      value={s.desc}
                      onChange={(e) => {
                        const next = [...cfgDraft.services];
                        next[i] = { ...next[i], desc: e.target.value };
                        setCfgDraft({ ...cfgDraft, services: next });
                      }}
                      className="sm:col-span-2 px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs"
                    />
                    <button
                      type="button"
                      onClick={() => handleDeleteService(i)}
                      className="px-2.5 py-1.5 rounded-lg border border-red-200 text-red-600 text-xs font-bold hover:bg-red-50 cursor-pointer w-fit"
                    >
                      Hapus
                    </button>
                  </div>
                ))}
                <div className="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-1">
                  <input
                    type="text"
                    value={newServiceTitle}
                    onChange={(e) => setNewServiceTitle(e.target.value)}
                    placeholder="Judul Layanan Baru"
                    className="px-3 py-2 rounded-xl border border-slate-300 text-xs"
                  />
                  <input
                    type="text"
                    value={newServiceDesc}
                    onChange={(e) => setNewServiceDesc(e.target.value)}
                    placeholder="Deskripsi Layanan Baru"
                    className="px-3 py-2 rounded-xl border border-slate-300 text-xs sm:col-span-2"
                  />
                </div>
                <div className="flex flex-wrap gap-2 pt-1">
                  <button
                    type="button"
                    onClick={handleAddService}
                    className="inline-flex items-center gap-1 px-4 py-2 rounded-xl border border-brand-blue text-brand-blue text-xs font-bold hover:bg-brand-blue hover:text-white cursor-pointer"
                  >
                    <Plus className="w-3.5 h-3.5" />
                    <span>Tambah Layanan</span>
                  </button>
                  <button
                    type="button"
                    onClick={handleSaveAboutServices}
                    className="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2 rounded-xl cursor-pointer"
                  >
                    Simpan Tentang Kami &amp; Services
                  </button>
                </div>
              </div>
            </div>

            {/* Paket & Harga */}
            <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
              <h2 className="text-lg font-extrabold text-navy">Edit Paket &amp; Harga</h2>
              <div className="space-y-2.5">
                {cfgDraft.pakets.map((pk, i) => (
                  <div
                    key={pk.id}
                    className="p-3 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2 items-center"
                  >
                    <input
                      type="text"
                      value={pk.name}
                      onChange={(e) => {
                        const next = [...cfgDraft.pakets];
                        next[i] = { ...next[i], name: e.target.value };
                        setCfgDraft({ ...cfgDraft, pakets: next });
                      }}
                      className="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-bold"
                    />
                    <input
                      type="text"
                      value={pk.speed}
                      onChange={(e) => {
                        const next = [...cfgDraft.pakets];
                        next[i] = { ...next[i], speed: e.target.value };
                        setCfgDraft({ ...cfgDraft, pakets: next });
                      }}
                      className="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs"
                    />
                    <input
                      type="text"
                      value={pk.price}
                      onChange={(e) => {
                        const next = [...cfgDraft.pakets];
                        next[i] = { ...next[i], price: e.target.value };
                        setCfgDraft({ ...cfgDraft, pakets: next });
                      }}
                      className="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-bold text-brand-blue"
                    />
                    <input
                      type="text"
                      value={pk.desc}
                      onChange={(e) => {
                        const next = [...cfgDraft.pakets];
                        next[i] = { ...next[i], desc: e.target.value };
                        setCfgDraft({ ...cfgDraft, pakets: next });
                      }}
                      className="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs"
                    />
                    <input
                      type="text"
                      value={pk.alat}
                      onChange={(e) => {
                        const next = [...cfgDraft.pakets];
                        next[i] = { ...next[i], alat: e.target.value };
                        setCfgDraft({ ...cfgDraft, pakets: next });
                      }}
                      className="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs"
                    />
                    <button
                      type="button"
                      onClick={() => handleDeletePaket(i)}
                      className="px-2.5 py-1.5 rounded-lg border border-red-200 text-red-600 text-xs font-bold hover:bg-red-50 cursor-pointer"
                    >
                      Hapus
                    </button>
                  </div>
                ))}
              </div>
              <div className="p-4 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2">
                <input
                  type="text"
                  value={newPaket.name}
                  onChange={(e) => setNewPaket({ ...newPaket, name: e.target.value })}
                  placeholder="Nama (misal PAKET LITE)"
                  className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs"
                />
                <input
                  type="text"
                  value={newPaket.speed}
                  onChange={(e) => setNewPaket({ ...newPaket, speed: e.target.value })}
                  placeholder="Kecepatan (Up to 15 Mbps)"
                  className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs"
                />
                <input
                  type="text"
                  value={newPaket.price}
                  onChange={(e) => setNewPaket({ ...newPaket, price: e.target.value })}
                  placeholder="Harga (Rp 150 Ribu / Bulan)"
                  className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs"
                />
                <input
                  type="text"
                  value={newPaket.desc}
                  onChange={(e) => setNewPaket({ ...newPaket, desc: e.target.value })}
                  placeholder="Deskripsi Paket"
                  className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs"
                />
                <input
                  type="text"
                  value={newPaket.alat}
                  onChange={(e) => setNewPaket({ ...newPaket, alat: e.target.value })}
                  placeholder="Alat Dipinjamkan"
                  className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs"
                />
              </div>
              <div className="flex flex-wrap gap-2">
                <button
                  type="button"
                  onClick={handleAddPaket}
                  className="px-4 py-2 rounded-xl border border-brand-blue text-brand-blue text-xs font-bold hover:bg-brand-blue hover:text-white cursor-pointer"
                >
                  + Tambah Paket
                </button>
                <button
                  type="button"
                  onClick={handleSavePakets}
                  className="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2 rounded-xl cursor-pointer"
                >
                  Simpan Perubahan Paket
                </button>
              </div>
            </div>

            {/* Area Coverage */}
            <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
              <h2 className="text-lg font-extrabold text-navy">Edit Area Coverage</h2>
              <div className="flex flex-wrap gap-2">
                {siteConfig.areas.map((ar, i) => (
                  <span
                    key={`${ar}-${i}`}
                    className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-xs font-bold text-navy"
                  >
                    <span>{ar}</span>
                    <button
                      type="button"
                      onClick={() => handleDeleteArea(i)}
                      className="text-red-600 font-extrabold cursor-pointer"
                    >
                      ✕
                    </button>
                  </span>
                ))}
              </div>
              <div className="flex gap-2 max-w-md">
                <input
                  type="text"
                  value={newAreaInput}
                  onChange={(e) => setNewAreaInput(e.target.value)}
                  placeholder="Nama area baru"
                  className="flex-1 px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm"
                />
                <button
                  type="button"
                  onClick={handleAddArea}
                  className="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs font-bold px-4 py-2 rounded-xl cursor-pointer"
                >
                  + Tambah Area
                </button>
              </div>
            </div>

            {/* Portfolio */}
            <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
              <h2 className="text-lg font-extrabold text-navy">
                Edit Portfolio (Tambah Foto, Ganti Judul, Hapus Foto)
              </h2>
              <div className="space-y-3">
                {cfgDraft.portfolio.map((p, i) => (
                  <div
                    key={i}
                    className="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2"
                  >
                    <div className="grid grid-cols-1 sm:grid-cols-3 gap-2">
                      <input
                        type="text"
                        value={p.tag}
                        onChange={(e) => {
                          const next = [...cfgDraft.portfolio];
                          next[i] = { ...next[i], tag: e.target.value };
                          setCfgDraft({ ...cfgDraft, portfolio: next });
                        }}
                        className="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs"
                      />
                      <input
                        type="text"
                        value={p.title}
                        onChange={(e) => {
                          const next = [...cfgDraft.portfolio];
                          next[i] = { ...next[i], title: e.target.value };
                          setCfgDraft({ ...cfgDraft, portfolio: next });
                        }}
                        className="sm:col-span-2 px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-bold"
                      />
                    </div>
                    <input
                      type="text"
                      value={p.desc}
                      onChange={(e) => {
                        const next = [...cfgDraft.portfolio];
                        next[i] = { ...next[i], desc: e.target.value };
                        setCfgDraft({ ...cfgDraft, portfolio: next });
                      }}
                      className="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs"
                    />
                    <div className="flex flex-wrap items-center justify-between gap-2 pt-1">
                      <div className="flex items-center gap-2">
                        <input
                          type="file"
                          accept="image/*"
                          onChange={(e) => handlePortfolioPhoto(i, e.target.files)}
                          className="text-xs"
                        />
                        {p.photo ? (
                          <button
                            type="button"
                            onClick={() => handleRemovePortfolioPhoto(i)}
                            className="px-2.5 py-1 rounded-lg border border-red-200 text-red-600 text-xs font-bold cursor-pointer"
                          >
                            Hapus Foto
                          </button>
                        ) : (
                          <span className="text-[11px] text-slate-400">Belum ada foto</span>
                        )}
                      </div>
                      {p.photo && (
                        <img
                          src={p.photo}
                          alt={p.title}
                          className="w-14 h-10 object-cover rounded-lg border border-slate-300"
                        />
                      )}
                    </div>
                  </div>
                ))}
              </div>
              <button
                type="button"
                onClick={handleSavePortfolio}
                className="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl cursor-pointer"
              >
                Simpan Perubahan Portfolio
              </button>
            </div>

            {/* Kontak & Footer */}
            <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
              <h2 className="text-lg font-extrabold text-navy">Edit Kontak &amp; Footer</h2>
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">
                    WA Pendaftaran (format angka 628...)
                  </label>
                  <input
                    type="text"
                    value={cfgDraft.contact.waDaftar}
                    onChange={(e) =>
                      setCfgDraft({
                        ...cfgDraft,
                        contact: { ...cfgDraft.contact, waDaftar: e.target.value },
                      })
                    }
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">
                    WA CS (format angka 628...)
                  </label>
                  <input
                    type="text"
                    value={cfgDraft.contact.waCs}
                    onChange={(e) =>
                      setCfgDraft({
                        ...cfgDraft,
                        contact: { ...cfgDraft.contact, waCs: e.target.value },
                      })
                    }
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">Email</label>
                  <input
                    type="email"
                    value={cfgDraft.contact.email}
                    onChange={(e) =>
                      setCfgDraft({
                        ...cfgDraft,
                        contact: { ...cfgDraft.contact, email: e.target.value },
                      })
                    }
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">Jam Layanan</label>
                  <input
                    type="text"
                    value={cfgDraft.contact.jamLayanan}
                    onChange={(e) =>
                      setCfgDraft({
                        ...cfgDraft,
                        contact: { ...cfgDraft.contact, jamLayanan: e.target.value },
                      })
                    }
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
                  />
                </div>
                <div className="sm:col-span-2">
                  <label className="block text-xs font-bold text-navy mb-1">Alamat Kantor</label>
                  <input
                    type="text"
                    value={cfgDraft.contact.alamat}
                    onChange={(e) =>
                      setCfgDraft({
                        ...cfgDraft,
                        contact: { ...cfgDraft.contact, alamat: e.target.value },
                      })
                    }
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
                  />
                </div>
                <div className="sm:col-span-2">
                  <label className="block text-xs font-bold text-navy mb-1">Link Maps Kantor</label>
                  <input
                    type="url"
                    value={cfgDraft.contact.mapsUrl}
                    onChange={(e) =>
                      setCfgDraft({
                        ...cfgDraft,
                        contact: { ...cfgDraft.contact, mapsUrl: e.target.value },
                      })
                    }
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
                  />
                </div>
              </div>
              <button
                type="button"
                onClick={handleSaveContact}
                className="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl cursor-pointer"
              >
                Simpan Kontak &amp; Footer
              </button>
            </div>

            {/* CS AI Settings */}
            <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
              <h2 className="text-lg font-extrabold text-navy">Edit Jawaban Otomatis CS AI</h2>
              <div>
                <label className="block text-xs font-bold text-navy mb-1">
                  Profil &amp; Aturan CS AI
                </label>
                <textarea
                  rows={3}
                  value={aiDraft.systemPrompt}
                  onChange={(e) => setAiDraft({ ...aiDraft, systemPrompt: e.target.value })}
                  className="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm"
                />
              </div>
              <div className="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">Jawaban Paket</label>
                  <textarea
                    rows={2}
                    value={aiDraft.ansPaket}
                    onChange={(e) => setAiDraft({ ...aiDraft, ansPaket: e.target.value })}
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm"
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">Jawaban Harga</label>
                  <textarea
                    rows={2}
                    value={aiDraft.ansHarga}
                    onChange={(e) => setAiDraft({ ...aiDraft, ansHarga: e.target.value })}
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm"
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">
                    Jawaban Coverage / Area
                  </label>
                  <textarea
                    rows={2}
                    value={aiDraft.ansCoverage}
                    onChange={(e) => setAiDraft({ ...aiDraft, ansCoverage: e.target.value })}
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm"
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">
                    Jawaban Cara Daftar
                  </label>
                  <textarea
                    rows={2}
                    value={aiDraft.ansDaftar}
                    onChange={(e) => setAiDraft({ ...aiDraft, ansDaftar: e.target.value })}
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm"
                  />
                </div>
                <div className="md:col-span-2">
                  <label className="block text-xs font-bold text-navy mb-1">
                    Jawaban Alat Dipinjamkan
                  </label>
                  <textarea
                    rows={2}
                    value={aiDraft.ansAlat}
                    onChange={(e) => setAiDraft({ ...aiDraft, ansAlat: e.target.value })}
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm"
                  />
                </div>
              </div>
              {aiSaveMsg && <p className="text-xs font-bold text-emerald-700">{aiSaveMsg}</p>}
              <button
                type="button"
                onClick={handleSaveAi}
                className="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl transition cursor-pointer"
              >
                Simpan Pengaturan CS AI
              </button>
            </div>
          </div>
        )}

        {/* ==================== TAB 5: PROMO & VOUCHER ==================== */}
        {activeTab === 'promo' && (
          <div className="space-y-6">
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
              <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-3">
                <h2 className="text-lg font-extrabold text-navy">Edit Promo Beranda</h2>
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">Judul Promo</label>
                  <input
                    type="text"
                    value={promoDraft.judul}
                    onChange={(e) => setPromoDraft({ ...promoDraft, judul: e.target.value })}
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">Isi Promo</label>
                  <textarea
                    rows={2}
                    value={promoDraft.isi}
                    onChange={(e) => setPromoDraft({ ...promoDraft, isi: e.target.value })}
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
                  />
                </div>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label className="block text-xs font-bold text-navy mb-1">Tanggal Mulai</label>
                    <input
                      type="date"
                      value={promoDraft.mulai}
                      onChange={(e) => setPromoDraft({ ...promoDraft, mulai: e.target.value })}
                      className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm"
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-bold text-navy mb-1">
                      Tanggal Berakhir
                    </label>
                    <input
                      type="date"
                      value={promoDraft.akhir}
                      onChange={(e) => setPromoDraft({ ...promoDraft, akhir: e.target.value })}
                      className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm"
                    />
                  </div>
                </div>
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">Status Promo</label>
                  <select
                    value={promoDraft.status}
                    onChange={(e) =>
                      setPromoDraft({ ...promoDraft, status: e.target.value as 'aktif' | 'nonaktif' })
                    }
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-bold text-navy"
                  >
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                  </select>
                </div>
                <button
                  type="button"
                  onClick={handleSavePromo}
                  className="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl cursor-pointer"
                >
                  Simpan Promo Beranda
                </button>
              </div>

              <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-3">
                <h2 className="text-lg font-extrabold text-navy">Edit Pengumuman</h2>
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">
                    Judul Pengumuman
                  </label>
                  <input
                    type="text"
                    value={pengumumanDraft.judul}
                    onChange={(e) =>
                      setPengumumanDraft({ ...pengumumanDraft, judul: e.target.value })
                    }
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">Isi Pengumuman</label>
                  <textarea
                    rows={3}
                    value={pengumumanDraft.isi}
                    onChange={(e) =>
                      setPengumumanDraft({ ...pengumumanDraft, isi: e.target.value })
                    }
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">
                    Status Pengumuman
                  </label>
                  <select
                    value={pengumumanDraft.status}
                    onChange={(e) =>
                      setPengumumanDraft({
                        ...pengumumanDraft,
                        status: e.target.value as 'aktif' | 'nonaktif',
                      })
                    }
                    className="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-bold text-navy"
                  >
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                  </select>
                </div>
                {pengumumanMsg && (
                  <p
                    className={`text-xs font-bold ${
                      pengumumanMsg.ok ? 'text-emerald-700' : 'text-red-600'
                    }`}
                  >
                    {pengumumanMsg.text}
                  </p>
                )}
                <button
                  type="button"
                  onClick={handleSavePengumuman}
                  className="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl cursor-pointer"
                >
                  Simpan Pengumuman
                </button>
              </div>
            </div>

            {/* Voucher block */}
            <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
              <h2 className="text-lg font-extrabold text-navy">Kelola Kode Voucher</h2>
              <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
                <input
                  type="text"
                  value={newVoucher.code}
                  onChange={(e) => setNewVoucher({ ...newVoucher, code: e.target.value })}
                  placeholder="Kode (contoh: MERDEKA50)"
                  className="px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm uppercase"
                />
                <input
                  type="text"
                  value={newVoucher.discount}
                  onChange={(e) => setNewVoucher({ ...newVoucher, discount: e.target.value })}
                  placeholder="Diskon (contoh: Diskon Rp 50 Ribu)"
                  className="px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm"
                />
                <input
                  type="text"
                  value={newVoucher.expiry}
                  onChange={(e) => setNewVoucher({ ...newVoucher, expiry: e.target.value })}
                  placeholder="dd/mm/yyyy (contoh: 31/12/2026)"
                  className="px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm"
                />
                <select
                  value={newVoucher.status}
                  onChange={(e) =>
                    setNewVoucher({ ...newVoucher, status: e.target.value as 'aktif' | 'nonaktif' })
                  }
                  className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-bold text-navy"
                >
                  <option value="aktif">Aktif</option>
                  <option value="nonaktif">Nonaktif</option>
                </select>
                <button
                  type="button"
                  onClick={handleAddVoucher}
                  className="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-4 py-2 rounded-xl cursor-pointer"
                >
                  + Buat Voucher
                </button>
              </div>
              {voucherMsg && (
                <p
                  className={`text-xs font-bold ${
                    voucherMsg.ok ? 'text-emerald-700' : 'text-red-600'
                  }`}
                >
                  {voucherMsg.text}
                </p>
              )}
              <div className="space-y-2">
                {vouchers.length === 0 ? (
                  <p className="text-xs text-slate-500">Belum ada kode voucher.</p>
                ) : (
                  vouchers.map((v) => (
                    <div
                      key={v.code}
                      className="p-3 rounded-xl bg-slate-50 border border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm"
                    >
                      <div>
                        <span className="font-extrabold text-brand-blue">{v.code}</span>
                        <span className="text-navy font-semibold ml-2">{v.discount}</span>
                        <span className="text-xs text-slate-500 ml-2">
                          Berlaku s/d: {v.expiry || '-'}
                        </span>
                      </div>
                      <div className="flex items-center gap-2">
                        <button
                          type="button"
                          onClick={() => handleToggleVoucher(v.code)}
                          className="px-2.5 py-1 rounded-lg border border-slate-300 bg-white text-xs font-bold cursor-pointer"
                        >
                          {v.status === 'aktif' ? 'Aktif' : 'Nonaktif'}
                        </button>
                        <button
                          type="button"
                          onClick={() => handleDeleteVoucher(v.code)}
                          className="px-2.5 py-1 rounded-lg border border-red-200 text-red-600 text-xs font-bold cursor-pointer"
                        >
                          Hapus
                        </button>
                      </div>
                    </div>
                  ))
                )}
              </div>
            </div>
          </div>
        )}

        {/* ==================== TAB 6: PENGUMUMAN ==================== */}
        {activeTab === 'pengumuman' && (
          <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-3 max-w-2xl">
            <h2 className="text-lg font-extrabold text-navy">Pengumuman</h2>
            <div>
              <label className="block text-xs font-bold text-navy mb-1">Judul Pengumuman</label>
              <input
                type="text"
                value={pengumumanDraft.judul}
                onChange={(e) => setPengumumanDraft({ ...pengumumanDraft, judul: e.target.value })}
                className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
              />
            </div>
            <div>
              <label className="block text-xs font-bold text-navy mb-1">Isi Pengumuman</label>
              <textarea
                rows={3}
                value={pengumumanDraft.isi}
                onChange={(e) => setPengumumanDraft({ ...pengumumanDraft, isi: e.target.value })}
                className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
              />
            </div>
            <div>
              <label className="block text-xs font-bold text-navy mb-1">Status Pengumuman</label>
              <select
                value={pengumumanDraft.status}
                onChange={(e) =>
                  setPengumumanDraft({
                    ...pengumumanDraft,
                    status: e.target.value as 'aktif' | 'nonaktif',
                  })
                }
                className="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-bold text-navy"
              >
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
              </select>
            </div>
            {pengumumanMsg && (
              <p
                className={`text-xs font-bold ${
                  pengumumanMsg.ok ? 'text-emerald-700' : 'text-red-600'
                }`}
              >
                {pengumumanMsg.text}
              </p>
            )}
            <button
              type="button"
              onClick={handleSavePengumuman}
              className="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl cursor-pointer"
            >
              Simpan Pengumuman
            </button>
          </div>
        )}

        {/* ==================== TAB 7: KELOLA KODE VOUCHER ==================== */}
        {activeTab === 'voucher' && (
          <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
            <h2 className="text-lg font-extrabold text-navy">Kelola Kode Voucher</h2>
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
              <input
                type="text"
                value={newVoucher.code}
                onChange={(e) => setNewVoucher({ ...newVoucher, code: e.target.value })}
                placeholder="Kode (contoh: MERDEKA50)"
                className="px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm uppercase"
              />
              <input
                type="text"
                value={newVoucher.discount}
                onChange={(e) => setNewVoucher({ ...newVoucher, discount: e.target.value })}
                placeholder="Diskon (contoh: Diskon Rp 50 Ribu)"
                className="px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm"
              />
              <input
                type="text"
                value={newVoucher.expiry}
                onChange={(e) => setNewVoucher({ ...newVoucher, expiry: e.target.value })}
                placeholder="Tanggal dd/mm/yyyy"
                className="px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm"
              />
              <select
                value={newVoucher.status}
                onChange={(e) =>
                  setNewVoucher({ ...newVoucher, status: e.target.value as 'aktif' | 'nonaktif' })
                }
                className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-bold text-navy"
              >
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
              </select>
              <button
                type="button"
                onClick={handleAddVoucher}
                className="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-4 py-2 rounded-xl cursor-pointer"
              >
                + Buat Voucher
              </button>
            </div>
            {voucherMsg && (
              <p
                className={`text-xs font-bold ${
                  voucherMsg.ok ? 'text-emerald-700' : 'text-red-600'
                }`}
              >
                {voucherMsg.text}
              </p>
            )}
            <div className="space-y-2">
              {vouchers.length === 0 ? (
                <p className="text-xs text-slate-500">Belum ada kode voucher.</p>
              ) : (
                vouchers.map((v) => (
                  <div
                    key={v.code}
                    className="p-3 rounded-xl bg-slate-50 border border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm"
                  >
                    <div>
                      <span className="font-extrabold text-brand-blue">{v.code}</span>
                      <span className="text-navy font-semibold ml-2">{v.discount}</span>
                      <span className="text-xs text-slate-500 ml-2">
                        Berlaku s/d: {v.expiry || '-'}
                      </span>
                    </div>
                    <div className="flex items-center gap-2">
                      <button
                        type="button"
                        onClick={() => handleToggleVoucher(v.code)}
                        className="px-2.5 py-1 rounded-lg border border-slate-300 bg-white text-xs font-bold cursor-pointer"
                      >
                        {v.status === 'aktif' ? 'Aktif' : 'Nonaktif'}
                      </button>
                      <button
                        type="button"
                        onClick={() => handleDeleteVoucher(v.code)}
                        className="px-2.5 py-1 rounded-lg border border-red-200 text-red-600 text-xs font-bold cursor-pointer"
                      >
                        Hapus
                      </button>
                    </div>
                  </div>
                ))
              )}
            </div>
          </div>
        )}

        {/* ==================== TAB 8: LOG AKTIVITAS ==================== */}
        {activeTab === 'log' && (
          <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
            <div className="flex items-center justify-between gap-2 flex-wrap">
              <h2 className="text-lg font-extrabold text-navy">Riwayat / Log Aktivitas Admin</h2>
              <button
                type="button"
                onClick={clearActivityLogs}
                className="px-3.5 py-2 rounded-xl border border-red-200 text-red-600 text-xs font-bold hover:bg-red-50 transition cursor-pointer"
              >
                Bersihkan Log
              </button>
            </div>
            <div className="space-y-2.5">
              {activityLogs.length === 0 ? (
                <p className="text-xs sm:text-sm text-slate-500">
                  Belum ada log aktivitas tercatat.
                </p>
              ) : (
                activityLogs.map((l) => (
                  <div
                    key={l.id}
                    className="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm flex flex-wrap items-center justify-between gap-2"
                  >
                    <span className="text-navy font-medium">{l.action}</span>
                    <span className="text-[11px] font-bold text-slate-500">
                      Oleh: {l.actor || 'Admin'}
                    </span>
                  </div>
                ))
              )}
            </div>
          </div>
        )}

        {/* ==================== TAB 9: ADMIN, AKSES & BACKUP ==================== */}
        {activeTab === 'pengaturan' && (
          <div className="space-y-6">
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
              <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
                <h2 className="text-lg font-extrabold text-navy">
                  Ganti Password &amp; Akun Admin Utama
                </h2>
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">
                    Email / Username Login
                  </label>
                  <input
                    type="text"
                    value={settingEmail}
                    onChange={(e) => setSettingEmail(e.target.value)}
                    className="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm"
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">Password Lama</label>
                  <div className="relative flex items-center">
                    <input
                      type={showPass.old ? 'text' : 'password'}
                      value={oldPass}
                      onChange={(e) => setOldPass(e.target.value)}
                      placeholder="Masukkan password lama"
                      className="w-full px-4 py-2.5 pr-12 rounded-xl border border-slate-300 text-sm"
                    />
                    <button
                      type="button"
                      onClick={() => setShowPass((p) => ({ ...p, old: !p.old }))}
                      aria-label="Toggle Password Lama"
                      className="absolute right-3 text-slate-500 hover:text-navy cursor-pointer"
                    >
                      {showPass.old ? <EyeOff className="w-4 h-4" /> : <Eye className="w-4 h-4" />}
                    </button>
                  </div>
                </div>
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">Password Baru</label>
                  <div className="relative flex items-center">
                    <input
                      type={showPass.next ? 'text' : 'password'}
                      value={newPass}
                      onChange={(e) => setNewPass(e.target.value)}
                      placeholder="Masukkan password baru"
                      className="w-full px-4 py-2.5 pr-12 rounded-xl border border-slate-300 text-sm"
                    />
                    <button
                      type="button"
                      onClick={() => setShowPass((p) => ({ ...p, next: !p.next }))}
                      aria-label="Toggle Password Baru"
                      className="absolute right-3 text-slate-500 hover:text-navy cursor-pointer"
                    >
                      {showPass.next ? <EyeOff className="w-4 h-4" /> : <Eye className="w-4 h-4" />}
                    </button>
                  </div>
                </div>
                <div>
                  <label className="block text-xs font-bold text-navy mb-1">
                    Konfirmasi Password Baru
                  </label>
                  <div className="relative flex items-center">
                    <input
                      type={showPass.confirm ? 'text' : 'password'}
                      value={confirmPass}
                      onChange={(e) => setConfirmPass(e.target.value)}
                      placeholder="Ulangi password baru"
                      className="w-full px-4 py-2.5 pr-12 rounded-xl border border-slate-300 text-sm"
                    />
                    <button
                      type="button"
                      onClick={() => setShowPass((p) => ({ ...p, confirm: !p.confirm }))}
                      aria-label="Toggle Konfirmasi Password"
                      className="absolute right-3 text-slate-500 hover:text-navy cursor-pointer"
                    >
                      {showPass.confirm ? (
                        <EyeOff className="w-4 h-4" />
                      ) : (
                        <Eye className="w-4 h-4" />
                      )}
                    </button>
                  </div>
                </div>
                {settingMsg && (
                  <p
                    className={`text-xs font-bold ${
                      settingMsg.ok ? 'text-emerald-700' : 'text-red-600'
                    }`}
                  >
                    {settingMsg.text}
                  </p>
                )}
                <button
                  type="button"
                  onClick={handleSaveAdminCreds}
                  className="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl transition cursor-pointer"
                >
                  Simpan Password &amp; Akun
                </button>
              </div>

              <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
                <h2 className="text-lg font-extrabold text-navy">
                  Kelola Admin Baru / Staff Baru
                </h2>
                <div className="grid grid-cols-1 sm:grid-cols-3 gap-2">
                  <input
                    type="email"
                    value={newStaff.email}
                    onChange={(e) => setNewStaff({ ...newStaff, email: e.target.value })}
                    placeholder="Email Staff"
                    className="px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm"
                  />
                  <input
                    type="text"
                    value={newStaff.password}
                    onChange={(e) => setNewStaff({ ...newStaff, password: e.target.value })}
                    placeholder="Password Staff"
                    className="px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm"
                  />
                  <select
                    value={newStaff.role}
                    onChange={(e) =>
                      setNewStaff({
                        ...newStaff,
                        role: e.target.value as 'Admin Penuh' | 'Hanya Lihat Pendaftar',
                      })
                    }
                    className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-bold text-navy"
                  >
                    <option value="Admin Penuh">Admin Penuh</option>
                    <option value="Hanya Lihat Pendaftar">Hanya Lihat Pendaftar</option>
                  </select>
                </div>
                <button
                  type="button"
                  onClick={handleAddStaff}
                  className="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-4 py-2 rounded-xl cursor-pointer"
                >
                  + Tambah Admin / Staff
                </button>
                <div className="space-y-2 pt-1">
                  {staffAccounts.length === 0 ? (
                    <p className="text-xs text-slate-500">Belum ada admin/staff tambahan.</p>
                  ) : (
                    staffAccounts.map((st) => (
                      <div
                        key={st.id}
                        className="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-2 text-xs"
                      >
                        <div>
                          <span className="font-bold text-navy">{st.email}</span>
                          <span className="ml-2 px-2 py-0.5 rounded bg-blue-100 text-brand-blue font-bold">
                            {st.role}
                          </span>
                        </div>
                        <button
                          type="button"
                          onClick={() => handleDeleteStaff(st.id)}
                          className="text-red-600 font-bold cursor-pointer"
                        >
                          Hapus
                        </button>
                      </div>
                    ))
                  )}
                </div>
              </div>
            </div>

            <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-3">
              <h2 className="text-lg font-extrabold text-navy">
                Backup Data Pendaftar &amp; Pengaturan Website
              </h2>
              <p className="text-xs sm:text-sm text-slate-600">
                Unduh cadangan data pendaftar, chat pelanggan, voucher, dan seluruh pengaturan
                website dalam format JSON.
              </p>
              <button
                type="button"
                onClick={handleDownloadBackup}
                className="inline-flex items-center gap-2 bg-navy hover:bg-navy-soft text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl cursor-pointer"
              >
                <Download className="w-4 h-4" />
                <span>Download Backup Data Pendaftar &amp; Pengaturan Website</span>
              </button>
            </div>
          </div>
        )}

        {/* ==================== TAB 10: PENGATURAN LOGO ==================== */}
        {activeTab === 'logo' && (
          <div className="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-5 max-w-2xl">
            <div>
              <h2 className="text-lg font-extrabold text-navy">Pengaturan Logo / Upload Logo</h2>
              <p className="text-xs sm:text-sm text-slate-600 mt-0.5">
                Format PNG atau JPG, ukuran maksimal 2 MB. Logo akan tampil di Header pada semua
                halaman.
              </p>
            </div>

            <div className="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center gap-4">
              <div className="space-y-1">
                <p className="text-xs font-bold text-slate-500 uppercase">Preview Logo Aktif</p>
                <div className="w-16 h-16 rounded-2xl border border-slate-300 bg-white flex items-center justify-center overflow-hidden p-1">
                  {previewLogoSrc ? (
                    <img
                      src={previewLogoSrc}
                      alt="Preview Logo"
                      className="max-w-full max-h-full object-contain"
                    />
                  ) : (
                    <span className="w-12 h-12 rounded-xl bg-navy text-white font-extrabold text-sm flex items-center justify-center">
                      AN
                    </span>
                  )}
                </div>
              </div>
              <div className="text-xs text-slate-600 space-y-1">
                <p className="font-bold text-navy">ARYAKA NETWORK</p>
                <p>PT ARYAKA LINTAS MEDIA</p>
                <p className="text-slate-500">
                  {pendingLogoName
                    ? `Terpilih: ${pendingLogoName}`
                    : brandLogo
                      ? 'Logo kustom aktif'
                      : 'Menggunakan logo default'}
                </p>
              </div>
            </div>

            <input
              ref={logoFileRef}
              type="file"
              accept="image/png,image/jpeg,image/jpg"
              className="hidden"
              onChange={(e) => handleLogoFileSelect(e.target.files)}
            />

            <div className="flex flex-wrap gap-2.5">
              <button
                type="button"
                onClick={() => logoFileRef.current?.click()}
                className="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-navy text-navy bg-white hover:bg-slate-100 text-xs sm:text-sm font-bold transition cursor-pointer"
              >
                <Upload className="w-4 h-4" />
                <span>Pilih Logo / Upload Logo</span>
              </button>
              <button
                type="button"
                onClick={handleSaveLogo}
                className="px-5 py-2.5 rounded-xl bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold transition cursor-pointer"
              >
                Simpan Logo
              </button>
              <button
                type="button"
                onClick={handleResetLogo}
                className="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-red-200 text-red-600 bg-white hover:bg-red-50 text-xs sm:text-sm font-bold transition cursor-pointer"
              >
                <Trash2 className="w-4 h-4" />
                <span>Hapus Logo / Kembali ke Default</span>
              </button>
            </div>

            {logoMsg && (
              <p
                className={`text-xs font-bold ${
                  logoMsg.type === 'error'
                    ? 'text-red-600'
                    : logoMsg.type === 'ok'
                      ? 'text-emerald-700'
                      : 'text-brand-blue'
                }`}
              >
                {logoMsg.text}
              </p>
            )}
          </div>
        )}
      </div>
    </section>
  );
};
