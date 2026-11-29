/*
 * Sistem notifikasi global (toast) berbasis SweetAlert2.
 *
 * Semua flash dari server dan pesan dari JavaScript ditampilkan sebagai
 * toast di pojok kanan atas memakai satu gaya yang sama.
 */

import Swal from 'sweetalert2';

const GAYA_TOAST = {
    success: 'success',
    error: 'error',
    warning: 'warning',
    info: 'info',
};

export function toast(pesan, jenis = 'info', durasi = 5000) {
    const teks = String(pesan ?? '').trim();

    if (teks === '') {
        return;
    }

    return Swal.fire({
        toast: true,
        position: 'top-end',
        icon: GAYA_TOAST[jenis] ?? GAYA_TOAST.info,
        title: teks,
        showConfirmButton: false,
        timer: durasi,
        timerProgressBar: true,
        didOpen: (popup) => {
            popup.addEventListener('mouseenter', Swal.stopTimer);
            popup.addEventListener('mouseleave', Swal.resumeTimer);
        },
    });
}

export function initToasts() {
    const payload = document.getElementById('toast-flash');

    if (!payload) {
        return;
    }

    let daftar = [];

    try {
        daftar = JSON.parse(payload.textContent || '[]');
    } catch (error) {
        daftar = [];
    }

    payload.remove();

    if (!Array.isArray(daftar)) {
        return;
    }

    daftar.forEach((entri, indeks) => {
        window.setTimeout(() => toast(entri.message, entri.type), indeks * 150);
    });
}

window.toast = toast;
