@extends('layouts.app')

@section('title', $kuliner->nama_kuliner)
@section('description', Str::limit(strip_tags($kuliner->deskripsi), 160))

@section('content')
    @php
        $menghangatkan = $kuliner->kategori_suhu === \App\Models\Kuliner::SUHU_MENGHANGATKAN;

        $isSegalaSuasana = $kuliner->kategori_suhu === \App\Models\Kuliner::SUHU_SEGALA_SUASANA;

        /*
         * Foto untuk slider: hanya foto milik kuliner ini (sampul + album
         * yang diunggah lewat admin). Foto galeri umum sengaja tidak ikut
         * digabung karena tidak punya relasi ke kuliner tertentu.
         * Kalau hanya ada satu, komponen merender gambar tunggal tanpa panah.
         */
        $fotoSlider = collect($kuliner->semuaFoto())
            ->map(fn($src) => ['src' => $src, 'alt' => $kuliner->nama_kuliner])
            ->unique('src')
            ->values()
            ->all();

        // Peta: dari link/koordinat bila ada, fallback ke alamat teks.
        $petaUrl = App\Support\MapEmbed::toEmbedUrl($kuliner->alamat_lengkap);
    @endphp

    <x-public.page-hero :title="$kuliner->nama_kuliner" :breadcrumb="[
        'Kuliner' => route('public.kuliner'),
        Str::limit($kuliner->nama_kuliner, 40) => null,
    ]" />

    <section class="mx-auto max-w-[1400px] px-4 py-12 sm:px-6">
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('public.kuliner') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 font-display text-sm font-semibold text-brand-700 shadow-sm transition hover:border-brand-300 hover:bg-brand-50">
                <i class="fas fa-arrow-left text-xs"></i>
                Kembali ke daftar kuliner
            </a>

            <x-public.share-buttons :title="$kuliner->nama_kuliner" />
        </div>

        <div class="grid gap-10 lg:grid-cols-5">
            {{-- Kolom kiri: foto + info ringkas --}}
            <div class="space-y-5 lg:col-span-2">
                <x-public.image-slider :images="$fotoSlider" icon="fa-utensils" tone="amber" ratio="aspect-[4/3]"
                    class="shadow-[0_4px_20px_rgba(15,23,42,0.10)]" />

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[0_2px_16px_rgba(15,23,42,0.05)]">
                        <p
                            class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wide text-slate-400">
                            <i class="fas fa-location-dot text-brand-500"></i>
                            Lokasi
                        </p>
                        <p class="mt-2 text-sm leading-relaxed text-slate-700">
                            {{ $kuliner->alamat_lengkap ?? 'Data lokasi belum tersedia.' }}
                        </p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[0_2px_16px_rgba(15,23,42,0.05)]">
                        <p
                            class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wide text-slate-400">
                            <i class="fas fa-clock text-brand-500"></i>
                            Jam Buka
                        </p>
                        <p class="mt-2 text-sm text-slate-700">
                            {{ $kuliner->jam_operasional ?? 'Belum ada data jam operasional.' }}
                        </p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[0_2px_16px_rgba(15,23,42,0.05)]">
                        <p
                            class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wide text-slate-400">
                            <i class="fas fa-phone text-brand-500"></i>
                            Kontak
                        </p>
                        @if ($kuliner->kontak)
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $kuliner->kontak) }}"
                                class="mt-2 inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 transition hover:text-brand-800">
                                {{ $kuliner->kontak }}
                                <i class="fas fa-arrow-up-right-from-square text-[10px]"></i>
                            </a>
                        @else
                            <p class="mt-2 text-sm text-slate-700">Belum ada data kontak.</p>
                        @endif
                    </div>

                    @if ($kuliner->ramah_anak)
                        <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
                            <span
                                class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-white text-emerald-600 shadow-sm">
                                <i class="fas fa-child text-sm"></i>
                            </span>
                            <div>
                                <p class="font-display text-sm font-bold text-emerald-900">Ramah Keluarga & Anak</p>
                                <p class="mt-1 text-xs leading-relaxed text-emerald-800">
                                    Tempat ini cocok untuk dikunjungi bersama keluarga dan anak-anak.
                                </p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Peta: iframe embed resmi Google Maps, tanpa API key. --}}
                @if ($petaUrl)
                    <div
                        class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_2px_16px_rgba(15,23,42,0.06)]">
                        <iframe src="{{ $petaUrl }}" title="Peta lokasi {{ $kuliner->nama_kuliner }}"
                            class="h-72 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen></iframe>
                    </div>
                @elseif ($kuliner->alamat_lengkap)
                    <div
                        class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_2px_16px_rgba(15,23,42,0.06)]">
                        <div class="grid h-52 place-items-center bg-gradient-to-br from-slate-100 to-slate-200">
                            <i class="fas fa-map-location-dot text-4xl text-slate-300"></i>
                        </div>

                        <a href="https://maps.google.com/?q={{ urlencode($kuliner->alamat_lengkap) }}" target="_blank"
                            rel="noopener"
                            class="absolute bottom-4 left-1/2 inline-flex -translate-x-1/2 items-center gap-2 whitespace-nowrap rounded-xl bg-brand-600 px-5 py-2.5 font-display text-sm font-semibold text-white shadow-lg transition hover:bg-brand-700">
                            <i class="fas fa-location-dot text-xs"></i>
                            Buka Maps
                        </a>
                    </div>
                @endif

                @if ($kuliner->kategori_suhu)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[0_2px_16px_rgba(15,23,42,0.05)]">
                        <p
                            class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wide text-slate-400">
                            <i class="fas fa-temperature-half text-brand-500"></i>
                            Kategori Suhu
                        </p>

                        <div class="mt-3 flex items-start gap-3">
                            <span @class([
                                'grid h-9 w-9 shrink-0 place-items-center rounded-lg text-sm',
                                'bg-rose-50 text-rose-500' => $menghangatkan,
                                'bg-sky-50 text-sky-500' => !$menghangatkan && !$isSegalaSuasana,
                                'bg-slate-100 text-slate-500' => $isSegalaSuasana,
                            ])>
                                <i @class([
                                    'fas fa-fire' => $menghangatkan,
                                    'fas fa-snowflake' => !$menghangatkan && !$isSegalaSuasana,
                                    'fas fa-compass' => $isSegalaSuasana,
                                ])></i>
                            </span>

                            <div>
                                <p class="font-display text-sm font-bold text-slate-900">{{ $kuliner->kategori_suhu }}</p>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                    @if ($menghangatkan)
                                        Cocok saat cuaca dingin atau ketika dibutuhkan.
                                    @elseif ($isSegalaSuasana)
                                        Cocok untuk suasana apa pun (kategori umum).
                                    @else
                                        Cocok saat cuaca panas atau ketika dibutuhkan.
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Kolom kanan: statistik, harga, deskripsi, galeri --}}
            <div class="lg:col-span-3">
                {{-- Statistik --}}
                <div class="mb-6 flex flex-wrap items-center gap-2.5 border-b border-slate-200 pb-6">
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                        <i class="fas fa-eye text-brand-500"></i>
                        {{ number_format($kuliner->visitor_count, 0, ',', '.') }} kali dibaca
                    </span>

                    @if ($kuliner->kategori_suhu)
                        <span @class([
                            'inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-semibold',
                            'bg-rose-50 text-rose-700' => $menghangatkan,
                            'bg-sky-50 text-sky-700' => !$menghangatkan && !$isSegalaSuasana,
                            'bg-slate-100 text-slate-600' => $isSegalaSuasana,
                        ])>
                            <i @class([
                                'fas fa-fire' => $menghangatkan,
                                'fas fa-snowflake' => !$menghangatkan && !$isSegalaSuasana,
                                'fas fa-compass' => $isSegalaSuasana,
                                'text-[10px]',
                            ])></i>
                            {{ $kuliner->kategori_suhu }}
                        </span>
                    @endif

                    @if ($kuliner->ramah_anak)
                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                            <i class="fas fa-child text-[10px]"></i>
                            Family & Kids
                        </span>
                    @endif
                </div>

                {{-- Harga --}}
                @if ($kuliner->hargaTampilan())
                    <div
                        class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-brand-100 bg-gradient-to-br from-navy-800 to-brand-700 px-6 py-5 text-white shadow-[0_8px_24px_rgba(26,42,108,0.18)]">
                        <div>
                            <p class="text-[11px] uppercase tracking-widest text-white/60">
                                {{ $kuliner->adaHargaRange() ? 'Kisaran Harga' : 'Harga' }}
                            </p>
                            <p class="mt-1 font-display text-2xl font-extrabold">
                                {{ $kuliner->hargaTampilan() }}
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <p class="max-w-xs text-xs leading-relaxed text-white/70">
                                Harga dapat berubah sewaktu-waktu. Pastikan konfirmasi ke tempat sebelum datang.
                            </p>
                            <span
                                class="hidden h-10 w-10 shrink-0 place-items-center rounded-full bg-white/10 text-sm text-white sm:grid">
                                <i class="fas fa-money-bill-wave"></i>
                            </span>
                        </div>
                    </div>
                @endif

                {{-- Deskripsi --}}
                <div
                    class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_2px_16px_rgba(15,23,42,0.05)] sm:p-8">
                    <h2 class="flex items-center gap-3 font-display text-2xl font-extrabold text-slate-900">
                        <span
                            class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-brand-50 text-sm text-brand-600">
                            <i class="fas fa-circle-info"></i>
                        </span>
                        Tentang {{ $kuliner->nama_kuliner }}
                    </h2>

                    <div class="mt-4 text-[1.02rem] leading-[1.9] text-slate-700">
                        {!! nl2br(e($kuliner->deskripsi)) !!}
                    </div>
                </div>

                {{-- Galeri: semua foto yang diunggah admin, ditampilkan sekaligus. --}}
                @if (count($fotoSlider) > 1)
                    <div class="mt-10">
                        <h2 class="flex items-center gap-2 font-display text-xl font-extrabold text-slate-900">
                            <i class="fas fa-images text-base text-brand-600"></i>
                            Galeri Foto
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">{{ count($fotoSlider) }} foto tersedia.</p>

                        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4">
                            @foreach ($fotoSlider as $foto)
                                @php
                                    $fotoUrl = App\Support\Media::url($foto['src'] ?? null);
                                @endphp

                                @if ($fotoUrl)
                                    <figure class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                                        <img src="{{ $fotoUrl }}" alt="{{ $foto['alt'] ?? $kuliner->nama_kuliner }}"
                                            loading="lazy" decoding="async"
                                            class="aspect-[4/3] w-full object-cover transition duration-500 hover:scale-105">
                                    </figure>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Kuliner terkait --}}
        @php
            $terkait = \App\Models\Kuliner::aktif()
                ->where('id_kuliner', '!=', $kuliner->id_kuliner)
                ->inRandomOrder()
                ->take(3)
                ->get();
        @endphp

        @if ($terkait->isNotEmpty())
            <div class="mt-16">
                <h2 class="flex items-center gap-2 font-display text-xl font-extrabold text-slate-900">
                    <i class="fas fa-utensils text-base text-brand-600"></i>
                    Kuliner Terkait Lainnya
                </h2>

                <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($terkait as $item)
                        <a href="{{ route('public.kuliner.show', $item) }}"
                            class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_2px_16px_rgba(15,23,42,0.06)] transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-[0_12px_32px_rgba(26,42,108,0.14)]">
                            <div class="overflow-hidden">
                                <x-public.media :src="$item->foto" :alt="$item->nama_kuliner" icon="fa-utensils" tone="amber"
                                    ratio="h-44" class="transition duration-500 group-hover:scale-105" />
                            </div>

                            <div class="p-5">
                                @if ($item->kategori_suhu)
                                    <span
                                        class="inline-flex rounded-full bg-brand-50 px-2.5 py-1 text-[11px] font-semibold text-brand-700">
                                        {{ $item->kategori_suhu }}
                                    </span>
                                @endif

                                <p class="mt-3 font-display text-base font-extrabold text-slate-900">
                                    {{ $item->nama_kuliner }}</p>

                                <p class="mt-2 flex items-center gap-1.5 text-xs text-slate-500">
                                    <i class="fas fa-location-dot text-brand-500"></i>
                                    {{ Str::limit($item->alamat_lengkap ?? 'Bandung', 45) }}
                                </p>
                                <p class="mt-1 flex items-center gap-1.5 text-xs text-slate-500">
                                    <i class="far fa-clock text-brand-500"></i>
                                    {{ $item->jam_operasional ?? '-' }}
                                </p>

                                @if ($item->hargaTampilan())
                                    <p class="mt-3 font-display text-sm font-bold text-brand-700">
                                        {{ $item->hargaTampilan() }}</p>
                                @endif

                                <span
                                    class="mt-4 inline-flex items-center gap-1.5 font-display text-xs font-bold text-brand-700">
                                    Selengkapnya <i class="fas fa-arrow-right text-[10px] transition"></i>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
