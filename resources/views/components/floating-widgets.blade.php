@php
    $waDaftar = $siteConfig['contact']['waDaftar'] ?? '6281298130365';
    $waHref = 'https://wa.me/' . $waDaftar . '?text=' . rawurlencode('Halo admin, saya mau daftar Aryaka Network');
@endphp

<div
    x-data="{
        isOpen: false,
        footerVisible: false,
        inputVal: '',
        sending: false,
        messages: [{ id: 'welcome', sender: 'bot', isWelcome: true }],
        init() {
            const footer = this.$el.closest('footer');
            if (footer && 'IntersectionObserver' in window) {
                const observer = new IntersectionObserver(([entry]) => {
                    this.footerVisible = entry.isIntersecting;
                });
                observer.observe(footer);
            }
        },
        scrollBottom() {
            this.$nextTick(() => {
                if (this.$refs.listEnd) {
                    this.$refs.listEnd.scrollIntoView({ behavior: 'smooth' });
                }
            });
        },
        async sendMessage() {
            const question = this.inputVal.trim();
            if (!question || this.sending) return;
            this.sending = true;
            const nowId = Date.now();
            this.messages.push({ id: 'u-' + nowId, sender: 'user', text: question });
            this.inputVal = '';
            this.scrollBottom();

            try {
                const res = await fetch('{{ route('api.chat.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({ question })
                });
                const data = await res.json();
                this.messages.push({
                    id: 'b-' + nowId,
                    sender: 'bot',
                    text: data.answer || 'Terima kasih, pesan Anda telah kami terima.'
                });
            } catch (err) {
                this.messages.push({
                    id: 'b-' + nowId,
                    sender: 'bot',
                    text: 'Maaf, terjadi gangguan koneksi. Silakan hubungi CS kami melalui WhatsApp.'
                });
            } finally {
                this.sending = false;
                this.scrollBottom();
            }
        }
    }"
    class="max-lg:mt-5 max-lg:h-12"
