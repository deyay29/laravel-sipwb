@extends('layouts.admin')

@section('title', 'Smart Budget')
@section('topbar-title', 'Smart Budget')

@section('content')
<x-admin.page-header
    title="Daftar Paket Smart Budget"
    description="Kelola paket anggaran perjalanan untuk halaman publik. Klik Lihat untuk detail lengkap."
    :action="route('admin.smart-budget.create')"
    action-label="Tambah Paket"
/>

@if ($pakets->count() === 0)
    <div class="rounded-2xl border border-slate-200 bg-white shadow-[0_2px_16px_rgba(26,42,108,0.08)]">
        <x-public.empty-state
            title="Belum ada paket Smart Budget"
            description="Tambahkan paket anggaran pertama Anda."
            icon="fa-calculator"
        />
    </div>
@else
    {{-- Tampilan tabel ringkas untuk layar medium ke atas --}}
    <div class="hidden overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-[0_2px_16px_rgba(26,42,108,0.08)] md:block">
        <table class="w-full min-w-[720px] border-collapse text-sm">
            <thead class="bg-slate-50">
                <tr class="text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-5 py-3.5">No</th>
                    <th class="px-5 py-3.5">Foto</th>
                    <th class="px-5 py-3.5">Paket</th>
                    <th class="px-5 py-3.5">Kategori</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($pakets as $index => $paket)
                    <tr class="transition hover:bg-slate-50">
                        <td class="px-5 py-3.5 text-slate-500">{{ $pakets->firstItem() + $index }}</td>
                        <td class="px-5 py-3.5">
                            <div class="h-12 w-16 overflow-hidden rounded-lg border border-slate-200">
                                <x-public.media :src="$paket->foto" :alt="$paket->nama_paket" icon="fa-calculator"
                                    tone="brand" ratio="h-12" />
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <p class="font-display font-semibold text-slate-800">{{ $paket->nama_paket }}</p>
                            <p class="max-w-[16rem] truncate text-xs text-slate-400" title="{{ $paket->slug }}">{{ $paket->slug }}</p>
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $paket->kategori ?: '-' }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5">
                            <div class="flex items-center justify-end gap-1.5">
                                <button type="button" data-paket-lihat="{{ $paket->id_paket }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-brand-700">
                                    <i class="fas fa-eye text-[10px]"></i> Lihat
                                </button>
                                <a href="{{ route('admin.smart-budget.edit', $paket) }}"
                                   class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-brand-700 transition hover:border-brand-500 hover:bg-brand-50">
                                    <i class="fas fa-pen text-[10px]"></i> Edit
                                </a>
                                <form action="{{ route('admin.smart-budget.destroy', $paket) }}" method="POST"
                                      data-konfirmasi-hapus="Yakin ingin menghapus paket ini?">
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
        @foreach ($pakets as $paket)
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-[0_2px_16px_rgba(26,42,108,0.08)]">
                <div class="flex items-start gap-3">
                    <div class="h-14 w-20 shrink-0 overflow-hidden rounded-lg border border-slate-200">
                        <x-public.media :src="$paket->foto" :alt="$paket->nama_paket" icon="fa-calculator"
                            tone="brand" ratio="h-14" />
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="font-display font-semibold text-slate-800">{{ $paket->nama_paket }}</p>
                        <p class="truncate text-xs text-slate-400" title="{{ $paket->slug }}">{{ $paket->slug }}</p>
                        <p class="mt-1 text-[11px] font-semibold text-slate-500">{{ $paket->kategori ?: '-' }}</p>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-3 gap-2 border-t border-slate-100 pt-4">
                    <button type="button" data-paket-lihat="{{ $paket->id_paket }}"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-brand-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-brand-700">
                        <i class="fas fa-eye text-[10px]"></i> Lihat
                    </button>
                    <a href="{{ route('admin.smart-budget.edit', $paket) }}"
                       class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-brand-700 transition hover:border-brand-500 hover:bg-brand-50">
                        <i class="fas fa-pen text-[10px]"></i> Edit
                    </a>
                    <form action="{{ route('admin.smart-budget.destroy', $paket) }}" method="POST"
                          data-konfirmasi-hapus="Yakin ingin menghapus paket ini?">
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

    {{-- Detail lengkap per paket: disimpan sebagai template, dipakai saat modal dibuka --}}
    @foreach ($pakets as $paket)
        <template data-paket-detail="{{ $paket->id_paket }}">
            <div class="p-6 sm:p-8">
                <div class="overflow-hidden rounded-xl border border-slate-200">
                    <x-public.media :src="$paket->foto" :alt="$paket->nama_paket" icon="fa-calculator"
                        tone="brand" ratio="aspect-[16/9]" />
                </div>

                <div class="mt-5 flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h2 id="paket-detail-title" class="font-display text-xl font-extrabold text-slate-900">
                            {{ $paket->nama_paket }}
                        </h2>
                        <p class="mt-1 break-all text-xs text-slate-400">{{ $paket->slug }}</p>
                    </div>

                    @if ($paket->kategori)
                        <span class="inline-flex shrink-0 items-center rounded-full bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700">
                            <i class="fas fa-tag mr-1.5 text-[10px]"></i> {{ $paket->kategori }}
                        </span>
                    @endif
                </div>

                <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3.5 sm:col-span-2">
                        <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Total Estimasi</dt>
                        <dd class="mt-1 font-display text-lg font-extrabold text-slate-800">
                            Rp {{ number_format($paket->total_estimasi, 0, ',', '.') }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-6 border-t border-slate-100 pt-5">
                    <p class="font-display text-sm font-bold text-slate-800">Deskripsi</p>
                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">
                        {{ $paket->deskripsi ?: '-' }}
                    </p>
                </div>

                @if (! empty($paket->rincian_biaya))
                    <div class="mt-6 border-t border-slate-100 pt-5">
                        <p class="font-display text-sm font-bold text-slate-800">Rincian Biaya</p>
                        <ul class="mt-2 space-y-2">
                            @foreach ($paket->rincian_biaya as $rincian)
                                <li class="flex items-center justify-between gap-4 rounded-lg bg-slate-50 px-3 py-2 text-sm">
                                    <span class="text-slate-600">{{ $rincian['item'] ?? '-' }}</span>
                                    <span class="shrink-0 font-semibold text-slate-800">
                                        Rp {{ number_format((int) ($rincian['biaya'] ?? 0), 0, ',', '.') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </template>
    @endforeach

    {{-- Modal detail --}}
    <div id="paket-detail-modal"
         class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-950/70"
         role="dialog"
         aria-modal="true"
         aria-labelledby="paket-detail-title">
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

<x-public.pagination :paginator="$pakets" class="mt-6" />

@once
    @push('scripts')
        <script>
            (function () {
                const modal = document.getElementById('paket-detail-modal');
                if (!modal) return;

                const isi = modal.querySelector('[data-modal-body]');

                function tutup() {
                    modal.classList.add('hidden');
                    isi.replaceChildren();
                    document.body.classList.remove('overflow-hidden');
                }

                function buka(id) {
                    const templat = document.querySelector('template[data-paket-detail="' + id + '"]');
                    if (!templat) return;

                    isi.replaceChildren(templat.content.cloneNode(true));
                    modal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                    modal.querySelector('[data-modal-close]').focus();
                }

                document.addEventListener('click', function (event) {
                    const tombol = event.target.closest('[data-paket-lihat]');
                    if (tombol) {
                        buka(tombol.dataset.paketLihat);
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
