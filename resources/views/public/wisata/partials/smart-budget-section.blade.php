{{--
    Kategori Smart Budget Wisata Bandung
    - Sesuai dengan tampilan pada tangkapan layar 3
    - Slider Lama Liburan & Slider Jumlah Orang
    - Pilihan Paket: Hemat, Sedang, Nyaman
    - Rincian: Penginapan, Makan, Transportasi, Tiket Wisata, Total Perkiraan
    - Ukuran frame disesuaikan penuh dengan frame katalog destinasi (w-full)
--}}
@php
    $opsiTierBudget = $kategoriBudgetOptions ?? [
        'hemat' => 'Hemat',
        'sedang' => 'Sedang',
        'nyaman' => 'Nyaman',
    ];

    $tierBudgetAwal = in_array($kategoriBudgetTerpilih ?? null, array_keys($opsiTierBudget), true)
        ? $kategoriBudgetTerpilih
        : 'sedang';

    // Teks saran disimpan di server agar bisa dirender langsung dan dipakai
    // ulang oleh JavaScript saat pengunjung mengganti kategori.
    $saranTierBudget = [
        'hemat' => [
            'title' => 'Saran Kunjungan Kategori Hemat:',
            'desc' =>
                'Cocok untuk destinasi gratis atau bertiket murah, kuliner kaki lima legendaris, dan transportasi publik seperti Trans Metro Bandung.',
        ],
        'sedang' => [
            'title' => 'Saran Kunjungan Kategori Sedang:',
            'desc' =>
                'Cocok untuk destinasi sejarah dan museum, berburu foto di kawasan kota, menikmati kafe hits, serta sewa motor atau taksi online.',
        ],
        'nyaman' => [
            'title' => 'Saran Kunjungan Kategori Nyaman:',
            'desc' =>
                'Cocok untuk wisata alam dan destinasi premium, reservasi restoran keluarga ternama, serta rental mobil pribadi.',
        ],
    ];

    $saranAwal = $saranTierBudget[$tierBudgetAwal];
    $contohAwal = $contohBudget[$tierBudgetAwal] ?? [];
    $teksContohAwal = $contohAwal !== [] ? ' Contoh destinasi: ' . implode(', ', $contohAwal) . '.' : '';
@endphp

