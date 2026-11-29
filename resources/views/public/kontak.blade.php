@extends('layouts.app')

@section('title', 'Kontak')
@section('description', 'Alamat, nomor telepon, dan kanal resmi Bandung Info Center.')

@section('content')
<x-public.page-hero
    title="Kontak"
    subtitle="Alamat, nomor telepon, email, dan kanal resmi Bandung Info Center."
    :breadcrumb="['Beranda' => route('home'), 'Kontak' => null]"
/>

<section class="mx-auto max-w-[1400px] px-4 py-14 sm:px-6">
    <div class="grid gap-8 lg:grid-cols-5 max-w-[1400px]">
        {{-- Informasi kontak --}}
        <div class="space-y-5 lg:col-span-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_2px_16px_rgba(15,23,42,0.06)]">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                        <i class="fas fa-address-card text-sm"></i>
                    </span>
                    <div>
                        <h2 class="font-display text-lg font-extrabold text-slate-900">Informasi Kontak</h2>
                        <p class="text-xs text-slate-500">Hubungi kami melalui kanal resmi berikut.</p>
                    </div>
                </div>

                <dl class="mt-5 space-y-5 text-sm">
                    <div class="flex gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                            <i class="fas fa-location-dot text-sm"></i>
                        </span>
                        <div class="min-w-0">
                            <dt class="font-display text-[11px] font-bold uppercase tracking-wide text-slate-400">Alamat</dt>
                            <dd class="mt-1 leading-relaxed text-slate-700">
                                {{ $contact->address ?? 'Belum ada data alamat.' }}
                            </dd>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                            <i class="fas fa-envelope text-sm"></i>
                        </span>
                        <div class="min-w-0">
                            <dt class="font-display text-[11px] font-bold uppercase tracking-wide text-slate-400">Email</dt>
                            <dd class="mt-1">
                                @if ($contact->email)
                                    <a href="mailto:{{ $contact->email }}" class="font-medium text-brand-700 transition hover:text-brand-800 hover:underline">
                                        {{ $contact->email }}
                                    </a>
                                @else
                                    <span class="text-slate-500">Belum ada data email.</span>
                                @endif
                            </dd>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                            <i class="fas fa-phone text-sm"></i>
                        </span>
                        <div class="min-w-0">
                            <dt class="font-display text-[11px] font-bold uppercase tracking-wide text-slate-400">Telepon</dt>
                            <dd class="mt-1 text-slate-700">
                                @if ($contact->phone)
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact->phone) }}" class="font-medium text-brand-700 transition hover:text-brand-800 hover:underline">
                                        {{ $contact->phone }}
                                    </a>
                                @else
                                    <span class="text-slate-500">Belum ada data telepon.</span>
                                @endif
                            </dd>
                        </div>
                    </div>
                </dl>
            </div>

            @php
                $safeFacebook = $contact->facebook && preg_match('#^https?://#i', $contact->facebook) ? $contact->facebook : null;
                $safeInstagram = $contact->instagram && preg_match('#^https?://#i', $contact->instagram) ? $contact->instagram : null;
            @endphp

            @if ($safeFacebook || $safeInstagram)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_2px_16px_rgba(15,23,42,0.06)]">
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                            <i class="fas fa-share-nodes text-sm"></i>
                        </span>
                        <div>
                            <h2 class="font-display text-lg font-extrabold text-slate-900">Media Sosial</h2>
                            <p class="text-xs text-slate-500">Ikuti kabar terbaru dari kami.</p>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-3">
                        @if ($safeFacebook)
                            <a href="{{ $safeFacebook }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 rounded-full bg-[#1877f2] px-5 py-2.5 font-display text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:opacity-95 hover:shadow-md">
                                <i class="fab fa-facebook-f text-xs"></i>
                                Facebook
                            </a>
                        @endif

                        @if ($safeInstagram)
                            <a href="{{ $safeInstagram }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#f58529] via-[#dd2a7b] to-[#8134af] px-5 py-2.5 font-display text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:opacity-95 hover:shadow-md">
                                <i class="fab fa-instagram text-xs"></i>
                                Instagram
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- Peta --}}
        <div class="lg:col-span-3">
            <div class="flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_2px_16px_rgba(15,23,42,0.06)]">
                @php
                    // Nilai peta dari admin bisa berupa kode <iframe> maupun URL
                    // biasa. Keduanya dinormalisasi jadi iframe yang aman
                    // (whitelist domain Google Maps), supaya URL mentah tidak
                    // tampil sebagai teks dan tidak ada markup berbahaya yang
                    // ikut ter-render.
                    $petaIframe = \App\Support\MapEmbed::toSafeIframe($contact->map_embed);
                    $mapsUrl = $contact->address
                        ? 'https://www.google.com/maps/search/?api=1&query='.urlencode($contact->address)
                        : null;
                @endphp

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                            <i class="fas fa-map-location-dot text-sm"></i>
                        </span>
                        <div>
                            <p class="font-display text-base font-extrabold text-slate-900">Lokasi Kami</p>
                            <p class="text-xs text-slate-500">Temukan posisi kantor Bandung Info Center.</p>
                        </div>
                    </div>

                    @if ($mapsUrl)
                        <a href="{{ $mapsUrl }}"
                           target="_blank"
                           rel="noopener"
                           class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 px-3 py-1.5 font-display text-xs font-semibold text-slate-600 transition hover:border-brand-500 hover:bg-brand-50 hover:text-brand-700">
                            <i class="fas fa-up-right-from-square text-[10px]"></i>
                            Buka di Maps
                        </a>
                    @endif
                </div>

                @if ($petaIframe)
                    <div class="min-h-[380px] flex-1">{!! $petaIframe !!}</div>
                @else
                    <div class="flex min-h-[380px] flex-1 flex-col items-center justify-center gap-3 px-6 text-center">
                        <span class="grid h-14 w-14 place-items-center rounded-full bg-slate-100 text-2xl text-slate-400">
                            <i class="fas fa-map-location-dot"></i>
                        </span>
                        <p class="font-display text-base font-bold text-slate-800">Peta belum ditampilkan</p>
                        <p class="max-w-xs text-sm text-slate-500">
                            Admin dapat menambahkan kode embed Google Maps melalui panel admin.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Form kirim kritik, saran, atau masukan (mode anonim) --}}
    <div class="mt-8">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_2px_16px_rgba(15,23,42,0.06)] sm:p-8">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-5">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                    <i class="fas fa-comment-dots text-base"></i>
                </span>
                <div>
                    <h2 class="font-display text-xl font-extrabold text-slate-900">Kirim Kritik, Saran &amp; Masukan</h2>
                    <p class="mt-0.5 text-sm leading-relaxed text-slate-500">
                        Bantu kami meningkatkan layanan publik. Pengiriman dilakukan secara <strong class="font-semibold text-slate-700">anonim</strong>, tanpa perlu mengisi nama atau email.
                    </p>
                </div>
            </div>

            <form action="{{ route('public.kontak.kirim') }}" method="POST" class="mt-6 space-y-5">
                @csrf

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label for="kategori" class="mb-1.5 block font-display text-sm font-semibold text-slate-700">
                            Kategori <span class="text-rose-500">*</span>
                        </label>
                        <select id="kategori"
                                name="kategori"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                            <option value="">-- Pilih kategori --</option>
                            <option value="kritik">Kritik</option>
                            <option value="saran">Saran</option>
                            <option value="masukan">Masukan</option>
                        </select>
                        <p class="mt-1.5 text-xs text-slate-400">Pilih jenis masukan yang ingin Anda sampaikan.</p>
                    </div>

                    <div class="flex items-center gap-3 rounded-xl border border-brand-100 bg-brand-50/60 p-4">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-white text-brand-600 shadow-sm">
                            <i class="fas fa-user-slash text-xs"></i>
                        </span>
                        <p class="text-xs leading-relaxed text-slate-600">
                            <strong class="font-display font-bold text-slate-800">Anonim.</strong>
                            Nama dan email tidak wajib diisi dan tidak akan diajukan kepada pengirim.
                        </p>
                    </div>
                </div>

                <div>
                    <label for="pesan" class="mb-1.5 block font-display text-sm font-semibold text-slate-700">
                        Pesan <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="pesan"
                              name="pesan"
                              rows="5"
                              maxlength="5000"
                              required
                              placeholder="Ceritakan kritik, saran, atau masukan Anda..."
                              class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm leading-relaxed outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"></textarea>
                    <p class="mt-1.5 text-xs text-slate-400">Maksimal 5.000 karakter.</p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-5">
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-br from-navy-800 to-brand-600 px-6 py-3 font-display text-sm font-semibold text-white shadow-lg shadow-brand-800/20 transition hover:-translate-y-0.5 hover:shadow-[0_8px_24px_rgba(26,42,108,0.35)]">
                        <i class="fas fa-paper-plane text-xs"></i>
                        Kirim Masukan
                    </button>
                    <p class="text-xs text-slate-400">
                        Masukan Anda akan langsung tersimpan tanpa proses balasan admin.
                    </p>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
