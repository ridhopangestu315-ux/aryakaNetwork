@php
    $contact = $siteConfig['contact'] ?? [];
    $waCs = $contact['waCs'] ?? '6285772299332';
    $waCsDisplay = $contact['waCsDisplay'] ?? $waCs;
    $waDaftar = $contact['waDaftar'] ?? '6281298130365';
    $waDaftarDisplay = $contact['waDaftarDisplay'] ?? $waDaftar;
    $email = $contact['email'] ?? 'aryakalintasmedia@gmail.com';
    $alamat = $contact['alamat'] ?? 'Jln. Nanas, RT.03/RW.03, Tegalrejo, Semen, Kec. Gandusari, Kabupaten Blitar, Jawa Timur 66187';
    $mapsUrl = $contact['mapsUrl'] ?? 'https://www.google.com/maps/search/?api=1&query=Jln.+Nanas,+RT.03/RW.03,+Tegalrejo,+Semen,+Kec.+Gandusari,+Kabupaten+Blitar,+Jawa+Timur+66187';
    $jamLayanan = $contact['jamLayanan'] ?? '08.00 - 17.00 WIB';
@endphp

<footer class="bg-navy-dark text-white py-7 md:py-14 px-4 sm:px-6 border-t border-white/10">
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 max-md:text-center md:grid-cols-3 gap-5 md:gap-10 items-start">
            {{-- Kolom 1: Identitas Perusahaan --}}
            <div class="min-w-0 space-y-2 md:space-y-3">
                <img
                    src="{{ asset('images/brand/aryaka-logo-white.png') }}"
                    alt="Logo PT ARYAKA LINTAS MEDIA"
                    width="1201"
                    height="466"
                    class="block max-md:mx-auto h-auto w-48 md:w-64 max-w-full mix-blend-screen"
                />
                <p class="text-sm text-slate-300 leading-relaxed max-w-sm max-md:mx-auto max-md:text-pretty">
                    Penyedia layanan internet fiber dan konektivitas cepat, stabil, dan terjangkau untuk
                    rumah maupun bisnis.
                </p>
            </div>

            {{-- Kolom 2: Alamat Kantor Pusat --}}
            <div class="min-w-0 max-md:border-t max-md:border-white/10 max-md:pt-5 space-y-2 md:space-y-3 text-sm text-slate-200">
                <p class="font-bold text-white uppercase tracking-wider text-xs">
                    Alamat Kantor Pusat
                </p>
                <div class="flex max-md:mx-auto max-md:max-w-sm max-md:flex-col max-md:items-center max-md:gap-1 md:items-start md:gap-2.5">
                    <svg class="w-4 h-4 text-blue-300 shrink-0 md:mt-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                    <p class="leading-relaxed text-slate-300">{{ $alamat }}</p>
                </div>
                <div class="pt-1">
                    <a
                        href="{{ $mapsUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex max-w-full items-center gap-2 bg-white text-navy font-bold text-xs px-4 py-2.5 rounded-xl hover:bg-slate-100 transition shadow-xs"
                    >
                        <span>Buka Google Maps Lokasi Kami</span>
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/></svg>
                    </a>
                </div>
            </div>

            {{-- Kolom 3: Kontak & Operasional --}}
            <div class="min-w-0 max-md:border-t max-md:border-white/10 max-md:pt-5 max-md:grid max-md:grid-cols-[minmax(0,max-content)] max-md:justify-center space-y-2 md:space-y-2.5 text-sm text-slate-200">
                <p class="font-bold text-white uppercase tracking-wider text-xs md:mb-3">
                    Kontak &amp; Operasional
                </p>
                <p class="flex text-left items-start md:items-center gap-2.5 text-slate-300">
                    <svg class="w-4 h-4 max-md:mt-0.5 text-blue-300 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <span>
                        WA CS:
                        <a href="https://wa.me/{{ $waCs }}" target="_blank" rel="noopener noreferrer"
                           class="text-white font-semibold underline decoration-white/40 hover:decoration-white hover:text-blue-200 transition">
                            {{ $waCsDisplay }}
                        </a>
                    </span>
                </p>
                <p class="flex text-left items-start md:items-center gap-2.5 text-slate-300">
                    <svg class="w-4 h-4 max-md:mt-0.5 text-blue-300 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <span>
                        WA Pendaftaran:
                        <a href="https://wa.me/{{ $waDaftar }}" target="_blank" rel="noopener noreferrer"
                           class="text-white font-semibold underline decoration-white/40 hover:decoration-white hover:text-blue-200 transition">
                            {{ $waDaftarDisplay }}
                        </a>
                    </span>
                </p>
                <p class="flex text-left items-start md:items-center gap-2.5 text-slate-300">
                    <svg class="w-4 h-4 max-md:mt-0.5 text-blue-300 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    <span>
                        Email:
                        <a href="mailto:{{ $email }}"
                           class="text-white font-semibold underline decoration-white/40 hover:decoration-white hover:text-blue-200 transition [overflow-wrap:anywhere]">
                            {{ $email }}
                        </a>
                    </span>
                </p>
                <p class="flex text-left items-start md:items-center gap-2.5 text-blue-200 font-semibold pt-1">
                    <svg class="w-4 h-4 max-md:mt-0.5 text-blue-300 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span>Jam Operasional: {{ $jamLayanan }}</span>
                </p>
            </div>
        </div>

        <x-floating-widgets />

        <div class="mt-5 pt-4 md:mt-10 md:pt-6 border-t border-white/10 text-center text-xs text-slate-400">
            © {{ date('Y') }} aryaka network — PT ARYAKA LINTAS MEDIA. Semua hak cipta dilindungi.
        </div>
    </div>
</footer>
