import React, { useState, useRef, useEffect } from 'react';
import { MessageSquareMore, X, Send } from 'lucide-react';
import { useApp } from '../context/AppContext';
import { buildCsAiReply, formatNowWib } from '../lib/storage';

interface ChatBubble {
  id: string;
  sender: 'bot' | 'user';
  text?: string;
  isWelcome?: boolean;
}

export const FloatingWidgets: React.FC = () => {
  const { aiSettings, siteConfig, addChatLog } = useApp();
  const [isOpen, setIsOpen] = useState(false);
  const [inputVal, setInputVal] = useState('');
  const [messages, setMessages] = useState<ChatBubble[]>([
    { id: 'welcome', sender: 'bot', isWelcome: true },
  ]);

  const widgetSlot = useRef<HTMLDivElement>(null);
  const [footerVisible, setFooterVisible] = useState(false);

  useEffect(() => {
    const footer = widgetSlot.current?.closest('footer');
    if (!footer) return;

    const observer = new IntersectionObserver(([entry]) => setFooterVisible(entry.isIntersecting));
    observer.observe(footer);
    return () => observer.disconnect();
  }, []);

  const listEndRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    if (isOpen) {
      listEndRef.current?.scrollIntoView({ behavior: 'smooth' });
    }
  }, [messages, isOpen]);

  const handleSend = (e: React.FormEvent) => {
    e.preventDefault();
    const question = inputVal.trim();
    if (!question) return;

    const answer = buildCsAiReply(question, aiSettings);
    const nowId = Date.now();

    setMessages((prev) => [
      ...prev,
      { id: `u-${nowId}`, sender: 'user', text: question },
      { id: `b-${nowId}`, sender: 'bot', text: answer },
    ]);
    setInputVal('');

    addChatLog({
      id: `CHAT-${nowId}`,
      channel: 'CS AI',
      sender: 'Pengunjung Web',
      question,
      answer,
      replied: false,
      adminReply: '',
      waktu: formatNowWib(),
    });
  };

  const waHref = `https://wa.me/${siteConfig.contact.waDaftar}?text=${encodeURIComponent(
    'Halo admin, saya mau daftar Aryaka Network'
  )}`;

  return (
    <div ref={widgetSlot} className="max-lg:mt-5 max-lg:h-12">
      <div className="support-widgets fixed right-5 bottom-5 z-40 flex flex-col items-end gap-2.5 pointer-events-none" data-docked={footerVisible}>
        {/* Popup Chat CS AI */}
        {isOpen && (
          <div
            role="dialog"
            aria-label="CS AI aryaka network"
            className="support-chat text-navy pointer-events-auto w-[calc(100vw-32px)] sm:w-96 max-w-sm bg-white border border-slate-200 rounded-2xl shadow-2xl overflow-hidden mb-1 animate-[fadeSlideUp_0.22s_ease-out]"
          >
            {/* Header */}
            <div className="bg-navy text-white px-4 py-3.5 flex items-center justify-between">
              <div>
                <p className="font-extrabold text-sm leading-tight">CS AI aryaka network</p>
                <p className="text-[11px] text-blue-200 flex items-center gap-1.5 mt-0.5">
                  <span className="w-2 h-2 rounded-full bg-emerald-400 inline-block" />
                  <span>PT ARYAKA LINTAS MEDIA • Online</span>
                </p>
              </div>
              <button
                type="button"
                onClick={() => setIsOpen(false)}
                aria-label="Tutup Chat CS AI"
                className="w-8 h-8 rounded-lg text-white/80 hover:text-white hover:bg-white/10 flex items-center justify-center transition cursor-pointer"
              >
                <X className="w-4 h-4" />
              </button>
            </div>

            {/* Messages */}
            <div className="min-h-0 p-3.5 h-64 sm:h-72 overflow-y-auto space-y-2.5 bg-slate-50 text-xs sm:text-sm thin-scrollbar">
              {messages.map((m) =>
                m.sender === 'bot' ? (
                  <div
                    key={m.id}
                    className="bg-white border border-slate-200 text-navy p-3 rounded-2xl rounded-tl-sm shadow-2xs max-w-[90%] leading-relaxed"
                  >
                    {m.isWelcome ? (
                      <>
                        Halo kak! Selamat datang di <strong>aryaka network</strong> (PT ARYAKA LINTAS
                        MEDIA). Ada yang bisa saya bantu terkait paket (<strong>PAKET LITE</strong>,{' '}
                        <strong>PAKET PLUS</strong>, <strong>PAKET PRO</strong>), cek area,
                        pendaftaran, atau kendala jaringan?
                      </>
                    ) : (
                      m.text
                    )}
                  </div>
                ) : (
                  <div
                    key={m.id}
                    className="bg-brand-blue text-white p-3 rounded-2xl rounded-tr-sm ml-auto max-w-[85%] leading-relaxed shadow-2xs"
                  >
                    {m.text}
                  </div>
                )
              )}
              <div ref={listEndRef} />
            </div>

            {/* Input Form */}
            <form
              onSubmit={handleSend}
              className="p-2.5 bg-white border-t border-slate-200 flex items-center gap-2"
            >
              <input
                type="text"
                value={inputVal}
                onChange={(e) => setInputVal(e.target.value)}
                required
                placeholder="Ketik pertanyaan Anda..."
                className="flex-1 min-w-0 px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100"
              />
              <button
                type="submit"
                className="bg-navy hover:bg-navy-soft text-white font-bold text-xs sm:text-sm px-3.5 py-2 rounded-xl inline-flex items-center gap-1.5 transition cursor-pointer shrink-0"
              >
                <span>Kirim</span>
                <Send className="w-3.5 h-3.5" />
              </button>
            </form>
          </div>
        )}

        {/* Tombol Atas: Tanya CS warna navy (#0B192C) */}
        <button
          type="button"
          onClick={() => setIsOpen((prev) => !prev)}
          aria-label="Tanya CS AI aryaka network"
          className="pointer-events-auto max-lg:min-h-11 bg-navy hover:bg-navy-soft text-white font-bold text-xs sm:text-sm px-4 py-2.5 rounded-full shadow-lg border border-blue-400/30 flex items-center gap-2 transition hover:-translate-y-0.5 cursor-pointer"
        >
          <MessageSquareMore className="w-4 h-4 text-blue-400 shrink-0" />
          <span>Tanya CS</span>
        </button>

        {/* Tombol Bawah: WhatsApp Hijau */}
        <a
          href={waHref}
          target="_blank"
          rel="noopener noreferrer"
          aria-label="WhatsApp Pendaftaran aryaka network"
          className="pointer-events-auto w-12 h-12 rounded-full bg-[#25D366] hover:bg-[#1ebe5d] text-white shadow-lg flex items-center justify-center transition hover:-translate-y-0.5 cursor-pointer"
        >
          <svg className="w-6 h-6 fill-current" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.758.457 3.477 1.328 4.992L2 22l5.188-1.359a9.934 9.934 0 004.844 1.234h.004c5.516 0 9.969-4.453 9.969-9.969 0-2.664-1.039-5.168-2.922-7.051A9.914 9.914 0 0012.031 2zm5.828 14.148c-.242.68-1.406 1.305-1.93 1.383-.492.074-1.117.105-1.805-.113-.414-.133-.949-.313-1.633-.609-2.875-1.242-4.75-4.141-4.895-4.332-.141-.191-1.168-1.555-1.168-2.965s.742-2.105 1.004-2.391c.262-.285.57-.355.762-.355.188 0 .379.004.543.012.176.008.41-.066.641.488.242.578.82 2 .891 2.145.074.145.121.313.023.504-.094.191-.141.313-.281.477-.141.164-.297.367-.426.492-.141.141-.289.293-.125.574.164.281.73 1.203 1.566 1.949 1.078.961 1.984 1.258 2.266 1.398.281.141.445.117.609-.07.164-.191.703-.82.891-1.102.188-.281.375-.234.633-.141.258.094 1.641.773 1.922.914.281.141.469.211.539.328.07.117.07.68-.172 1.359z" />
          </svg>
        </a>
      </div>
    </div>
  );
};
