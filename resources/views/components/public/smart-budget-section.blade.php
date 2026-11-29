@props([
    'pakets' => [],
    'judul' => 'Estimasi Biaya',
])

@php
    $daftar = collect($pakets);
@endphp

<section id="smart-budget" {{ $attributes->merge(['class' => 'scroll-mt-28']) }}>
    <h2 class="font-display text-2xl font-extrabold text-slate-900">{{ $judul }}</h2>
    <p class="mt-1 text-sm text-slate-500">
        Perkiraan biaya perjalanan di Kota Bandung, disusun agar mudah dibaca.
    </p>

    @if ($daftar->isEmpty())
        <x-public.empty-state class="mt-6" title="Belum ada paket anggaran" icon="fa-wallet" />
    @else
        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($daftar as $paket)
                @php
                    $rincian = collect($paket->rincian_biaya ?? []);
                    $terbesar = $rincian->sortByDesc('biaya')->first();
                @endphp

                <article
                    class="flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_2px_16px_rgba(15,23,42,0.06)] transition hover:shadow-[0_12px_32px_rgba(15,23,42,0.10)]">
                    <x-public.media :src="$paket->foto" :alt="$paket->nama_paket" icon="fa-wallet" tone="navy"
                        ratio="aspect-[4/3]" />

                    <div class="flex flex-1 flex-col p-5">
                        <span @class([
                            'mb-3 self-start rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide',
                            'bg-emerald-50 text-emerald-700' => $paket->kategori === 'Hemat',
                            'bg-sky-50 text-sky-700' => $paket->kategori === 'Keluarga',
                            'bg-violet-50 text-violet-700' => !in_array(
                                $paket->kategori,
                                ['Hemat', 'Keluarga'],
                                true),
                        ])>
                            {{ $paket->kategori ?? 'Umum' }}
                        </span>

                        <h3 class="line-clamp-2 min-h-[2.75rem] font-display text-base font-bold leading-snug text-slate-900">
                            {{ $paket->nama_paket }}
                        </h3>

                        <p class="mt-1 line-clamp-2 min-h-[2.5rem] text-xs leading-relaxed text-slate-500">
                            {{ $paket->deskripsi }}
                        </p>

                        <div class="mt-3 flex-1 border-t border-slate-100 pt-3">
                            @if ($rincian->isNotEmpty())
                                <p class="mb-1 text-[11px] font-bold uppercase tracking-wide text-slate-400">
                                    Rincian biaya
                                </p>
                                <ul class="divide-y divide-slate-100 text-xs">
                                    @foreach ($rincian as $item)
                                        <li class="flex items-center justify-between gap-3 py-1.5">
                                            <span class="truncate text-slate-600">{{ $item['item'] ?? '-' }}</span>
                                            <span class="shrink-0 font-semibold text-slate-800">
                                                Rp{{ number_format($item['biaya'] ?? 0, 0, ',', '.') }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-xs leading-relaxed text-slate-400">
                                    Rincian biaya belum tersedia untuk paket ini.
                                </p>
                            @endif
                        </div>

                        <div class="mt-4 rounded-xl bg-navy-900 px-5 py-4 text-white">
                            <p class="text-[11px] uppercase tracking-widest text-white/60">Total estimasi</p>
                            <p class="mt-0.5 font-display text-xl font-extrabold">
                                Rp{{ number_format($paket->total_estimasi, 0, ',', '.') }}
                            </p>
                            <p class="mt-1 text-[11px] text-white/60">
                                Pos terbesar: {{ $terbesar['item'] ?? 'Belum tersedia' }}
                            </p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
