export const STORAGE_KEYS = {
  REGISTRATIONS: 'aryaka_registrations_v2',
  CHATS: 'aryaka_chat_logs_v2',
  ADMIN_CREDS: 'aryaka_admin_creds_v2',
  STAFF_ACCOUNTS: 'aryaka_staff_accounts_v2',
  AI_SETTINGS: 'aryaka_ai_settings_v2',
  SITE_CONFIG: 'aryaka_site_config_v2',
  BRAND_LOGO: 'aryaka_brand_logo_v2',
  VOUCHERS: 'aryaka_vouchers_v2',
  ACTIVITY_LOGS: 'aryaka_activity_logs_v2',
  ADMIN_AUTH: 'aryaka_admin_logged_in_v2',
} as const;

export interface AdminCreds {
  email: string;
  username: string;
  password: string;
  role: string;
}

export interface StaffAccount {
  id: string;
  email: string;
  password: string;
  role: 'Admin Penuh' | 'Hanya Lihat Pendaftar' | string;
}

export interface AiSettings {
  systemPrompt: string;
  ansPaket: string;
  ansHarga: string;
  ansCoverage: string;
  ansDaftar: string;
  ansAlat: string;
}

export interface FaqItem {
  q: string;
  a: string;
}

export interface ServiceItem {
  title: string;
  desc: string;
}

export interface PaketItem {
  id: string;
  name: string;
  speed: string;
  price: string;
  formValue: string;
  desc: string;
  alat: string;
  featured?: boolean;
}

export interface PortfolioItem {
  tag: string;
  title: string;
  desc: string;
  photo?: string;
}

export interface SiteConfig {
  infoBar: {
    promoText: string;
    promoActive: boolean;
    announcementText: string;
    announcementActive: boolean;
    operationalText: string;
    operationalActive: boolean;
    csWaText: string;
    csWaActive: boolean;
  };
  dashboardInfo: {
    promoTitle: string;
    promoBody: string;
    announcementTitle: string;
    announcementBody: string;
    operationalTitle: string;
    operationalBody: string;
    installTitle: string;
    installBody: string;
  };
  faq: FaqItem[];
  promo: {
    judul: string;
    isi: string;
    mulai: string;
    akhir: string;
    status: 'aktif' | 'nonaktif';
  };
  pengumuman: {
    judul: string;
    isi: string;
    status: 'aktif' | 'nonaktif';
  };
  about: {
    judul: string;
    isi: string;
  };
  services: ServiceItem[];
  pakets: PaketItem[];
  areas: string[];
  portfolio: PortfolioItem[];
  contact: {
    waDaftar: string;
    waDaftarDisplay: string;
    waCs: string;
    waCsDisplay: string;
    email: string;
    alamat: string;
    mapsUrl: string;
    jamLayanan: string;
  };
}

export interface VoucherItem {
  code: string;
  discount: string;
  expiry: string;
  status: 'aktif' | 'nonaktif';
}

export interface RegistrationItem {
  id: string;
  nama: string;
  hp: string;
  area: string;
  paket: string;
  voucher: string;
  coords: string;
  mapLink: string;
  alamat: string;
  photos: string[];
  photoNames?: string[];
  status: 'Baru' | 'Sudah Dihubungi' | 'Sudah Pasang' | 'Batal' | string;
  waktu: string;
  isoDate: string;
}

export interface ChatLogItem {
  id: string;
  channel: 'CS AI' | 'WhatsApp' | string;
  sender: string;
  question: string;
  answer: string;
  replied: boolean;
  adminReply: string;
  waktu: string;
}

export interface ActivityLogItem {
  id: string;
  actor: string;
  action: string;
  time: string;
}

export const DEFAULT_ADMIN_CREDS: AdminCreds = {
  email: 'admin@aryakanetwork.id',
  username: 'admin',
  password: 'aryaka123',
  role: 'Admin Penuh',
};

