@php
    $warnaIkon = [
        'emerald' => 'bg-emerald-50 text-emerald-600',
        'amber' => 'bg-amber-50 text-amber-600',
        'brand' => 'bg-brand-50 text-brand-600',
        'violet' => 'bg-violet-50 text-violet-600',
        'slate' => 'bg-slate-100 text-slate-600',
    ];

    $totalTampil = $modul === 'all' ? $total : ($counts[$modul] ?? 0);
@endphp

@if ($query !== '')
    <div class="mt-8 flex flex-wrap items-center gap-2">
        <span class="mr-1 font-display text-sm font-bold text-slate-500">Filter:</span>

        <a href="{{ route('public.search', ['q' => $query]) }}"
           data-search-filter
           data-modul="all"
           aria-current="{{ $modul === 'all' ? 'true' : 'false' }}"
           @class([
               'inline-flex items-center gap-1.5 rounded-full border px-3.5 py-2 font-display text-xs font-bold transition',
               'border-brand-600 bg-brand-600 text-white shadow-sm' => $modul === 'all',
               'border-slate-200 bg-white text-slate-600 hover:border-brand-300 hover:text-brand-700' => $modul !== 'all',
           ])>
            Semua
            <span class="rounded-full bg-white/20 px-1.5 text-[10px]">{{ $total }}</span>
        </a>

        @foreach ($moduls as $kunci => $meta)
            <a href="{{ route('public.search', ['q' => $query, 'modul' => $kunci]) }}"
               data-search-filter
               data-modul="{{ $kunci }}"
               aria-current="{{ $modul === $kunci ? 'true' : 'false' }}"
               @class([
                   'inline-flex items-center gap-1.5 rounded-full border px-3.5 py-2 font-display text-xs font-bold transition',
                   'border-brand-600 bg-brand-600 text-white shadow-sm' => $modul === $kunci,
                   'border-slate-200 bg-white text-slate-600 hover:border-brand-300 hover:text-brand-700' => $modul !== $kunci,
               ])>
                <i class="fas {{ $meta['icon'] }} text-[10px]"></i>
                {{ $meta['label'] }}
                <span class="rounded-full bg-white/20 px-1.5 text-[10px]">{{ $counts[$kunci] }}</span>
            </a>
        @endforeach
    </div>

    <p class="mt-4 text-sm text-slate-500">
        @if ($modul === 'all')
            Menampilkan hingga 6 hasil per kategori.
        @else
            Hanya menampilkan kategori {{ $moduls[$modul]['label'] }}.
        @endif
    </p>

    @if ($totalTampil === 0)
        <div class="mt-8">
            <x-public.empty-state
                title="Tidak ada hasil ditemukan"
                description="Coba kata kunci lain atau pilih filter kategori yang berbeda."
                icon="fa-magnifying-glass"
            />
        </div>
    @else
        @foreach ($hasil as $kunci => $items)
            @if ($items->isNotEmpty())
                @php $meta = $moduls[$kunci]; @endphp

                <div class="mt-10">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-xl {{ $warnaIkon[$meta['tone']] }}">
                            <i class="fas {{ $meta['icon'] }} text-sm"></i>
                        </span>
                        <div>
                            <h2 class="font-display text-xl font-extrabold text-slate-900">{{ $meta['label'] }}</h2>
                            <p class="text-sm text-slate-500">{{ $items->count() }} hasil untuk “{{ $query }}”</p>
                        </div>
                    </div>

                    <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($items as $item)
                            @if ($kunci === 'wisata')
                                <x-public.content-card
                                    variant="light"
                                    :href="route('public.wisata.show', $item)"
                                    :src="$item->gambar"
                                    :image-alt="$item->nama_wisata"
                                    image-icon="fa-mountain-sun"
                                    image-tone="emerald"
                                    :badge="$item->kategori"
                                    :title="$item->nama_wisata"
                                    :summary="Str::limit($item->deskripsi, 80)"
                                    :meta="[['fas fa-location-dot', $item->lokasi ?: 'Bandung']]"
                                    :note="$item->harga_tiket ? 'Rp'.number_format($item->harga_tiket, 0, ',', '.') : 'Gratis'"
                                />
                            @elseif ($kunci === 'kuliner')
                                <x-public.content-card
                                    variant="light"
                                    :href="route('public.kuliner.show', $item)"
                                    :src="$item->foto"
                                    :image-alt="$item->nama_kuliner"
                                    image-icon="fa-utensils"
                                    image-tone="amber"
                                    :badge="$item->kategori_suhu"
                                    :title="$item->nama_kuliner"
                                    :summary="Str::limit($item->deskripsi, 80)"
                                    :meta="[['fas fa-clock', $item->jam_operasional ?: '-']]"
                                    :note="$item->hargaTampilan() ?: null"
                                />
                            @elseif ($kunci === 'berita')
                                <x-public.content-card
                                    variant="light"
                                    :href="route('public.berita.show', $item)"
                                    :src="$item->gambar"
                                    :image-alt="$item->judul"
                                    image-icon="fa-newspaper"
                                    image-tone="brand"
                                    :badge="$item->kategori"
                                    :title="$item->judul"
                                    :summary="Str::limit(strip_tags($item->isi), 80)"
                                    :meta="[
                                        ['fas fa-calendar', $item->tanggal?->format('d M Y') ?? '-'],
                                        ['fas fa-eye', number_format($item->visitor_count, 0, ',', '.')],
                                    ]"
                                />
                            @elseif ($kunci === 'sejarah')
                                <x-public.content-card
                                    variant="light"
                                    :href="route('public.sejarah.show', $item)"
                                    :src="$item->gambar_utama"
                                    :image-alt="$item->judul_topik"
                                    image-icon="fa-landmark"
                                    image-tone="violet"
                                    :badge="$item->babs_count.' bab'"
                                    :title="$item->judul_topik"
                                    :summary="Str::limit($item->ringkasan, 80)"
                                    :meta="[['fas fa-calendar', $item->created_at->format('d M Y')]]"
                                />
                            @elseif ($kunci === 'galeri')
                                <x-public.content-card
                                    variant="light"
                                    :href="route('public.galeri.show', $item)"
                                    :src="$item->file_gambar"
                                    :image-alt="$item->judul"
                                    image-icon="fa-image"
                                    image-tone="slate"
                                    :badge="$item->kategori_objek"
                                    :title="$item->judul"
                                    :summary="Str::limit($item->keterangan, 80)"
                                    :meta="[['fas fa-images', 'Foto']]"
                                />
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    @endif
@else
    <div class="mt-8 flex flex-col items-center gap-4 rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
        <span class="grid h-14 w-14 place-items-center rounded-full bg-brand-50 text-2xl text-brand-600">
            <i class="fas fa-magnifying-glass"></i>
        </span>
        <div>
            <p class="font-display text-lg font-extrabold text-slate-900">Mulai dengan kata kunci</p>
            <p class="mt-1 text-sm text-slate-500">Coba contoh pencarian berikut untuk melihat hasil dari seluruh modul.</p>
        </div>
        <div class="flex flex-wrap justify-center gap-2">
            @foreach (['Bandung', 'Kuliner', 'Sejarah', 'Wisata'] as $contoh)
                <a href="{{ route('public.search', ['q' => $contoh]) }}"
                   data-search-example="{{ $contoh }}"
                   class="rounded-full border border-slate-200 bg-slate-50 px-3.5 py-1.5 font-display text-xs font-semibold text-slate-600 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700">
                    {{ $contoh }}
                </a>
            @endforeach
        </div>
    </div>
@endif
