@php
    $daftarToast = [];

    foreach ([
        'success' => session('success'),
        'error' => session('error'),
        'warning' => session('warning'),
        'info' => session('status') ?? session('info'),
    ] as $jenis => $pesan) {
        if (filled($pesan)) {
            $daftarToast[] = ['type' => $jenis, 'message' => (string) $pesan];
        }
    }

    if ($errors->any()) {
        $daftarToast[] = [
            'type' => 'error',
            'message' => 'Periksa kembali isian Anda:'."\n• ".implode("\n• ", $errors->all()),
        ];
    }
@endphp

{{-- Dibaca oleh resources/js/toast.js lalu dirender sebagai toast di pojok kanan atas. --}}
<script type="application/json" id="toast-flash">{!! json_encode($daftarToast, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
