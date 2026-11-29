import './bootstrap';
import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';
import { toast, initToasts } from './toast';

window.Swal = Swal;

/*
 * Navbar publik.
 *
 * Sifatnya `fixed` sehingga selalu diam di atas layar. Lapisan latarnya
 * (warna navy + blur + garis bawah + bayangan) muncul SECARA BERTAHAP
 * mengikuti progress scroll, bukan melompat pada ambang tertentu.
 *
 *   scrollY = 0            -> opacity 0   (navbar transparan di atas hero)
 *   scrollY >= MAX_SCROLL  -> opacity 1   (navbar sepenuhnya opaque)
 *
 * Nilai di antaranya di-interpolasi sehingga transisinya halus dan tidak
 * terasa "lompat ke atas".
 */

const NAVBAR_FADE_RANGE = 140; // px scroll untuk berubah dari transparan ke opaque

function initStickyNavbar() {
    const navbar = document.querySelector('[data-sticky-navbar]');
    const background = document.querySelector('[data-navbar-bg]');

    if (!navbar) return;

    let ticking = false;

    const render = () => {
        const progress = Math.min(1, Math.max(0, window.scrollY / NAVBAR_FADE_RANGE));

        if (background) {
            background.style.opacity = progress.toFixed(3);
            // Garis bawah + bayangan muncul di tahap akhir,
            // jadi tidak terlihat "melompat".
            background.style.borderBottom = progress > 0.98 ? '1px solid rgba(255,255,255,0.12)' : '1px solid transparent';
            background.style.boxShadow = progress > 0.98
                ? '0 8px 24px rgba(0,0,0,0.30)'
                : 'none';
        }

        ticking = false;
    };

    const onScroll = () => {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(render);
    };

    render();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
}

/*
 * Pencarian Mobile (Dropdown di bawah topbar).
 */
function initMobileSearch() {
    const toggle = document.querySelector('[data-mobile-search-toggle]');
    const panel = document.querySelector('[data-mobile-search-bar]');
    const closeBtn = document.querySelector('[data-mobile-search-close]');
    const input = panel ? panel.querySelector('input[type="search"]') : null;

    if (!toggle || !panel) return;

    const setOpen = (open) => {
        panel.toggleAttribute('hidden', !open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open && input) {
            setTimeout(() => input.focus(), 80);
        } else if (!open) {
            panel.dispatchEvent(new CustomEvent('mobile-search:close'));
        }
    };

    toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        setOpen(panel.hasAttribute('hidden'));
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', () => setOpen(false));
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.hasAttribute('hidden')) {
            setOpen(false);
            toggle.focus();
        }
    });

    document.addEventListener('click', (event) => {
        if (panel.hasAttribute('hidden')) return;
        if (panel.contains(event.target) || toggle.contains(event.target)) return;
        setOpen(false);
    });

    window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => {
        if (event.matches) setOpen(false);
    });
}

/*
 * Pencarian global: saran live di navbar dan halaman hasil.
 */
