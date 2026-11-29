<aside
    class="admin-sidebar fixed inset-y-0 left-0 z-50 hidden w-[248px] flex-col overflow-y-auto border-r border-white/10 bg-gradient-to-b from-navy-900 via-navy-800 to-navy-900 text-white md:flex">

    <div class="flex justify-center border-b border-white/10 px-5 py-6">
        <img src="{{ asset('images/logo.png') }}" alt="Bandung Info Center" class="h-12 w-auto object-contain">
    </div>

    <p class="px-5 pb-2 pt-6 text-[10px] font-bold uppercase tracking-[1.6px] text-white/35">Menu Utama</p>
    <div aria-label="Menu utama admin" class="px-3">
        <ul class="space-y-1">
            @foreach (config('nav.admin') as $item)
                <li>
                    <a href="{{ route($item['route']) }}" @class([
                        'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] transition',
                        'bg-gradient-to-r from-brand-600 to-brand-700 font-semibold text-white shadow-[0_6px_18px_rgba(37,65,160,0.28)]' => request()->routeIs(
                            $item['pattern']),
                        'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs(
                            $item['pattern']),
                    ])>
                        <span @class([
                            'grid h-8 w-8 shrink-0 place-items-center rounded-lg text-sm transition',
                            'bg-white/25 text-white' => request()->routeIs($item['pattern']),
                            'bg-white/5 text-white/60 group-hover:bg-white/10 group-hover:text-white' => !request()->routeIs(
                                $item['pattern']),
                        ])>
                            <i class="fas {{ $item['icon'] }}"></i>
                        </span>
                        <span class="min-w-0 flex-1 truncate">{{ $item['label'] }}</span>
                        @if (request()->routeIs($item['pattern']))
                            <i class="fas fa-chevron-right text-[10px] opacity-70"></i>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

</aside>
