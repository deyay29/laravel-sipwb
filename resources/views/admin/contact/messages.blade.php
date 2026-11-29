@extends('layouts.admin')

@section('title', 'Kritik & Masukan')
@section('topbar-title', 'Kritik & Masukan')

@section('content')
<x-admin.page-header
    title="Kritik, Saran & Masukan"
    description="Daftar kritik, saran, atau masukan pengunjung yang dikirim melalui halaman Kontak. Klik Lihat untuk detail lengkap."
/>

@if ($messages->count() === 0)
    <div class="rounded-2xl border border-slate-200 bg-white shadow-[0_2px_16px_rgba(26,42,108,0.08)]">
        <x-public.empty-state
            title="Belum ada masukan"
            description="Belum ada kritik, saran, atau masukan yang dikirim pengunjung."
            icon="fa-comment-sms"
        />
    </div>
@else
    {{-- Tampilan tabel ringkas untuk layar medium ke atas --}}
    <div class="hidden overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-[0_2px_16px_rgba(26,42,108,0.08)] md:block">
        <table class="w-full min-w-[720px] border-collapse text-sm">
            <thead class="bg-slate-50">
                <tr class="text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-5 py-3.5">No</th>
                    <th class="px-5 py-3.5">Kategori</th>
                    <th class="px-5 py-3.5">Isi Pesan</th>
                    <th class="px-5 py-3.5">Pengirim</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($messages as $index => $row)
                    <tr class="transition hover:bg-slate-50">
                        <td class="px-5 py-3.5 text-slate-500">{{ $messages->firstItem() + $index }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5">
                            <span @class([
                                'inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide',
                                'bg-rose-50 text-rose-700' => $row->kategori === \App\Models\ContactMessage::KATEGORI_KRITIK,
                                'bg-sky-50 text-sky-700' => $row->kategori === \App\Models\ContactMessage::KATEGORI_SARAN,
                                'bg-amber-50 text-amber-700' => $row->kategori === \App\Models\ContactMessage::KATEGORI_MASUKAN,
                            ])>
                                {{ \App\Models\ContactMessage::KATEGORI_LABELS[$row->kategori] ?? ucfirst($row->kategori) }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            <p class="max-w-md truncate text-slate-700" title="{{ $row->pesan }}">{{ $row->pesan }}</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <p class="font-medium text-slate-800">{{ $row->pengirimNama() }}</p>
                            @if ($row->email)
                                <p class="max-w-[12rem] truncate text-xs text-slate-400" title="{{ $row->email }}">{{ $row->email }}</p>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5">
                            <div class="flex items-center justify-end gap-1.5">
                                <button type="button" data-pesan-lihat="{{ $row->id }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-brand-700">
                                    <i class="fas fa-eye text-[10px]"></i> Lihat
                                </button>
                                <form action="{{ route('admin.contact.messages.destroy', $row) }}" method="POST"
                                      data-konfirmasi-hapus="Yakin ingin menghapus pesan ini?">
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
        @foreach ($messages as $row)
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-[0_2px_16px_rgba(26,42,108,0.08)]">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="font-display font-semibold text-slate-800">{{ $row->pengirimNama() }}</p>
                        @if ($row->email)
                            <p class="truncate text-xs text-slate-400" title="{{ $row->email }}">{{ $row->email }}</p>
                        @endif
                    </div>
                    <span @class([
                        'inline-flex shrink-0 items-center rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide',
                        'bg-rose-50 text-rose-700' => $row->kategori === \App\Models\ContactMessage::KATEGORI_KRITIK,
                        'bg-sky-50 text-sky-700' => $row->kategori === \App\Models\ContactMessage::KATEGORI_SARAN,
                        'bg-amber-50 text-amber-700' => $row->kategori === \App\Models\ContactMessage::KATEGORI_MASUKAN,
                    ])>
                        {{ \App\Models\ContactMessage::KATEGORI_LABELS[$row->kategori] ?? ucfirst($row->kategori) }}
                    </span>
                </div>

                <p class="mt-3 line-clamp-2 text-sm leading-relaxed text-slate-600">{{ $row->pesan }}</p>
                <p class="mt-2 text-[11px] text-slate-400">{{ $row->created_at?->format('d M Y H:i') ?? '-' }}</p>

                <div class="mt-4 grid grid-cols-2 gap-2 border-t border-slate-100 pt-4">
                    <button type="button" data-pesan-lihat="{{ $row->id }}"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-brand-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-brand-700">
                        <i class="fas fa-eye text-[10px]"></i> Lihat
                    </button>
                    <form action="{{ route('admin.contact.messages.destroy', $row) }}" method="POST"
                          data-konfirmasi-hapus="Yakin ingin menghapus pesan ini?">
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

    {{-- Detail lengkap per pesan: disimpan sebagai template, dipakai saat modal dibuka --}}
    @foreach ($messages as $row)
        <template data-pesan-detail="{{ $row->id }}">
            <div class="p-6 sm:p-8">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h2 id="pesan-detail-title" class="font-display text-xl font-extrabold text-slate-900">
                            {{ $row->pengirimNama() }}
                        </h2>
                        <p class="mt-1 break-all text-xs text-slate-400">{{ $row->email ?: 'Tanpa email' }}</p>
                    </div>

                    <span @class([
                        'inline-flex shrink-0 items-center rounded-full px-3 py-1.5 text-xs font-bold uppercase tracking-wide',
                        'bg-rose-50 text-rose-700' => $row->kategori === \App\Models\ContactMessage::KATEGORI_KRITIK,
                        'bg-sky-50 text-sky-700' => $row->kategori === \App\Models\ContactMessage::KATEGORI_SARAN,
                        'bg-amber-50 text-amber-700' => $row->kategori === \App\Models\ContactMessage::KATEGORI_MASUKAN,
                    ])>
                        {{ \App\Models\ContactMessage::KATEGORI_LABELS[$row->kategori] ?? ucfirst($row->kategori) }}
                    </span>
                </div>

                <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3.5 sm:col-span-2">
                        <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Tanggal Dikirim</dt>
                        <dd class="mt-1 font-semibold text-slate-700">{{ $row->created_at?->format('d M Y H:i') ?? '-' }}</dd>
                    </div>
                </dl>

                <div class="mt-6 border-t border-slate-100 pt-5">
                    <p class="font-display text-sm font-bold text-slate-800">Isi Pesan</p>
                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">
                        {{ $row->pesan ?: '-' }}
                    </p>
                </div>
            </div>
        </template>
    @endforeach

    {{-- Modal detail --}}
    <div id="pesan-detail-modal"
         class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-950/70"
         role="dialog"
         aria-modal="true"
         aria-labelledby="pesan-detail-title">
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

<x-public.pagination :paginator="$messages" class="mt-6" />

@once
    @push('scripts')
        <script>
            (function () {
                const modal = document.getElementById('pesan-detail-modal');
                if (!modal) return;

                const isi = modal.querySelector('[data-modal-body]');

                function tutup() {
                    modal.classList.add('hidden');
                    isi.replaceChildren();
                    document.body.classList.remove('overflow-hidden');
                }

                function buka(id) {
                    const templat = document.querySelector('template[data-pesan-detail="' + id + '"]');
                    if (!templat) return;

                    isi.replaceChildren(templat.content.cloneNode(true));
                    modal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                    modal.querySelector('[data-modal-close]').focus();
                }

                document.addEventListener('click', function (event) {
                    const tombol = event.target.closest('[data-pesan-lihat]');
                    if (tombol) {
                        buka(tombol.dataset.pesanLihat);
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