function initNavbarSearch() {
    const forms = [...document.querySelectorAll('[data-search-form]')];

    if (!forms.length) return;

    const target = document.querySelector('[data-search-results]');
    const liveFormUtama = forms.find((el) => el.dataset.liveUrl);
    const liveUrlGlobal = liveFormUtama?.dataset.liveUrl || null;
    const modulAwal = new URL(window.location.href).searchParams.get('modul') || 'all';
    const modulTersedia = ['wisata', 'kuliner', 'berita', 'sejarah', 'galeri'];

    let counter = 0;
    let liveTimer = null;
    let liveController = null;
    let modulAktif = modulTersedia.includes(modulAwal) ? modulAwal : 'all';

    function sinkronkanInput(nilai, kecualiInput = null) {
        forms.forEach((f) => {
            const inp = f.querySelector('[data-search-input]');

            if (inp && inp !== kecualiInput) {
                inp.value = nilai;
            }
        });
    }

    function jalankanLive(query, delay = 250) {
        if (!liveUrlGlobal || !target) {
            return;
        }

        const q = String(query ?? '').trim();
        window.clearTimeout(liveTimer);

        liveTimer = window.setTimeout(async () => {
            if (liveController) {
                liveController.abort();
            }

            liveController = new AbortController();

            const params = new URLSearchParams();
            params.set('q', q);

            if (modulAktif !== 'all') {
                params.set('modul', modulAktif);
            }

            try {
                const response = await fetch(liveUrlGlobal + '?' + params.toString(), {
                    headers: {
                        Accept: 'text/html',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    signal: liveController.signal,
                });

                if (!response.ok) {
                    return;
                }

                target.innerHTML = await response.text();

                const url = new URL(window.location.href);
                url.searchParams.set('q', q);

                if (modulAktif === 'all') {
                    url.searchParams.delete('modul');
                } else {
                    url.searchParams.set('modul', modulAktif);
                }

                window.history.replaceState({}, '', url);
            } catch (error) {
                if (error.name !== 'AbortError') {
                    return;
                }
            }
        }, delay);
    }

    forms.forEach((form) => {
        const input = form.querySelector('[data-search-input]');
        const list = form.querySelector('[data-search-suggestions]');
        const url = form.dataset.suggestUrl;

        if (!input || !list || !url) return;

        if (!list.id) {
            list.id = 'search-suggestions-' + (++counter);
        }

        input.setAttribute('aria-controls', list.id);

        const isLivePage = Boolean(form.dataset.liveUrl && target);
        const mobilePanel = form.closest('[data-mobile-search-bar]');
        const isMobilePanel = Boolean(mobilePanel);

        let timer = null;
        let controller = null;
        let items = [];
        let active = -1;

        function aturKunciScrollMobile(kunci) {
            if (!isMobilePanel) return;

            if (kunci) {
                document.body.classList.add('overflow-hidden');
                return;
            }

            const bottomSheet = document.querySelector('[data-bottom-sheet]');
            if (!bottomSheet || bottomSheet.hasAttribute('hidden')) {
                document.body.classList.remove('overflow-hidden');
            }
        }

        function sesuaikanTinggiDropdown() {
            if (list.classList.contains('hidden')) return;

            const rect = list.getBoundingClientRect();
            const viewportHeight = window.visualViewport ? window.visualViewport.height : window.innerHeight;
            let batasBawah = 16;

            if (isMobilePanel) {
                const keyboardTerbuka = window.visualViewport && window.visualViewport.height < window.innerHeight - 100;
                const bottomNav = document.querySelector('[data-bottom-navbar]');

                if (!keyboardTerbuka && bottomNav) {
                    batasBawah = bottomNav.getBoundingClientRect().height + 16;
                }
            }

            const ruangTersedia = Math.max(140, Math.floor(viewportHeight - rect.top - batasBawah));
            list.style.maxHeight = Math.min(ruangTersedia, 384) + 'px';
        }

        function urlSemua() {
            const tujuan = new URL(form.dataset.searchAction || window.location.href);
            tujuan.searchParams.set('q', input.value.trim());

            if (modulAktif !== 'all') {
                tujuan.searchParams.set('modul', modulAktif);
            }

            return tujuan.toString();
        }

        function close() {
            window.clearTimeout(timer);

            if (controller) {
                controller.abort();
            }

            list.classList.add('hidden');
            list.style.maxHeight = '';
            list.replaceChildren();
            items = [];
            active = -1;
            input.setAttribute('aria-expanded', 'false');
            input.removeAttribute('aria-activedescendant');
            aturKunciScrollMobile(false);
        }

        function highlight() {
            const options = list.querySelectorAll('[role="option"]');

            options.forEach((option, index) => {
                option.classList.toggle('bg-brand-50', index === active);
            });

            if (active >= 0 && options[active]) {
                input.setAttribute('aria-activedescendant', options[active].id);
                options[active].scrollIntoView({ block: 'nearest' });
            } else {
                input.removeAttribute('aria-activedescendant');
            }
        }

        function pilihItem(item, event = null) {
            if (!item) return;

            if (item.modul === 'semua' && isLivePage) {
                if (event) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                sinkronkanInput(input.value, input);
                jalankanLive(input.value, 0);
                close();
                return;
            }

            if (item.url) {
                if (event) {
                    // Biarkan Ctrl/Cmd/Shift/Middle-click membuka di tab baru secara alami.
                    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button === 1) {
                        return;
                    }
                    event.preventDefault();
                }

                window.location.assign(item.url);
                return;
            }

            input.value = item.judul || '';

            if (isLivePage) {
                sinkronkanInput(input.value, input);
                jalankanLive(input.value, 0);
            }

            close();
        }

        function render() {
            list.replaceChildren();

            items.forEach((item, index) => {
                const link = document.createElement('a');
                link.href = item.url || urlSemua();
                link.id = list.id + '-option-' + index;
                link.setAttribute('role', 'option');
                link.tabIndex = -1;
                link.className = 'flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm transition hover:bg-brand-50';
                link.addEventListener('click', (event) => {
                    pilihItem(item, event);
                });

                const badge = document.createElement('span');
                badge.className = 'shrink-0 rounded-full bg-brand-50 px-2 py-1 text-[10px] font-bold text-brand-700';
                badge.textContent = item.label || '';

                const wrapper = document.createElement('span');
                wrapper.className = 'min-w-0 flex-1';

                const title = document.createElement('span');
                title.className = 'block truncate font-semibold text-slate-800';
                title.textContent = item.judul || '';

                const meta = document.createElement('span');
                meta.className = 'block truncate text-xs text-slate-500';
                meta.textContent = item.meta || '';

                wrapper.append(title, meta);
                link.append(badge, wrapper);
                list.appendChild(link);
            });

            list.classList.remove('hidden');
            list.scrollTop = 0;
            input.setAttribute('aria-expanded', 'true');
            sesuaikanTinggiDropdown();
            aturKunciScrollMobile(true);
            highlight();
        }

        input.addEventListener('input', () => {
            const q = input.value.trim();
            window.clearTimeout(timer);

            if (q.length < 2) {
                close();
            }

            timer = window.setTimeout(async () => {
                if (q.length < 2) {
                    return;
                }

                if (controller) {
                    controller.abort();
                }

                controller = new AbortController();

                try {
                    const response = await fetch(url + '?q=' + encodeURIComponent(q), {
                        headers: {
                            Accept: 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        signal: controller.signal,
                    });

                    if (!response.ok) {
                        close();
                        return;
                    }

                    const payload = await response.json();
                    items = Array.isArray(payload.items) ? payload.items : [];
                    active = -1;

                    items.push({
                        modul: 'semua',
                        label: 'Semua',
                        judul: 'Lihat semua hasil',
                        meta: 'Buka halaman hasil lengkap',
                        url: urlSemua(),
                    });

                    if (!items.length) {
                        close();
                        return;
                    }

                    render();
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        close();
                    }
                }
            }, 200);

            if (isLivePage) {
                sinkronkanInput(input.value, input);
                jalankanLive(input.value);
            }
        });

        input.addEventListener('keydown', (event) => {
            if (event.isComposing || event.keyCode === 229) {
                return;
            }

            if (event.key === 'Escape') {
                close();
                return;
            }

            if (event.key === 'Enter') {
                event.preventDefault();

                if (!list.classList.contains('hidden') && active >= 0 && items[active]) {
                    pilihItem(items[active]);
                } else if (isLivePage) {
                    sinkronkanInput(input.value, input);
                    jalankanLive(input.value, 0);
                    close();
                } else if (input.value.trim() !== '') {
                    window.location.assign(urlSemua());
                }

                return;
            }

            if (list.classList.contains('hidden') || !items.length) {
                return;
            }

            if (event.key === 'ArrowDown') {
                event.preventDefault();
                active = (active + 1) % items.length;
                highlight();
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                active = (active - 1 + items.length) % items.length;
                highlight();
            }
        });

        const submitButton = form.querySelector('[data-search-submit]');

        if (submitButton) {
            submitButton.addEventListener('click', () => {
                if (isLivePage) {
                    sinkronkanInput(input.value, input);
                    jalankanLive(input.value, 0);
                    close();
                } else if (input.value.trim() !== '') {
                    window.location.assign(urlSemua());
                }
            });
        }

        document.addEventListener('click', (event) => {
            if (!form.contains(event.target)) {
                close();
            }
        });

        window.addEventListener('resize', sesuaikanTinggiDropdown, { passive: true });
        window.visualViewport?.addEventListener('resize', sesuaikanTinggiDropdown, { passive: true });

        if (mobilePanel) {
            mobilePanel.addEventListener('mobile-search:close', close);
        }
    });

    if (liveUrlGlobal && target) {
        document.addEventListener('click', (event) => {
            const filter = event.target.closest('[data-search-filter]');

            if (filter) {
                event.preventDefault();
                modulAktif = filter.dataset.modul || 'all';
                const q = forms.map((f) => f.querySelector('[data-search-input]')?.value.trim() || '').find(Boolean) || '';
                jalankanLive(q, 0);
                return;
            }

            const contoh = event.target.closest('[data-search-example]');

            if (contoh) {
                event.preventDefault();
                const nilaiContoh = contoh.dataset.searchExample || '';
                sinkronkanInput(nilaiContoh);
                modulAktif = 'all';
                jalankanLive(nilaiContoh, 0);
            }
        });
    }
}

