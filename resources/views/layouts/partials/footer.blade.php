{{--
    Footer publik.

    Dipakai layouts/app (halaman publik), sehingga halaman admin dan login
    tidak terpengaruh. Di mobile footer tetap tampil dengan padding bawah
    ekstra supaya tidak tertutup bottom navbar.

    CATATAN: id="kontak" bisa dipakai sebagai anchor dari halaman mana pun.
--}}
<footer id="kontak" class="mt-16 scroll-mt-20 bg-navy-900 text-slate-300 lg:scroll-mt-24">
    <div class="h-1 w-full bg-gradient-to-r from-brand-600 via-brand-400 to-accent-400"></div>

    <div class="mx-auto max-w-[1400px] px-5 pb-28 pt-12 sm:px-6 lg:px-8 lg:pb-10 lg:pt-16">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
            {{-- Identitas --}}
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center transition hover:opacity-90">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="Bandung Info Center"
                         class="h-11 w-auto sm:h-12">
                </a>

                <p class="mt-4 max-w-xs text-sm leading-relaxed text-slate-400">
                    Sistem Layanan Informasi Publik Kota Bandung. Menyajikan informasi wisata, kuliner, berita, dan sejarah dalam satu tempat.
                </p>

                <div class="mt-5 flex flex-wrap gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs text-slate-300">
                        <i class="fas fa-location-dot text-[10px] text-brand-400"></i>
                        Bandung, Indonesia
                    </span>
                </div>
            </div>

            @php
                $jelajahi = [
                    ['label' => 'Wisata', 'route' => route('public.wisata'), 'icon' => 'fa-mountain-sun'],
                    ['label' => 'Kuliner', 'route' => route('public.kuliner'), 'icon' => 'fa-utensils'],
                    ['label' => 'Berita', 'route' => route('public.berita'), 'icon' => 'fa-newspaper'],
                    ['label' => 'Sejarah', 'route' => route('public.sejarah'), 'icon' => 'fa-landmark'],
                ];

                $layanan = [
                    ['label' => 'Galeri', 'route' => route('public.galeri'), 'icon' => 'fa-images'],
                    ['label' => 'Smart Budget', 'route' => route('public.smart-budget'), 'icon' => 'fa-wallet'],
                    ['label' => 'Kontak', 'route' => route('public.kontak'), 'icon' => 'fa-headset'],
                ];
            @endphp

            {{-- Jelajahi --}}
            <div>
                <h3 class="font-display text-sm font-bold uppercase tracking-wide text-white">Jelajahi</h3>

                <ul class="mt-4 space-y-2.5 text-sm">
                    @foreach ($jelajahi as $item)
                        <li>
                            <a href="{{ $item['route'] }}"
                               class="group inline-flex items-center gap-2 text-slate-400 transition hover:text-white">
                                <i class="fas {{ $item['icon'] }} text-xs text-brand-400"></i>
                                {{ $item['label'] }}
                                <i class="fas fa-arrow-right text-[9px] opacity-0 transition group-hover:translate-x-0.5 group-hover:opacity-100"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Layanan --}}
            <div>
                <h3 class="font-display text-sm font-bold uppercase tracking-wide text-white">Layanan</h3>

                <ul class="mt-4 space-y-2.5 text-sm">
                    @foreach ($layanan as $item)
                        <li>
                            <a href="{{ $item['route'] }}"
                               class="group inline-flex items-center gap-2 text-slate-400 transition hover:text-white">
                                <i class="fas {{ $item['icon'] }} text-xs text-brand-400"></i>
                                {{ $item['label'] }}
                                <i class="fas fa-arrow-right text-[9px] opacity-0 transition group-hover:translate-x-0.5 group-hover:opacity-100"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <h3 class="font-display text-sm font-bold uppercase tracking-wide text-white">Butuh Informasi?</h3>

                <p class="mt-4 text-sm leading-relaxed text-slate-400">
                    Punya pertanyaan, kritik, atau saran? Kami siap membantu melalui halaman kontak.
                </p>

                <a href="{{ route('public.kontak') }}"
                   class="mt-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2.5 font-display text-xs font-bold text-white transition hover:border-brand-400 hover:bg-brand-600">
                    Hubungi Kami
                    <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-center sm:flex-row sm:text-left">
            <p class="text-xs text-slate-500">
                &copy; {{ date('Y') }} Bandung Info Center. Seluruh hak cipta dilindungi.
            </p>
            <p class="text-xs text-slate-500">
                Dibangun untuk melayani informasi publik Kota Bandung.
            </p>
        </div>
    </div>
</footer>
