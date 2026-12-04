<div class="space-y-6">
    {{-- Tentang Kami & Services --}}
    <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-extrabold text-navy dark:text-white">Edit Tentang Kami &amp; Services</h2>
        <form method="POST" action="{{ route('admin.website.about-services') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">Judul Tentang Kami</label>
                <input type="text" name="about_judul" value="{{ $siteConfig['about']['judul'] ?? '' }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100" />
            </div>
            <div>
                <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">Isi Tentang Kami</label>
                <textarea name="about_isi" rows="3" required
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100">{{ $siteConfig['about']['isi'] ?? '' }}</textarea>
            </div>
            <div class="space-y-2">
                <p class="text-xs font-bold text-navy dark:text-slate-200">Daftar Layanan (Services)</p>
                @foreach($services as $idx => $s)
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-navy-dark border border-slate-200 dark:border-slate-700 grid grid-cols-1 sm:grid-cols-4 gap-2 items-center">
                        <input type="hidden" name="services[{{ $idx }}][id]" value="{{ $s->id }}" />
                        <input type="text" name="services[{{ $idx }}][title]" value="{{ $s->title }}" required
                               class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs font-bold text-navy dark:text-slate-100" />
                        <input type="text" name="services[{{ $idx }}][desc]" value="{{ $s->desc }}" required
                               class="sm:col-span-2 px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs text-navy dark:text-slate-100" />
                        <button type="submit" form="delete-service-{{ $s->id }}"
                                class="px-2.5 py-1.5 rounded-lg border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 text-xs font-bold hover:bg-red-50 cursor-pointer w-fit">
                            Hapus
                        </button>
                    </div>
                @endforeach
            </div>
            <button type="submit" class="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2 rounded-xl cursor-pointer">
                Simpan Tentang Kami &amp; Services
            </button>
        </form>

        @foreach($services as $s)
            <form id="delete-service-{{ $s->id }}" method="POST" action="{{ route('admin.website.services.destroy', $s) }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach

        <form method="POST" action="{{ route('admin.website.services.store') }}" class="pt-3 border-t border-slate-200 dark:border-slate-700 space-y-2">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                <input type="text" name="title" required placeholder="Judul Layanan Baru" class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-xs text-navy dark:text-slate-100" />
                <input type="text" name="desc" required placeholder="Deskripsi Layanan Baru" class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-xs text-navy dark:text-slate-100 sm:col-span-2" />
            </div>
            <button type="submit" class="inline-flex items-center gap-1 px-4 py-2 rounded-xl border border-brand-blue text-brand-blue dark:text-blue-400 text-xs font-bold hover:bg-brand-blue hover:text-white cursor-pointer">
                + Tambah Layanan
            </button>
        </form>
    </div>

    {{-- Paket & Harga --}}
    <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-extrabold text-navy dark:text-white">Edit Paket &amp; Harga</h2>
        <form method="POST" action="{{ route('admin.website.packages.update') }}" class="space-y-3">
            @csrf
            @method('PUT')
            @foreach($pakets as $idx => $pk)
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-navy-dark border border-slate-200 dark:border-slate-700 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2 items-center">
                    <input type="hidden" name="pakets[{{ $idx }}][id]" value="{{ $pk->id }}" />
                    <input type="text" name="pakets[{{ $idx }}][name]" value="{{ $pk->name }}" required class="px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs font-bold text-navy dark:text-slate-100" />
                    <input type="text" name="pakets[{{ $idx }}][speed]" value="{{ $pk->speed }}" required class="px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs text-navy dark:text-slate-100" />
                    <input type="text" name="pakets[{{ $idx }}][price]" value="{{ $pk->price }}" required class="px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs font-bold text-brand-blue dark:text-blue-400" />
                    <input type="text" name="pakets[{{ $idx }}][desc]" value="{{ $pk->desc }}" class="px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs text-navy dark:text-slate-100" />
                    <input type="text" name="pakets[{{ $idx }}][alat]" value="{{ $pk->alat }}" class="px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs text-navy dark:text-slate-100" />
                    <button type="submit" form="delete-paket-{{ $pk->id }}" class="px-2.5 py-1.5 rounded-lg border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 text-xs font-bold hover:bg-red-50 cursor-pointer">
                        Hapus
                    </button>
                </div>
            @endforeach
            <button type="submit" class="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2 rounded-xl cursor-pointer">
                Simpan Perubahan Paket
            </button>
        </form>

        @foreach($pakets as $pk)
            <form id="delete-paket-{{ $pk->id }}" method="POST" action="{{ route('admin.website.packages.destroy', $pk) }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach

        <form method="POST" action="{{ route('admin.website.packages.store') }}" class="p-4 rounded-xl bg-slate-50 dark:bg-navy-dark border border-slate-200 dark:border-slate-700 space-y-3">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2">
                <input type="text" name="name" required placeholder="Nama (misal PAKET LITE)" class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs text-navy dark:text-slate-100" />
                <input type="text" name="speed" placeholder="Kecepatan (Up to 15 Mbps)" class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs text-navy dark:text-slate-100" />
                <input type="text" name="price" placeholder="Harga (Rp 150 Ribu / Bulan)" class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs text-navy dark:text-slate-100" />
                <input type="text" name="desc" placeholder="Deskripsi Paket" class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs text-navy dark:text-slate-100" />
                <input type="text" name="alat" value="GRATIS Pinjam Modem Fiber / ONT + Router WiFi selama berlangganan." placeholder="Alat Dipinjamkan" class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs text-navy dark:text-slate-100" />
            </div>
            <button type="submit" class="px-4 py-2 rounded-xl border border-brand-blue text-brand-blue dark:text-blue-400 text-xs font-bold hover:bg-brand-blue hover:text-white cursor-pointer">
                + Tambah Paket
            </button>
        </form>
    </div>

    {{-- Area Coverage --}}
    <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-extrabold text-navy dark:text-white">Edit Area Coverage</h2>
        <div class="flex flex-wrap gap-2">
            @foreach($areas as $ar)
                <form method="POST" action="{{ route('admin.website.areas.destroy', $ar) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-navy-dark border border-slate-200 dark:border-slate-700 text-xs font-bold text-navy dark:text-slate-100">
                    @csrf
                    @method('DELETE')
                    <span>{{ $ar->name }}</span>
                    <button type="submit" class="text-red-600 dark:text-red-400 font-extrabold cursor-pointer">✕</button>
                </form>
            @endforeach
        </div>
        <form method="POST" action="{{ route('admin.website.areas.store') }}" class="flex gap-2 max-w-md">
            @csrf
            <input type="text" name="name" required placeholder="Nama area baru" class="flex-1 px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-xs sm:text-sm text-navy dark:text-slate-100" />
            <button type="submit" class="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs font-bold px-4 py-2 rounded-xl cursor-pointer">
                + Tambah Area
            </button>
        </form>
    </div>

    {{-- Portfolio --}}
    <div class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-extrabold text-navy dark:text-white">Edit Portfolio (Tambah Foto, Ganti Judul, Hapus Foto)</h2>
        <form method="POST" action="{{ route('admin.website.portfolios.update') }}" class="space-y-3">
            @csrf
            @method('PUT')
            @foreach($portfolios as $idx => $p)
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-navy-dark border border-slate-200 dark:border-slate-700 space-y-2">
                    <input type="hidden" name="portfolios[{{ $idx }}][id]" value="{{ $p->id }}" />
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <input type="text" name="portfolios[{{ $idx }}][tag]" value="{{ $p->tag }}" required class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs text-navy dark:text-slate-100" />
                        <input type="text" name="portfolios[{{ $idx }}][title]" value="{{ $p->title }}" required class="sm:col-span-2 px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs font-bold text-navy dark:text-slate-100" />
                    </div>
                    <input type="text" name="portfolios[{{ $idx }}][desc]" value="{{ $p->desc }}" required class="w-full px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy text-xs text-navy dark:text-slate-100" />
                </div>
            @endforeach
            <button type="submit" class="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl cursor-pointer">
                Simpan Perubahan Portfolio
            </button>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 border-t border-slate-200 dark:border-slate-700">
            @foreach($portfolios as $p)
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-navy-dark border border-slate-200 dark:border-slate-700 space-y-2">
                    <p class="text-xs font-bold text-navy dark:text-white">Foto: {{ $p->title }}</p>
                    <form method="POST" action="{{ route('admin.website.portfolios.photo', $p) }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">
                        @csrf
                        <input type="file" name="photo" accept="image/*" required class="text-xs text-slate-600 dark:text-slate-300" />
                        <button type="submit" class="px-3 py-1 rounded-lg bg-navy dark:bg-brand-blue text-white text-xs font-bold cursor-pointer">Upload</button>
                    </form>
                    @if($p->photo_url)
                        <div class="flex items-center gap-3">
                            <img src="{{ $p->photo_url }}" alt="{{ $p->title }}" class="w-16 h-12 object-cover rounded-lg border border-slate-300" />
                            <form method="POST" action="{{ route('admin.website.portfolios.photo.delete', $p) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 rounded-lg border border-red-200 text-red-600 text-xs font-bold cursor-pointer">Hapus Foto</button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Kontak & Footer --}}
    <form method="POST" action="{{ route('admin.website.contact') }}" class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
        @csrf
        @method('PUT')
        <h2 class="text-lg font-extrabold text-navy dark:text-white">Edit Kontak &amp; Footer</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">WA Pendaftaran (format angka 628...)</label>
                <input type="text" name="waDaftar" value="{{ $siteConfig['contact']['waDaftar'] ?? '' }}" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100" />
            </div>
            <div>
                <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">WA CS (format angka 628...)</label>
                <input type="text" name="waCs" value="{{ $siteConfig['contact']['waCs'] ?? '' }}" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100" />
            </div>
            <div>
                <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">Email</label>
                <input type="email" name="email" value="{{ $siteConfig['contact']['email'] ?? '' }}" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100" />
            </div>
            <div>
                <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">Jam Layanan</label>
                <input type="text" name="jamLayanan" value="{{ $siteConfig['contact']['jamLayanan'] ?? '' }}" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100" />
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">Alamat Kantor</label>
                <input type="text" name="alamat" value="{{ $siteConfig['contact']['alamat'] ?? '' }}" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100" />
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">Link Maps Kantor</label>
                <input type="url" name="mapsUrl" value="{{ $siteConfig['contact']['mapsUrl'] ?? '' }}" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100" />
            </div>
        </div>
        <button type="submit" class="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl cursor-pointer">
            Simpan Kontak &amp; Footer
        </button>
    </form>

    {{-- CS AI Settings --}}
    <form method="POST" action="{{ route('admin.website.ai') }}" class="bg-white dark:bg-navy border border-slate-200 dark:border-slate-700 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
        @csrf
        @method('PUT')
        <h2 class="text-lg font-extrabold text-navy dark:text-white">Edit Jawaban Otomatis CS AI</h2>
        <div>
            <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">Profil &amp; Aturan CS AI</label>
            <textarea name="systemPrompt" rows="3" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-sm text-navy dark:text-slate-100">{{ $aiSettings['systemPrompt'] ?? '' }}</textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">Jawaban Paket</label>
                <textarea name="ansPaket" rows="2" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-xs sm:text-sm text-navy dark:text-slate-100">{{ $aiSettings['ansPaket'] ?? '' }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">Jawaban Harga</label>
                <textarea name="ansHarga" rows="2" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-xs sm:text-sm text-navy dark:text-slate-100">{{ $aiSettings['ansHarga'] ?? '' }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">Jawaban Coverage / Area</label>
                <textarea name="ansCoverage" rows="2" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-xs sm:text-sm text-navy dark:text-slate-100">{{ $aiSettings['ansCoverage'] ?? '' }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">Jawaban Cara Daftar</label>
                <textarea name="ansDaftar" rows="2" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-xs sm:text-sm text-navy dark:text-slate-100">{{ $aiSettings['ansDaftar'] ?? '' }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-navy dark:text-slate-200 mb-1">Jawaban Alat Dipinjamkan</label>
                <textarea name="ansAlat" rows="2" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-navy-dark text-xs sm:text-sm text-navy dark:text-slate-100">{{ $aiSettings['ansAlat'] ?? '' }}</textarea>
            </div>
        </div>
        <button type="submit" class="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl transition cursor-pointer">
            Simpan Pengaturan CS AI
        </button>
    </form>
</div>
