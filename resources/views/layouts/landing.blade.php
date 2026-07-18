<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="INVERSIONES LEON HIDRA E.I.R.L. abastece materiales de construccion para empresas, contratistas, ferreterias y clientes finales en Peru.">
        <meta name="robots" content="index, follow">
        <meta name="theme-color" content="#111827">
        <link rel="canonical" href="{{ url()->current() }}">

        <meta property="og:type" content="website">
        <meta property="og:title" content="INVERSIONES LEON HIDRA E.I.R.L. | Materiales de construccion">
        <meta property="og:description" content="Soluciones de abastecimiento para construccion, ferreteria e industria.">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="INVERSIONES LEON HIDRA E.I.R.L.">
        <meta name="twitter:description" content="Materiales de construccion con atencion profesional para compras B2B y B2C.">
        <meta name="twitter:image" content="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80">

        <title>{{ filled($title ?? null) ? $title : 'INVERSIONES LEON HIDRA E.I.R.L. | Materiales de construccion' }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans text-gray-900 antialiased">
        {{ $slot }}
        @fluxScripts
    </body>
</html>