export const DEFAULT_AI_SETTINGS: AiSettings = {
  systemPrompt:
    'Anda adalah CS AI resmi aryaka network (PT ARYAKA LINTAS MEDIA). Jawab dengan ramah, singkat, jelas, dan sopan dalam bahasa Indonesia. Saat menyebutkan paket internet, WAJIB gunakan nama paket resmi: PAKET LITE (Up to 15 Mbps - Rp 150 Ribu / Bulan), PAKET PLUS (Up to 20 Mbps - Rp 165 Ribu / Bulan), dan PAKET PRO (Up to 30 Mbps - Rp 220 Ribu / Bulan), semua GRATIS Biaya Pemasangan. Selalu sertakan: "Semua sudah termasuk GRATIS pinjam Modem Fiber / ONT + Router WiFi selama berlangganan, jadi tidak perlu beli modem sendiri." Jika ditanya di luar Aryaka Network, tolak dengan sopan.',
  ansPaket:
    'Paket resmi aryaka network: PAKET LITE (Up to 15 Mbps), PAKET PLUS (Up to 20 Mbps), dan PAKET PRO (Up to 30 Mbps). Semua GRATIS Biaya Pemasangan.',
  ansHarga:
    'Harga paket: PAKET LITE Rp 150 Ribu / Bulan, PAKET PLUS Rp 165 Ribu / Bulan, PAKET PRO Rp 220 Ribu / Bulan. GRATIS Biaya Pemasangan.',
  ansCoverage:
    'Area coverage mencakup Mustikajaya, Mutiara Gading Timur Mustikajaya, Pondok Timur Indah, Dukuh Zamrud, Jatimulya, Kodam Mustikajaya, Cinyosog Setu, Bekasi Timur Regency, Grand Recident Setu, Graha Harapan Mustikajaya, dan sekitarnya.',
  ansDaftar:
    'Klik tombol DAFTAR DISINI pada paket pilihan Anda lalu lengkapi formulir di /daftar (Nama, No HP, Area, Paket, Pin Lokasi, Alamat, dan 1-3 Foto Depan Rumah).',
  ansAlat:
    'Semua sudah termasuk GRATIS pinjam Modem Fiber / ONT + Router WiFi selama berlangganan, jadi tidak perlu beli modem sendiri.',
};

