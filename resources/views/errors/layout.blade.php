<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — AromaLoka</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-brand: #22A65D;
            --color-brand-dark: #187A44;
            --color-accent: #F0A93E;
            --color-ink: #22252F;
            --color-muted: #6B7280;
            --font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;
        }
    </style>
</head>

<body class="flex min-h-dvh items-center justify-center bg-white px-4 font-sans text-ink antialiased">
    <main class="w-full max-w-md text-center">
        <p class="text-lg font-bold"><span class="text-brand-dark">Aroma</span><span class="text-accent">Loka</span></p>

        <p class="mt-8 text-7xl font-bold text-brand-dark">@yield('code')</p>
        <h1 class="mt-3 text-2xl font-bold">@yield('heading')</h1>
        <p class="mt-2 text-muted">@yield('message')</p>

        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ url('/') }}"
                class="rounded-lg bg-brand-dark px-6 py-3 text-sm font-semibold text-white transition hover:brightness-95 active:scale-95">
                Kembali ke Beranda
            </a>
            @yield('extra')
        </div>
    </main>
</body>

</html>
