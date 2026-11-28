<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'MyVisaIndonesia') }}</title>
        <meta name="description" content="The Only Visa Agency You Will Ever Need!">

        <!-- Facebook Meta Tags -->
        <meta property="og:site_name" content="My Visa Indonesia"/>
        <meta property="og:url" content="https://myvisaindonesia.com/"/>
        <meta property="og:type" content="website"/>
        <meta property="og:title" content="My Visa Indonesia"/>
        <meta property="og:description" content="The Only Visa Agency You Will Ever Need!"/>
        {{-- <meta property="og:image:secure_url" itemprop="image" content="https://baliholytour.com/build/assets/og-image-f9858f31.png"/> --}}
        <meta property="og:image:type" content="image/png">

        <!-- Fonts -->
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css">

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-W7ZBQSF8C0"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());

            gtag('config', 'G-W7ZBQSF8C0');
        </script>
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
