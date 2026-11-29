@extends('layouts.app')

@section('title', $berita->judul)
@section('description', Str::limit(strip_tags($berita->isi), 160))
@section('og-image', App\Support\Media::url($berita->gambar) ?: asset('images/beranda.png'))

@section('jsonld')
@php
    $gambarBerita = App\Support\Media::url($berita->gambar) ?: asset('images/beranda.png');
    $schemaBerita = [
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => $berita->judul,
        'description' => Str::limit(strip_tags($berita->isi), 160),
        'image' => [$gambarBerita],
        'datePublished' => ($berita->tanggal ?? $berita->created_at)->toAtomString(),
        'dateModified' => $berita->updated_at->toAtomString(),
        'author' => ['@type' => 'Organization', 'name' => 'Bandung Info Center'],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'Bandung Info Center',
            'logo' => ['@type' => 'ImageObject', 'url' => asset('images/logo.png')],
        ],
        'mainEntityOfPage' => route('public.berita.show', $berita),
    ];
@endphp
<script type="application/ld+json">
    @json($schemaBerita, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)
</script>
@endsection

@section('content')
    {{-- Hero --}}
    <x-public.page-hero :title="$berita->judul" :breadcrumb="[
        'Berita' => route('public.berita'),
        Str::limit($berita->judul, 40) => null,
    ]" />

    <section class="mx-auto max-w-[1400px] px-4 py-12 sm:px-6">
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('public.berita') }}"
                class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 font-display text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:border-brand-200 hover:text-brand-700 hover:shadow-md">
                <i class="fas fa-arrow-left text-xs"></i>
                Kembali ke daftar berita
            </a>

            <x-public.share-buttons :title="$berita->judul" />
        </div>

        {{-- Meta Data Artikel --}}
        <div
            class="mb-8 grid gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-[0_2px_16px_rgba(15,23,42,0.06)] sm:grid-cols-2 {{ $berita->user ? 'lg:grid-cols-4' : 'lg:grid-cols-3' }}">
            {{-- Kategori: Jika bernilai 'Sejarah', diganti dengan 'Berita' sesuai instruksi --}}
            @php
                $displayKategori =
                    strtolower($berita->kategori ?? '') === 'sejarah' ? 'Berita' : ($berita->kategori ?: 'Berita');
            @endphp

            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                    <i class="fas fa-newspaper text-sm"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Kategori</p>
                    <p class="truncate font-display text-sm font-bold text-slate-800">{{ $displayKategori }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                    <i class="fas fa-calendar text-sm"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Tanggal</p>
                    <p class="truncate font-display text-sm font-bold text-slate-800">
                        {{ $berita->tanggal?->translatedFormat('d F Y') ?? '-' }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                    <i class="fas fa-eye text-sm"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Dibaca</p>
                    <p class="truncate font-display text-sm font-bold text-slate-800">
                        {{ number_format($berita->visitor_count, 0, ',', '.') }} kali</p>
                </div>
            </div>

            @if ($berita->user)
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                        <i class="fas fa-user text-sm"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Penulis</p>
                        <p class="truncate font-display text-sm font-bold text-slate-800">{{ $berita->user->name }}</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- ============================================================== --}}
        {{-- VOICE AUDIO BERITA & VOICE NOTES (Persis Sesuai Gambar 1 & 2)  --}}
        {{-- ============================================================== --}}
        @php
            $audioSrc = App\Support\Media::url($berita->audio_url);
            $readText = trim(strip_tags($berita->judul . '. ' . $berita->isi));
            $wordCount = str_word_count(strip_tags($berita->isi));
            $waktuBaca = max(1, ceil($wordCount / 150));
        @endphp

        <div class="mb-8">
            {{-- Card Bar Audio Play (Persis Gambar 1: Tombol Biru Bulat + Judul + Waktu Baca + Audio Play) --}}
            <div
                class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5 shadow-[0_2px_14px_rgba(15,23,42,0.06)] transition hover:border-slate-300">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    {{-- Sisi Kiri: Judul & Waktu Baca + Tombol Play Biru --}}
                    <div class="min-w-0 flex-1">
                        {{-- Judul + Logo Audio Play Biru di Samping Judul --}}
                        <div class="flex items-start gap-2.5">
                            {{-- Logo Audio Play Biru (Persis Gambar Referensi) --}}
                            <button type="button" onclick="toggleVoiceAudio()" aria-label="Putar / Jeda Audio"
                                title="Putar / Jeda Audio"
                                class="relative grid h-8 w-8 shrink-0 mt-0.5 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-md shadow-brand-500/40 cursor-pointer transition-transform hover:scale-105">
                                {{-- Play Triangle --}}
                                <svg id="icon-waktu-play" class="h-3.5 w-3.5 ml-0.5" viewBox="0 0 24 24" fill="white">
                                    <path d="M8 5.14v14l11-7-11-7z" />
                                </svg>
                                <svg id="icon-waktu-pause" class="h-3.5 w-3.5 hidden" viewBox="0 0 24 24" fill="white">
                                    <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z" />
                                </svg>
                                {{-- Highlight gloss --}}
                                <span
                                    class="absolute top-0.5 left-1 h-2 w-4 rounded-full bg-white/30 blur-[2px] rotate-[-15deg] pointer-events-none"></span>
                                {{-- Pulse ring saat playing --}}
                                <span id="audio-pulse-ring"
                                    class="hidden absolute inset-0 rounded-full border-2 border-brand-400/70 animate-ping pointer-events-none"></span>
                            </button>
                            {{-- Judul Artikel --}}
                            <h3
                                class="font-display text-sm sm:text-base font-bold text-slate-900 leading-snug line-clamp-2">
                                {{ $berita->judul }}
                            </h3>
                        </div>
                        {{-- Waktu Baca (tanpa ikon, di bawah judul) --}}
                        <p class="mt-1.5 text-xs text-slate-500 font-medium pl-9">
                            Waktu Baca : {{ $waktuBaca }} Menit
                        </p>

                        {{-- Pemilih suara TTS: hanya muncul bila berita tidak punya audio unggahan. --}}
                        @if (!$audioSrc)
                            <div class="mt-2 flex flex-wrap items-center gap-2 pl-9">
                                <label for="tts-voice-select" class="text-[11px] font-semibold text-slate-400">
                                    Suara:
                                </label>
                                <select id="tts-voice-select"
                                    class="max-w-[240px] rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] font-semibold text-slate-600 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                                    <option value="">Suara bawaan perangkat</option>
                                </select>
                                <span class="text-[11px] text-slate-400">Otomatis memilih suara perempuan.</span>
                            </div>
                        @endif
                    </div>

                    {{-- Sisi Kanan: Audio Play Indicator (Gambar 1) + Tombol Voice Notes Tanya AI (Gambar 2) --}}
                    <div
                        class="flex items-center justify-between sm:justify-end gap-3.5 shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100">

                        {{-- Status Audio Play dengan Logo SVG Gelombang Suara --}}
                        <div class="flex items-center gap-2 text-slate-800">
                            <span class="font-display text-xs sm:text-sm font-semibold text-slate-800">Audio Play</span>
                            {{-- Logo speaker + gelombang suara --}}
                            <span id="audio-speaker-icon" class="inline-flex items-center gap-0.5 text-brand-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z" />
                                    <path id="audio-wave-full"
                                        d="M14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"
                                        opacity="0.6" />
                                </svg>
                            </span>
                        </div>

                        {{-- Tombol Voice Notes Dipinggir Audio Berita (Gambar 2: Icon Mic Google Berwarna) --}}
                        <button type="button" onclick="openVoiceNotesModal()" title="Tanya Jawab AI via Suara atau Teks"
                            class="inline-flex items-center gap-2 rounded-full border border-slate-200/90 bg-white hover:bg-brand-50/80 hover:border-brand-300 px-4 py-2 font-display text-xs font-bold text-slate-700 hover:text-brand-700 shadow-sm transition active:scale-95 group">
                            {{-- Icon Mic Google Berwarna (Persis Gambar 2) --}}
                            <svg class="h-4 w-4 shrink-0 transition-transform group-hover:scale-110" viewBox="0 0 24 24"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3s-3 1.34-3 3v6c0 1.66 1.34 3 3 3z"
                                    fill="#4285F4" />
                                <path d="M7 11c0 1.38.56 2.63 1.46 3.54l-1.41 1.41C5.78 14.68 5 12.93 5 11h2z"
                                    fill="#FBBC05" />
                                <path
                                    d="M12 18c-1.38 0-2.63-.56-3.54-1.46l-1.41 1.41C8.32 19.22 10.07 20 12 20c3.97 0 7.22-2.88 7.86-6.66h-2.03C17.22 15.93 14.85 18 12 18z"
                                    fill="#EA4335" />
                                <path d="M11 19.93v2.07h2v-2.07h-2z" fill="#34A853" />
                            </svg>
                            <span>Voice Notes (Tanya AI)</span>
                        </button>
                    </div>

                </div>

                {{-- Progress Scrubber Bar Pemutar Audio --}}
                <div id="voice-player-progress-bar" class="mt-4 pt-3 border-t border-slate-100 hidden">
                    <div class="flex items-center gap-3">
                        <span id="voice-time-current"
                            class="text-xs font-mono font-semibold text-slate-500 w-10">0:00</span>
                        <div class="relative h-2 flex-1 cursor-pointer rounded-full bg-slate-200 overflow-hidden"
                            id="voice-timeline-track" onclick="seekVoiceAudio(event)">
                            <div id="voice-progress-fill"
                                class="h-full rounded-full bg-brand-600 transition-all duration-150" style="width: 0%;">
                            </div>
                        </div>
                        <span id="voice-time-total"
                            class="text-xs font-mono font-semibold text-slate-500 w-10 text-right">0:00</span>

                        <button type="button" id="btn-voice-speed" onclick="cycleVoiceSpeed()"
                            class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 font-display text-[11px] font-bold text-slate-700 hover:bg-slate-100">
                            1.0x
                        </button>
                        <button type="button" onclick="stopVoiceAudio()" title="Hentikan Audio"
                            class="grid h-7 w-7 place-items-center rounded-lg border border-slate-200 bg-slate-50 text-slate-500 hover:bg-rose-50 hover:text-rose-600">
                            <i class="fas fa-stop text-[10px]"></i>
                        </button>
                    </div>
                </div>
            </div>


            {{-- Audio element jika ada berkas audio asli --}}
            @if ($audioSrc)
                <audio id="native-audio-player" preload="metadata" class="hidden">
                    <source src="{{ $audioSrc }}">
                </audio>
            @endif
        </div>

        {{-- Gambar utama artikel --}}
        @if ($berita->gambar)
            <x-public.media :src="$berita->gambar" :alt="$berita->judul" icon="fa-newspaper" tone="brand" ratio="aspect-[16/9]"
                class="mb-8 rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.10)]" />
        @endif

        {{-- Isi Artikel Berita --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_2px_16px_rgba(15,23,42,0.06)] sm:p-8">
            <h2 class="flex items-center gap-3 font-display text-lg font-extrabold text-slate-900">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600">
                    <i class="fas fa-align-left text-sm"></i>
                </span>
                Isi Berita
            </h2>
            <article class="prose-none mt-4 text-[1.05rem] leading-[1.9] text-slate-700">
                {!! nl2br(e($berita->isi)) !!}
            </article>
        </div>

        {{-- Reaksi pembaca --}}
        <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_2px_16px_rgba(15,23,42,0.06)]">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-rose-50 text-rose-500">
                    <i class="fas fa-heart text-sm"></i>
                </span>
                <div>
                    <p class="font-display text-base font-extrabold text-slate-900">Bagaimana perasaan Anda?</p>
                    <p class="mt-0.5 text-sm text-slate-500">Pilih satu reaksi untuk berita ini.</p>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3" data-reaksi-container
                data-url="{{ route('public.berita.react', $berita) }}" data-csrf="{{ csrf_token() }}">
                @foreach ([['tipe' => 'like', 'icon' => 'fa-thumbs-up', 'label' => 'Suka', 'kolom' => 'like_count', 'tone' => 'text-brand-600 hover:bg-brand-50'], ['tipe' => 'applause', 'icon' => 'fa-hands-clapping', 'label' => 'Apresiasi', 'kolom' => 'applause_count', 'tone' => 'text-emerald-600 hover:bg-emerald-50'], ['tipe' => 'insightful', 'icon' => 'fa-lightbulb', 'label' => 'Mencerahkan', 'kolom' => 'insightful_count', 'tone' => 'text-amber-600 hover:bg-amber-50']] as $reaction)
                    <button type="button" data-tipe="{{ $reaction['tipe'] }}"
                        class="group relative inline-flex min-w-[7rem] flex-col items-center gap-1.5 overflow-visible rounded-xl border border-slate-200 px-5 py-3 transition-all duration-300 ease-[cubic-bezier(0.34,1.56,0.64,1)] hover:-translate-y-1 hover:shadow-lg active:scale-90 disabled:cursor-not-allowed disabled:opacity-60 {{ $reaction['tone'] }}">
                        <span class="pointer-events-none absolute inset-0 rounded-xl"></span>
                        <span
                            class="pointer-events-none absolute left-1/2 top-1/2 h-0 w-0 -translate-x-1/2 -translate-y-1/2 rounded-full bg-current opacity-0"></span>
                        <i
                            class="fas {{ $reaction['icon'] }} relative z-10 transition-transform duration-300 ease-[cubic-bezier(0.34,1.56,0.64,1)] group-hover:scale-110"></i>
                        <span
                            class="relative z-10 font-display text-xs font-semibold text-slate-600">{{ $reaction['label'] }}</span>
                        <span data-kolom="{{ $reaction['kolom'] }}"
                            class="relative z-10 font-display text-base font-extrabold text-slate-800 transition-all duration-300 ease-[cubic-bezier(0.34,1.56,0.64,1)]">
                            {{ number_format($reaksi->{$reaction['kolom']}, 0, ',', '.') }}
                        </span>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Berita terkait --}}
        @php
            $terkait = \App\Models\Berita::where('id_berita', '!=', $berita->id_berita)
                ->when($berita->kategori, fn($q) => $q->where('kategori', $berita->kategori))
                ->latest('tanggal')
                ->take(3)
                ->get();

            if ($terkait->count() < 3) {
                $terkait = \App\Models\Berita::where('id_berita', '!=', $berita->id_berita)
                    ->latest('tanggal')
                    ->take(3)
                    ->get();
            }
        @endphp

        @if ($terkait->isNotEmpty())
            <div class="mt-14">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-50 text-brand-600">
                        <i class="fas fa-newspaper text-sm"></i>
                    </span>
                    <div>
                        <h2 class="font-display text-xl font-extrabold text-slate-900">Berita Terkait</h2>
                        <p class="text-sm text-slate-500">Bacaan lain yang mungkin Anda sukai.</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($terkait as $item)
                        @php
                            $kategoriItem =
                                strtolower($item->kategori ?? '') === 'sejarah'
                                    ? 'Berita'
                                    : ($item->kategori ?:
                                    'Berita');
                        @endphp
                        <a href="{{ route('public.berita.show', $item) }}"
                            class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_2px_16px_rgba(15,23,42,0.06)] transition duration-300 hover:-translate-y-1 hover:border-brand-200 hover:shadow-[0_14px_34px_rgba(15,23,42,0.12)]">
                            <div class="overflow-hidden">
                                <x-public.media :src="$item->gambar" alt="{{ $item->judul }}" icon="fa-newspaper"
                                    tone="brand" ratio="h-44"
                                    class="w-full object-cover transition duration-500 group-hover:scale-105" />
                            </div>

                            <div class="flex flex-1 flex-col p-5">
                                <span
                                    class="inline-flex w-fit items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 font-display text-[11px] font-bold text-brand-700">
                                    <i class="fas fa-tag text-[9px]"></i>
                                    {{ $kategoriItem }}
                                </span>
                                <p
                                    class="mt-3 font-display text-base font-bold leading-snug text-slate-900 transition group-hover:text-brand-700">
                                    {{ Str::limit($item->judul, 70) }}
                                </p>
                                <p class="mt-2 flex items-center gap-1.5 text-xs text-slate-500">
                                    <i class="fas fa-calendar text-[10px] text-brand-500"></i>
                                    {{ $item->tanggal?->format('d M Y') ?? '-' }}
                                </p>
                                <span
                                    class="mt-4 inline-flex items-center gap-1.5 font-display text-xs font-bold text-brand-700">
                                    Selengkapnya
                                    <i
                                        class="fas fa-arrow-right text-[10px] transition-transform group-hover:translate-x-1"></i>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </section>

    {{-- ============================================================== --}}
    {{-- MODAL VOICE NOTES (TANYA JAWAB PENGGUNA DENGAN AI)             --}}
    {{-- (Memuat Ikon Mic Google Gambar 2 & Ilustrasi Mendengarkan Gambar 3) --}}
    {{-- ============================================================== --}}
    <div id="voice-notes-modal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-950/75 backdrop-blur-sm transition-opacity"
        role="dialog" aria-modal="true" aria-labelledby="vn-modal-title">

        <div class="flex min-h-screen items-center justify-center p-4 sm:p-6 text-center">
            <div
                class="relative w-full max-w-2xl transform overflow-hidden rounded-3xl bg-white p-6 sm:p-8 text-left shadow-2xl transition-all border border-slate-100">

                {{-- Tombol Tutup --}}
                <button type="button" onclick="closeVoiceNotesModal()"
                    class="absolute right-5 top-5 grid h-9 w-9 place-items-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 hover:text-slate-800 transition">
                    <i class="fas fa-xmark text-sm"></i>
                </button>

                {{-- Header Modal dengan Ikon Mic Google (Persis Gambar 2) --}}
                <div class="flex items-center gap-3.5 border-b border-slate-100 pb-4">
                    <div
                        class="grid h-12 w-12 place-items-center rounded-2xl bg-blue-50 border border-blue-100 shadow-sm shrink-0">
                        {{-- Icon Mic Google Berwarna (Persis Gambar 2) --}}
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3s-3 1.34-3 3v6c0 1.66 1.34 3 3 3z"
                                fill="#4285F4" />
                            <path d="M7 11c0 1.38.56 2.63 1.46 3.54l-1.41 1.41C5.78 14.68 5 12.93 5 11h2z"
                                fill="#FBBC05" />
                            <path
                                d="M12 18c-1.38 0-2.63-.56-3.54-1.46l-1.41 1.41C8.32 19.22 10.07 20 12 20c3.97 0 7.22-2.88 7.86-6.66h-2.03C17.22 15.93 14.85 18 12 18z"
                                fill="#EA4335" />
                            <path d="M11 19.93v2.07h2v-2.07h-2z" fill="#34A853" />
                        </svg>
                    </div>
                    <div>
                        <h3 id="vn-modal-title" class="font-display text-lg font-extrabold text-slate-900">
                            Voice Notes &bull; Tanya Jawab AI Berita
                        </h3>
                        <p class="text-xs text-slate-500">
                            Ajukan pertanyaan lewat suara atau teks seputar berita ini
                        </p>
                    </div>
                </div>

                {{-- Keterangan Singkat Panduan --}}
                <div
                    class="mt-4 rounded-xl bg-blue-50/80 border border-blue-100 p-3.5 text-xs text-slate-600 leading-relaxed">
                    <i class="fas fa-circle-info text-blue-600 mr-1.5"></i>
                    Klik tombol <strong>Mikrofon Google</strong> di bawah untuk berbicara langsung (Voice Note), atau ketik
                    pertanyaan seputar artikel ini. Asisten AI akan merangkum dan membacakan jawabannya secara instan.
                </div>

                {{-- Tampilan Listening Saat Merekam Suara (Persis Gambar 3: Mendengarkan... + Ilustrasi Wajah) --}}
                <div id="vn-listening-state"
                    class="hidden my-5 rounded-2xl bg-gradient-to-b from-blue-50/70 to-white border border-blue-100 p-6 text-center transition-all shadow-inner">
                    {{-- Teks "Mendengarkan..." (Persis Gambar 3) --}}
                    <p class="font-display text-2xl font-bold text-slate-800 tracking-tight">Mendengarkan...</p>

                    {{-- Ilustrasi Wajah Mendengarkan dengan Gelombang Suara Telinga (Persis Gambar 3) --}}
                    <div class="relative my-4 flex items-center justify-center">
                        <svg class="h-28 w-28 mx-auto" viewBox="0 0 120 120" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            {{-- Gelombang Suara Telinga Kiri (Outer soft, Inner blue) --}}
                            <path d="M 30 80 A 26 26 0 0 1 33 42" stroke="#bfdbfe" stroke-width="3.5"
                                stroke-linecap="round" class="animate-pulse" />
                            <path d="M 40 74 A 18 18 0 0 1 42 47" stroke="#3b82f6" stroke-width="3.5"
                                stroke-linecap="round" class="animate-pulse" style="animation-delay: 150ms;" />

                            {{-- Alis Kiri & Kanan --}}
                            <path d="M 56 46 C 59 43 64 43 67 46" stroke="#2563eb" stroke-width="3.5"
                                stroke-linecap="round" />
                            <path d="M 78 44 C 81 41 86 41 89 44" stroke="#2563eb" stroke-width="3.5"
                                stroke-linecap="round" />

                            {{-- Mata Kiri & Kanan (Titik Biru Solid) --}}
                            <circle cx="61" cy="53" r="3" fill="#2563eb" />
                            <circle cx="84" cy="51" r="3" fill="#2563eb" />

                            {{-- Hidung Lengkung --}}
                            <path d="M 74 57 C 75 62 72 65 69 65" stroke="#2563eb" stroke-width="3"
                                stroke-linecap="round" stroke-linejoin="round" />

                            {{-- Senyum Minimalis --}}
                            <path d="M 69 73 C 73 77 79 76 81 72" stroke="#2563eb" stroke-width="3.5"
                                stroke-linecap="round" />

                            {{-- Garis Kontur Pipi & Dagu Mengalir Menghubungkan Sisi Wajah --}}
                            <path d="M 54 52 C 53 70 59 83 69 89 C 76 93 84 92 87 88" stroke="#2563eb" stroke-width="3.5"
                                stroke-linecap="round" />
                        </svg>
                    </div>

                    <p id="vn-spoken-preview" class="text-sm font-semibold text-blue-700 italic min-h-[24px]">
                        Silakan mulai berbicara...
                    </p>

                    <div class="mt-4 flex items-center justify-center gap-2">
                        <button type="button" onclick="stopVoiceRecognition(true)"
                            class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-5 py-2 font-display text-xs font-bold text-white shadow-md hover:bg-blue-700 transition">
                            <i class="fas fa-check"></i> Selesai &amp; Kirim Pertanyaan
                        </button>
                        <button type="button" onclick="stopVoiceRecognition(false)"
                            class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 px-4 py-2 font-display text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                            Batal
                        </button>
                    </div>
                </div>

                {{-- Riwayat Tanya Jawab AI (Chat History) --}}
                <div id="vn-chat-history" class="my-4 max-h-72 overflow-y-auto space-y-3 pr-1 text-left">
                    {{-- Pesan Pembuka AI --}}
                    <div class="flex items-start gap-3 rounded-2xl bg-slate-50 p-4 border border-slate-200/80">
                        <div
                            class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-blue-600 text-white text-xs font-bold shadow-sm">
                            AI
                        </div>
                        <div class="text-xs text-slate-700 space-y-1">
                            <p class="font-display font-bold text-slate-900">Halo! Saya Asisten AI Berita Bandung.</p>
                            <p class="leading-relaxed">
                                Silakan tanyakan ringkasan berita, ancaman hukuman, kronologi peristiwa, atau pihak yang
                                terlibat. Anda bisa bertanya dengan suara (Voice Note) atau mengetik langsung.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Rekomendasi Pertanyaan Cepat --}}
                <div class="mb-3">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Contoh Pertanyaan Cepat:
                    </p>
                    <div class="flex flex-wrap gap-1.5">
                        <button type="button" onclick="askQuickQuestion('Apa ringkasan isi berita ini?')"
                            class="rounded-full border border-slate-200 bg-white hover:bg-blue-50 hover:border-blue-200 px-3 py-1 text-[11px] font-medium text-slate-600 hover:text-blue-700 transition">
                            📄 Ringkasan Berita
                        </button>
                        <button type="button" onclick="askQuickQuestion('Berapa lama ancaman hukumannya?')"
                            class="rounded-full border border-slate-200 bg-white hover:bg-blue-50 hover:border-blue-200 px-3 py-1 text-[11px] font-medium text-slate-600 hover:text-blue-700 transition">
                            ⚖️ Ancaman Hukuman
                        </button>
                        <button type="button" onclick="askQuickQuestion('Siapa saja pihak atau tokoh yang terlibat?')"
                            class="rounded-full border border-slate-200 bg-white hover:bg-blue-50 hover:border-blue-200 px-3 py-1 text-[11px] font-medium text-slate-600 hover:text-blue-700 transition">
                            👥 Pihak Terlibat
                        </button>
                        <button type="button" onclick="askQuickQuestion('Kapan peristiwa dalam berita ini terjadi?')"
                            class="rounded-full border border-slate-200 bg-white hover:bg-blue-50 hover:border-blue-200 px-3 py-1 text-[11px] font-medium text-slate-600 hover:text-blue-700 transition">
                            📅 Kapan Terjadinya?
                        </button>
                        <button type="button" onclick="askQuickQuestion('Di mana lokasi peristiwanya?')"
                            class="rounded-full border border-slate-200 bg-white hover:bg-blue-50 hover:border-blue-200 px-3 py-1 text-[11px] font-medium text-slate-600 hover:text-blue-700 transition">
                            📍 Lokasi Kejadian
                        </button>
                    </div>
                </div>

                {{-- Input Teks & Tombol Mic Google (Persis Gambar 2) --}}
                <form onsubmit="handleVoiceFormSubmit(event)"
                    class="relative flex items-center gap-2 border-t border-slate-100 pt-3">
                    {{-- Tombol Mikrofon Google (Persis Gambar 2) --}}
                    <button type="button" id="btn-trigger-mic" onclick="startVoiceRecognition()"
                        title="Bicara dengan Mikrofon (Voice Note)"
                        class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-blue-50 border border-blue-200 text-blue-600 hover:bg-blue-100 hover:border-blue-300 transition active:scale-95 shadow-sm">
                        {{-- Icon Mic Google Berwarna (Persis Gambar 2) --}}
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3s-3 1.34-3 3v6c0 1.66 1.34 3 3 3z"
                                fill="#4285F4" />
                            <path d="M7 11c0 1.38.56 2.63 1.46 3.54l-1.41 1.41C5.78 14.68 5 12.93 5 11h2z"
                                fill="#FBBC05" />
                            <path
                                d="M12 18c-1.38 0-2.63-.56-3.54-1.46l-1.41 1.41C8.32 19.22 10.07 20 12 20c3.97 0 7.22-2.88 7.86-6.66h-2.03C17.22 15.93 14.85 18 12 18z"
                                fill="#EA4335" />
                            <path d="M11 19.93v2.07h2v-2.07h-2z" fill="#34A853" />
                        </svg>
                    </button>

                    <input type="text" id="vn-user-input"
                        placeholder="Ketik pertanyaan atau klik mikrofon untuk bicara..."
                        class="w-full rounded-2xl border border-slate-300 bg-slate-50/80 px-4 py-2.5 text-xs text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                    <button type="submit"
                        class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-blue-600 hover:bg-blue-700 text-white shadow-md transition active:scale-95">
                        <i class="fas fa-paper-plane text-xs"></i>
                    </button>
                </form>

            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            /**
             * Voice Audio Berita & Voice Notes (Tanya Jawab Pengguna dengan AI)
             * Menggunakan Web Speech API (Speech Recognition & Speech Synthesis)
             */
            const ARTICLE_TITLE = @json($berita->judul);
            const ARTICLE_BODY = @json(strip_tags($berita->isi));
            const ARTICLE_FULL_TEXT = @json($readText);
            const HAS_NATIVE_AUDIO = @json((bool) $audioSrc);

            // ==========================================
            // 1. PEMUTAR VOICE AUDIO BERITA (Gambar 1)
            // ==========================================
            let isVoicePlaying = false;
            let isVoicePaused = false;
            let voiceSpeed = 1.0;
            let voiceDurationSeconds = 0;
            let voiceElapsedSeconds = 0;
            let voiceTimerInterval = null;
            let currentUtterance = null;
            let nativeAudioEl = null;

            // State khusus TTS (dipakai saat berita tidak punya audio unggahan).
            let ttsVoice = null;
            let ttsChunks = [];
            let ttsChunkIndex = 0;
            let ttsTotalChars = 0;
            let ttsBaseChar = 0;
            let ttsGeneration = 0;

            const NAMA_SUARA_PEREMPUAN =
                /(aria|sonia|jenny|zira|samantha|female|wanita|perempuan|google bahasa indonesia|natural|neural)/i;
            const NAMA_SUARA_LAKI = /(male|pria|david|mark|george|guy|alex|daniel|fred)/i;

            function estimateReadingDuration(text) {
                const wordCount = text.trim().split(/\s+/).length;
                return Math.max(15, Math.round((wordCount / 140) * 60));
            }

            function formatAudioTime(seconds) {
                const mins = Math.floor(seconds / 60);
                const secs = Math.floor(seconds % 60);
                return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
            }

            function updatePlayerUI() {
                const playIcon = document.getElementById('icon-voice-play');
                const pauseIcon = document.getElementById('icon-voice-pause');
                const progressBar = document.getElementById('voice-player-progress-bar');
                const timeCurrent = document.getElementById('voice-time-current');
                const timeTotal = document.getElementById('voice-time-total');
                const progressFill = document.getElementById('voice-progress-fill');
                const speakerIcon = document.getElementById('audio-speaker-icon');
                const pulseRing = document.getElementById('audio-pulse-ring');
                const audioWave = document.getElementById('audio-wave-full');

                if (playIcon && pauseIcon) {
                    playIcon.classList.toggle('hidden', isVoicePlaying);
                    pauseIcon.classList.toggle('hidden', !isVoicePlaying);
                }

                // Pulse ring saat bermain
                if (pulseRing) {
                    pulseRing.classList.toggle('hidden', !isVoicePlaying);
                }

                // Animasi gelombang speaker saat bermain
                if (audioWave) {
                    audioWave.style.opacity = isVoicePlaying ? '1' : '0.4';
                    audioWave.style.transition = 'opacity 0.3s';
                }

                if (speakerIcon) {
                    speakerIcon.style.opacity = isVoicePlaying ? '1' : '0.7';
                    speakerIcon.style.transform = isVoicePlaying ? 'scale(1.15)' : 'scale(1)';
                    speakerIcon.style.transition = 'all 0.3s';
                }

                // Sync ikon mini di Waktu Baca
                const waktuPlayIcon = document.getElementById('icon-waktu-play');
                const waktuPauseIcon = document.getElementById('icon-waktu-pause');
                if (waktuPlayIcon && waktuPauseIcon) {
                    waktuPlayIcon.classList.toggle('hidden', isVoicePlaying);
                    waktuPauseIcon.classList.toggle('hidden', !isVoicePlaying);
                }

                if (progressBar) {
                    progressBar.classList.toggle('hidden', !isVoicePlaying && !isVoicePaused && voiceElapsedSeconds === 0);
                }

                if (timeCurrent) timeCurrent.textContent = formatAudioTime(voiceElapsedSeconds);
                if (timeTotal) timeTotal.textContent = formatAudioTime(voiceDurationSeconds);

                if (progressFill && voiceDurationSeconds > 0) {
                    const pct = Math.min(100, (voiceElapsedSeconds / voiceDurationSeconds) * 100);
                    progressFill.style.width = `${pct}%`;
                }
            }

            function skorSuaraTts(voice) {
                const lang = (voice.lang || '').toLowerCase().replace('_', '-');
                if (!lang.startsWith('id')) return -1;

                let skor = lang === 'id-id' ? 100 : 80;
                if (NAMA_SUARA_PEREMPUAN.test(voice.name || '')) skor += 40;
                if (NAMA_SUARA_LAKI.test(voice.name || '')) skor -= 60;
                if (/natural|neural/i.test(voice.name || '')) skor += 30;
                if (/google/i.test(voice.name || '')) skor += 10;

                return skor;
            }

            function ambilDaftarSuaraTts() {
                if (!('speechSynthesis' in window)) return [];

                const semua = window.speechSynthesis.getVoices() || [];
                const suaraIndonesia = semua.filter(v => (v.lang || '').toLowerCase().startsWith('id'));

                return (suaraIndonesia.length ? suaraIndonesia : semua)
                    .slice()
                    .sort((a, b) => skorSuaraTts(b) - skorSuaraTts(a));
            }

            function isiPilihanSuaraTts() {
                const select = document.getElementById('tts-voice-select');
                const daftar = ambilDaftarSuaraTts();

                if (!daftar.length) {
                    if (select) select.innerHTML = '<option value="">Suara bawaan perangkat</option>';
                    return;
                }

                const tersimpan = localStorage.getItem('ttsVoiceURI');
                ttsVoice = daftar.find(v => v.voiceURI === tersimpan) || daftar[0];

                if (!select) return;

                select.innerHTML = '';
                daftar.forEach(voice => {
                    const opsi = document.createElement('option');
                    opsi.value = voice.voiceURI;
                    opsi.textContent = voice.name + (/natural|neural/i.test(voice.name) ? ' (Natural)' : '');
                    opsi.selected = voice.voiceURI === ttsVoice.voiceURI;
                    select.appendChild(opsi);
                });
                select.disabled = false;

                select.onchange = () => {
                    const dipilih = daftar.find(v => v.voiceURI === select.value);
                    if (!dipilih) return;

                    ttsVoice = dipilih;
                    localStorage.setItem('ttsVoiceURI', dipilih.voiceURI);

                    if (isVoicePlaying) {
                        window.speechSynthesis.cancel();
                        ttsGeneration += 1;
                        ucapkanChunkTts();
                    }
                };
            }

            function terapkanSuaraTts(utterance) {
                utterance.lang = 'id-ID';
                utterance.rate = voiceSpeed;

                if (!ttsVoice) {
                    ttsVoice = ambilDaftarSuaraTts()[0] || null;
                }
                if (ttsVoice) utterance.voice = ttsVoice;

                const nama = ttsVoice ? ttsVoice.name : '';
                const alami = /natural|neural|aria|sonia|jenny|zira|samantha|google bahasa indonesia/i.test(nama);
                utterance.pitch = alami ? 1.0 : 1.08;
            }

            /**
             * Pecah artikel per kalimat (maksimal ~200 karakter per potongan) supaya
             * Chrome tidak memotong pembacaan teks panjang di tengah jalan.
             */
            function pecahTeksTts(teks) {
                const rapi = (teks || '').replace(/\s+/g, ' ').trim();
                if (!rapi) return [];

                const kalimat = rapi.match(/[^.!?]+[.!?]+|\S[^.!?]*$/g) || [rapi];
                const potongan = [];
                let current = '';

                const simpan = () => {
                    if (current.trim()) potongan.push(current.trim());
                    current = '';
                };

                kalimat.forEach(baris => {
                    const kalimatRapi = baris.trim();
                    if (!kalimatRapi) return;

                    if (kalimatRapi.length > 200) {
                        simpan();

                        let bagian = '';
                        kalimatRapi.split(/\s+/).forEach(kata => {
                            if ((bagian + ' ' + kata).trim().length > 200) {
                                if (bagian.trim()) potongan.push(bagian.trim());
                                bagian = kata;
                            } else {
                                bagian = (bagian + ' ' + kata).trim();
                            }
                        });
                        current = bagian;
                        return;
                    }

                    if ((current + ' ' + kalimatRapi).trim().length > 200) {
                        simpan();
                        current = kalimatRapi;
                    } else {
                        current = (current + ' ' + kalimatRapi).trim();
                    }
                });

                simpan();

                let kursor = 0;
                return potongan.map(teksPotong => {
                    const posisi = rapi.indexOf(teksPotong, kursor);
                    const start = posisi >= 0 ? posisi : kursor;
                    kursor = start + teksPotong.length;

                    return {
                        text: teksPotong,
                        start
                    };
                });
            }

            function siapkanTts() {
                ttsChunks = pecahTeksTts(ARTICLE_FULL_TEXT);
                ttsTotalChars = Math.max(1, ttsChunks.reduce((total, chunk) => total + chunk.text.length, 0));
            }

            function ucapkanChunkTts() {
                if (!isVoicePlaying) return;

                if (!ttsChunks.length) siapkanTts();

                if (ttsChunkIndex >= ttsChunks.length) {
                    stopVoiceAudio();
                    return;
                }

                const chunk = ttsChunks[ttsChunkIndex];
                ttsBaseChar = chunk.start;

                const utterance = new SpeechSynthesisUtterance(chunk.text);
                terapkanSuaraTts(utterance);

                const generasi = ttsGeneration;

                utterance.onboundary = (event) => {
                    if (generasi !== ttsGeneration) return;

                    const sudahDibaca = ttsBaseChar + (event.charIndex || 0);
                    voiceElapsedSeconds = Math.round((sudahDibaca / ttsTotalChars) * voiceDurationSeconds);
                    updatePlayerUI();
                };

                utterance.onend = () => {
                    if (generasi !== ttsGeneration || !isVoicePlaying) return;

                    const selesai = chunk.start + chunk.text.length;
                    voiceElapsedSeconds = Math.round((selesai / ttsTotalChars) * voiceDurationSeconds);
                    ttsChunkIndex += 1;
                    updatePlayerUI();
                    ucapkanChunkTts();
                };

                utterance.onerror = (event) => {
                    if (generasi !== ttsGeneration) return;

                    if (event.error !== 'interrupted' && event.error !== 'canceled') {
                        stopVoiceAudio();
                    }
                };

                currentUtterance = utterance;
                window.speechSynthesis.speak(utterance);
            }

            function mulaiTts(dariChunk = 0) {
                if (!('speechSynthesis' in window)) return;

                window.speechSynthesis.cancel();
                ttsGeneration += 1;
                siapkanTts();

                ttsChunkIndex = Math.min(Math.max(0, dariChunk), Math.max(0, ttsChunks.length - 1));
                ttsBaseChar = ttsChunks[ttsChunkIndex]?.start || 0;
                voiceElapsedSeconds = Math.round((ttsBaseChar / ttsTotalChars) * voiceDurationSeconds);

                isVoicePlaying = true;
                isVoicePaused = false;

                ucapkanChunkTts();
                updatePlayerUI();
            }


            function toggleVoiceAudio() {
                if (HAS_NATIVE_AUDIO && nativeAudioEl) {
                    if (isVoicePlaying) {
                        nativeAudioEl.pause();
                        isVoicePlaying = false;
                        isVoicePaused = true;
                    } else {
                        nativeAudioEl.playbackRate = voiceSpeed;
                        nativeAudioEl.play();
                        isVoicePlaying = true;
                        isVoicePaused = false;
                    }
                    updatePlayerUI();
                    return;
                }

                if (!('speechSynthesis' in window)) {
                    window.toast('Fitur pemutaran suara otomatis tidak didukung pada peramban ini.', 'warning');
                    return;
                }

                if (isVoicePlaying) {
                    window.speechSynthesis.pause();
                    isVoicePlaying = false;
                    isVoicePaused = true;
                    updatePlayerUI();
                } else if (isVoicePaused) {
                    if (window.speechSynthesis.paused) {
                        window.speechSynthesis.resume();
                    } else {
                        mulaiTts(ttsChunkIndex);
                        return;
                    }

                    isVoicePlaying = true;
                    isVoicePaused = false;
                    updatePlayerUI();
                } else {
                    mulaiTts(0);
                }
            }

            function stopVoiceAudio() {
                isVoicePlaying = false;
                isVoicePaused = false;
                voiceElapsedSeconds = 0;
                ttsChunkIndex = 0;
                ttsBaseChar = 0;
                clearInterval(voiceTimerInterval);

                if (HAS_NATIVE_AUDIO && nativeAudioEl) {
                    nativeAudioEl.pause();
                    nativeAudioEl.currentTime = 0;
                } else if ('speechSynthesis' in window) {
                    ttsGeneration += 1;
                    window.speechSynthesis.cancel();
                }

                updatePlayerUI();
            }

            function cycleVoiceSpeed() {
                const speeds = [1.0, 1.25, 1.5, 2.0];
                const currIdx = speeds.indexOf(voiceSpeed);
                voiceSpeed = speeds[(currIdx + 1) % speeds.length];

                const speedBtn = document.getElementById('btn-voice-speed');
                if (speedBtn) speedBtn.textContent = `${voiceSpeed}x`;

                if (HAS_NATIVE_AUDIO && nativeAudioEl) {
                    nativeAudioEl.playbackRate = voiceSpeed;
                } else if (isVoicePlaying) {
                    window.speechSynthesis.cancel();
                    ttsGeneration += 1;
                    isVoicePlaying = true;
                    isVoicePaused = false;
                    ucapkanChunkTts();
                }
            }

            function seekVoiceAudio(event) {
                const track = document.getElementById('voice-timeline-track');
                if (!track || voiceDurationSeconds <= 0) return;

                const rect = track.getBoundingClientRect();
                const clickX = event.clientX - rect.left;
                const pct = Math.max(0, Math.min(1, clickX / rect.width));

                voiceElapsedSeconds = Math.round(pct * voiceDurationSeconds);

                if (HAS_NATIVE_AUDIO && nativeAudioEl) {
                    nativeAudioEl.currentTime = voiceElapsedSeconds;
                } else if ('speechSynthesis' in window) {
                    if (!ttsChunks.length) siapkanTts();

                    const targetChar = Math.round(pct * ttsTotalChars);
                    let indexTarget = ttsChunks.findIndex(chunk => chunk.start + chunk.text.length >= targetChar);
                    if (indexTarget < 0) indexTarget = Math.max(0, ttsChunks.length - 1);

                    const sedangMain = isVoicePlaying;
                    window.speechSynthesis.cancel();
                    ttsGeneration += 1;

                    ttsChunkIndex = indexTarget;
                    ttsBaseChar = ttsChunks[ttsChunkIndex]?.start || 0;

                    if (sedangMain) {
                        isVoicePlaying = true;
                        isVoicePaused = false;
                        ucapkanChunkTts();
                    }
                }

                updatePlayerUI();
            }

            // ==============================================================
            // 2. MODAL VOICE NOTES (TANYA JAWAB PENGGUNA DENGAN AI)
            // ==============================================================
            let recognitionInstance = null;
            let isRecognizing = false;

            function openVoiceNotesModal() {
                const modal = document.getElementById('voice-notes-modal');
                if (modal) modal.classList.remove('hidden');
            }

            function closeVoiceNotesModal() {
                const modal = document.getElementById('voice-notes-modal');
                if (modal) modal.classList.add('hidden');
                stopVoiceRecognition(false);
            }

            function startVoiceRecognition() {
                const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
                if (!SpeechRecognition) {
                    window.toast(
                        'Pengenalan suara (Speech Recognition) tidak didukung pada peramban ini. Anda tetap dapat mengetik pertanyaan pada kolom input.',
                        'warning');
                    document.getElementById('vn-user-input')?.focus();
                    return;
                }

                const listeningBox = document.getElementById('vn-listening-state');
                const spokenPreview = document.getElementById('vn-spoken-preview');
                if (listeningBox) listeningBox.classList.remove('hidden');
                if (spokenPreview) spokenPreview.textContent = 'Mendengarkan suara Anda...';

                try {
                    if (recognitionInstance) recognitionInstance.abort();

                    recognitionInstance = new SpeechRecognition();
                    recognitionInstance.lang = 'id-ID';
                    recognitionInstance.interimResults = true;
                    recognitionInstance.continuous = false;

                    let finalTranscript = '';

                    recognitionInstance.onstart = () => {
                        isRecognizing = true;
                    };

                    recognitionInstance.onresult = (event) => {
                        let interimTranscript = '';
                        for (let i = event.resultIndex; i < event.results.length; ++i) {
                            if (event.results[i].isFinal) {
                                finalTranscript += event.results[i][0].transcript;
                            } else {
                                interimTranscript += event.results[i][0].transcript;
                            }
                        }
                        const currentText = finalTranscript || interimTranscript;
                        if (spokenPreview && currentText) {
                            spokenPreview.textContent = `"${currentText}"`;
                        }
                    };

                    recognitionInstance.onerror = (event) => {
                        console.warn('Speech recognition error:', event.error);
                        stopVoiceRecognition(false);
                    };

                    recognitionInstance.onend = () => {
                        isRecognizing = false;
                        if (finalTranscript.trim()) {
                            submitUserQuestion(finalTranscript.trim());
                            if (listeningBox) listeningBox.classList.add('hidden');
                        }
                    };

                    recognitionInstance.start();
                } catch (err) {
                    console.error(err);
                    stopVoiceRecognition(false);
                }
            }

            function stopVoiceRecognition(shouldSubmit) {
                const listeningBox = document.getElementById('vn-listening-state');
                const spokenPreview = document.getElementById('vn-spoken-preview');

                if (recognitionInstance && isRecognizing) {
                    recognitionInstance.stop();
                    isRecognizing = false;
                }

                if (shouldSubmit && spokenPreview) {
                    const text = spokenPreview.textContent.replace(/^"|"$/g, '').trim();
                    if (text && text !== 'Mendengarkan suara Anda...' && text !== 'Silakan mulai berbicara...') {
                        submitUserQuestion(text);
                    }
                }

                if (listeningBox) listeningBox.classList.add('hidden');
            }

            function handleVoiceFormSubmit(event) {
                event.preventDefault();
                const input = document.getElementById('vn-user-input');
                if (!input || !input.value.trim()) return;
                submitUserQuestion(input.value.trim());
                input.value = '';
            }

            function askQuickQuestion(questionText) {
                submitUserQuestion(questionText);
            }

            function submitUserQuestion(question) {
                const chatContainer = document.getElementById('vn-chat-history');
                if (!chatContainer) return;

                // 1. Tampilkan Balon Pesan Pengguna
                const userBubble = document.createElement('div');
                userBubble.className = 'flex items-start justify-end gap-2.5';
                userBubble.innerHTML = `
        <div class="rounded-2xl rounded-tr-sm bg-blue-600 px-4 py-2.5 text-xs text-white max-w-[85%] shadow-sm">
            <p class="font-medium">${escapeHtml(question)}</p>
        </div>
        <div class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-slate-200 text-slate-700 text-xs font-bold">
            <i class="fas fa-user text-[10px]"></i>
        </div>
    `;
                chatContainer.appendChild(userBubble);
                chatContainer.scrollTop = chatContainer.scrollHeight;

                // 2. Loading State AI
                const loadingId = 'ai-loading-' + Date.now();
                const loadingBubble = document.createElement('div');
                loadingBubble.id = loadingId;
                loadingBubble.className = 'flex items-start gap-3 rounded-2xl bg-slate-50 p-4 border border-slate-200/80';
                loadingBubble.innerHTML = `
        <div class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-blue-600 text-white text-xs font-bold shadow-sm">
            AI
        </div>
        <div class="text-xs text-slate-500 flex items-center gap-2">
            <i class="fas fa-spinner fa-spin text-blue-600"></i>
            <span>Menganalisis isi berita...</span>
        </div>
    `;
                chatContainer.appendChild(loadingBubble);
                chatContainer.scrollTop = chatContainer.scrollHeight;

                // 3. Jawab Secara Pintar Berdasarkan Artikel
                setTimeout(() => {
                    const aiResponse = generateAIAnswer(question);
                    loadingBubble.remove();

                    const aiBubble = document.createElement('div');
                    aiBubble.className =
                        'flex items-start gap-3 rounded-2xl bg-slate-50 p-4 border border-slate-200/80';

                    const avatar = document.createElement('div');
                    avatar.className =
                        'grid h-8 w-8 shrink-0 place-items-center rounded-full bg-blue-600 text-white text-xs font-bold shadow-sm';
                    avatar.textContent = 'AI';

                    const contentWrap = document.createElement('div');
                    contentWrap.className = 'text-xs text-slate-800 space-y-2 flex-1';

                    const answerBody = document.createElement('div');
                    answerBody.className = 'leading-relaxed whitespace-pre-line';
                    answerBody.innerHTML = aiResponse.html;

                    const actionBar = document.createElement('div');
                    actionBar.className = 'pt-2 border-t border-slate-200/60 flex items-center gap-2';

                    const speakBtn = document.createElement('button');
                    speakBtn.type = 'button';
                    speakBtn.className =
                        'inline-flex items-center gap-1.5 rounded-lg bg-white border border-slate-200 px-2.5 py-1 text-[11px] font-semibold text-blue-700 hover:bg-blue-50 transition shadow-sm';
                    speakBtn.innerHTML = '<i class="fas fa-volume-high text-[10px]"></i><span>Dengarkan Jawaban</span>';
                    speakBtn.addEventListener('click', () => speakAIAnswer(aiResponse.plain));

                    actionBar.appendChild(speakBtn);
                    contentWrap.append(answerBody, actionBar);
                    aiBubble.append(avatar, contentWrap);

                    chatContainer.appendChild(aiBubble);
                    chatContainer.scrollTop = chatContainer.scrollHeight;

                    // Otomatis bacakan jawaban singkat
                    speakAIAnswer(aiResponse.plain);
                }, 450);
            }

            function generateAIAnswer(question) {
                const q = question.toLowerCase();
                const safeTitle = escapeHtml(ARTICLE_TITLE);
                const safeQuestion = escapeHtml(question);

                // Intent: Ringkasan Berita
                if (q.includes('ringkas') || q.includes('rangkum') || q.includes('kesimpulan') || q.includes('tentang apa') || q
                    .includes('inti')) {
                    const sentences = ARTICLE_BODY.split(/[.!?]+/).filter(s => s.trim().length > 10);
                    const mainSummary = sentences.slice(0, 3).join('. ') + '.';
                    return {
                        html: `Berikut adalah ringkasan dari berita ini:\n\n• <strong>Judul</strong>: ${safeTitle}\n• <strong>Inti Berita</strong>: ${escapeHtml(mainSummary)}`,
                        plain: `Berikut adalah ringkasan dari berita ini. Judul: ${ARTICLE_TITLE}. Inti Berita: ${mainSummary}`,
                    };
                }

                // Intent: Tanggal / Kapan
                if (q.includes('kapan') || q.includes('tanggal') || q.includes('waktu') || q.includes('tahun')) {
                    const dateMatch = ARTICLE_BODY.match(
                        /\b(\d{1,2}\s+(Januari|Februari|Maret|April|Mei|Juni|Juli|Agustus|September|Oktober|November|Desember|\w+)\s+\d{4}|\d{4})\b/i
                        );
                    if (dateMatch) {
                        return {
                            html: `Berdasarkan isi artikel, peristiwa ini tercatat pada waktu <strong>${escapeHtml(dateMatch[0])}</strong>. Berita ini dipublikasikan pada portal resmi Bandung Info Center.`,
                            plain: `Berdasarkan isi artikel, peristiwa ini tercatat pada waktu ${dateMatch[0]}. Berita ini dipublikasikan pada portal resmi Bandung Info Center.`,
                        };
                    }
                    return {
                        html: `Berdasarkan artikel ini, peristiwa terkait berlangsung sesuai lini masa yang diberitakan dalam <em>"${safeTitle}"</em>.`,
                        plain: `Berdasarkan artikel ini, peristiwa terkait berlangsung sesuai lini masa yang diberitakan dalam "${ARTICLE_TITLE}".`,
                    };
                }

                // Intent: Pihak / Siapa
                if (q.includes('siapa') || q.includes('tokoh') || q.includes('pihak') || q.includes('pelaku') || q.includes(
                        'peserta')) {
                    return {
                        html: `Berdasarkan laporan berita ini, pihak yang dibahas berkaitan dengan <strong>${safeTitle}</strong>. Rincian lengkap dapat Anda simak langsung pada paragraf utama artikel.`,
                        plain: `Berdasarkan laporan berita ini, pihak yang dibahas berkaitan dengan ${ARTICLE_TITLE}. Rincian lengkap dapat Anda simak langsung pada paragraf utama artikel.`,
                    };
                }

                // Intent: Hukuman / Ancaman / Penjara / Vonis / Pasal
                if (q.includes('hukum') || q.includes('penjara') || q.includes('ancam') || q.includes('pasal') || q.includes(
                        'tahun penjara') || q.includes('vonis') || q.includes('tuntut')) {
                    const penaltySentences = ARTICLE_BODY.split(/[.!?]+/).filter(s => {
                        const lower = s.toLowerCase();
                        return lower.includes('penjara') || lower.includes('ancam') || lower.includes('pasal') || lower
                            .includes('hukum') || lower.includes('tahun') || lower.includes('jerat');
                    });
                    if (penaltySentences.length > 0) {
                        const bestPenalty = penaltySentences.slice(0, 2).map(s => s.trim()).join('. ') + '.';
                        return {
                            html: `Mengenai ancaman hukuman dalam berita ini:\n\n• ${escapeHtml(bestPenalty)}\n\nKasus ini ditangani sesuai prosedur hukum yang berlaku di wilayah terkait.`,
                            plain: `Mengenai ancaman hukuman dalam berita ini: ${bestPenalty} Kasus ini ditangani sesuai prosedur hukum yang berlaku di wilayah terkait.`,
                        };
                    }
                }

                // Intent: Kronologi / Motif / Mengapa / Penyebab
                if (q.includes('kronologi') || q.includes('motif') || q.includes('mengapa') || q.includes('kenapa') || q
                    .includes('penyebab') || q.includes('alasan') || q.includes('modus')) {
                    const chronoSentences = ARTICLE_BODY.split(/[.!?]+/).filter(s => {
                        const lower = s.toLowerCase();
                        return lower.includes('karena') || lower.includes('diduga') || lower.includes('bermula') ||
                            lower.includes('kronologi') || lower.includes('modus') || lower.includes('motif');
                    });
                    if (chronoSentences.length > 0) {
                        const joined = chronoSentences.slice(0, 2).map(s => s.trim()).join('. ');
                        return {
                            html: `Berdasarkan keterangan artikel mengenai latar belakang dan kronologi peristiwa:\n\n• "${escapeHtml(joined)}."`,
                            plain: `Berdasarkan keterangan artikel mengenai latar belakang dan kronologi peristiwa: ${joined}.`,
                        };
                    }
                }

                // Intent: Tempat / Lokasi / Di mana
                if (q.includes('dimana') || q.includes('di mana') || q.includes('lokasi') || q.includes('tempat') || q.includes(
                        'gedung') || q.includes('kota') || q.includes('daerah')) {
                    const locSentences = ARTICLE_BODY.split(/[.!?]+/).filter(s => {
                        const lower = s.toLowerCase();
                        return lower.includes('bandung') || lower.includes('jalan') || lower.includes('lokasi') || lower
                            .includes('gedung') || lower.includes('kawasan') || lower.includes('wilayah');
                    });
                    if (locSentences.length > 0) {
                        const loc = locSentences[0].trim();
                        return {
                            html: `Mengenai lokasi kejadian:\n\n• "${escapeHtml(loc)}." Peristiwa ini berlangsung di wilayah Kota Bandung.`,
                            plain: `Mengenai lokasi kejadian: ${loc}. Peristiwa ini berlangsung di wilayah Kota Bandung.`,
                        };
                    }
                    return {
                        html: `Peristiwa pada berita ini berlokasi di <strong>Kota Bandung</strong> dan kawasan sekitarnya.`,
                        plain: `Peristiwa pada berita ini berlokasi di Kota Bandung dan kawasan sekitarnya.`,
                    };
                }

                // Default: Cari kalimat paling relevan dengan kata kunci
                const words = q.split(/\s+/).filter(w => w.length > 3);
                const sentences = ARTICLE_BODY.split(/[.!?]+/).filter(s => s.trim().length > 15);

                let bestSentence = '';
                let maxMatch = 0;

                sentences.forEach(s => {
                    let matchCount = 0;
                    words.forEach(w => {
                        if (s.toLowerCase().includes(w)) matchCount++;
                    });
                    if (matchCount > maxMatch) {
                        maxMatch = matchCount;
                        bestSentence = s.trim();
                    }
                });

                if (bestSentence) {
                    return {
                        html: `Berdasarkan isi berita: "${escapeHtml(bestSentence)}." Jika ada rincian lain yang ingin Anda ketahui, silakan tanyakan kembali.`,
                        plain: `Berdasarkan isi berita: ${bestSentence}. Jika ada rincian lain yang ingin Anda ketahui, silakan tanyakan kembali.`,
                    };
                }

                const snippet = ARTICLE_BODY.substring(0, 180);
                return {
                    html: `Pertanyaan Anda: <em>"${safeQuestion}"</em>.\n\nBerdasarkan isi berita <strong>"${safeTitle}"</strong>, informasi utama berkaitan dengan: ${escapeHtml(snippet)}...`,
                    plain: `Pertanyaan Anda: ${question}. Berdasarkan isi berita ${ARTICLE_TITLE}, informasi utama berkaitan dengan: ${snippet}`,
                };
            }

            function speakAIAnswer(text) {
                if (!('speechSynthesis' in window)) return;
                window.speechSynthesis.cancel();
                const utt = new SpeechSynthesisUtterance(text);
                terapkanSuaraTts(utt);
                utt.rate = 1.05;
                window.speechSynthesis.speak(utt);
            }

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            document.addEventListener('DOMContentLoaded', () => {
                nativeAudioEl = document.getElementById('native-audio-player');

                if (HAS_NATIVE_AUDIO && nativeAudioEl) {
                    nativeAudioEl.addEventListener('loadedmetadata', () => {
                        voiceDurationSeconds = Math.round(nativeAudioEl.duration) || estimateReadingDuration(
                            ARTICLE_FULL_TEXT);
                        updatePlayerUI();
                    });
                    nativeAudioEl.addEventListener('timeupdate', () => {
                        voiceElapsedSeconds = Math.round(nativeAudioEl.currentTime);
                        updatePlayerUI();
                    });
                    nativeAudioEl.addEventListener('ended', () => {
                        stopVoiceAudio();
                    });
                }

                voiceDurationSeconds = estimateReadingDuration(ARTICLE_FULL_TEXT);
                updatePlayerUI();

                // Daftar voice di Chrome baru terisi asinkron, jadi dengarkan perubahan
                // sekaligus coba langsung bila browser sudah menyediakannya.
                if (!HAS_NATIVE_AUDIO && 'speechSynthesis' in window) {
                    isiPilihanSuaraTts();
                    window.speechSynthesis.addEventListener('voiceschanged', isiPilihanSuaraTts);
                    setTimeout(isiPilihanSuaraTts, 250);
                }

                window.addEventListener('beforeunload', () => {
                    if ('speechSynthesis' in window) window.speechSynthesis.cancel();
                });
            });
        </script>
    @endpush
@endsection
