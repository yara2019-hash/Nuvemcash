<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NuvemCash — Seu Painel de Controle</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .nuvem-welcome-bg {
            background:
                radial-gradient(circle at 15% 15%, rgba(132, 142, 196, 0.35) 0%, rgba(255, 255, 255, 0) 50%),
                radial-gradient(circle at 85% 20%, rgba(118, 130, 188, 0.30) 0%, rgba(255, 255, 255, 0) 50%),
                linear-gradient(180deg, #e5e9f2 0%, #eef1f6 55%, #e8ecf2 100%);
        }
        .nuvem-hero-card {
            background:
                radial-gradient(circle at 18% 20%, rgba(156, 168, 224, 0.55) 0%, rgba(255, 255, 255, 0) 55%),
                linear-gradient(125deg, #7c87be 0%, #98a2d1 50%, #cfd5ea 100%);
        }
    </style>
</head>
<body class="min-h-screen nuvem-welcome-bg text-[#1f2430] flex flex-col justify-between p-4 sm:p-8">
    <header class="max-w-6xl w-full mx-auto flex items-center justify-between py-3 px-5 rounded-full bg-white/80 backdrop-blur border border-white shadow-xs">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 font-bold text-lg text-[#1f2430]">
            <span class="w-8 h-8 rounded-full bg-[#495388] text-white flex items-center justify-center text-sm">☁️</span>
            <span>NuvemCash</span>
        </a>

        @if (Route::has('login'))
            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="px-4 py-2 rounded-full bg-[#495388] hover:bg-[#3a426e] text-white text-xs sm:text-sm font-semibold transition">
                        Seu Painel de Controle
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-full bg-white hover:bg-gray-100 text-[#1f2430] border border-gray-200 text-xs sm:text-sm font-semibold transition">
                        Entrar (Login)
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 rounded-full bg-[#495388] hover:bg-[#3a426e] text-white text-xs sm:text-sm font-semibold transition shadow-xs">
                            Criar Conta (Register)
                        </a>
                    @endif
                @endauth
            </div>
        @endif
    </header>

    <main class="max-w-5xl w-full mx-auto my-10">
        <div class="rounded-[32px] overflow-hidden shadow-xl border border-white/80 bg-[#f5f7fb]">
            <div class="nuvem-hero-card p-8 sm:p-12 text-white">
                <span class="inline-block text-xs font-semibold px-3 py-1 rounded-full bg-white/20 backdrop-blur mb-4">
                    Controle Financeiro Pessoal
                </span>
                <h1 class="text-3xl sm:text-5xl font-bold tracking-tight">
                    Seu Painel de Controle
                </h1>
                <p class="text-sm sm:text-base text-white/90 mt-3 max-w-2xl leading-relaxed">
                    Organize receitas, despesas, categorias como hospedagem e gastos fixos, metas financeiras e relatórios em CSV ou PDF com espaço individual para cada conta.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="px-6 py-3 rounded-full bg-white text-[#2e3661] font-bold text-sm shadow-sm hover:bg-gray-100 transition">
                            Abrir Seu Painel de Controle →
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-6 py-3 rounded-full bg-white text-[#2e3661] font-bold text-sm shadow-sm hover:bg-gray-100 transition">
                            Fazer Login
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="px-6 py-3 rounded-full bg-[#3f487a] hover:bg-[#323a63] text-white font-bold text-sm border border-white/25 transition">
                                Criar Nova Conta
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-3 gap-4 text-xs sm:text-sm">
                <div class="p-4 rounded-2xl bg-white border border-gray-100">
                    <p class="font-bold text-[#1f2430]">Contas Isoladas</p>
                    <p class="text-gray-500 mt-1">Cada usuário cria sua conta e gerencia seus próprios lançamentos e metas.</p>
                </div>
                <div class="p-4 rounded-2xl bg-white border border-gray-100">
                    <p class="font-bold text-[#1f2430]">Categorias Detalhadas</p>
                    <p class="text-gray-500 mt-1">Classifique lançamentos por hospedagem, gasto fixo, alimentação e muito mais.</p>
                </div>
                <div class="p-4 rounded-2xl bg-white border border-gray-100">
                    <p class="font-bold text-[#1f2430]">Análise e Exportação</p>
                    <p class="text-gray-500 mt-1">Filtre por mês e ano, acompanhe gráficos e exporte em CSV ou PDF.</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="max-w-6xl w-full mx-auto text-center text-xs text-gray-500 py-2">
        NuvemCash — Seu Painel de Controle
    </footer>
</body>
</html>