/*
 * Bottom Sheet Drawer Mobile (Menu & Layanan Lainnya).
 */
function initMobileBottomSheet() {
    const toggle = document.querySelector('[data-bottom-sheet-toggle]');
    const sheet = document.querySelector('[data-bottom-sheet]');
    const backdrop = document.querySelector('[data-bottom-sheet-backdrop]');
    const closeBtn = document.querySelector('[data-bottom-sheet-close]');

    if (!toggle || !sheet) return;

    const setOpen = (open) => {
        sheet.toggleAttribute('hidden', !open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            document.body.classList.add('overflow-hidden');
        } else {
            document.body.classList.remove('overflow-hidden');
        }
    };

    toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        setOpen(sheet.hasAttribute('hidden'));
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', () => setOpen(false));
    }

    if (backdrop) {
        backdrop.addEventListener('click', () => setOpen(false));
    }

    // Menutup sheet bila link di dalamnya diklik
    sheet.addEventListener('click', (event) => {
        if (event.target.closest('a')) setOpen(false);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !sheet.hasAttribute('hidden')) {
            setOpen(false);
            toggle.focus();
        }
    });

    // Otomatis tutup bila layar di-resize ke desktop
    window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => {
        if (event.matches) setOpen(false);
    });
}

/*
 * Reaksi berita: kirim lewat fetch lalu perbarui angka di layar.
 */
