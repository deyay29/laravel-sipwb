@extends('layouts.app')

@section('title', $bab->judul_bab)
@section('description', Str::limit(strip_tags($bab->isi_bab ?? ''), 160))

@section('content')
    <x-public.page-hero :title="'Bab ' . $bab->nomor_bab . ' — ' . $bab->judul_bab" :breadcrumb="[
        'Sejarah' => route('public.sejarah'),
        Str::limit($topik->judul_topik, 30) => route('public.sejarah.show', $topik),
        'Bab ' . $bab->nomor_bab => null,
    ]" />

    <section class="mx-auto max-w-[1400px] px-4 py-12 sm:px-6">
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('public.sejarah.show', $topik) }}"
                class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 font-display text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:border-brand-200 hover:text-brand-700 hover:shadow-md">
                <i class="fas fa-arrow-left text-xs"></i>
                Kembali ke {{ $topik->judul_topik }}
            </a>

            <x-public.share-buttons :title="'Bab ' . $bab->nomor_bab . ' — ' . $bab->judul_bab" />
        </div>

        <div class="grid gap-10 lg:grid-cols-4">
            {{-- Daftar bab --}}
            <aside class="lg:col-span-1">
                <div
                    class="sticky top-24 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_2px_16px_rgba(15,23,42,0.06)]">
                    <div class="flex items-center justify-between gap-2 border-b border-slate-100 bg-slate-50 px-5 py-3.5">
                        <p class="flex items-center gap-2 font-display text-sm font-bold text-slate-800">
                            <i class="fas fa-list-ol text-xs text-brand-600"></i>
                            Daftar Bab
                        </p>
                        <span class="rounded-full bg-white px-2 py-0.5 font-display text-[11px] font-bold text-slate-500">
                            {{ $topik->babs->count() }}
                        </span>
                    </div>

                    <ul>
                        @foreach ($topik->babs as $item)
                            <li class="border-b border-slate-100 last:border-b-0">
                                <a href="{{ route('public.sejarah.bab', [$topik, $item->nomor_bab]) }}"
                                    @class([
                                        'flex items-start gap-3 px-4 py-3 text-sm transition',
                                        'bg-gradient-to-r from-brand-600 to-brand-700 font-semibold text-white' =>
                                            $item->id_bab === $bab->id_bab,
                                        'text-slate-600 hover:bg-brand-50 hover:text-brand-700' =>
                                            $item->id_bab !== $bab->id_bab,
                                    ])>
                                    <span @class([
                                        'grid h-7 w-7 shrink-0 place-items-center rounded-lg font-display text-[11px] font-bold',
                                        'bg-white/20 text-white' => $item->id_bab === $bab->id_bab,
                                        'bg-brand-50 text-brand-700' => $item->id_bab !== $bab->id_bab,
                                    ])>
                                        {{ $item->nomor_bab }}
                                    </span>

                                    <span class="min-w-0 flex-1 leading-snug">{{ $item->judul_bab }}</span>

                                    @if ($item->id_bab === $bab->id_bab)
                                        <i class="fas fa-bookmark mt-0.5 text-[10px] text-white/70"></i>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <div class="border-t border-slate-100 p-3">
                        <a href="{{ route('public.sejarah.show', $topik) }}"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-100 px-3 py-2.5 font-display text-xs font-bold text-slate-700 transition hover:bg-slate-200">
                            <i class="fas fa-arrow-left text-[10px]"></i>
                            Kembali ke topik
                        </a>
                    </div>
                </div>
            </aside>

            {{-- Isi bab --}}
            <article class="lg:col-span-3">
                @php
                    $totalBab = $topik->babs->count();
                    $waktuBaca = max(1, (int) ceil(str_word_count(strip_tags($bab->isi_bab ?? '')) / 200));
                @endphp

                <div
                    class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_2px_16px_rgba(15,23,42,0.06)]">
                    <div class="border-b border-slate-100 p-6 sm:p-8">
                        <div class="flex flex-wrap items-center gap-2">
                            <span
                                class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3.5 py-1.5 font-display text-xs font-bold text-brand-700">
                                <i class="fas fa-book-open text-[10px]"></i>
                                Bab {{ $bab->nomor_bab }}@if ($totalBab)
                                    dari {{ $totalBab }}
                                @endif
                            </span>

                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1.5 font-display text-xs font-semibold text-slate-600">
                                <i class="fas fa-clock text-[10px]"></i>
                                ± {{ $waktuBaca }} menit baca
                            </span>
                        </div>

                        <h1 class="mt-4 font-display text-3xl font-extrabold leading-tight text-slate-900">
                            {{ $bab->judul_bab }}
                        </h1>

                        <p class="mt-2 flex flex-wrap items-center gap-1.5 text-sm text-slate-500">
                            <i class="fas fa-landmark text-xs text-brand-500"></i>
                            Bagian dari
                            <a href="{{ route('public.sejarah.show', $topik) }}"
                                class="font-display font-semibold text-brand-700 transition hover:text-brand-800 hover:underline">
                                {{ $topik->judul_topik }}
                            </a>
                        </p>
                    </div>

                    @if ($bab->gambar)
                        <x-public.media :src="$bab->gambar" :alt="$bab->judul_bab" icon="fa-book-open" tone="violet"
                            ratio="aspect-[21/9]" class="w-full" />
                    @endif

                    <div class="p-6 text-[1.05rem] leading-[1.95] text-slate-700 sm:p-8">
                        {!! nl2br(e($bab->isi_bab)) !!}
                    </div>
                </div>

                {{-- Navigasi bab --}}
                @php
                    $sebelumnya = $topik->babs->where('nomor_bab', '<', $bab->nomor_bab)->last();
                    $selanjutnya = $topik->babs->where('nomor_bab', '>', $bab->nomor_bab)->first();
                @endphp

                <nav aria-label="Navigasi bab" class="mt-6 grid gap-3 sm:grid-cols-2">
                    @if ($sebelumnya)
                        <a href="{{ route('public.sejarah.bab', [$topik, $sebelumnya->nomor_bab]) }}"
                            class="group flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-[0_2px_16px_rgba(15,23,42,0.06)] transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-md">
                            <span
                                class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-slate-100 text-slate-500 transition group-hover:bg-brand-50 group-hover:text-brand-600">
                                <i class="fas fa-chevron-left text-xs"></i>
                            </span>
                            <span class="min-w-0 text-left">
                                <span class="block text-[11px] font-semibold uppercase tracking-wide text-slate-400">Bab
                                    sebelumnya</span>
                                <span
                                    class="mt-0.5 block truncate font-display text-sm font-bold text-slate-800 transition group-hover:text-brand-700">
                                    {{ $sebelumnya->judul_bab }}
                                </span>
                            </span>
                        </a>
                    @endif

                    @if ($selanjutnya)
                        <a href="{{ route('public.sejarah.bab', [$topik, $selanjutnya->nomor_bab]) }}"
                            class="group flex items-center justify-end gap-3 rounded-2xl border border-slate-200 bg-white p-4 text-right shadow-[0_2px_16px_rgba(15,23,42,0.06)] transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-md sm:col-start-2">
                            <span class="min-w-0">
                                <span class="block text-[11px] font-semibold uppercase tracking-wide text-slate-400">Bab
                                    selanjutnya</span>
                                <span
                                    class="mt-0.5 block truncate font-display text-sm font-bold text-slate-800 transition group-hover:text-brand-700">
                                    {{ $selanjutnya->judul_bab }}
                                </span>
                            </span>
                            <span
                                class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600 transition group-hover:bg-brand-600 group-hover:text-white">
                                <i class="fas fa-chevron-right text-xs"></i>
                            </span>
                        </a>
                    @endif
                </nav>
            </article>
        </div>
    </section>
@endsection
