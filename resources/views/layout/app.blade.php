<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-R76WFQ3D5G"></script>
  <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'G-R76WFQ3D5G');
  </script>
  @php
    $currentLocale = app()->getLocale();
    $currentPath = request()->path();

    // 1. Bersihkan prefix bahasa dari path saat ini
    $cleanPath = preg_replace('#^(en|id)(/|$)#', '', $currentPath);
    $cleanPath = ltrim($cleanPath, '/');

    // Default path jika tidak ditemukan di file terjemahan
    $enPath = $cleanPath;
    $idPath = $cleanPath;

    // Nama file terjemahan Anda adalah 'routes.php'
    $transFile = 'routes';
    $currentRoutes = trans($transFile);

    // 2. Lakukan pencocokan path dengan file terjemahan (termasuk menangani {slug})
    if (is_array($currentRoutes) && $cleanPath !== '') {
        $matchedKey = null;
        $params = [];

        foreach ($currentRoutes as $key => $pattern) {
            $regex = preg_replace('#\{[^}]+\}#', '([^/]+)', $pattern);

            if (preg_match('#^' . $regex . '$#', $cleanPath, $matches)) {
                $matchedKey = $key;
                array_shift($matches);
                $params = $matches;
                break;
            }
        }

        // 3. Jika cocok, terjemahkan ke versi EN dan ID
        if ($matchedKey) {
            $enRoutes = trans($transFile, [], 'en');
            $idRoutes = trans($transFile, [], 'id');

            $enPattern = $enRoutes[$matchedKey] ?? $cleanPath;
            $idPattern = $idRoutes[$matchedKey] ?? $cleanPath;

            foreach ($params as $param) {
                $enPattern = preg_replace('#\{[^}]+\}#', $param, $enPattern, 1);
                $idPattern = preg_replace('#\{[^}]+\}#', $param, $idPattern, 1);
            }

            $enPath = $enPattern;
            $idPath = $idPattern;
        }
    }

    // 4. Bangun URL Akhir (BERSIH, tanpa query string filter/search)
    $enUrl = url($enPath);
    $idUrl = url('id' . ($idPath ? '/' . $idPath : ''));

    // 5. Tentukan Canonical URL berdasarkan bahasa saat ini
    $canonicalUrl = $currentLocale === 'id' ? $idUrl : $enUrl;
  @endphp

  {{-- SEO & Open Graph Dinamis dengan Fallback Default --}}
  <title>@yield('title', t('brand_spark_robotics'))</title>
  <meta name="description" content="@yield('description', t('meta_description'))">

  {{-- Open Graph / Facebook / WhatsApp --}}
  <meta property="og:locale" content="{{ app()->getLocale() == 'id' ? 'id_ID' : 'en_US' }}">
  <meta property="og:title" content="@yield('title', t('meta_og_title'))">
  <meta property="og:description" content="@yield('description', t('meta_og_description'))">
  <meta property="og:site_name" content="{{ t('brand_spark_robotics') }}">
  <meta property="og:type" content="website">
  <meta property="og:url" content="{{ $canonicalUrl }}">
  <meta property="og:image" content="@yield('image', asset('images/og.webp'))" />
  <meta property="og:image:type" content="image/webp">
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="{{ t('brand_spark_robotics') . ' - ' . t('meta_og_title') }}" />

  {{-- Twitter --}}
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:domain" content="sparkrobotics.id">
  <meta name="twitter:url" content="{{ $canonicalUrl }}">
  <meta name="twitter:title" content="@yield('title', t('brand_spark_robotics'))">
  <meta name="twitter:description" content="@yield('description', t('meta_og_description'))">
  <meta name="twitter:image" content="@yield('image', asset('images/og.webp'))">

  {{-- Meta Statis --}}
  <meta name="author" content="{{ t('brand_spark_robotics') }}">

  {{-- Canonical & Hreflang --}}
  <link rel="alternate" hreflang="en" href="{{ $enUrl }}" />
  <link rel="alternate" hreflang="id" href="{{ $idUrl }}" />
  <link rel="alternate" hreflang="x-default" href="{{ $enUrl }}" />
  <link rel="canonical" href="{{ $canonicalUrl }}">

  {{-- Favicon & Assets --}}
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  {{-- <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;700&display=swap"
    rel="stylesheet"> --}}
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
  <x-layout.header :activePage="$activePage ?? ''" />
  @yield('content')
  <x-layout.footer />
</body>

</html>
