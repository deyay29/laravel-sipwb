@extends('layouts.app')

@section('title', $query !== '' ? 'Hasil Pencarian: '.$query : 'Pencarian')
@section('description', 'Cari wisata, kuliner, berita, sejarah, dan galeri di Bandung Info Center.')
@section('robots', 'noindex, follow')

@section('content')
<x-public.page-hero
    title="Pencarian"
    subtitle="Cari wisata, kuliner, berita, sejarah, dan galeri. Hasil diperbarui otomatis saat Anda mengetik."
    :breadcrumb="['Beranda' => route('home'), 'Pencarian' => null]"
/>

<section class="mx-auto max-w-[1400px] px-5 py-12 sm:px-6 lg:px-8">
    <div role="search"
         data-search-form
         data-search-action="{{ route('public.search') }}"
         data-suggest-url="{{ route('public.search.suggest') }}"
         data-live-url="{{ route('public.search.live') }}"
         class="relative flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-[0_2px_16px_rgba(15,23,42,0.06)] sm:flex-row sm:items-center sm:p-5">
        <div class="relative flex-1">
            <i class="fas fa-magnifying-glass pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-brand-500"></i>

            <input type="search"
                   name="q"
                   value="{{ $query }}"
                   data-search-input
                   role="combobox"
                   aria-autocomplete="list"
                   aria-expanded="false"
                   autocomplete="off"
                   placeholder="Cari wisata, kuliner, berita, sejarah, atau galeri..."
                   class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-11 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">

            <div data-search-suggestions
                 role="listbox"
                 class="absolute left-0 right-0 top-[calc(100%+8px)] z-50 hidden max-h-[min(60vh,24rem)] overflow-y-auto overscroll-contain touch-pan-y rounded-xl border border-slate-200 bg-white p-2 shadow-[0_16px_40px_rgba(15,23,42,0.18)]"></div>
        </div>

        <button type="button"
                data-search-submit
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-700 px-6 py-3 font-display text-sm font-bold text-white shadow-md shadow-brand-700/20 transition hover:-translate-y-0.5 hover:bg-brand-800">
            <i class="fas fa-magnifying-glass text-xs"></i>
            Cari
        </button>
    </div>

    <div data-search-results>
        @include('public.search.results')
    </div>
</section>
@endsection
