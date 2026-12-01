import React, { createContext, useContext, useState, useCallback, useEffect } from 'react';
import {
  STORAGE_KEYS,
  DEFAULT_ADMIN_CREDS,
  DEFAULT_AI_SETTINGS,
  DEFAULT_VOUCHERS,
  DEFAULT_REGISTRATIONS,
  DEFAULT_CHATS,
  DEFAULT_ACTIVITY_LOGS,
  loadMergedSiteConfig,
  readJson,
  writeJson,
  formatNowWib,
  playNotificationBeep,
  type SiteConfig,
  type AiSettings,
  type AdminCreds,
  type StaffAccount,
  type VoucherItem,
  type RegistrationItem,
  type ChatLogItem,
  type ActivityLogItem,
} from '../lib/storage';

interface AppContextValue {
  siteConfig: SiteConfig;
  updateSiteConfig: (next: SiteConfig) => void;
  aiSettings: AiSettings;
  updateAiSettings: (next: AiSettings) => void;
  adminCreds: AdminCreds;
  updateAdminCreds: (next: AdminCreds) => void;
  staffAccounts: StaffAccount[];
  updateStaffAccounts: (next: StaffAccount[]) => void;
  vouchers: VoucherItem[];
  updateVouchers: (next: VoucherItem[]) => void;
  registrations: RegistrationItem[];
  updateRegistrations: (next: RegistrationItem[]) => void;
  addRegistration: (reg: RegistrationItem) => void;
  chatLogs: ChatLogItem[];
  updateChatLogs: (next: ChatLogItem[]) => void;
  addChatLog: (entry: ChatLogItem) => void;
  activityLogs: ActivityLogItem[];
  recordActivity: (actionText: string) => void;
  clearActivityLogs: () => void;
  brandLogo: string;
  updateBrandLogo: (dataUrl: string) => void;
  isAdminLoggedIn: boolean;
  activeAdminEmail: string;
  loginAdmin: (userOrEmail: string, password: string) => boolean;
  logoutAdmin: () => void;
  adminAlert: string;
  triggerAdminAlert: (msg: string) => void;
  dismissAdminAlert: () => void;
  preselectedPaket: string;
  setPreselectedPaket: (paketFormValue: string) => void;
}

const AppContext = createContext<AppContextValue | null>(null);

