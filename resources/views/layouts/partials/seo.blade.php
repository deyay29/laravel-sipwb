{{-- Metadata SEO bersama untuk semua halaman publik. --}}
@php
    $seoDefaultDescription = 'Portal informasi resmi Kota Bandung: berita, wisata, kuliner, sejarah, dan galeri.';
    $seoJsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS |
        JSON_HEX_QUOT | JSON_HEX_AMP;
    $seoSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                '@id' => url('/') . '#website',
                'url' => url('/'),
                'name' => 'Bandung Info Center',
                'description' => $seoDefaultDescription,
                'inLanguage' => 'id',
                'publisher' => ['@id' => url('/') . '#organization'],
            ],
            [
                '@type' => 'Organization',
                '@id' => url('/') . '#organization',
                'name' => 'Bandung Info Center',
                'url' => url('/'),
                'logo' => asset('images/logo.png'),
            ],
            [
                '@type' => 'WebPage',
                '@id' => url()->full() . '#webpage',
                'url' => url()->full(),
                'name' => View::yieldContent('title', 'Beranda') . ' · Bandung Info Center',
                'isPartOf' => ['@id' => url('/') . '#website'],
                'inLanguage' => 'id',
            ],
        ],
    ];
@endphp

<link rel="canonical" href="@yield('canonical', url()->full())">
<meta name="robots" content="@yield('robots', 'index, follow')">
<meta name="theme-color" content="#16224f">

<meta property="og:type" content="website">
<meta property="og:site_name" content="Bandung Info Center">
<meta property="og:locale" content="id_ID">
<meta property="og:title" content="@yield('title', 'Beranda') · Bandung Info Center">
<meta property="og:description" content="@yield('description', $seoDefaultDescription)">
<meta property="og:url" content="@yield('canonical', url()->full())">
<meta property="og:image" content="@yield('og-image', asset('images/beranda.png'))">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('title', 'Beranda') · Bandung Info Center">
<meta name="twitter:description" content="@yield('description', $seoDefaultDescription)">
<meta name="twitter:image" content="@yield('og-image', asset('images/beranda.png'))">

<script type="application/ld+json">
    @json($seoSchema, $seoJsonFlags)
</script>
@yield('jsonld')