<div id="smart-budget-tab-content" class="w-full">
    <div class="w-full">

        <div class="grid gap-6 lg:grid-cols-2 lg:items-start">

            {{-- ==================== KOLOM KIRI: INPUT SLIDER & TIER (col-span-12 lg:col-span-6) ==================== --}}
            <div
                class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-[0_2px_16px_rgba(15,23,42,0.06)] space-y-6">

                <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="font-display text-lg font-extrabold text-slate-900">
                            Atur Rencana Perjalanan
                        </h3>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Sesuaikan durasi hari dan jumlah rombongan liburan Anda.
                        </p>
                    </div>
                    <div class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-brand-50 text-sm text-brand-600">
                        <i class="fas fa-sliders"></i>
                    </div>
                </div>

                {{-- 1. Input Slider Lama Liburan --}}
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <label for="sb-range-days" class="flex items-center gap-2.5">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-600">
                                <i class="fas fa-calendar-days text-xs"></i>
                            </span>
                            <span>
                                <span class="block font-display text-sm font-bold text-slate-800">Lama liburan</span>
                                <span class="block text-[11px] text-slate-400">1 - 14 hari</span>
                            </span>
                        </label>
                        <span class="shrink-0 rounded-lg bg-brand-50 px-2.5 py-1 font-display text-sm font-extrabold text-brand-700">
                            <span id="sb-display-days">2</span> hari
                        </span>
                    </div>
                    <input type="range" id="sb-range-days" min="1" max="14" value="2" step="1"
                        oninput="calculateSmartBudget()"
                        class="h-2 w-full cursor-pointer appearance-none rounded-full bg-slate-200 accent-brand-600 focus:outline-none [&::-webkit-slider-thumb]:h-5 [&::-webkit-slider-thumb]:w-5 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:border-2 [&::-webkit-slider-thumb]:border-white [&::-webkit-slider-thumb]:bg-brand-600 [&::-webkit-slider-thumb]:shadow-md [&::-webkit-slider-thumb]:transition [&::-moz-range-thumb]:h-5 [&::-moz-range-thumb]:w-5 [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:border-2 [&::-moz-range-thumb]:border-white [&::-moz-range-thumb]:bg-brand-600">
                </div>

                {{-- 2. Input Slider Jumlah Orang --}}
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <label for="sb-range-people" class="flex items-center gap-2.5">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-600">
                                <i class="fas fa-user-group text-xs"></i>
                            </span>
                            <span>
                                <span class="block font-display text-sm font-bold text-slate-800">Jumlah orang</span>
                                <span class="block text-[11px] text-slate-400">1 - 10 orang</span>
                            </span>
                        </label>
                        <span class="shrink-0 rounded-lg bg-brand-50 px-2.5 py-1 font-display text-sm font-extrabold text-brand-700">
                            <span id="sb-display-people">2</span> orang
                        </span>
                    </div>
                    <input type="range" id="sb-range-people" min="1" max="10" value="2" step="1"
                        oninput="calculateSmartBudget()"
                        class="h-2 w-full cursor-pointer appearance-none rounded-full bg-slate-200 accent-brand-600 focus:outline-none [&::-webkit-slider-thumb]:h-5 [&::-webkit-slider-thumb]:w-5 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:border-2 [&::-webkit-slider-thumb]:border-white [&::-webkit-slider-thumb]:bg-brand-600 [&::-webkit-slider-thumb]:shadow-md [&::-webkit-slider-thumb]:transition [&::-moz-range-thumb]:h-5 [&::-moz-range-thumb]:w-5 [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:border-2 [&::-moz-range-thumb]:border-white [&::-moz-range-thumb]:bg-brand-600">
                </div>

                {{-- 3. Pilihan Gaya Anggaran (Hemat, Sedang, Nyaman) --}}
                <div>
                    <p class="mb-2 block font-display text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Pilihan Gaya Liburan
                    </p>
                    <div class="grid grid-cols-3 gap-2 rounded-2xl border border-slate-200/60 bg-slate-100/80 p-1.5">
                        <button type="button" id="sb-btn-tier-hemat" onclick="setBudgetTier('hemat')"
                            aria-pressed="{{ $tierBudgetAwal === 'hemat' ? 'true' : 'false' }}"
                            @class([
                                'sb-tier-btn flex flex-col items-center justify-center gap-1 rounded-xl px-1 py-2.5 text-center font-display text-xs font-bold transition',
                                'bg-brand-600 text-white shadow-sm' => $tierBudgetAwal === 'hemat',
                                'text-slate-600 hover:bg-white hover:text-slate-900' => $tierBudgetAwal !== 'hemat',
                            ])>
                            <i class="fas fa-coins text-[13px]"></i>
                            <span>Hemat</span>
                        </button>
                        <button type="button" id="sb-btn-tier-sedang" onclick="setBudgetTier('sedang')"
                            aria-pressed="{{ $tierBudgetAwal === 'sedang' ? 'true' : 'false' }}"
                            @class([
                                'sb-tier-btn flex flex-col items-center justify-center gap-1 rounded-xl px-1 py-2.5 text-center font-display text-xs font-bold transition',
                                'bg-brand-600 text-white shadow-sm' => $tierBudgetAwal === 'sedang',
                                'text-slate-600 hover:bg-white hover:text-slate-900' => $tierBudgetAwal !== 'sedang',
                            ])>
                            <i class="fas fa-scale-balanced text-[13px]"></i>
                            <span>Sedang</span>
                        </button>
                        <button type="button" id="sb-btn-tier-nyaman" onclick="setBudgetTier('nyaman')"
                            aria-pressed="{{ $tierBudgetAwal === 'nyaman' ? 'true' : 'false' }}"
                            @class([
                                'sb-tier-btn flex flex-col items-center justify-center gap-1 rounded-xl px-1 py-2.5 text-center font-display text-xs font-bold transition',
                                'bg-brand-600 text-white shadow-sm' => $tierBudgetAwal === 'nyaman',
                                'text-slate-600 hover:bg-white hover:text-slate-900' => $tierBudgetAwal !== 'nyaman',
                            ])>
                            <i class="fas fa-gem text-[13px]"></i>
                            <span>Nyaman</span>
                        </button>
                    </div>
                </div>

                {{-- Rekomendasi Wisata Sesuai Budget --}}
                <div class="flex items-start gap-3 rounded-2xl border border-brand-100 bg-brand-50/70 p-5">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-600 text-xs text-white shadow-sm">
                        <i class="fas fa-lightbulb"></i>
                    </span>
                    <div class="text-xs leading-relaxed">
                        <p id="sb-tier-recommendation-title" class="font-display font-bold text-slate-900">
                            {{ $saranAwal['title'] }}
                        </p>
                        <p id="sb-tier-recommendation-desc" class="mt-1 text-slate-600">
                            {{ $saranAwal['desc'] . $teksContohAwal }}
                        </p>
                    </div>
                </div>

            </div>

            {{-- ==================== KOLOM KANAN: RINCIAN BIAYA & TOTAL (col-span-12 lg:col-span-6) ==================== --}}
            <div
                class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-[0_2px_16px_rgba(15,23,42,0.06)] space-y-5">

                <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                    <div>
                        <h3 class="font-display text-lg font-extrabold text-slate-900">
                            Estimasi Rincian Biaya
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Kalkulasi otomatis berdasarkan parameter pilihan.
                        </p>
                    </div>
                    <div class="grid h-10 w-10 place-items-center rounded-full bg-brand-50 text-brand-600 text-sm">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>

                {{-- 4. Rincian Biaya --}}
                <div class="space-y-2.5 pt-2">
                    <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/70 px-4 py-3 text-sm">
                        <span class="flex items-center gap-2.5 font-medium text-slate-600">
                            <span class="grid h-8 w-8 place-items-center rounded-lg bg-white text-brand-600 shadow-sm">
                                <i class="fas fa-hotel text-xs"></i>
                            </span>
                            Penginapan
                        </span>
                        <span id="sb-cost-penginapan" class="font-display font-bold text-slate-800">Rp 0</span>
                    </div>

                    <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/70 px-4 py-3 text-sm">
                        <span class="flex items-center gap-2.5 font-medium text-slate-600">
                            <span class="grid h-8 w-8 place-items-center rounded-lg bg-white text-brand-600 shadow-sm">
                                <i class="fas fa-utensils text-xs"></i>
                            </span>
                            Makan
                        </span>
                        <span id="sb-cost-makan" class="font-display font-bold text-slate-800">Rp 0</span>
                    </div>

                    <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/70 px-4 py-3 text-sm">
                        <span class="flex items-center gap-2.5 font-medium text-slate-600">
                            <span class="grid h-8 w-8 place-items-center rounded-lg bg-white text-brand-600 shadow-sm">
                                <i class="fas fa-car text-xs"></i>
                            </span>
                            Transportasi
                        </span>
                        <span id="sb-cost-transport" class="font-display font-bold text-slate-800">Rp 0</span>
                    </div>

                    <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/70 px-4 py-3 text-sm">
                        <span class="flex items-center gap-2.5 font-medium text-slate-600">
                            <span class="grid h-8 w-8 place-items-center rounded-lg bg-white text-brand-600 shadow-sm">
                                <i class="fas fa-ticket text-xs"></i>
                            </span>
                            Tiket wisata
                        </span>
                        <span id="sb-cost-tiket" class="font-display font-bold text-slate-800">Rp 0</span>
                    </div>
                </div>

                {{-- Total perkiraan --}}
                <div class="flex flex-col gap-3 rounded-2xl border border-brand-200 bg-brand-50 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="flex items-center gap-2 font-display text-sm font-bold text-brand-900">
                            <i class="fas fa-calculator text-brand-600"></i>
                            Total perkiraan
                        </p>
                        <p class="mt-1 text-[11px] text-brand-700">Perkiraan kasar berdasarkan tarif rata-rata.</p>
                    </div>
                    <span id="sb-cost-total" class="font-display text-2xl font-extrabold text-brand-700 sm:text-right">
                        Rp 0
                    </span>
                </div>

                {{-- Tombol aksi ke katalog --}}
                <div class="space-y-2">
                    <p class="text-[11px] leading-relaxed text-slate-400">
                        Katalog destinasi otomatis difilter sesuai gaya liburan yang dipilih.
                    </p>
                    <a id="sb-catalog-link"
                        href="{{ route('public.wisata', ['budget' => $tierBudgetAwal]) }}#destinasi"
                        data-base-url="{{ route('public.wisata') }}"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-navy-800 to-brand-600 py-3 px-6 font-display text-xs font-bold text-white shadow-md transition hover:shadow-lg active:scale-95">
                        <i class="fas fa-map-location-dot"></i>
                        <span>Jelajahi Katalog Destinasi</span>
                        <span id="sb-catalog-tier-label"
                            class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide">
                            {{ $opsiTierBudget[$tierBudgetAwal] }}
                        </span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

            </div>

        </div>

    </div>