export const AppProvider: React.FC<{ children: React.ReactNode }> = ({ children }) => {
  const [siteConfig, setSiteConfig] = useState<SiteConfig>(() => loadMergedSiteConfig());
  const [aiSettings, setAiSettings] = useState<AiSettings>(() => ({
    ...DEFAULT_AI_SETTINGS,
    ...readJson<Partial<AiSettings>>(STORAGE_KEYS.AI_SETTINGS, DEFAULT_AI_SETTINGS),
  }));
  const [adminCreds, setAdminCreds] = useState<AdminCreds>(() => ({
    ...DEFAULT_ADMIN_CREDS,
    ...readJson<Partial<AdminCreds>>(STORAGE_KEYS.ADMIN_CREDS, DEFAULT_ADMIN_CREDS),
  }));
  const [staffAccounts, setStaffAccounts] = useState<StaffAccount[]>(() =>
    readJson<StaffAccount[]>(STORAGE_KEYS.STAFF_ACCOUNTS, [])
  );
  const [vouchers, setVouchers] = useState<VoucherItem[]>(() =>
    readJson<VoucherItem[]>(STORAGE_KEYS.VOUCHERS, DEFAULT_VOUCHERS)
  );
  const [registrations, setRegistrations] = useState<RegistrationItem[]>(() =>
    readJson<RegistrationItem[]>(STORAGE_KEYS.REGISTRATIONS, DEFAULT_REGISTRATIONS)
  );
  const [chatLogs, setChatLogs] = useState<ChatLogItem[]>(() =>
    readJson<ChatLogItem[]>(STORAGE_KEYS.CHATS, DEFAULT_CHATS)
  );
  const [activityLogs, setActivityLogs] = useState<ActivityLogItem[]>(() =>
    readJson<ActivityLogItem[]>(STORAGE_KEYS.ACTIVITY_LOGS, DEFAULT_ACTIVITY_LOGS)
  );
  const [brandLogo, setBrandLogo] = useState<string>(() => {
    try {
      return localStorage.getItem(STORAGE_KEYS.BRAND_LOGO) || '';
    } catch {
      return '';
    }
  });
  const [isAdminLoggedIn, setIsAdminLoggedIn] = useState<boolean>(() => {
    try {
      return localStorage.getItem(STORAGE_KEYS.ADMIN_AUTH) === 'true';
    } catch {
      return false;
    }
  });
  const [activeAdminEmail, setActiveAdminEmail] = useState<string>(
    () => adminCreds.email || adminCreds.username || 'Admin'
  );
  const [adminAlert, setAdminAlert] = useState<string>('');
  const [preselectedPaket, setPreselectedPaket] = useState<string>('');

  // Ensure initial storage is seeded so original keys exist
  useEffect(() => {
    try {
      if (!localStorage.getItem(STORAGE_KEYS.ADMIN_CREDS)) {
        writeJson(STORAGE_KEYS.ADMIN_CREDS, DEFAULT_ADMIN_CREDS);
      }
      if (!localStorage.getItem(STORAGE_KEYS.AI_SETTINGS)) {
        writeJson(STORAGE_KEYS.AI_SETTINGS, DEFAULT_AI_SETTINGS);
      }
      if (!localStorage.getItem(STORAGE_KEYS.SITE_CONFIG)) {
        writeJson(STORAGE_KEYS.SITE_CONFIG, siteConfig);
      }
      if (!localStorage.getItem(STORAGE_KEYS.VOUCHERS)) {
        writeJson(STORAGE_KEYS.VOUCHERS, DEFAULT_VOUCHERS);
      }
      if (!localStorage.getItem(STORAGE_KEYS.REGISTRATIONS)) {
        writeJson(STORAGE_KEYS.REGISTRATIONS, DEFAULT_REGISTRATIONS);
      }
      if (!localStorage.getItem(STORAGE_KEYS.CHATS)) {
        writeJson(STORAGE_KEYS.CHATS, DEFAULT_CHATS);
      }
      if (!localStorage.getItem(STORAGE_KEYS.ACTIVITY_LOGS)) {
        writeJson(STORAGE_KEYS.ACTIVITY_LOGS, DEFAULT_ACTIVITY_LOGS);
      }
    } catch {
      // ignore
    }
  }, []);

  const triggerAdminAlert = useCallback((msg: string) => {
    setAdminAlert(msg);
    playNotificationBeep();
  }, []);

  const dismissAdminAlert = useCallback(() => {
    setAdminAlert('');
  }, []);

  const updateSiteConfig = useCallback((next: SiteConfig) => {
    setSiteConfig(next);
    writeJson(STORAGE_KEYS.SITE_CONFIG, next);
  }, []);

  const updateAiSettings = useCallback((next: AiSettings) => {
    setAiSettings(next);
    writeJson(STORAGE_KEYS.AI_SETTINGS, next);
  }, []);

  const updateAdminCreds = useCallback((next: AdminCreds) => {
    setAdminCreds(next);
    writeJson(STORAGE_KEYS.ADMIN_CREDS, next);
    setActiveAdminEmail(next.email || next.username || 'Admin');
  }, []);

  const updateStaffAccounts = useCallback((next: StaffAccount[]) => {
    setStaffAccounts(next);
    writeJson(STORAGE_KEYS.STAFF_ACCOUNTS, next);
  }, []);

  const updateVouchers = useCallback((next: VoucherItem[]) => {
    setVouchers(next);
    writeJson(STORAGE_KEYS.VOUCHERS, next);
  }, []);

  const updateRegistrations = useCallback((next: RegistrationItem[]) => {
    setRegistrations(next);
    writeJson(STORAGE_KEYS.REGISTRATIONS, next);
  }, []);

  const addRegistration = useCallback(
    (reg: RegistrationItem) => {
      setRegistrations((prev) => {
        const next = [reg, ...prev];
        writeJson(STORAGE_KEYS.REGISTRATIONS, next);
        return next;
      });
      triggerAdminAlert(`Pendaftar baru masuk: ${reg.nama} (${reg.paket})`);
    },
    [triggerAdminAlert]
  );

  const updateChatLogs = useCallback((next: ChatLogItem[]) => {
    setChatLogs(next);
    writeJson(STORAGE_KEYS.CHATS, next);
  }, []);

  const addChatLog = useCallback(
    (entry: ChatLogItem) => {
      setChatLogs((prev) => {
        const next = [entry, ...prev];
        writeJson(STORAGE_KEYS.CHATS, next);
        return next;
      });
      triggerAdminAlert(`Chat baru masuk via ${entry.channel}: "${entry.question}"`);
    },
    [triggerAdminAlert]
  );

  const recordActivity = useCallback(
    (actionText: string) => {
      const timeStr = formatNowWib();
      const actor = activeAdminEmail || adminCreds.email || 'Admin';
      const entry: ActivityLogItem = {
        id: 'LOG-' + Date.now() + '-' + Math.random().toString(36).slice(2, 5),
        actor,
        action: `${actionText} - ${timeStr}`,
        time: timeStr,
      };
      setActivityLogs((prev) => {
        const next = [entry, ...prev];
        writeJson(STORAGE_KEYS.ACTIVITY_LOGS, next);
        return next;
      });
    },
    [activeAdminEmail, adminCreds.email]
  );

  const clearActivityLogs = useCallback(() => {
    setActivityLogs([]);
    writeJson(STORAGE_KEYS.ACTIVITY_LOGS, []);
  }, []);

  const updateBrandLogo = useCallback((dataUrl: string) => {
    setBrandLogo(dataUrl);
    try {
      if (dataUrl) {
        localStorage.setItem(STORAGE_KEYS.BRAND_LOGO, dataUrl);
      } else {
        localStorage.removeItem(STORAGE_KEYS.BRAND_LOGO);
      }
    } catch {
      // ignore
    }
  }, []);

  const loginAdmin = useCallback(
    (userOrEmail: string, password: string) => {
      const cleaned = userOrEmail.trim().toLowerCase();
      const matchMain =
        (cleaned === adminCreds.email.toLowerCase() ||
          cleaned === (adminCreds.username || 'admin').toLowerCase()) &&
        password === adminCreds.password;
      const matchedStaff = staffAccounts.find(
        (s) => s.email.toLowerCase() === cleaned && s.password === password
      );

      if (matchMain || matchedStaff) {
        try {
          localStorage.setItem(STORAGE_KEYS.ADMIN_AUTH, 'true');
        } catch {
          // ignore
        }
        setIsAdminLoggedIn(true);
        setActiveAdminEmail(matchedStaff ? matchedStaff.email : adminCreds.email);
        return true;
      }
      return false;
    },
    [adminCreds, staffAccounts]
  );

  const logoutAdmin = useCallback(() => {
    try {
      localStorage.removeItem(STORAGE_KEYS.ADMIN_AUTH);
    } catch {
      // ignore
    }
    setIsAdminLoggedIn(false);
  }, []);

  return (
    <AppContext.Provider
      value={{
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
        addRegistration,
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
        preselectedPaket,
        setPreselectedPaket,
      }}
    >
      {children}
    </AppContext.Provider>
  );
};

export function useApp(): AppContextValue {
  const ctx = useContext(AppContext);
  if (!ctx) throw new Error('useApp must be used inside AppProvider');
  return ctx;
}