export const DEFAULT_SITE_CONFIG: SiteConfig = {
  infoBar: {
    promoText: 'PROMO: GRATIS Biaya Pemasangan + GRATIS Pinjam Modem Fiber / ONT + Router WiFi',
    promoActive: true,
    announcementText: 'Info Layanan: Jaringan fiber Bekasi & sekitarnya siap survei dan pemasangan 1x24 jam',
    announcementActive: true,
    operationalText: 'Jam Operasional: Senin - Sabtu 08.00 - 17.00, Minggu Libur / Teknisi Siaga',
    operationalActive: true,
    csWaText: 'CS: 0857-7229-9332',
    csWaActive: true,
  },
  dashboardInfo: {
    promoTitle: 'PROMO TERBARU',
    promoBody: 'GRATIS Biaya Pemasangan & GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.',
    announcementTitle: 'PENGUMUMAN LAYANAN',
    announcementBody: 'Layanan jaringan aryaka network aktif normal di area Mustikajaya, Setu, Bekasi Timur & sekitarnya.',
    operationalTitle: 'JAM OPERASIONAL',
    operationalBody: 'Senin - Sabtu 08.00 - 17.00 WIB, Minggu Libur / Teknisi Siaga.',
    installTitle: 'INFO PEMASANGAN',
    installBody: 'Pemasangan 1x24 Jam Setelah Daftar, Teknisi Datang ke Lokasi.',
  },
  faq: [
    {
      q: 'Berapa biaya pemasangan?',
      a: 'GRATIS, sudah termasuk instalasi dan kabel fiber standar pemasangan.',
    },
    {
      q: 'Alat apa saja yang didapat?',
      a: 'GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.',
    },
    {
      q: 'Apakah harus beli modem sendiri?',
      a: 'Tidak, semua dipinjamkan GRATIS selama berlangganan sehingga pelanggan tidak perlu beli modem sendiri.',
    },
    {
      q: 'Berapa lama pemasangan?',
      a: 'Pemasangan 1x24 Jam setelah daftar dan area tercover oleh jaringan aryaka network.',
    },
    {
      q: 'Area mana saja yang tercover?',
      a: 'Cek di Cek Coverage / Cek Area pada halaman Beranda untuk area Mustikajaya, Setu, Bekasi Timur, dan sekitarnya.',
    },
    {
      q: 'Bagaimana cara daftar?',
      a: 'Klik tombol DAFTAR DISINI pada paket pilihan Anda, isi formulir di /daftar, lalu Admin akan hubungi via WA.',
    },
    {
      q: 'Apakah ada kontrak / minimal berlangganan?',
      a: 'Layanan berlangganan bulanan dengan ketentuan peminjaman perangkat yang berlaku di aryaka network.',
    },
    {
      q: 'Kalau berhenti berlangganan, alat bagaimana?',
      a: 'Alat wajib dikembalikan ke Aryaka Network dalam kondisi baik apabila pelanggan berhenti berlangganan.',
    },
    {
      q: 'Bagaimana cara bayar?',
      a: 'Pembayaran dilakukan melalui transfer bank / metode resmi sesuai informasi tagihan dari Admin.',
    },
    {
      q: 'Kalau internet gangguan, lapor kemana?',
      a: 'Hubungi CS via WA di 0857-7229-9332 atau WA Pendaftaran 0812-9813-0365.',
    },
  ],
  promo: {
    judul: 'Promo Pemasangan GRATIS',
    isi: 'Daftar paket internet aryaka network sekarang dan nikmati GRATIS Biaya Pemasangan serta pinjam Modem Fiber / ONT + Router WiFi.',
    mulai: '2026-11-01',
    akhir: '2026-12-31',
    status: 'aktif',
  },
  pengumuman: {
    judul: 'Jam Operasional Layanan',
    isi: 'Layanan pendaftaran & dukungan pelanggan aryaka network beroperasi setiap hari pukul 08.00 - 17.00 WIB.',
    status: 'aktif',
  },
  about: {
    judul: 'Tentang aryaka network',
    isi: 'aryaka network adalah layanan jaringan internet dan solusi konektivitas di bawah naungan PT ARYAKA LINTAS MEDIA yang berkomitmen menghadirkan akses internet cepat, stabil, dan terjangkau bagi masyarakat serta pelaku usaha.',
  },
  services: [
    {
      title: 'Layanan Internet Berkecepatan Tinggi',
      desc: 'Nikmati koneksi internet tanpa hambatan dengan kecepatan tinggi yang mendukung aktivitas online Anda, seperti streaming, gaming, atau bekerja dari rumah dengan lancar.',
    },
    {
      title: 'Cakupan Jaringan Luas dan Stabil',
      desc: 'Kami menyediakan jaringan internet yang luas dan stabil, mencakup berbagai daerah untuk memastikan semua pelanggan mendapatkan koneksi terbaik kapan saja dan di mana saja.',
    },
    {
      title: 'Paket Internet yang Fleksibel',
      desc: 'Pilih paket internet sesuai kebutuhan Anda, baik untuk rumah tangga, bisnis, maupun kebutuhan khusus. Semua tersedia dengan harga terjangkau tanpa kompromi kualitas.',
    },
    {
      title: 'Dukungan Pelanggan 24/7',
      desc: 'Kami hadir untuk mendukung Anda kapan saja dengan layanan pelanggan yang siap membantu, mulai dari instalasi, troubleshooting, hingga kebutuhan teknis lainnya.',
    },
    {
      title: 'Teknologi Terkini untuk Masa Depan',
      desc: 'Kami menggunakan teknologi internet terbaru yang memastikan pengalaman online Anda selalu optimal, menghadirkan solusi inovatif untuk kebutuhan digital masa depan.',
    },
    {
      title: 'Layanan Tambahan untuk Kemudahan Anda',
      desc: 'Selain internet, kami juga menyediakan layanan tambahan seperti hosting, IP publik, dan solusi bisnis lainnya untuk mendukung perkembangan usaha Anda.',
    },
  ],
  pakets: [
    {
      id: 'LITE',
      name: 'PAKET LITE',
      speed: 'Up to 15 Mbps',
      price: 'Rp 150 Ribu / Bulan',
      formValue: 'PAKET LITE - 15 Mbps - Rp 150 Ribu / Bulan',
      desc: 'Pas untuk 1-3 orang, sosmed & streaming lancar.',
      alat: 'GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.',
      featured: false,
    },
    {
      id: 'PLUS',
      name: 'PAKET PLUS',
      speed: 'Up to 20 Mbps',
      price: 'Rp 165 Ribu / Bulan',
      formValue: 'PAKET PLUS - 20 Mbps - Rp 165 Ribu / Bulan',
      desc: 'Pas untuk keluarga, belajar online & streaming bareng.',
      alat: 'GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.',
      featured: true,
    },
    {
      id: 'PRO',
      name: 'PAKET PRO',
      speed: 'Up to 30 Mbps',
      price: 'Rp 220 Ribu / Bulan',
      formValue: 'PAKET PRO - 30 Mbps - Rp 220 Ribu / Bulan',
      desc: 'Pas untuk banyak perangkat, game & streaming 4K.',
      alat: 'GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.',
      featured: false,
    },
  ],
  areas: [
    'Mustikajaya',
    'Mutiara Gading Timur Mustikajaya',
    'Pondok Timur Indah',
    'Dukuh Zamrud',
    'Jatimulya',
    'Kodam Mustikajaya',
    'Cinyosog Setu',
    'Bekasi Timur Regency',
    'Grand Recident Setu',
    'Graha Harapan Mustikajaya',
    'Dan Sekitarnya',
  ],
  portfolio: [
    {
      tag: 'Enterprise',
      title: 'Dedicated Server Indonesia',
      desc: 'Server uptime tinggi di data center lokal Indonesia untuk kebutuhan skala enterprise, website korporat, dan database aplikasi mission-critical.',
      photo: '',
    },
    {
      tag: 'Home & Small Office',
      title: 'Individual Solutions',
      desc: 'Dukungan IT Solution komprehensif didukung tenaga ahli lapangan berdedikasi untuk instalasi LAN, WiFi extender, dan penataan jaringan rumah.',
      photo: '',
    },
    {
      tag: 'Corporate & SME',
      title: 'Internet Solutions',
      desc: 'Koneksi dedicated 1:1 simetris berkecepatan tinggi dengan SLA resmi dan jaminan bandwidth prima untuk sektor korporasi dan industri.',
      photo: '',
    },
    {
      tag: 'IoT & Smart System',
      title: 'Installation Solutions',
      desc: 'Solusi instalasi IoT, Smart Home, kamera CCTV berbasis IP, dan sistem otomasi jaringan pintar untuk rumah tinggal maupun lingkungan perusahaan.',
      photo: '',
    },
  ],
  contact: {
    waDaftar: '6281298130365',
    waDaftarDisplay: '0812-9813-0365',
    waCs: '6285772299332',
    waCsDisplay: '085772299332',
    email: 'aryakalintasmedia@gmail.com',
    alamat: 'Jln. Nanas, RT.03/RW.03, Tegalrejo, Semen, Kec. Gandusari, Kabupaten Blitar, Jawa Timur 66187',
    mapsUrl:
      'https://www.google.com/maps/search/?api=1&query=Jln.+Nanas,+RT.03/RW.03,+Tegalrejo,+Semen,+Kec.+Gandusari,+Kabupaten+Blitar,+Jawa+Timur+66187',
    jamLayanan: '08.00 - 17.00 WIB',
  },
};

