<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') — AromaLoka Admin</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-brand: #22A65D;
            --color-brand-dark: #187A44;
            --color-accent: #F0A93E;
            --color-accent-dark: #A65505;
            --color-ink: #22252F;
            --color-muted: #6B7280;
            --color-earth: #6B4408;
            --color-sand: #F4EFE3;
            --font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;

            --animate-fade-up: fade-up 0.5s ease-out both;

            @keyframes fade-up {
                from {
                    opacity: 0;
                    transform: translateY(12px);
                }

                to {
                    opacity: 1;
                    transform: none;
                }
            }
        }

        @layer base {

            button:not(:disabled),
            [role="button"]:not(:disabled) {
                cursor: pointer;
            }
        }
    </style>
    <style>
        [x-cloak] {
            display: none !important;
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation: none !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('head')
</head>

<body class="min-h-dvh bg-gray-50 font-sans text-ink antialiased">
    @auth
        <div x-data="{ sidebar: false }" @keydown.escape.window="sidebar = false">
            {{-- Sidebar laptop --}}
            <aside class="fixed inset-y-0 left-0 z-30 hidden w-60 flex-col border-r border-gray-200 bg-white lg:flex">
                @include('partials.admin-sidebar')
            </aside>

            {{-- Sidebar HP dan tablet (laci) --}}
            <div x-show="sidebar" x-cloak class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true">
                <div x-show="sidebar" x-transition.opacity class="absolute inset-0 bg-black/40" @click="sidebar = false">
                </div>

                <aside x-show="sidebar" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0"
                    x-transition:leave-end="-translate-x-full"
                    class="absolute inset-y-0 left-0 flex w-64 flex-col bg-white shadow-xl">
                    @include('partials.admin-sidebar')
                </aside>
            </div>

            <div class="lg:pl-60">
                <header
                    class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-gray-200 bg-white/95 px-4 backdrop-blur-sm sm:px-6 lg:px-8">
                    <button type="button" @click="sidebar = true" aria-label="Buka menu"
                        class="flex h-10 w-10 items-center justify-center rounded-full transition hover:bg-gray-100 active:scale-90 lg:hidden">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round">
                            <path d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                    </button>
                    <h1 class="truncate text-base font-bold sm:text-lg">@yield('title', 'Admin')</h1>
                </header>

                <main class="p-4 sm:p-6 lg:p-8">
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        <main>
            @yield('content')
        </main>
    @endauth

    @include('partials.flash')
    @stack('scripts')
</body>

</html>
