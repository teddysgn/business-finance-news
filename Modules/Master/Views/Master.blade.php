<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Basic Meta Tags -->
    <title>@yield('title', $master['site']['name'] . ' - ' . $master['site']['description'])</title>
    <meta name="description" content="@yield('description', $master['site']['description'])">
    <meta name="keywords" content="@yield('keywords', $master['site']['keywords'])">
    <meta name="author" content="{{ $master['site']['name'] }}">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <meta name="language" content="{{ app()->getLocale() }}">
    <meta name="revisit-after" content="1 days">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="@yield('og_url', url()->current())">
    <meta property="og:title" content="@yield('og_title', View::getSection('title') ?: $master['site']['name'])">
    <meta property="og:description" content="@yield('og_description', View::getSection('description') ?: $master['site']['description'])">
    <meta property="og:image" content="@yield('og_image', asset($master['site']['logo'] ?: 'images/og-default.jpg'))">
    <meta property="og:site_name" content="{{ $master['site']['name'] }}">
    <meta property="og:locale" content="{{ str_replace('-', '_', app()->getLocale()) }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="@yield('twitter_url', url()->current())">
    <meta property="twitter:title" content="@yield('twitter_title', View::getSection('title') ?: $master['site']['name'])">
    <meta property="twitter:description" content="@yield('twitter_description', View::getSection('description') ?: $master['site']['description'])">
    <meta property="twitter:image" content="@yield('twitter_image', asset($master['site']['logo'] ?: 'images/og-default.jpg'))">
    @if ($master['site']['twitter'])
        <meta property="twitter:site" content="{{ $master['site']['twitter'] }}">
    @endif

    <!-- Canonical URL -->
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Favicon -->
    @if (!empty($master['site']['site_favicon']))
        <link rel="shortcut icon" type="image/png" href="{{ route('uploads', $master['site']['site_favicon']) }}" />
        <link rel="icon" type="image/png" href="{{ route('uploads', $master['site']['site_favicon']) }}" />
    @else
        <link rel="shortcut icon" type="image/png" href="{{ route('uploads', 'favicon.ico') }}" />
    @endif

    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" href="{{ route('uploads', $master['site']['logo'] ?: 'images/apple-touch-icon.png') }}">

    <!-- RSS Feed -->
    <link rel="alternate" type="application/rss+xml" title="{{ $master['site']['name'] }} RSS Feed" href="{{ route('news') }}?format=rss">

    <!-- DNS Prefetch -->
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">

    <!-- Preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    @yield('meta')

    <!-- Fonts -->
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="stylesheet" href="{{ mix('css/loading.css') }}">
    <link rel="stylesheet" href="{{ mix('css/layout.css') }}">
    <link rel="stylesheet" href="{{ mix('css/select2.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css?family=Material+Icons+Outlined" rel="stylesheet">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    @yield('css')

    <!-- Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "NewsMediaOrganization",
        "name": "{{ $master['site']['name'] }}",
        "url": "{{ $master['site']['url'] }}",
        "logo": {
            "@type": "ImageObject",
            "url": "{{ asset($master['site']['logo'] ?: 'images/logo.png') }}"
        },
        "description": "{{ $master['site']['description'] }}",
        "sameAs": [
            @if($master['site']['facebook'])"{{ $master['site']['facebook'] }}",@endif
            @if($master['site']['twitter'])"{{ $master['site']['twitter'] }}",@endif
            @if($master['site']['youtube'])"{{ $master['site']['youtube'] }}"@endif
        ],
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "{{ $master['site']['phone'] }}",
            "contactType": "customer service",
            "email": "{{ $master['site']['email'] }}"
        }
    }
    </script>

    @stack('structured_data')

    <!-- Scripts -->
    <script src="{{ mix('js/manifest.js') }}" defer></script>
    <script src="{{ mix('js/vendor.js') }}" defer></script>
    <script src="{{ mix('js/app.js') }}" defer></script>
    <script src="{{ mix('js/loading.js') }}" defer></script>
    <script src="{{ mix('js/layout.js') }}" defer></script>
    <script src="{{ mix('js/select2.min.js') }}" defer></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body class="h-screen">
    {!! html_entity_decode($master['settings']['embedcode_body'] ?? '') !!}
    @include('Master::Header')
    <div class="">
        @yield('content')
    </div>
    @include('Master::Footer')

    <!-- Scripts -->
    @stack('js')
    @yield('js')

    <!-- Google Analytics / Tracking Scripts -->
    @if (isset($master['settings']['google_analytics_id']) && $master['settings']['google_analytics_id'])
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $master['settings']['google_analytics_id'] }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());
            gtag('config', '{{ $master['settings']['google_analytics_id'] }}');
        </script>
    @endif

    @if (isset($master['settings']['facebook_pixel_id']) && $master['settings']['facebook_pixel_id'])
        <!-- Facebook Pixel Code -->
        <script>
            ! function(f, b, e, v, n, t, s) {
                if (f.fbq) return;
                n = f.fbq = function() {
                    n.callMethod ?
                        n.callMethod.apply(n, arguments) : n.queue.push(arguments)
                };
                if (!f._fbq) f._fbq = n;
                n.push = n;
                n.loaded = !0;
                n.version = '2.0';
                n.queue = [];
                t = b.createElement(e);
                t.async = !0;
                t.src = v;
                s = b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t, s)
            }(window, document, 'script',
                'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '{{ $master['settings']['facebook_pixel_id'] }}');
            fbq('track', 'PageView');
        </script>
        <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id={{ $master['settings']['facebook_pixel_id'] }}&ev=PageView&noscript=1" /></noscript>
    @endif
</body>

</html>
