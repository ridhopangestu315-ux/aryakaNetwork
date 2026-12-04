@php
    $quickTemplates = [
        ['label' => 'Promo Terbaru', 'text' => 'Halo kak, promo terbaru aryaka network saat ini GRATIS Biaya Pemasangan dan GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan.'],
        ['label' => 'Jadwal Pemasangan', 'text' => 'Halo kak, jadwal pemasangan layanan aryaka network akan dikonfirmasi tim kami dalam 1x24 jam setelah verifikasi area & lokasi.'],
        ['label' => 'Teknisi OTW', 'text' => 'Halo kak, teknisi aryaka network sedang OTW menuju lokasi pemasangan/pengecekan. Mohon siapkan akses titik kabel & modem.'],
    ];
@endphp

<div x-data="{ question: '' }" class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-5 sm:p-6 shadow-sm space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="text-lg font-extrabold text-navy dark:text-white">Kelola Chat Pelanggan (CS AI &amp; WhatsApp)</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Balas chat langsung dari Admin, tandai status balasan, dan gunakan template pesan cepat.</p>
        </div>
        <form method="POST" action="{{ route('admin.chats.clear') }}" onsubmit="return confirm('Hapus seluruh riwayat chat?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-3.5 py-2 rounded-xl border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 text-xs font-bold hover:bg-red-50 transition cursor-pointer">
                Hapus Riwayat Chat
            </button>
        </form>
    </div>

    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-navy-dark border border-slate-200 dark:border-slate-700 space-y-3">
        <div class="flex flex-wrap gap-2 items-center">
            <span class="text-xs font-bold text-navy dark:text-white">Template Pesan Cepat:</span>
            @foreach($quickTemplates as $tpl)
                <button type="button" @click="question = @js($tpl['text'])"
                        class="px-3 py-1.5 rounded-lg bg-white dark:bg-navy border border-slate-300 dark:border-slate-600 text-xs font-semibold text-navy dark:text-slate-100 hover:border-brand-blue cursor-pointer">
                    {{ $tpl['label'] }}
                </button>
            @endforeach
        </div>

        <form method="POST" action="{{ route('admin.chats.store') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2.5">
            @csrf
            <select name="channel" class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs font-bold text-navy dark:text-slate-100">
                <option value="WhatsApp">WhatsApp</option>
                <option value="CS AI">CS AI</option>
            </select>
            <input type="text" name="sender" required placeholder="Nama / No WA Pelanggan"
                   class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs text-navy dark:text-slate-100" />
            <input type="text" name="question" x-model="question" required placeholder="Pesan / Pertanyaan Pelanggan"
                   class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs text-navy dark:text-slate-100" />
            <button type="submit" class="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs font-bold px-4 py-2 rounded-xl cursor-pointer">
                Catat Pesan Masuk
            </button>
        </form>
    </div>

    <div class="space-y-3">
        @forelse($chatLogs as $c)
            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-navy-dark border border-slate-200 dark:border-slate-700 space-y-2.5 text-xs sm:text-sm">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-navy dark:bg-brand-blue text-white text-[11px] font-bold">{{ $c->channel }}</span>
                        <span class="font-extrabold text-navy dark:text-white">{{ $c->sender }}</span>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">{{ $c->waktu }}</span>
                    </div>
                    <form method="POST" action="{{ route('admin.chats.toggle', $c) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="px-2.5 py-1 rounded-lg text-[11px] font-bold cursor-pointer {{ $c->replied ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300' }}">
                            {{ $c->replied ? 'Sudah Dibalas' : 'Belum Dibalas' }}
                        </button>
                    </form>
                </div>
                <p class="text-navy dark:text-slate-100"><strong>Pesan:</strong> {{ $c->question }}</p>
                @if($c->answer)
                    <p class="text-slate-600 dark:text-slate-300"><strong>Balasan Otomatis:</strong> {{ $c->answer }}</p>
                @endif
                @if($c->admin_reply)
                    <p class="text-brand-blue dark:text-blue-400 font-semibold"><strong>Balasan Admin:</strong> {{ $c->admin_reply }}</p>
                @endif
                <form method="POST" action="{{ route('admin.chats.reply', $c) }}" class="flex gap-2 pt-1">
                    @csrf
                    <input type="text" name="admin_reply" required placeholder="Tulis balasan Admin..."
                           class="flex-1 px-3 py-1.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs text-navy dark:text-slate-100" />
                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-brand-blue hover:bg-brand-blue-dark text-white text-xs font-bold cursor-pointer">
                        Kirim Balasan
                    </button>
                </form>
            </div>
        @empty
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">Belum ada riwayat chat pelanggan.</p>
        @endforelse
    </div>
</div>
