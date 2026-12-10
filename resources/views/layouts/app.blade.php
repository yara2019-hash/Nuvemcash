<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Seu Painel de Controle — NuvemCash</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Tailwind CDN para garantir visual imediato sem depender do Vite -->
        <script src="https://cdn.tailwindcss.com"></script>

        <style>
            .top-breeze-nav {
                display: none !important;
            }
            .paykey-canvas-bg {
                background:
                    radial-gradient(circle at 12% 10%, rgba(132, 142, 196, 0.35) 0%, rgba(255, 255, 255, 0) 48%),
                    radial-gradient(circle at 88% 12%, rgba(118, 130, 188, 0.30) 0%, rgba(255, 255, 255, 0) 45%),
                    linear-gradient(180deg, #e5e9f2 0%, #eef1f6 42%, #e8ecf2 100%);
            }
            .paykey-hero-banner {
                background:
                    radial-gradient(circle at 18% 20%, rgba(156, 168, 224, 0.55) 0%, rgba(255, 255, 255, 0) 55%),
                    radial-gradient(circle at 85% 30%, rgba(110, 123, 184, 0.45) 0%, rgba(255, 255, 255, 0) 55%),
                    linear-gradient(125deg, #7c87be 0%, #98a2d1 45%, #cfd5ea 82%, #f4f6fa 100%);
            }
            .paykey-card-gradient-left {
                background:
                    radial-gradient(circle at 85% 75%, rgba(145, 156, 212, 0.36) 0%, rgba(255, 255, 255, 0) 60%),
                    linear-gradient(160deg, #f8f9fc 0%, #eef1f7 65%, #e1e6f2 100%);
                border: 1px solid rgba(255, 255, 255, 0.85);
            }
            .paykey-card-clean {
                background: linear-gradient(180deg, #fcfcfd 0%, #f5f7fb 100%);
                border: 1px solid rgba(255, 255, 255, 0.9);
            }
            .paykey-accent-dark-card {
                background:
                    radial-gradient(circle at 82% 20%, rgba(173, 184, 236, 0.28) 0%, rgba(255, 255, 255, 0) 55%),
                    linear-gradient(145deg, #6f7ab3 0%, #58639c 55%, #475185 100%);
                border: 1px solid rgba(255, 255, 255, 0.35);
            }
            .paykey-soft-glow-card {
                background:
                    radial-gradient(circle at 50% 18%, rgba(138, 149, 206, 0.30) 0%, rgba(255, 255, 255, 0) 52%),
                    linear-gradient(180deg, #f6f7fb 0%, #fcfcfd 55%, #f3f5fa 100%);
                border: 1px solid rgba(255, 255, 255, 0.9);
            }
            @media print {
                body {
                    background: #ffffff !important;
                }
                .no-print {
                    display: none !important;
                }
                .paykey-canvas-bg,
                .paykey-hero-banner,
                .paykey-card-gradient-left,
                .paykey-card-clean,
                .paykey-accent-dark-card,
                .paykey-soft-glow-card {
                    background: #ffffff !important;
                    color: #111827 !important;
                    box-shadow: none !important;
                }
            }
        </style>

        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-[#e8ecf2] text-[#1f2430]">
        <div class="min-h-screen bg-[#e8ecf2]">
            <div class="top-breeze-nav">
                @include('layouts.navigation')
            </div>

            <main>
                {{ $slot }}
            </main>
        </div>

        @stack('scripts')
    </body>
</html>