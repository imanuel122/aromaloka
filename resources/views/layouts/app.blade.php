<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AromaLoka') — Parfum Lokal</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo.svg') }}">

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
            --color-earth: #6B4408;
            --color-accent-dark: #A65505;
            --color-sand: #F4EFE3;
            --font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;

            --animate-fade-up: fade-up 0.7s ease-out both;
            --animate-float: float 6s ease-in-out infinite;
            --animate-pop: pop 0.4s ease-out both;

            @keyframes fade-up {
                from {
                    opacity: 0;
                    transform: translateY(16px);
                }

                to {
                    opacity: 1;
                    transform: none;
                }
            }

            @keyframes float {

                0%,
                100% {
                    transform: translateY(0);
                }

                50% {
                    transform: translateY(-12px);
                }
            }

            @keyframes pop {
                0% {
                    transform: scale(0.5);
                }

                70% {
                    transform: scale(1.2);
                }

                100% {
                    transform: scale(1);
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

        html {
            scroll-behavior: smooth;
        }

        /* Lebar konten seragam untuk semua halaman */
        .container-page {
            width: 100%;
            max-width: 72rem;
            margin-inline: auto;
            padding-inline: 1rem;
        }

        @media (min-width: 640px) {
            .container-page {
                padding-inline: 1.5rem;
            }
        }

        @media (min-width: 1024px) {
            .container-page {
                padding-inline: 2rem;
            }
        }

        /* Muncul pelan saat di-scroll */
        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.7s ease-out, transform 0.7s ease-out;
        }

        .reveal.is-visible {
            opacity: 1;
            transform: none;
        }

        /* Hormati pengaturan "kurangi gerakan" di perangkat pengguna */
        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            .reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }

            *,
            *::before,
            *::after {
                animation: none !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
    <noscript>
        <style>
            .reveal {
                opacity: 1;
                transform: none;
            }
        </style>
    </noscript>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('head')
</head>

<body class="flex min-h-dvh flex-col bg-white font-sans text-ink antialiased">
    @include('partials.navbar')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.flash')


    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const items = document.querySelectorAll('.reveal');
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (reduce || !('IntersectionObserver' in window)) {
                items.forEach((el) => el.classList.add('is-visible'));
                return;
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -40px 0px'
            });

            items.forEach((el) => observer.observe(el));
        });
    </script>
    <script>
        // Cadangan untuk tombol "Salin": Clipboard API hanya tersedia di HTTPS atau localhost,
        // sedangkan di komputer lokal alamatnya http://aromaloka.test.
        if (!navigator.clipboard) {
            Object.defineProperty(navigator, 'clipboard', {
                configurable: true,
                value: {
                    writeText(text) {
                        return new Promise((resolve, reject) => {
                            const area = document.createElement('textarea');
                            area.value = text;
                            area.setAttribute('readonly', '');
                            area.style.position = 'fixed';
                            area.style.top = '0';
                            area.style.left = '-9999px';
                            document.body.appendChild(area);
                            area.select();
                            area.setSelectionRange(0, text.length);

                            let ok = false;
                            try {
                                ok = document.execCommand('copy');
                            } catch (e) {
                                ok = false;
                            }

                            document.body.removeChild(area);
                            ok ? resolve() : reject(new Error('Gagal menyalin'));
                        });
                    },
                },
            });
        }
    </script>
    @stack('scripts')
</body>

</html>