export const DEFAULT_VOUCHERS: VoucherItem[] = [
  {
    code: 'MERDEKA50',
    discount: 'Diskon Biaya Layanan Rp 50 Ribu',
    expiry: '31/12/2026',
    status: 'aktif',
  },
];

export const DEFAULT_REGISTRATIONS: RegistrationItem[] = [
  {
    id: 'REG-201',
    nama: 'Budi Santoso',
    hp: '081290001122',
    area: 'Kodam Mustikajaya',
    paket: 'PAKET PLUS - 20 Mbps - Rp 165 Ribu / Bulan',
    voucher: '',
    coords: '-6.314500, 107.018500',
    mapLink: 'https://www.google.com/maps?q=-6.314500,107.018500&hl=id',
    alamat: 'Jl. Kodam Raya No. 12, Mustikajaya, Bekasi',
    photos: [],
    status: 'Baru',
    waktu: '30 Nov 2026, 09:15 WIB',
    isoDate: new Date().toISOString(),
  },
];

export const DEFAULT_CHATS: ChatLogItem[] = [
  {
    id: 'CHAT-101',
    channel: 'CS AI',
    sender: 'Pengunjung Web',
    question: 'Paket internetnya apa saja dan apakah ada biaya pasang?',
    answer:
      'Kami punya PAKET LITE (15 Mbps - Rp 150 Ribu/Bulan), PAKET PLUS (20 Mbps - Rp 165 Ribu/Bulan), dan PAKET PRO (30 Mbps - Rp 220 Ribu/Bulan). Semua GRATIS Biaya Pemasangan kak.',
    replied: false,
    adminReply: '',
    waktu: '30 Nov 2026, 10:02 WIB',
  },
];

export const DEFAULT_ACTIVITY_LOGS: ActivityLogItem[] = [
  {
    id: 'LOG-001',
    actor: 'Admin',
    action: 'Inisialisasi sistem aryaka network',
    time: '30 Nov 2026, 08:00 WIB',
  },
];

export function readJson<T>(key: string, fallback: T): T {
  try {
    const raw = localStorage.getItem(key);
    return raw ? (JSON.parse(raw) as T) : fallback;
  } catch {
    return fallback;
  }
}

export function writeJson(key: string, value: unknown): void {
  try {
    localStorage.setItem(key, JSON.stringify(value));
  } catch {
    // ignore quota errors
  }
}

export function formatNowWib(): string {
  const now = new Date();
  return (
    now.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) +
    ', ' +
    now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) +
    ' WIB'
  );
}

