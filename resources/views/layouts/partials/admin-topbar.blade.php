@php
    $admin = auth()->user();
    $inisialAdmin = strtoupper(substr($admin->name ?? 'A', 0, 1));
    $fotoProfil = $admin->fotoProfilUrl();
@endphp

<header
    class="sticky top-0 z-40 flex h-[68px] items-center justify-between gap-4 border-b border-slate-200 bg-white px-5 shadow-[0_1px_3px_rgba(15,23,42,0.04)] lg:px-7">
    <div class="flex min-w-0 items-center gap-3">
        <button type="button"
            class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-slate-200 text-slate-600 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700 md:hidden"
            data-sidebar-toggle aria-label="Buka menu">
            <i class="fas fa-bars"></i>
        </button>

        <div class="min-w-0">
            <h1 class="truncate font-display text-[17px] font-extrabold leading-tight text-slate-800">
                @yield('topbar-title', 'Dashboard')
            </h1>
        </div>
    </div>

    <div class="flex shrink-0 items-center gap-3">
        <a href="{{ route('home') }}" target="_blank" rel="noopener"
            class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700">
            <span class="hidden sm:inline">Lihat Situs Publik</span>
            <i class="fas fa-arrow-up-right-from-square text-xs"></i>
        </a>

        <div class="relative" data-admin-dropdown>
            <button type="button" data-admin-dropdown-toggle aria-expanded="false" aria-haspopup="true"
                class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-left transition hover:border-brand-300 hover:bg-brand-50">
                <span data-foto-profil-pic
                    class="group relative grid h-9 w-9 shrink-0 cursor-pointer place-items-center overflow-hidden rounded-full bg-gradient-to-br from-brand-500 to-navy-800 font-display text-xs font-bold text-white transition hover:ring-2 hover:ring-brand-300">
                    @if ($fotoProfil)
                        <img src="{{ $fotoProfil }}" alt="{{ $admin->name }}" class="h-full w-full object-cover">
                    @else
                        {{ $inisialAdmin }}
                    @endif
                    <span class="absolute inset-0 hidden place-items-center bg-navy-900/60 text-[10px] text-white group-hover:grid">
                        <i class="fas fa-camera"></i>
                    </span>
                </span>
                <span class="hidden lg:block">
                    <span
                        class="block max-w-[140px] truncate text-[13px] font-semibold text-slate-800">{{ $admin->name ?? 'Admin' }}</span>
                    <span class="block text-[11px] font-medium text-slate-400">Administrator</span>
                </span>
                <i class="fas fa-chevron-down text-[10px] text-slate-400 transition"></i>
            </button>

            <div data-admin-dropdown-panel
                class="absolute right-0 top-[calc(100%+10px)] z-50 hidden w-64 rounded-xl border border-slate-200 bg-white p-2 shadow-[0_16px_40px_rgba(15,23,42,0.14)]">
                <div class="flex items-center gap-3 rounded-lg bg-slate-50 px-3 py-2.5">
                    <span data-foto-profil-panel
                        class="grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-full bg-gradient-to-br from-brand-500 to-navy-800 font-display text-sm font-bold text-white">
                        @if ($fotoProfil)
                            <img src="{{ $fotoProfil }}" alt="{{ $admin->name }}" class="h-full w-full object-cover">
                        @else
                            {{ $inisialAdmin }}
                        @endif
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-[13px] font-semibold text-slate-800">{{ $admin->name ?? 'Admin' }}</p>
                        <p class="truncate text-[11px] text-slate-400">{{ $admin->email ?? '' }}</p>
                    </div>
                </div>

                <div class="my-1.5 h-px bg-slate-100"></div>

                <a href="{{ route('admin.profile.edit') }}"
                   class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-left text-[13px] font-semibold text-slate-700 transition hover:bg-brand-50 hover:text-brand-700">
                    <i class="fas fa-user text-xs"></i>
                    Profil Saya
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-left text-[13px] font-semibold text-rose-600 transition hover:bg-rose-50">
                        <i class="fas fa-sign-out-alt text-xs"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <form id="form-foto-profil" action="{{ route('admin.profile.photo') }}" method="POST" enctype="multipart/form-data" class="hidden">
        @csrf
        <input type="file" id="foto-profil-input" name="photo" accept="image/jpeg,image/png,image/webp">
    </form>
</header>