function initBeritaReaction() {
    const container = document.querySelector('[data-reaksi-container]');
    if (!container) return;

    const url = container.dataset.url;
    const token = container.dataset.csrf;

    container.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-tipe]');
        if (!button || button.disabled) return;

        const tipe = button.dataset.tipe;
        const buttons = container.querySelectorAll('[data-tipe]');
        buttons.forEach((b) => { b.disabled = true; });

        const icon = button.querySelector('i');
        if (icon) {
            icon.style.transform = 'scale(1.4)';
            setTimeout(() => {
                icon.style.transform = 'scale(1)';
            }, 200);
        }
        button.style.transform = 'scale(0.92)';
        setTimeout(() => {
            button.style.transform = 'scale(1)';
        }, 150);

        const ripple = button.querySelector('span:nth-child(2)');
        if (ripple) {
            ripple.style.transition = 'none';
            ripple.style.width = '0';
            ripple.style.height = '0';
            ripple.style.opacity = '0.25';
            void ripple.offsetWidth;
            ripple.style.transition = 'all 600ms ease-out';
            ripple.style.width = '220%';
            ripple.style.height = '220%';
            ripple.style.opacity = '0';
            setTimeout(() => {
                ripple.style.width = '0';
                ripple.style.height = '0';
                ripple.style.opacity = '0';
            }, 650);
        }

        const glow = button.querySelector('span:first-child');
        if (glow) {
            glow.style.boxShadow = '0 0 0 0 currentColor';
            glow.style.transition = 'none';
            void glow.offsetWidth;
            glow.style.transition = 'box-shadow 600ms ease-out';
            glow.style.boxShadow = '0 0 0 12px transparent';
            setTimeout(() => {
                glow.style.boxShadow = '0 0 0 0 transparent';
            }, 650);
        }

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({ tipe_reaksi: tipe }),
            });

            const result = await response.json();

            if (!result?.data) throw new Error('Respons tidak valid');

            if (result.message) {
                toast(result.message, result.status === 'success' ? 'success' : 'info');
            }

            Object.entries(result.data).forEach(([key, value]) => {
                container.querySelectorAll(`[data-kolom="${key}"]`).forEach((el) => {
                    el.textContent = new Intl.NumberFormat('id-ID').format(value);
                    el.style.transform = 'scale(1.4)';
                    el.style.transition = 'transform 200ms cubic-bezier(0.34, 1.56, 0.64, 1)';
                    setTimeout(() => {
                        el.style.transform = 'scale(1)';
                    }, 200);
                });
            });
        } catch (error) {
            toast('Reaksi gagal disimpan. Silakan coba lagi.', 'error');
        } finally {
            buttons.forEach((b) => { b.disabled = false; });
        }
    });
}

