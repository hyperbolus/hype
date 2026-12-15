<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta property="og:url" content="https://hyperbolus.net">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Hyperbolus">
    <meta property="og:title" content="{{ $page['props']['__meta_title'] ?? 'Hyperbolus' }}">
    <meta property="og:description" content="{{ $page['props']['__meta_description'] ?? 'Your source for everything Geometry Dash' }}">

    @if($page['props']['__meta_image'] ?? null)
        <meta property="og:image" content="{{ $page['props']['__meta_image'] }}" />
        <meta property="twitter:card" content="summary_large_image" />
    @endif

    <link rel="icon" type="image/svg+xml" href="/icon.svg"/>
    <link rel="manifest" href="/site.webmanifest">

    <link rel="preconnect" href="https://hyperbolus.b-cdn.net/" crossorigin />
    <link rel="preconnect" href="https://storage-dashnet.b-cdn.net/" crossorigin />
    <link rel="dns-prefetch" href="https://levelthumbs.prevter.me/" crossorigin />

    @if(array_key_exists('__meta_canonical', $page['props']))<link rel="canonical" href="{{ $page['props']['__meta_canonical'] }}" />@endif
    @if(array_key_exists('sorting', $page['props']) && request()->getQueryString())<meta name="robots" content="noindex">@endif

    @if(config('hyperbolus.gtag_id') && !premium_request())
        <!-- Google Analy tics -->
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                window.dataLayer.push(arguments);
            }

            gtag('consent', 'default', {
                'ad_user_data': 'denied',
                'ad_personalization': 'denied',
                'ad_storage': 'denied',
                'analytics_storage': 'denied',
                'wait_for_update': 500,
            });
            gtag('js', new Date());
            gtag('config', '{{ config('hyperbolus.gtag_id') }}');
        </script>
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('hyperbolus.gtag_id') }}"></script>
    @endif

    <script>
        window.as_loaded = null;

        const d = document, de = d.documentElement;

        window.addEventListener('scroll', () => {
            d.body.style.background = `rgb(var(--color-ui-${de.scrollTop + de.clientHeight / 2 < de.scrollHeight / 2 ? '900' : '950'}))`;
        }, { passive: true });
    </script>

    @if(config('hyperbolus.adsense_client') && !premium_request())
        <!-- Google bAdsense -->
        <script>
            window.as_loaded = false;

            (() => {
                let script = document.createElement('script');
                script.async = true;
                script.crossOrigin = 'anonymous';
                script.addEventListener('load', () => {
                    let pushLen = window.adsbygoogle?.push.toString().length;
                    window.as_loaded = pushLen < 26 && pushLen > 16;
                });
                script.addEventListener('error', () => {
                    window.as_loaded = false;
                });
                script.src = 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ config('hyperbolus.adsense_client') }}';
                document.head.after(script);
            })();
        </script>
    @endif

    <title inertia>Hyperbolus</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">
    @routes
    @inertiaHead
    @vite('resources/js/app.js')
</head>
<body id="body" class="dark">
<div data-allow-mismatch id="teleports"></div>
@inertia
</body>
</html>