export function formatDateToDdMmYyyy(dateVal: string): string {
  if (!dateVal) return '';
  const raw = String(dateVal).trim();
  if (/^\d{2}\/\d{2}\/\d{4}$/.test(raw)) return raw;
  const isoMatch = raw.match(/^(\d{4})-(\d{2})-(\d{2})/);
  if (isoMatch) return `${isoMatch[3]}/${isoMatch[2]}/${isoMatch[1]}`;
  return raw;
}

export function parseExpiryToDate(expiryStr: string): Date | null {
  if (!expiryStr) return null;
  const raw = String(expiryStr).trim();
  const dmyMatch = raw.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
  if (dmyMatch) {
    const d = Number(dmyMatch[1]);
    const m = Number(dmyMatch[2]) - 1;
    const y = Number(dmyMatch[3]);
    return new Date(y, m, d, 23, 59, 59, 999);
  }
  const parsed = new Date(raw);
  return Number.isNaN(parsed.getTime()) ? null : parsed;
}

export function buildCsAiReply(questionText: string, ai: AiSettings): string {
  const q = String(questionText || '').toLowerCase();
  const alatSuffix = ` ${ai.ansAlat || DEFAULT_AI_SETTINGS.ansAlat}`;

  if (
    q.includes('alat') ||
    q.includes('modem') ||
    q.includes('ont') ||
    q.includes('router') ||
    q.includes('pinjam')
  ) {
    return `${ai.ansAlat || DEFAULT_AI_SETTINGS.ansAlat}`;
  }
  if (q.includes('harga') || q.includes('biaya') || q.includes('tarif') || q.includes('rp')) {
    return `${ai.ansHarga}${alatSuffix}`;
  }
  if (
    q.includes('area') ||
    q.includes('coverage') ||
    q.includes('tercover') ||
    q.includes('lokasi') ||
    q.includes('bekasi')
  ) {
    return `${ai.ansCoverage}${alatSuffix}`;
  }
  if (q.includes('daftar') || q.includes('pasang') || q.includes('registrasi')) {
    return `${ai.ansDaftar}${alatSuffix}`;
  }
  if (
    q.includes('paket') ||
    q.includes('mbps') ||
    q.includes('lite') ||
    q.includes('plus') ||
    q.includes('pro')
  ) {
    return `${ai.ansPaket}${alatSuffix}`;
  }
  return `${ai.ansPaket} ${ai.ansHarga}${alatSuffix}`;
}

export function playNotificationBeep(): void {
  try {
    const AudioCtx =
      window.AudioContext ||
      (window as unknown as { webkitAudioContext?: typeof AudioContext }).webkitAudioContext;
    if (AudioCtx) {
      const ctx = new AudioCtx();
      const osc = ctx.createOscillator();
      const gain = ctx.createGain();
      osc.connect(gain);
      gain.connect(ctx.destination);
      osc.type = 'sine';
      osc.frequency.value = 740;
      gain.gain.setValueAtTime(0.05, ctx.currentTime);
      osc.start();
      osc.stop(ctx.currentTime + 0.12);
    }
  } catch {
    // ignore audio errors
  }
}

export function loadMergedSiteConfig(): SiteConfig {
  const saved = readJson<Partial<SiteConfig>>(STORAGE_KEYS.SITE_CONFIG, DEFAULT_SITE_CONFIG);
  return {
    infoBar: { ...DEFAULT_SITE_CONFIG.infoBar, ...(saved.infoBar || {}) },
    dashboardInfo: { ...DEFAULT_SITE_CONFIG.dashboardInfo, ...(saved.dashboardInfo || {}) },
    faq: Array.isArray(saved.faq) && saved.faq.length ? saved.faq : DEFAULT_SITE_CONFIG.faq,
    promo: { ...DEFAULT_SITE_CONFIG.promo, ...(saved.promo || {}) },
    pengumuman: { ...DEFAULT_SITE_CONFIG.pengumuman, ...(saved.pengumuman || {}) },
    about: { ...DEFAULT_SITE_CONFIG.about, ...(saved.about || {}) },
    services:
      Array.isArray(saved.services) && saved.services.length
        ? saved.services
        : DEFAULT_SITE_CONFIG.services,
    pakets:
      Array.isArray(saved.pakets) && saved.pakets.length ? saved.pakets : DEFAULT_SITE_CONFIG.pakets,
    areas:
      Array.isArray(saved.areas) && saved.areas.length ? saved.areas : DEFAULT_SITE_CONFIG.areas,
    portfolio:
      Array.isArray(saved.portfolio) && saved.portfolio.length
        ? saved.portfolio
        : DEFAULT_SITE_CONFIG.portfolio,
    contact: { ...DEFAULT_SITE_CONFIG.contact, ...(saved.contact || {}) },
  };
}