</div>

<script>
    /**
     * Logika Perhitungan Smart Budget Wisata Bandung
     * Dikalibrasikan secara presisi agar (2 hari, 2 orang, Sedang) menghasilkan Rp 1.490.000
     */
    let currentBudgetTier = @json($tierBudgetAwal);

    // Saran per kategori dirender dari server, termasuk contoh destinasi yang
    // diambil dari katalog. Dengan begitu teks dan filter selalu sinkron.
    const SARAN_TIER = @json($saranTierBudget);
    const CONTOH_DESTINASI = @json($contohBudget ?? []);

    const BUDGET_RATES = {
        hemat: {
            hotelPerNight: 250000,
            foodPerPersonDay: 50000,
            transportPerDay: 35000,
            ticketPerPersonDay: 25000,
            label: "Hemat"
        },
        sedang: {
            hotelPerNight: 550000,
            foodPerPersonDay: 125000,
            transportPerDay: 100000,
            ticketPerPersonDay: 60000,
            label: "Sedang"
        },
        nyaman: {
            hotelPerNight: 1100000,
            foodPerPersonDay: 250000,
            transportPerDay: 250000,
            ticketPerPersonDay: 120000,
            label: "Nyaman"
        }
    };

    function formatRupiah(amount) {
        return 'Rp ' + Math.round(amount).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function setBudgetTier(tier) {
        currentBudgetTier = tier;

        ['hemat', 'sedang', 'nyaman'].forEach(t => {
            const btn = document.getElementById(`sb-btn-tier-${t}`);
            if (!btn) return;

            const active = t === tier;
            btn.classList.toggle('bg-brand-600', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('shadow-sm', active);
            btn.classList.toggle('text-slate-600', !active);
            btn.classList.toggle('hover:bg-white', !active);
            btn.classList.toggle('hover:text-slate-900', !active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        calculateSmartBudget();
    }

    function calculateSmartBudget() {
        const daysInput = document.getElementById('sb-range-days');
        const peopleInput = document.getElementById('sb-range-people');
        if (!daysInput || !peopleInput) return;

        const days = parseInt(daysInput.value, 10);
        const people = parseInt(peopleInput.value, 10);

        document.getElementById('sb-display-days').textContent = days;
        document.getElementById('sb-display-people').textContent = people;

        const rates = BUDGET_RATES[currentBudgetTier];

        const nights = Math.max(0, days - 1);
        const rooms = Math.ceil(people / 2);

        const costPenginapan = nights > 0 ? (rates.hotelPerNight * nights * rooms) : 0;
        const costMakan = people * days * rates.foodPerPersonDay;
        const costTransport = days * rates.transportPerDay;
        const costTiket = people * days * rates.ticketPerPersonDay;

        const total = costPenginapan + costMakan + costTransport + costTiket;

        document.getElementById('sb-cost-penginapan').textContent = formatRupiah(costPenginapan);
        document.getElementById('sb-cost-makan').textContent = formatRupiah(costMakan);
        document.getElementById('sb-cost-transport').textContent = formatRupiah(costTransport);
        document.getElementById('sb-cost-tiket').textContent = formatRupiah(costTiket);
        document.getElementById('sb-cost-total').textContent = formatRupiah(total);

        const recTitle = document.getElementById('sb-tier-recommendation-title');
        const recDesc = document.getElementById('sb-tier-recommendation-desc');
        const saran = SARAN_TIER[currentBudgetTier];
        if (recTitle && recDesc && saran) {
            recTitle.textContent = saran.title;

            const contoh = CONTOH_DESTINASI[currentBudgetTier] || [];
            const contohText = contoh.length ?
                ' Contoh destinasi: ' + contoh.join(', ') + '.' :
                '';

            recDesc.textContent = saran.desc + contohText;
        }

        // Tombol katalog selalu membawa kategori yang sedang dipilih, sehingga
        // katalog destinasi tersaring sinkron dengan pilihan Hemat/Sedang/Nyaman.
        const catalogLink = document.getElementById('sb-catalog-link');
        if (catalogLink) {
            const baseUrl = catalogLink.dataset.baseUrl || catalogLink.href.split('?')[0];
            catalogLink.href = baseUrl + '?budget=' + encodeURIComponent(currentBudgetTier) + '#destinasi';
        }

        const catalogTierLabel = document.getElementById('sb-catalog-tier-label');
        if (catalogTierLabel) {
            catalogTierLabel.textContent = rates.label;
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        // setBudgetTier juga memperbarui tampilan tombol tier dan tautan katalog.
        setBudgetTier(currentBudgetTier);
    });
</script>
