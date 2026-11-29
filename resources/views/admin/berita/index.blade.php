@extends('layouts.admin')

@section('title', 'Manajemen Berita')
@section('topbar-title', 'Manajemen Berita')

@section('content')
<x-admin.page-header
    title="Kelola Berita"
    description="Berita beserta audio, jumlah dibaca, dan reaksi pembaca. Klik Lihat untuk detail lengkap."
    :action="route('admin.berita.create')"
    action-label="Tambah Berita"
/>

@if ($beritas->count() === 0)
    <div class="rounded-2xl border border-slate-200 bg-white shadow-[0_2px_16px_rgba(26,42,108,0.08)]">
        <x-public.empty-state
            title="Belum ada berita"
            description="Tulis berita pertama Anda."
            icon="fa-newspaper"
        />
    </div>
@else
    {{-- Tampilan tabel ringkas untuk layar medium ke atas --}}
    <div class="hidden overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-[0_2px_16px_rgba(26,42,108,0.08)] md:block">
        <table class="w-full min-w-[720px] border-collapse text-sm">
            <thead class="bg-slate-50">
                <tr class="text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-5 py-3.5">No</th>
                    <th class="px-5 py-3.5">Gambar</th>
                    <th class="px-5 py-3.5">Judul</th>
                    <th class="px-5 py-3.5">Kategori</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($beritas as $index => $row)
                    <tr class="transition hover:bg-slate-50">
                        <td class="px-5 py-3.5 text-slate-500">{{ $beritas->firstItem() + $index }}</td>
                        <td class="px-5 py-3.5">
                            <div class="h-12 w-16 overflow-hidden rounded-lg border border-slate-200">
                                <x-public.media :src="$row->gambar" :alt="$row->judul" icon="fa-newspaper"
                                    tone="brand" ratio="h-12" />
                            </div>
                            @if ($row->audio_url)
                                <p class="mt-1 text-[10px] font-semibold text-violet-600">
                                    <i class="fas fa-volume-high"></i> Audio
                                </p>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <p class="font-display font-semibold text-slate-800">{{ Str::limit($row->judul, 60) }}</p>
                            <p class="max-w-[14rem] truncate text-xs text-slate-400" title="{{ $row->slug }}">{{ $row->slug }}</p>
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5">
                            @if ($row->kategori)
                                <span class="inline-flex rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700">
                                    {{ $row->kategori }}
                                </span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5">
                            <div class="flex items-center justify-end gap-1.5">
                                <button type="button" data-berita-lihat="{{ $row->id_berita }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-brand-700">
                                    <i class="fas fa-eye text-[10px]"></i> Lihat
                                </button>
                                <a href="{{ route('admin.berita.edit', $row) }}"
                                   class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-brand-700 transition hover:border-brand-500 hover:bg-brand-50">
                                    <i class="fas fa-pen text-[10px]"></i> Edit
                                </a>
                                <form action="{{ route('admin.berita.destroy', $row) }}" method="POST"
                                      data-konfirmasi-hapus="Yakin ingin menghapus {{ $row->judul }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-lg bg-rose-500 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-rose-600">
                                        <i class="fas fa-trash text-[10px]"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Tampilan kartu ringkas untuk layar kecil --}}
    <div class="space-y-3 md:hidden">
        @foreach ($beritas as $row)
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-[0_2px_16px_rgba(26,42,108,0.08)]">
                <div class="flex items-start gap-3">
                    <div class="h-14 w-20 shrink-0 overflow-hidden rounded-lg border border-slate-200">
                        <x-public.media :src="$row->gambar" :alt="$row->judul" icon="fa-newspaper"
                            tone="brand" ratio="h-14" />
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="font-display font-semibold text-slate-800">{{ Str::limit($row->judul, 60) }}</p>
                        <p class="truncate text-xs text-slate-400" title="{{ $row->slug }}">{{ $row->slug }}</p>
                        <p class="mt-1 text-[11px] font-semibold text-slate-500">{{ $row->kategori ?: '-' }}</p>
                        @if ($row->audio_url)
                            <p class="mt-1 text-[11px] font-semibold text-violet-600">
                                <i class="fas fa-volume-high"></i> Audio tersedia
                            </p>
                        @endif
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-3 gap-2 border-t border-slate-100 pt-4">
                    <button type="button" data-berita-lihat="{{ $row->id_berita }}"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-brand-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-brand-700">
                        <i class="fas fa-eye text-[10px]"></i> Lihat
                    </button>
                    <a href="{{ route('admin.berita.edit', $row) }}"
                       class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-brand-700 transition hover:border-brand-500 hover:bg-brand-50">
                        <i class="fas fa-pen text-[10px]"></i> Edit
                    </a>
                    <form action="{{ route('admin.berita.destroy', $row) }}" method="POST"
                          data-konfirmasi-hapus="Yakin ingin menghapus {{ $row->judul }}?">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg bg-rose-500 px-3 py-2 text-xs font-semibold text-white transition hover:bg-rose-600">
                            <i class="fas fa-trash text-[10px]"></i> Hapus
                        </button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>

    {{-- Detail lengkap per berita: disimpan sebagai template, dipakai saat modal dibuka --}}
    @foreach ($beritas as $row)
        <template data-berita-detail="{{ $row->id_berita }}">
            <div class="p-6 sm:p-8">
                <div class="flex items-start gap-4">
                    <div class="h-20 w-28 shrink-0 overflow-hidden rounded-xl border border-slate-200">
                        <x-public.media :src="$row->gambar" :alt="$row->judul" icon="fa-newspaper"
                            tone="brand" ratio="h-20" />
                    </div>

                    <div class="min-w-0 flex-1">
                        <h2 id="berita-detail-title" class="font-display text-xl font-extrabold text-slate-900">
                            {{ $row->judul }}
                        </h2>
                        <p class="mt-1 break-all text-xs text-slate-400">{{ $row->slug }}</p>

                        <div class="mt-2.5 flex flex-wrap items-center gap-2">
                            @if ($row->kategori)
                                <span class="inline-flex rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700">
                                    {{ $row->kategori }}
                                </span>
                            @endif
                            @if ($row->audio_url)
                                <span class="inline-flex items-center gap-1 rounded-full bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-700">
                                    <i class="fas fa-volume-high text-[10px]"></i> Audio
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3.5">
                        <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Tanggal Terbit</dt>
                        <dd class="mt-1 font-semibold text-slate-700">{{ $row->tanggal?->format('d M Y H:i') ?? '-' }}</dd>
                    </div>
                    <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3.5">
                        <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Dibaca</dt>
                        <dd class="mt-1 font-semibold text-slate-700">{{ number_format($row->visitor_count, 0, ',', '.') }} kali</dd>
                    </div>
                    <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3.5 sm:col-span-2">
                        <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Reaksi Pembaca</dt>
                        <dd class="mt-1.5 flex flex-wrap gap-4 text-sm font-semibold text-slate-700">
                            <span class="inline-flex items-center gap-1.5">
                                <i class="fas fa-thumbs-up text-brand-500"></i>
                                {{ number_format($row->reaksi?->like_count ?? 0, 0, ',', '.') }} suka
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <i class="fas fa-hands-clapping text-emerald-500"></i>
                                {{ number_format($row->reaksi?->applause_count ?? 0, 0, ',', '.') }} tepuk tangan
                            </span>
                        </dd>
                    </div>
                    @if ($row->audio_url)
                        @php($audioUrl = \App\Support\Media::url($row->audio_url))
                        <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3.5 sm:col-span-2">
                            <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Audio Berita</dt>
                            <dd class="mt-2">
                                @if ($audioUrl)
                                    <audio controls preload="none" class="w-full">
                                        <source src="{{ $audioUrl }}">
                                    </audio>
                                @else
                                    <span class="break-all text-sm font-semibold text-slate-700">{{ $row->audio_url }}</span>
                                @endif
                            </dd>
                        </div>
                    @endif
                </dl>

                <div class="mt-6 border-t border-slate-100 pt-5">
                    <p class="font-display text-sm font-bold text-slate-800">Isi Berita</p>
                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">
                        {{ $row->isi ?: '-' }}
                    </p>
                </div>
            </div>
        </template>
    @endforeach

    {{-- Modal detail --}}
    <div id="berita-detail-modal"
         class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-950/70"
         role="dialog"
         aria-modal="true"
         aria-labelledby="berita-detail-title">
        <div class="flex min-h-screen items-center justify-center p-4 sm:p-6">
            <div class="relative w-full max-w-2xl overflow-hidden rounded-3xl bg-white shadow-2xl">
                <button type="button" data-modal-close
                        class="absolute right-4 top-4 z-10 grid h-9 w-9 place-items-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-slate-200 hover:text-slate-800"
                        aria-label="Tutup detail">
                    <i class="fas fa-xmark"></i>
                </button>
                <div data-modal-body class="max-h-[85vh] overflow-y-auto"></div>
            </div>
        </div>
    </div>
@endif

<x-public.pagination :paginator="$beritas" class="mt-6" />

@once
    @push('scripts')
        <script>
            (function () {
                const modal = document.getElementById('berita-detail-modal');
                if (!modal) return;

                const isi = modal.querySelector('[data-modal-body]');

                function tutup() {
                    modal.classList.add('hidden');
                    isi.replaceChildren();
                    document.body.classList.remove('overflow-hidden');
                }

                function buka(id) {
                    const templat = document.querySelector('template[data-berita-detail="' + id + '"]');
                    if (!templat) return;

                    isi.replaceChildren(templat.content.cloneNode(true));
                    modal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                    modal.querySelector('[data-modal-close]').focus();
                }

                document.addEventListener('click', function (event) {
                    const tombol = event.target.closest('[data-berita-lihat]');
                    if (tombol) {
                        buka(tombol.dataset.beritaLihat);
                        return;
                    }

                    if (event.target.closest('[data-modal-close]') || event.target === modal) {
                        tutup();
                    }
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                        tutup();
                    }
                });
            })();
        </script>
    @endpush
@endonce
@endsection