{{-- Sidebar versi mobile (muncul saat tombol menu ditekan) --}}
<div id="admin-sidebar-mobile" class="relative z-50 hidden md:hidden">
    <div data-sidebar-overlay class="fixed inset-0 z-50 bg-slate-900/60"></div>

    <nav class="fixed inset-y-0 left-0 z-[60] flex w-[270px] flex-col overflow-y-auto bg-gradient-to-b from-navy-900 to-navy-800 p-4 text-white"
        aria-label="Menu admin mobile">
        <div class="mb-5 flex justify-center border-b border-white/10 pb-4">
            <img src="{{ asset('images/logo.png') }}" alt="Bandung Info Center" class="h-12 w-auto object-contain">
        </div>

        <p class="pb-2 text-[10px] font-bold uppercase tracking-[1.6px] text-white/35">Menu Utama</p>
        <ul class="space-y-1">
            @foreach (config('nav.admin') as $item)
                <li>
                    <a href="{{ route($item['route']) }}" @class([
                        'flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] transition',
                        'bg-gradient-to-r from-brand-600 to-brand-700 font-semibold text-white' => request()->routeIs(
                            $item['pattern']),
                        'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs(
                            $item['pattern']),
                    ])>
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white/5 text-sm">
                            <i class="fas {{ $item['icon'] }}"></i>
                        </span>
                        <span class="min-w-0 flex-1 truncate">{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach

            <li class="pt-2">
                <a href="{{ route('admin.contact.index') }}" @class([
                    'flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] transition',
                    'bg-white/10 font-semibold text-white' => request()->routeIs(
                        'admin.contact.*'),
                    'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs(
                        'admin.contact.*'),
                ])>
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white/5 text-sm">
                        <i class="fas fa-address-card"></i>
                    </span>
                    <span class="min-w-0 flex-1 truncate">Data Kontak</span>
                </a>
            </li>
        </ul>

    </nav>
</div>

@once
    @push('scripts')
        <script>
            (function() {
                const sidebar = document.getElementById('admin-sidebar-mobile');
                const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
                const sidebarOverlay = sidebar ? sidebar.querySelector('[data-sidebar-overlay]') : null;

                if (!sidebar || !sidebarToggle || !sidebarOverlay) {
                    return;
                }

                function aturSidebar(buka) {
                    sidebar.classList.toggle('hidden', !buka);
                    document.body.classList.toggle('overflow-hidden', buka);
                }

                sidebarToggle.addEventListener('click', function() {
                    aturSidebar(sidebar.classList.contains('hidden'));
                });

                sidebarOverlay.addEventListener('click', function() {
                    aturSidebar(false);
                });

                sidebar.querySelectorAll('a').forEach(function(link) {
                    link.addEventListener('click', function() {
                        aturSidebar(false);
                    });
                });

                document.addEventListener('keydown', function(event) {
                    if (event.key === 'Escape' && !sidebar.classList.contains('hidden')) {
                        aturSidebar(false);
                    }
                });
            })();

            (function() {
                const root = document.querySelector('[data-admin-dropdown]');

                if (!root) {
                    return;
                }

                const toggle = root.querySelector('[data-admin-dropdown-toggle]');
                const panel = root.querySelector('[data-admin-dropdown-panel]');

                function tutup() {
                    panel.classList.add('hidden');
                    toggle.setAttribute('aria-expanded', 'false');
                }

                toggle.addEventListener('click', function(event) {
                    event.stopPropagation();

                    const akanDibuka = panel.classList.contains('hidden');
                    panel.classList.toggle('hidden', !akanDibuka);
                    toggle.setAttribute('aria-expanded', String(akanDibuka));
                });

                document.addEventListener('click', function(event) {
                    if (!root.contains(event.target)) {
                        tutup();
                    }
                });

                document.addEventListener('keydown', function(event) {
                    if (event.key === 'Escape') {
                        tutup();
                    }
                });
            })
            ();

            (function() {
                const avatar = document.querySelector('[data-foto-profil-pic]');
                const panelAvatar = document.querySelector('[data-foto-profil-panel]');
                const input = document.getElementById('foto-profil-input');
                const form = document.getElementById('form-foto-profil');

                if (!avatar || !input || !form) {
                    return;
                }

                avatar.addEventListener('click', function(event) {
                    event.preventDefault();
                    event.stopPropagation();
                    input.click();
                });

                input.addEventListener('change', function() {
                    const file = input.files && input.files[0];

                    if (!file) {
                        return;
                    }

                    const url = URL.createObjectURL(file);

                    [avatar, panelAvatar].forEach(function(target) {
                        if (!target) {
                            return;
                        }

                        target.textContent = '';
                        const img = document.createElement('img');
                        img.src = url;
                        img.alt = 'Foto profil';
                        img.className = 'h-full w-full object-cover';
                        target.appendChild(img);
                    });

                    window.setTimeout(function() {
                        form.submit();
                    }, 250);
                });
            })();
        </script>
    @endpush
@endonce
