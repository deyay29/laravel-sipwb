@extends('layouts.admin')

@section('title', 'Profil Admin')
@section('topbar-title', 'Profil Admin')

@section('content')
<div>
    <x-admin.page-header
        title="Profil Admin"
        description="Kelola identitas dan kata sandi akun admin Anda."
    />

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_2px_16px_rgba(26,42,108,0.08)] lg:p-8">
        <div class="flex flex-col gap-5 rounded-2xl border border-slate-100 bg-slate-50/70 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <span class="grid h-14 w-14 shrink-0 place-items-center overflow-hidden rounded-full bg-gradient-to-br from-brand-500 to-navy-800 font-display text-lg font-bold text-white ring-4 ring-white">
                    @if ($adminUser->fotoProfilUrl())
                        <img src="{{ $adminUser->fotoProfilUrl() }}" alt="{{ $adminUser->name }}" class="h-full w-full object-cover">
                    @else
                        {{ strtoupper(substr($adminUser->name ?? 'A', 0, 1)) }}
                    @endif
                </span>
                <div class="min-w-0">
                    <p class="truncate font-display text-base font-extrabold text-slate-800">{{ $adminUser->name }}</p>
                    <p class="truncate text-xs text-slate-500">{{ $adminUser->email }}</p>
                    <span class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 text-[11px] font-semibold text-brand-700">
                        <i class="fas fa-shield-halved text-[10px]"></i>
                        {{ $adminUser->isAdmin() ? 'Administrator' : 'User' }}
                    </span>
                </div>
            </div>

            <dl class="flex flex-wrap gap-x-8 gap-y-3 text-xs">
                <div>
                    <dt class="font-bold uppercase tracking-wide text-slate-400">Bergabung</dt>
                    <dd class="mt-1 font-semibold text-slate-700">
                        {{ $adminUser->created_at?->format('d M Y') ?? '-' }}
                    </dd>
                </div>
                <div>
                    <dt class="font-bold uppercase tracking-wide text-slate-400">Konten Dibuat</dt>
                    <dd class="mt-1 font-semibold text-slate-700">
                        {{ $adminUser->wisatas()->count() + $adminUser->kuliners()->count() + $adminUser->beritas()->count() + $adminUser->sejarahs()->count() + $adminUser->galeris()->count() }}
                    </dd>
                </div>
            </dl>
        </div>

        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-6 grid gap-5 md:grid-cols-2">
            @csrf
            @method('PUT')

            <div class="md:col-span-2">
                <label for="photo" class="mb-1.5 block font-display text-sm font-semibold text-slate-700">
                    Foto Profil
                </label>

                <div class="mb-3 flex flex-wrap items-center gap-4 rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <label for="photo"
                           class="group relative block h-24 w-24 shrink-0 cursor-pointer overflow-hidden rounded-full border border-slate-200 transition hover:border-brand-500 hover:shadow-md">
                        <div id="foto-preview-saat-ini">
                            <x-public.media :src="$adminUser->photo" :alt="$adminUser->name" icon="fa-user"
                                tone="brand" ratio="h-24" />
                        </div>
                        <img id="foto-preview-img" src="" alt="Preview foto profil baru"
                             class="absolute inset-0 hidden h-full w-full object-cover">
                        <span class="absolute inset-x-0 bottom-0 hidden items-center justify-center gap-1 bg-navy-900/70 py-1 text-[9px] font-semibold text-white group-hover:flex">
                            <i class="fas fa-camera text-[9px]"></i> Ubah
                        </span>
                    </label>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-slate-600">Foto profil</p>
                        <p class="mt-1 truncate text-[11px] text-slate-400">{{ $adminUser->photo ?: 'Belum ada foto profil.' }}</p>
                        <p class="mt-2 text-[11px] text-slate-400">Klik lingkaran foto untuk memilih atau mengganti foto.</p>
                    </div>
                </div>

                <input type="file"
                       id="photo"
                       name="photo"
                       accept="image/jpeg,image/png,image/webp"
                       class="hidden">

                <p class="mt-1.5 text-xs text-slate-400">Format JPG, PNG, atau WebP, maksimal 2 MB.</p>

                @error('photo')
                    <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror

            </div>

            <div>
                <label for="name" class="mb-1.5 block font-display text-sm font-semibold text-slate-700">
                    Nama Lengkap
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $adminUser->name) }}"
                       required
                       autocomplete="name"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                @error('name')
                    <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block font-display text-sm font-semibold text-slate-700">
                    Alamat Email
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email', $adminUser->email) }}"
                       required
                       autocomplete="email"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                @error('email')
                    <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2 border-t border-slate-100 pt-5">
                <p class="font-display text-sm font-bold text-slate-800">Ubah Kata Sandi</p>
                <p class="mt-1 text-xs text-slate-500">
                    Kosongkan bagian ini bila tidak ingin mengganti kata sandi. Masukkan kata sandi saat ini untuk verifikasi, minimal 8 karakter untuk kata sandi baru.
                </p>
            </div>

            <div class="md:col-span-2">
                <label for="current_password" class="mb-1.5 block font-display text-sm font-semibold text-slate-700">
                    Kata Sandi Saat Ini
                </label>
                <input type="password"
                       id="current_password"
                       name="current_password"
                       autocomplete="current-password"
                       placeholder="Wajib diisi bila mengubah kata sandi"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                @error('current_password')
                    <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block font-display text-sm font-semibold text-slate-700">
                    Kata Sandi Baru
                </label>
                <input type="password"
                       id="password"
                       name="password"
                       autocomplete="new-password"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                @error('password')
                    <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block font-display text-sm font-semibold text-slate-700">
                    Ulangi Kata Sandi
                </label>
                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       autocomplete="new-password"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>

            <div class="flex items-center gap-3 border-t border-slate-100 pt-5 md:col-span-2">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-[10px] bg-gradient-to-br from-navy-800 to-brand-600 px-6 py-2.5 font-display text-sm font-semibold text-white transition hover:shadow-[0_8px_24px_rgba(26,42,108,0.35)]">
                    <i class="fas fa-floppy-disk text-xs"></i>
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center rounded-[10px] border border-slate-200 px-5 py-2.5 font-display text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('photo');
            const image = document.getElementById('foto-preview-img');
            const saatIni = document.getElementById('foto-preview-saat-ini');

            if (!input || !image || !saatIni) {
                return;
            }

            input.addEventListener('change', function () {
                const file = input.files && input.files[0];

                if (!file) {
                    image.classList.add('hidden');
                    image.src = '';
                    saatIni.classList.remove('hidden');
                    return;
                }

                image.src = URL.createObjectURL(file);
                image.classList.remove('hidden');
                saatIni.classList.add('hidden');
            });
        });
    </script>
@endpush