>
    <div
        class="support-widgets fixed right-5 bottom-5 z-40 flex flex-col items-end gap-2.5 pointer-events-none"
        :data-docked="footerVisible ? 'true' : 'false'"
    >
        {{-- Popup Chat CS AI --}}
        <div
            x-show="isOpen"
            x-cloak
            role="dialog"
            aria-label="CS AI aryaka network"
            class="support-chat text-navy dark:text-slate-100 pointer-events-auto w-[calc(100vw-32px)] sm:w-96 max-w-sm bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl shadow-2xl overflow-hidden mb-1 animate-[fadeSlideUp_0.22s_ease-out]"
        >
            {{-- Header --}}
            <div class="bg-navy text-white px-4 py-3.5 flex items-center justify-between border-b border-white/10">
                <div>
                    <p class="font-extrabold text-sm leading-tight">CS AI aryaka network</p>
                    <p class="text-[11px] text-blue-200 flex items-center gap-1.5 mt-0.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block"></span>
                        <span>PT ARYAKA LINTAS MEDIA • Online</span>
                    </p>
                </div>
                <button
                    type="button"
                    @click="isOpen = false"
                    aria-label="Tutup Chat CS AI"
                    class="w-8 h-8 rounded-lg text-white/80 hover:text-white hover:bg-white/10 flex items-center justify-center transition cursor-pointer"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>

            {{-- Messages --}}
            <div class="min-h-0 p-3.5 h-64 sm:h-72 overflow-y-auto space-y-2.5 bg-slate-50 dark:bg-navy-dark text-xs sm:text-sm thin-scrollbar">
                <template x-for="m in messages" :key="m.id">
                    <div>
                        <template x-if="m.sender === 'bot'">
                            <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 text-navy dark:text-slate-100 p-3 rounded-2xl rounded-tl-sm shadow-2xs max-w-[90%] leading-relaxed">
                                <template x-if="m.isWelcome">
                                    <span>
                                        Halo kak! Selamat datang di <strong>aryaka network</strong> (PT ARYAKA LINTAS MEDIA).
                                        Ada yang bisa saya bantu terkait paket (<strong>PAKET LITE</strong>, <strong>PAKET PLUS</strong>, <strong>PAKET PRO</strong>), cek area, pendaftaran, atau kendala jaringan?
                                    </span>
                                </template>
                                <template x-if="!m.isWelcome">
                                    <span x-text="m.text"></span>
                                </template>
                            </div>
                        </template>
                        <template x-if="m.sender === 'user'">
                            <div class="bg-brand-blue text-white p-3 rounded-2xl rounded-tr-sm ml-auto max-w-[85%] leading-relaxed shadow-2xs" x-text="m.text"></div>
                        </template>
                    </div>
                </template>
                <div x-ref="listEnd"></div>
            </div>

            {{-- Input Form --}}
            <form @submit.prevent="sendMessage()" class="p-2.5 bg-white dark:bg-navy border-t border-slate-200 dark:border-slate-700 flex items-center gap-2">
                <input
                    type="text"
                    x-model="inputVal"
                    required
                    placeholder="Ketik pertanyaan Anda..."
                    class="flex-1 min-w-0 px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-xs sm:text-sm text-navy dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-100"
                />
                <button
                    type="submit"
                    :disabled="sending"
                    class="bg-navy hover:bg-navy-soft dark:bg-brand-blue dark:hover:bg-brand-blue-dark text-white font-bold text-xs sm:text-sm px-3.5 py-2 rounded-xl inline-flex items-center gap-1.5 transition cursor-pointer shrink-0 disabled:opacity-60"
                >
                    <span>Kirim</span>
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"/><path d="m21.854 2.147-10.94 10.939"/></svg>
                </button>
            </form>
        </div>

        {{-- Tombol Atas: Tanya CS --}}
        <button
            type="button"
            @click="isOpen = !isOpen; if (isOpen) scrollBottom();"
            aria-label="Tanya CS AI aryaka network"
            class="pointer-events-auto max-lg:min-h-11 bg-navy hover:bg-navy-soft text-white font-bold text-xs sm:text-sm px-4 py-2.5 rounded-full shadow-lg border border-blue-400/30 flex items-center gap-2 transition hover:-translate-y-0.5 cursor-pointer"
        >
            <svg class="w-4 h-4 text-blue-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M8 10h.01"/><path d="M12 10h.01"/><path d="M16 10h.01"/></svg>
            <span>Tanya CS</span>
        </button>

        {{-- Tombol Bawah: WhatsApp Hijau --}}
        <a
            href="{{ $waHref }}"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="WhatsApp Pendaftaran aryaka network"
            class="pointer-events-auto w-12 h-12 rounded-full bg-[#25D366] hover:bg-[#1ebe5d] text-white shadow-lg flex items-center justify-center transition hover:-translate-y-0.5 cursor-pointer"
        >
            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.758.457 3.477 1.328 4.992L2 22l5.188-1.359a9.934 9.934 0 004.844 1.234h.004c5.516 0 9.969-4.453 9.969-9.969 0-2.664-1.039-5.168-2.922-7.051A9.914 9.914 0 0012.031 2zm5.828 14.148c-.242.68-1.406 1.305-1.93 1.383-.492.074-1.117.105-1.805-.113-.414-.133-.949-.313-1.633-.609-2.875-1.242-4.75-4.141-4.895-4.332-.141-.191-1.168-1.555-1.168-2.965s.742-2.105 1.004-2.391c.262-.285.57-.355.762-.355.188 0 .379.004.543.012.176.008.41-.066.641.488.242.578.82 2 .891 2.145.074.145.121.313.023.504-.094.191-.141.313-.281.477-.141.164-.297.367-.426.492-.141.141-.289.293-.125.574.164.281.73 1.203 1.566 1.949 1.078.961 1.984 1.258 2.266 1.398.281.141.445.117.609-.07.164-.191.703-.82.891-1.102.188-.281.375-.234.633-.141.258.094 1.641.773 1.922.914.281.141.469.211.539.328.07.117.07.68-.172 1.359z" />
            </svg>
        </a>
    </div>
</div>
