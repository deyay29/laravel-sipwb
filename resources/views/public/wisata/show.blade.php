@extends('layouts.app')

@section('title', $wisata->nama_wisata)
@section('description', Str::limit(strip_tags($wisata->deskripsi), 160))
@section('og-image', App\Support\Media::url($wisata->gambar) ?: asset('images/beranda.png'))

@section('jsonld')
@php
    $gambarWisata = App\Support\Media::url($wisata->gambar) ?: asset('images/beranda.png');
    $schemaWisata = [
        '@context' => 'https://schema.org',
        '@type' => 'TouristAttraction',
        'name' => $wisata->nama_wisata,
        'description' => Str::limit(strip_tags($wisata->deskripsi), 160),
        'url' => route('public.wisata.show', $wisata),
        'image' => [$gambarWisata],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $wisata->lokasi,
            'addressLocality' => 'Bandung',
            'addressRegion' => 'Jawa Barat',
            'addressCountry' => 'ID',
        ],
    ];
@endphp
<script type="application/ld+json">
    @json($schemaWisata, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)
</script>
@endsection

@section('content')
    @php
        $fotoSlider = collect($wisata->semuaFoto())
            ->map(fn($src) => ['src' => $src, 'alt' => $wisata->nama_wisata])
            ->unique('src')
            ->values()
            ->all();
        $petaUrl = App\Support\MapEmbed::toEmbedUrl($wisata->lokasi);
    @endphp

    <x-public.page-hero :title="$wisata->nama_wisata" :breadcrumb="[
        'Wisata' => route('public.wisata'),
        Str::limit($wisata->nama_wisata, 40) => null,
    ]" />

    <section class="mx-auto max-w-[1400px] px-4 py-12 sm:px-6">
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('public.wisata') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 font-display text-sm font-semibold text-brand-700 shadow-sm transition hover:border-brand-300 hover:bg-brand-50">
                <i class="fas fa-arrow-left text-xs"></i>
                Kembali ke daftar wisata
            </a>

            <x-public.share-buttons :title="$wisata->nama_wisata" />
        </div>

        <div class="grid gap-10 lg:grid-cols-5">
            {{-- Kolom kiri: gambar + info ringkas --}}
            <div class="space-y-5 lg:col-span-2">
                {{-- Slider foto: otomatis jadi navigasi panah bila gambarnya banyak --}}
                <x-public.image-slider :images="$fotoSlider" icon="fa-mountain-sun" tone="emerald" ratio="aspect-[4/3]"
                    class="shadow-[0_4px_20px_rgba(15,23,42,0.10)]" />

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[0_2px_16px_rgba(15,23,42,0.05)]">
                        <p
                            class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wide text-slate-400">
                            <i class="fas fa-location-dot text-brand-500"></i>
                            Lokasi
                        </p>
                        <p class="mt-2 text-sm leading-relaxed text-slate-700">
                            {{ $wisata->lokasi ?? 'Data lokasi belum tersedia.' }}
                        </p>
                    </div>

                    {{-- Peta: iframe embed resmi Google Maps, tanpa API key. --}}
                    @if ($petaUrl)
                        <div
                            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_2px_16px_rgba(15,23,42,0.06)]">
                            <iframe src="{{ $petaUrl }}" title="Peta lokasi {{ $wisata->nama_wisata }}"
                                class="h-72 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen></iframe>
                        </div>
                    @endif

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[0_2px_16px_rgba(15,23,42,0.05)]">
                        <p
                            class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wide text-slate-400">
                            <i class="fas fa-ticket text-brand-500"></i>
                            Harga Tiket
                        </p>

                        @if ($wisata->harga_tiket)
                            <p class="mt-2 font-display text-2xl font-extrabold text-navy-800">
                                Rp{{ number_format($wisata->harga_tiket, 0, ',', '.') }}
                            </p>
                        @else
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Gratis atau hubungi pengelola untuk informasi harga tiket.
                            </p>
                        @endif
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[0_2px_16px_rgba(15,23,42,0.05)]">
                        <p
                            class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wide text-slate-400">
                            <i class="fas fa-clock text-brand-500"></i>
                            Jam Operasional
                        </p>
                        <p class="mt-2 text-sm text-slate-700">
                            {{ $wisata->jam_operasional ?? 'Belum ada data jam operasional.' }}
                        </p>
                    </div>

                    @if ($wisata->kategori)
                        <div
                            class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[0_2px_16px_rgba(15,23,42,0.05)]">
                            <p
                                class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wide text-slate-400">
                                <i class="fas fa-tag text-brand-500"></i>
                                Kategori
                            </p>
                            <p class="mt-2 text-sm text-slate-700">{{ $wisata->kategori }}</p>
                        </div>
                    @endif
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[0_2px_16px_rgba(15,23,42,0.05)]">
                    <p
                        class="flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wide text-slate-400">
                        <i class="fas fa-calculator text-brand-500"></i>
                        Smart Budget
                    </p>
                    <p class="mt-2 text-sm leading-relaxed text-slate-700">
                        Lihat estimasi biaya untuk datang ke {{ $wisata->nama_wisata }}.
                    </p>
                    <a href="#smart-budget"
                        class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-full bg-navy-900 px-5 py-2.5 font-display text-sm font-semibold text-white transition hover:bg-navy-800">
                        Lihat Estimasi Biaya
                        <i class="fas fa-arrow-down text-xs"></i>
                    </a>
                </div>

                @if ($wisata->quiz_tersedia)
                    <div class="flex items-start gap-3 rounded-2xl border border-brand-200 bg-brand-50 p-5">
                        <i class="fas fa-circle-question mt-0.5 text-brand-600"></i>
                        <div>
                            <p class="font-display text-sm font-bold text-brand-900">Kuis tersedia</p>
                            <p class="mt-1 text-xs leading-relaxed text-brand-800">
                                Destinasi ini punya kuis interaktif untuk menguji wawasan pengunjung dan meraih sertifikat!
                            </p>
                            <a href="{{ route('public.wisata') }}#quiz"
                                class="mt-3 inline-flex items-center gap-1.5 font-display text-xs font-bold text-brand-700 hover:text-brand-800 transition">
                                <span>Mulai Kuis Wisata (+10 Poin / Soal)</span>
                                <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Kolom kanan: deskripsi --}}
            <div class="lg:col-span-3">
                <div
                    class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_2px_16px_rgba(15,23,42,0.05)] sm:p-8">
                    <h2 class="flex items-center gap-3 font-display text-2xl font-extrabold text-slate-900">
                        <span
                            class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-brand-50 text-sm text-brand-600">
                            <i class="fas fa-circle-info"></i>
                        </span>
                        Tentang {{ $wisata->nama_wisata }}
                    </h2>

                    <div class="mt-4 text-[1.02rem] leading-[1.9] text-slate-700">
                        {!! nl2br(e($wisata->deskripsi)) !!}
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
                                        <img src="{{ $fotoUrl }}" alt="{{ $foto['alt'] ?? $wisata->nama_wisata }}"
                                            loading="lazy" decoding="async"
                                            class="aspect-[4/3] w-full object-cover transition duration-500 hover:scale-105">
                                    </figure>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mt-10 grid gap-5 md:grid-cols-2">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6">
                        <h3 class="flex items-center gap-2 font-display text-base font-extrabold text-slate-900">
                            <i class="fas fa-circle-check text-brand-600"></i>
                            Fasilitas
                        </h3>
                        <ul class="mt-4 space-y-2 text-sm text-slate-600">
                            @foreach (['Area parkir', 'Taman dan ruang terbuka', 'Ruang pameran', 'Toilet', 'Pusat informasi', 'Spot foto'] as $fasilitas)
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check text-[10px] text-emerald-500"></i>
                                    {{ $fasilitas }}
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-brand-200 bg-brand-50 p-6">
                        <h3 class="flex items-center gap-2 font-display text-base font-extrabold text-brand-900">
                            <i class="fas fa-lightbulb text-brand-600"></i>
                            Tips Berkunjung
                        </h3>
                        <ul class="mt-4 list-inside list-disc space-y-2 text-sm text-brand-800">
                            @foreach (['Datang pada pagi atau siang hari agar lebih nyaman.', 'Gunakan pakaian yang nyaman karena ada area luar ruangan.', 'Perhatikan aturan area yang boleh dimasuki pengunjung.', 'Cek jadwal operasional museum sebelum datang.', 'Gunakan transportasi umum atau datang lebih awal.'] as $tip)
                                <li>{{ $tip }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- Wisata terkait --}}
        @php
            $terkait = \App\Models\Wisata::where('id_wisata', '!=', $wisata->id_wisata)
                ->inRandomOrder()
                ->take(3)
                ->get();
        @endphp

        @if ($terkait->isNotEmpty())
            <div class="mt-16">
                <h2 class="flex items-center gap-2 font-display text-xl font-extrabold text-slate-900">
                    <i class="fas fa-compass text-base text-brand-600"></i>
                    Wisata Terkait Lainnya
                </h2>

                <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($terkait as $item)
                        <a href="{{ route('public.wisata.show', $item) }}"
                            class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_2px_16px_rgba(15,23,42,0.06)] transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-[0_12px_32px_rgba(26,42,108,0.14)]">
                            <div class="overflow-hidden">
                                <x-public.media :src="$item->gambar" :alt="$item->nama_wisata" icon="fa-mountain-sun" tone="emerald"
                                    ratio="h-44" class="transition duration-500 group-hover:scale-105" />
                            </div>

                            <div class="p-5">
                                @if ($item->kategori)
                                    <span
                                        class="inline-flex rounded-full bg-brand-50 px-2.5 py-1 text-[11px] font-semibold text-brand-700">
                                        {{ $item->kategori }}
                                    </span>
                                @endif
                                <p class="mt-3 font-display text-base font-extrabold text-slate-900">
                                    {{ $item->nama_wisata }}</p>
                                <p class="mt-2 flex items-center gap-1.5 text-xs text-slate-500">
                                    <i class="fas fa-location-dot text-brand-500"></i>
                                    {{ Str::limit($item->lokasi ?? 'Bandung', 50) }}
                                </p>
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

        {{-- Smart Budget --}}
        <div class="mt-16">
            <x-public.smart-budget-section :pakets="$pakets ?? []" />
        </div>
    </section>
@endsection