/*
 * Konfirmasi hapus memakai SweetAlert2, bukan dialog bawaan browser.
 * Form yang ingin dikonfirmasi cukup punya atribut data-konfirmasi-hapus.
 */
function initKonfirmasiHapus() {
    document.addEventListener('submit', async (event) => {
        const form = event.target.closest('form[data-konfirmasi-hapus]');

        if (!form || form.dataset.konfirmasiSelesai === '1') {
            return;
        }

        event.preventDefault();

        const hasil = await Swal.fire({
            title: 'Konfirmasi Hapus',
            text: form.dataset.konfirmasiHapus || 'Yakin ingin menghapus data ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            reverseButtons: true,
            focusCancel: true,
        });

        if (hasil.isConfirmed) {
            form.dataset.konfirmasiSelesai = '1';
            form.submit();
        }
    });
}

/*
 * Slider gambar (x-public.image-slider).
 *
 * Semua slide ditumpuk dengan position absolute; yang aktif diberi
 * opacity-100, sisanya disembunyikan. Mendukung tombol panah, titik
 * indikator, dan geser (swipe) di layar sentuh.
 */
function initImageSliders() {
    document.querySelectorAll('[data-slider]').forEach((slider) => {
        const slides = [...slider.querySelectorAll('[data-slider-slide]')];
        const dots = [...slider.querySelectorAll('[data-slider-dot]')];

        if (slides.length < 2) return;

        let index = 0;

        const show = (next) => {
            index = (next + slides.length) % slides.length;

            slides.forEach((slide, i) => {
                const active = i === index;
                slide.classList.toggle('opacity-100', active);
                slide.classList.toggle('opacity-0', !active);
                slide.classList.toggle('pointer-events-none', !active);
            });

            dots.forEach((dot, i) => {
                const active = i === index;
                dot.classList.toggle('w-6', active);
                dot.classList.toggle('bg-white', active);
                dot.classList.toggle('w-2', !active);
                dot.classList.toggle('bg-white/50', !active);
            });
        };

        slider.querySelector('[data-slider-prev]')?.addEventListener('click', () => show(index - 1));
        slider.querySelector('[data-slider-next]')?.addEventListener('click', () => show(index + 1));

        dots.forEach((dot, i) => dot.addEventListener('click', () => show(i)));

        // Geser (swipe) untuk layar sentuh.
        let startX = 0;
        let deltaX = 0;

        slider.addEventListener('touchstart', (event) => {
            startX = event.touches[0].clientX;
            deltaX = 0;
        }, { passive: true });

        slider.addEventListener('touchmove', (event) => {
            deltaX = event.touches[0].clientX - startX;
        }, { passive: true });

        slider.addEventListener('touchend', () => {
            if (Math.abs(deltaX) < 45) return;
            show(deltaX < 0 ? index + 1 : index - 1);
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initToasts();
    initKonfirmasiHapus();
    initStickyNavbar();
    initMobileSearch();
    initNavbarSearch();
    initMobileBottomSheet();
    initBeritaReaction();
    initImageSliders();
});
