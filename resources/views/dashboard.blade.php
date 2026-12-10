<x-app-layout>
    @php
        $completedGoals = $goals->filter(fn ($g) => $g->target_amount > 0 && $g->current_amount >= $g->target_amount);
    @endphp

    <div class="min-h-screen paykey-canvas-bg py-6 px-3 sm:px-6 lg:px-8 text-[#1f2430]">
        <div class="max-w-[1360px] mx-auto rounded-[32px] overflow-hidden shadow-xl border border-white/80 bg-[#f1f3f8]/95">

            {{-- Topo com Gradiente Suave + Navegação Principal --}}
            <div class="paykey-hero-banner px-6 sm:px-8 pt-5 pb-7 text-white">
                <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-white/20 no-print">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 font-bold text-lg tracking-tight text-white">
                        <span class="w-8 h-8 rounded-full bg-[#3f487a] text-white flex items-center justify-center text-sm font-extrabold shadow-sm">
                            ☁️
                        </span>
                        <span>NuvemCash</span>
                    </a>

                    <nav class="flex flex-wrap items-center gap-1.5 sm:gap-2 bg-white/15 backdrop-blur-md p-1.5 rounded-full border border-white/25 text-xs sm:text-sm">
                        <a href="{{ route('dashboard') }}"
                           class="px-3.5 py-1.5 rounded-full font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-white text-[#2e3661] shadow-sm' : 'text-white/90 hover:bg-white/15' }}">
                            Seu Painel de Controle
                        </a>
                        <a href="{{ route('incomes.index') }}"
                           class="px-3.5 py-1.5 rounded-full font-medium transition {{ request()->routeIs('incomes.*') ? 'bg-white text-[#2e3661] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/15' }}">
                            Receitas
                        </a>
                        <a href="{{ route('expenses.index') }}"
                           class="px-3.5 py-1.5 rounded-full font-medium transition {{ request()->routeIs('expenses.*') ? 'bg-white text-[#2e3661] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/15' }}">
                            Despesas
                        </a>
                        <a href="{{ route('categories.index') }}"
                           class="px-3.5 py-1.5 rounded-full font-medium transition {{ request()->routeIs('categories.*') ? 'bg-white text-[#2e3661] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/15' }}">
                            Categorias
                        </a>
                        <a href="{{ route('goals.index') }}"
                           class="px-3.5 py-1.5 rounded-full font-medium transition {{ request()->routeIs('goals.*') ? 'bg-white text-[#2e3661] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/15' }}">
                            Metas
                        </a>
                    </nav>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('profile.edit') }}"
                           class="px-3.5 py-1.5 rounded-full bg-white/20 hover:bg-white/30 text-xs font-semibold text-white transition">
                            {{ Auth::user()->name }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-full bg-[#3f487a]/80 hover:bg-[#3f487a] text-xs font-semibold text-white transition cursor-pointer">
                                Sair
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Título Fixo + Saudação + Filtro de Período + Ações de Exportação --}}
                <div class="pt-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white drop-shadow-xs">
                            Seu Painel de Controle
                        </h1>
                        <p class="text-xs sm:text-sm text-white/85 mt-1">
                            Olá, {{ Auth::user()->name }}. Acompanhe seu desempenho financeiro, saldo e metas em um só lugar.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5 no-print">
                        <form method="GET" action="{{ route('dashboard') }}"
                              class="flex flex-wrap items-center gap-2 bg-white/90 backdrop-blur px-3 py-1.5 rounded-full shadow-sm">
                            <select name="month" aria-label="Mês"
                                    class="border-0 bg-transparent text-xs font-semibold text-[#1f2430] focus:ring-0 py-1 pr-6">
                                <option value="">Todos os meses</option>
                                @foreach ([
                                    1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
                                    5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
                                    9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'
                                ] as $mNum => $mName)
                                    <option value="{{ $mNum }}" {{ (string) $month === (string) $mNum ? 'selected' : '' }}>
                                        {{ $mName }}
                                    </option>
                                @endforeach
                            </select>

                            <span class="text-gray-300">|</span>

                            <select name="year" aria-label="Ano"
                                    class="border-0 bg-transparent text-xs font-semibold text-[#1f2430] focus:ring-0 py-1 pr-6">
                                <option value="">Todos os anos</option>
                                @foreach ($availableYears as $yOption)
                                    <option value="{{ $yOption }}" {{ (string) $year === (string) $yOption ? 'selected' : '' }}>
                                        {{ $yOption }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="submit"
                                    class="bg-[#495388] hover:bg-[#3a426e] text-white text-xs font-semibold px-3.5 py-1.5 rounded-full transition cursor-pointer">
                                Filtrar
                            </button>

                            <a href="{{ route('dashboard') }}"
                               class="text-xs font-semibold text-gray-500 hover:text-gray-800 px-2 py-1 transition">
                                Limpar
                            </a>
                        </form>

                        <a href="{{ route('dashboard.export', ['month' => $month, 'year' => $year]) }}"
                           class="bg-white hover:bg-gray-100 text-[#1f2430] text-xs font-semibold px-4 py-2.5 rounded-full shadow-sm transition">
                            ⬇ CSV
                        </a>

                        <button type="button"
                                onclick="window.print()"
                                class="bg-white hover:bg-gray-100 text-[#1f2430] text-xs font-semibold px-4 py-2.5 rounded-full shadow-sm transition cursor-pointer">
                            ⬇ Exportar PDF
                        </button>
                    </div>
                </div>
            </div>

            {{-- Corpo Principal do Painel --}}
            <div class="p-5 sm:p-7 space-y-5">

                @if ($balance < 0)
                    <div class="bg-red-50/90 border border-red-200 text-red-800 px-5 py-3 rounded-2xl flex items-center justify-between gap-4 text-xs sm:text-sm">
                        <span>
                            <strong>Atenção:</strong> Saldo negativo de <strong>R$ {{ number_format(abs($balance), 2, ',', '.') }}</strong> no período.
                        </span>
                        <a href="{{ route('expenses.index') }}" class="font-bold underline shrink-0 no-print">Ver despesas</a>
                    </div>
                @endif

                @if ($completedGoals->isNotEmpty())
                    <div class="bg-indigo-50/90 border border-indigo-200 text-indigo-900 px-5 py-3 rounded-2xl flex items-center justify-between gap-4 text-xs sm:text-sm">
                        <span>
                            <strong>Metas concluídas (100%):</strong> {{ $completedGoals->pluck('title')->join(', ') }}
                        </span>
                        <a href="{{ route('goals.index') }}" class="font-bold underline shrink-0 no-print">Ver metas</a>
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

                    <div class="lg:col-span-3 space-y-4">
                        <div class="paykey-card-gradient-left rounded-[24px] p-5 shadow-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold text-[#374151]">Receitas Totais</span>
                                <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700">+Entrada</span>
                            </div>
                            <p class="text-2xl font-bold text-[#111827] mt-4">
                                R$ {{ number_format($totalIncomes, 2, ',', '.') }}
                            </p>
                            <a href="{{ route('incomes.index') }}" class="inline-block text-[11px] font-semibold text-[#4b5563] hover:text-[#111827] mt-2 no-print">
                                + Nova receita →
                            </a>
                        </div>

                        <div class="paykey-card-gradient-left rounded-[24px] p-5 shadow-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold text-[#374151]">Despesas Totais</span>
                                <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-rose-100 text-rose-700">-Saída</span>
                            </div>
                            <p class="text-2xl font-bold text-[#111827] mt-4">
                                R$ {{ number_format($totalExpenses, 2, ',', '.') }}
                            </p>
                            <a href="{{ route('expenses.index') }}" class="inline-block text-[11px] font-semibold text-[#4b5563] hover:text-[#111827] mt-2 no-print">
                                + Nova despesa →
                            </a>
                        </div>

                        <div class="paykey-card-clean rounded-[24px] p-5 shadow-xs">
                            <span class="text-xs font-semibold text-[#4b5563] block">Saldo Atual</span>
                            <p class="text-2xl font-bold mt-2 {{ $balance >= 0 ? 'text-[#1f2430]' : 'text-rose-600' }}">
                                R$ {{ number_format($balance, 2, ',', '.') }}
                            </p>
                            <p class="text-[11px] text-gray-500 mt-1">
                                {{ $categoriesCount }} {{ $categoriesCount === 1 ? 'categoria cadastrada' : 'categorias cadastradas' }}
                            </p>
                        </div>
                    </div>

                    <div class="lg:col-span-5 paykey-card-clean rounded-[24px] p-5 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <h2 class="text-base font-bold text-[#1f2430]">Despesas por Categoria</h2>
                                <a href="{{ route('categories.index') }}"
                                   class="w-7 h-7 rounded-full border border-gray-200 flex items-center justify-center text-xs text-gray-600 hover:bg-gray-100 no-print"
                                   title="Gerenciar categorias">
                                    ↗
                                </a>
                            </div>
                            <p class="text-xs text-gray-500 mb-4">
                                Progresso geral das metas: <strong>{{ $goalsPercentage }}%</strong>
                                (R$ {{ number_format($totalGoalsCurrent, 2, ',', '.') }} de R$ {{ number_format($totalGoalsTarget, 2, ',', '.') }})
                            </p>

                            @if ($expensesByCategory->isEmpty())
                                <div class="py-12 text-center text-xs text-gray-400">
                                    Nenhuma despesa registrada no período selecionado.
                                </div>
                            @else
                                <div class="space-y-3.5">
                                    @foreach ($expensesByCategory->take(5) as $cat)
                                        @php
                                            $pct = $totalExpenses > 0 ? round(($cat['total'] / $totalExpenses) * 100) : 0;
                                        @endphp
                                        <div>
                                            <div class="flex items-center justify-between text-xs mb-1">
                                                <span class="font-semibold text-[#1f2430] flex items-center gap-2">
                                                    <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $cat['color'] }};"></span>
                                                    {{ $cat['name'] }}
                                                </span>
                                                <span class="font-bold text-[#1f2430]">
                                                    R$ {{ number_format($cat['total'], 2, ',', '.') }} ({{ $pct }}%)
                                                </span>
                                            </div>
                                            <div class="w-full bg-gray-200/80 rounded-full h-2 overflow-hidden">
                                                <div class="h-2 rounded-full" style="width: {{ $pct }}%; background-color: {{ $cat['color'] }};"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="mt-5 pt-3 border-t border-gray-200/70">
                            <div class="flex items-center justify-between text-xs text-gray-600 mb-1.5">
                                <span>Progresso de Metas</span>
                                <span class="font-bold text-[#1f2430]">{{ $goalsPercentage }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                                <div class="bg-[#58639c] h-2 rounded-full transition-all" style="width: {{ $goalsPercentage }}%;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-4 space-y-4">
                        <div class="paykey-card-clean rounded-[24px] p-5 shadow-xs">
                            <div class="flex items-center justify-between mb-3">
                                <h2 class="text-base font-bold text-[#1f2430]">Atividade Recente</h2>
                                <a href="{{ route('expenses.index') }}" class="text-xs font-semibold text-gray-500 hover:text-[#1f2430] no-print">
                                    Ver tudo
                                </a>
                            </div>

                            @php
                                $latestItems = collect();
                                foreach ($recentIncomes as $inc) {
                                    $latestItems->push([
                                        'kind' => 'income',
                                        'title' => $inc->description,
                                        'sub' => ($inc->category?->name ?? 'Receita') . ' • ' . $inc->date->format('d/m/Y'),
                                        'amount' => $inc->amount,
                                        'sort_date' => $inc->date->timestamp,
                                    ]);
                                }
                                foreach ($recentExpenses as $exp) {
                                    $latestItems->push([
                                        'kind' => 'expense',
                                        'title' => $exp->description,
                                        'sub' => ($exp->category?->name ?? 'Despesa') . ' • ' . $exp->date->format('d/m/Y'),
                                        'amount' => $exp->amount,
                                        'sort_date' => $exp->date->timestamp,
                                    ]);
                                }
                                $latestItems = $latestItems->sortByDesc('sort_date')->take(4);
                            @endphp

                            @if ($latestItems->isEmpty())
                                <p class="text-xs text-gray-400 py-6 text-center">
                                    Nenhuma movimentação no período.
                                </p>
                            @else
                                <div class="space-y-2.5">
                                    @foreach ($latestItems as $item)
                                        <div class="flex items-center justify-between gap-3 p-2.5 rounded-2xl bg-white border border-gray-100">
                                            <div class="flex items-center gap-3 min-w-0">
                                                <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-bold shrink-0 {{ $item['kind'] === 'income' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                                    {{ $item['kind'] === 'income' ? '↑' : '↓' }}
                                                </span>
                                                <div class="truncate">
                                                    <p class="text-xs font-bold text-[#1f2430] truncate">{{ $item['title'] }}</p>
                                                    <p class="text-[11px] text-gray-400 truncate">{{ $item['sub'] }}</p>
                                                </div>
                                            </div>
                                            <span class="text-xs font-bold shrink-0 {{ $item['kind'] === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                                {{ $item['kind'] === 'income' ? '+' : '-' }}R$ {{ number_format($item['amount'], 2, ',', '.') }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="paykey-accent-dark-card rounded-[24px] p-5 text-white shadow-xs">
                            <h3 class="text-base font-bold">
                                {{ $balance >= 0 ? 'Balanço positivo no período' : 'Atenção aos gastos do período' }}
                            </h3>
                            <p class="text-xs text-white/85 mt-1.5 leading-relaxed">
                                Receitas de R$ {{ number_format($totalIncomes, 2, ',', '.') }} frente a despesas de R$ {{ number_format($totalExpenses, 2, ',', '.') }}.
                            </p>
                            <div class="mt-4 flex items-center gap-2 no-print">
                                <a href="{{ route('goals.index') }}"
                                   class="inline-block bg-white text-[#3a426e] hover:bg-gray-100 text-xs font-bold px-4 py-2 rounded-full transition">
                                    Metas →
                                </a>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

                    <div class="lg:col-span-6 paykey-card-clean rounded-[24px] p-5 shadow-xs">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h2 class="text-base font-bold text-[#1f2430]">Receitas x Despesas</h2>
                                <p class="text-xs text-gray-500">Comparativo financeiro do período selecionado</p>
                            </div>
                            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-gray-100 text-gray-600">
                                Período atual
                            </span>
                        </div>
                        <div class="h-52 relative">
                            <canvas id="balanceChart"></canvas>
                        </div>
                    </div>

                    <div class="lg:col-span-6 paykey-soft-glow-card rounded-[24px] p-5 shadow-xs grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <div class="flex items-center justify-between mb-2.5">
                                <h3 class="text-sm font-bold text-[#1f2430]">Últimas Receitas</h3>
                                <a href="{{ route('incomes.index') }}" class="text-[11px] font-semibold text-[#495388] hover:underline no-print">Ver todas</a>
                            </div>
                            @if ($recentIncomes->isEmpty())
                                <p class="text-xs text-gray-400 py-4">Sem receitas no período.</p>
                            @else
                                <div class="space-y-2">
                                    @foreach ($recentIncomes->take(3) as $income)
                                        <div class="p-2.5 rounded-xl bg-white/90 border border-white flex items-center justify-between gap-2">
                                            <div class="truncate">
                                                <p class="text-xs font-semibold text-[#1f2430] truncate">{{ $income->description }}</p>
                                                <p class="text-[10px] text-gray-400">{{ $income->date->format('d/m/Y') }}</p>
                                            </div>
                                            <span class="text-xs font-bold text-emerald-600 shrink-0">
                                                +R$ {{ number_format($income->amount, 2, ',', '.') }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-2.5">
                                <h3 class="text-sm font-bold text-[#1f2430]">Últimas Despesas</h3>
                                <a href="{{ route('expenses.index') }}" class="text-[11px] font-semibold text-[#495388] hover:underline no-print">Ver todas</a>
                            </div>
                            @if ($recentExpenses->isEmpty())
                                <p class="text-xs text-gray-400 py-4">Sem despesas no período.</p>
                            @else
                                <div class="space-y-2">
                                    @foreach ($recentExpenses->take(3) as $expense)
                                        <div class="p-2.5 rounded-xl bg-white/90 border border-white flex items-center justify-between gap-2">
                                            <div class="truncate">
                                                <p class="text-xs font-semibold text-[#1f2430] truncate">{{ $expense->description }}</p>
                                                <p class="text-[10px] text-gray-400">{{ $expense->date->format('d/m/Y') }}</p>
                                            </div>
                                            <span class="text-xs font-bold text-rose-600 shrink-0">
                                                -R$ {{ number_format($expense->amount, 2, ',', '.') }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            (function () {
                const initBalanceChart = () => {
                    const ctx = document.getElementById('balanceChart');
                    if (!ctx || typeof Chart === 'undefined') return;

                    const existing = Chart.getChart(ctx);
                    if (existing) {
                        existing.destroy();
                    }

                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: ['Receitas', 'Despesas'],
                            datasets: [{
                                label: 'Valor (R$)',
                                data: [{{ (float) $totalIncomes }}, {{ (float) $totalExpenses }}],
                                backgroundColor: ['#58639c', '#98a2d1'],
                                borderRadius: 10,
                                maxBarThickness: 56
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: { color: 'rgba(148, 163, 184, 0.2)' },
                                    ticks: { color: '#6b7280', font: { size: 11 } }
                                },
                                x: {
                                    grid: { display: false },
                                    ticks: { color: '#374151', font: { size: 11, weight: 'bold' } }
                                }
                            }
                        }
                    });
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initBalanceChart);
                } else {
                    initBalanceChart();
                }
            })();
        </script>
    @endpush
</x-app-layout>