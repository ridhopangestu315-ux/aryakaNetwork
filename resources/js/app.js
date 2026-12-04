import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

window.aryakaTheme = {
  isDark() {
    return document.documentElement.classList.contains('dark');
  },
  toggle() {
    const nextDark = !document.documentElement.classList.contains('dark');
    document.documentElement.classList.toggle('dark', nextDark);
    try {
      localStorage.setItem('aryaka_theme', nextDark ? 'dark' : 'light');
    } catch {
      // ignore storage errors
    }
    window.dispatchEvent(new CustomEvent('aryaka-theme-changed', { detail: { dark: nextDark } }));
    return nextDark;
  },
};

Alpine.start();
