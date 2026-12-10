<x-app-layout>
    <div class="min-h-screen paykey-canvas-bg py-6 px-3 sm:px-6 lg:px-8 text-[#1f2430]">
        <div class="max-w-[1360px] mx-auto rounded-[32px] overflow-hidden shadow-xl border border-white/80 bg-[#f1f3f8]/95">

            <div class="paykey-hero-banner px-6 sm:px-8 pt-5 pb-7 text-white">
                <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-white/20">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 font-bold text-lg tracking-tight text-white">
                        <span class="w-8 h-8 rounded-full bg-[#3f487a] text-white flex items-center justify-center text-sm font-extrabold shadow-sm">
                            ☁️
                        </span>
                        <span>NuvemCash</span>
                    </a>

                    <nav class="flex flex-wrap items-center gap-1.5 sm:gap-2 bg-white/15 backdrop-blur-md p-1.5 rounded-full border border-white/25 text-xs sm:text-sm">
                        <a href="{{ route('dashboard') }}" class="px-3.5 py-1.5 rounded-full font-medium transition text-white/90 hover:bg-white/15">
                            Dashboard
                        </a>
                        <a href="{{ route('incomes.index') }}" class="px-3.5 py-1.5 rounded-full font-medium transition text-white/90 hover:bg-white/15">
                            Receitas
                        </a>
                        <a href="{{ route('expenses.index') }}" class="px-3.5 py-1.5 rounded-full font-semibold transition bg-white text-[#2e3661] shadow-sm">
                            Despesas
                        </a>
                        <a href="{{ route('categories.index') }}" class="px-3.5 py-1.5 rounded-full font-medium transition text-white/90 hover:bg-white/15">
                            Categorias
                        </a>
                        <a href="{{ route('goals.index') }}" class="px-3.5 py-1.5 rounded-full font-medium transition text-white/90 hover:bg-white/15">
                            Metas
                        </a>
                    </nav>

                    <div class="flex items-center gap-2">
                        <span class="px-4 py-1.5 rounded-full bg-white text-[#2e3661] text-xs font-bold shadow-sm">
                            Total: R$ {{ number_format($totalExpenses, 2, ',', '.') }}
                        </span>
                    </div>
                </div>

                <div class="pt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">
                            Despesas
                        </h1>
                        <p class="text-xs sm:text-sm text-white/85 mt-1">
                            Controle seus gastos e saídas financeiras.
                        </p>
                    </div>
                    <a href="{{ route('dashboard') }}"
                       class="self-start sm:self-auto bg-white/90 hover:bg-white text-[#1f2430] text-xs font-semibold px-4 py-2.5 rounded-full shadow-sm transition">
                        ← Voltar ao Dashboard
                    </a>
                </div>
            </div>

            <div class="p-5 sm:p-7 space-y-6">

                @if (session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3.5 rounded-2xl text-xs sm:text-sm font-medium">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-3.5 rounded-2xl text-xs sm:text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="paykey-card-gradient-left rounded-[24px] p-6 shadow-xs">
                    <h2 class="text-base font-bold text-[#1f2430] mb-4">Nova Despesa</h2>

                    <form action="{{ route('expenses.store') }}" method="POST"
                          class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                        @csrf

                        <div class="md:col-span-2">
                            <label for="description" class="block text-xs font-semibold text-[#374151] mb-1.5">
                                Descrição
                            </label>
                            <input type="text"
                                   name="description"
                                   id="description"
                                   value="{{ old('description') }}"
                                   placeholder="Ex: Mercado, Internet, Transporte..."
                                   required
                                   class="w-full rounded-xl border-white bg-white/90 text-sm focus:border-[#58639c] focus:ring-[#58639c]">
                        </div>

                        <div>
                            <label for="amount" class="block text-xs font-semibold text-[#374151] mb-1.5">
                                Valor (R$)
                            </label>
                            <input type="number"
                                   step="0.01"
                                   min="0.01"
                                   name="amount"
                                   id="amount"
                                   value="{{ old('amount') }}"
                                   placeholder="0.00"
                                   required
                                   class="w-full rounded-xl border-white bg-white/90 text-sm focus:border-[#58639c] focus:ring-[#58639c]">
                        </div>

                        <div>
                            <label for="date" class="block text-xs font-semibold text-[#374151] mb-1.5">
                                Data
                            </label>
                            <input type="date"
                                   name="date"
                                   id="date"
                                   value="{{ old('date', date('Y-m-d')) }}"
                                   required
                                   class="w-full rounded-xl border-white bg-white/90 text-sm focus:border-[#58639c] focus:ring-[#58639c]">
                        </div>

                        <div>
                            <label for="category_id" class="block text-xs font-semibold text-[#374151] mb-1.5">
                                Categoria
                            </label>
                            <select name="category_id"
                                    id="category_id"
                                    class="w-full rounded-xl border-white bg-white/90 text-sm focus:border-[#58639c] focus:ring-[#58639c]">
                                <option value="">Sem categoria</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-5 flex justify-end mt-1">
                            <button type="submit"
                                    class="bg-[#495388] hover:bg-[#3a426e] text-white font-semibold text-xs py-3 px-6 rounded-full shadow-sm transition cursor-pointer">
                                Salvar Despesa
                            </button>
                        </div>
                    </form>
                </div>

                <div class="paykey-card-clean rounded-[24px] p-6 shadow-xs">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
                        <h2 class="text-base font-bold text-[#1f2430]">
                            Minhas Despesas ({{ $expenses->total() }})
                        </h2>

                        <form method="GET" action="{{ route('expenses.index') }}" class="flex flex-wrap items-center gap-2 bg-[#eef1f7] p-1.5 rounded-full">
                            <select name="month" class="border-0 bg-white rounded-full text-xs font-semibold text-[#1f2430] py-1.5 px-3 focus:ring-0">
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

                            <select name="year" class="border-0 bg-white rounded-full text-xs font-semibold text-[#1f2430] py-1.5 px-3 focus:ring-0">
                                <option value="">Todos os anos</option>
                                @foreach ($availableYears as $yOption)
                                    <option value="{{ $yOption }}" {{ (string) $year === (string) $yOption ? 'selected' : '' }}>
                                        {{ $yOption }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="submit" class="bg-[#495388] hover:bg-[#3a426e] text-white text-xs font-semibold px-3.5 py-1.5 rounded-full transition cursor-pointer">
                                Filtrar
                            </button>
                            <a href="{{ route('expenses.index') }}" class="text-xs font-semibold text-gray-500 hover:text-gray-800 px-2.5 py-1 transition">
                                Limpar
                            </a>
                        </form>
                    </div>

                    @if ($expenses->isEmpty())
                        <div class="border border-dashed border-gray-300 rounded-2xl p-10 text-center text-xs text-gray-500">
                            Nenhuma despesa cadastrada no período selecionado.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                                <thead>
                                    <tr class="border-b border-gray-200 text-[11px] uppercase text-gray-500">
                                        <th class="py-3 px-4">Descrição</th>
                                        <th class="py-3 px-4">Categoria</th>
                                        <th class="py-3 px-4">Data</th>
                                        <th class="py-3 px-4">Valor</th>
                                        <th class="py-3 px-4 text-right">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($expenses as $expense)
                                        <tr class="hover:bg-white/70 transition">
                                            <td class="py-3.5 px-4 font-semibold text-[#1f2430]">
                                                {{ $expense->description }}
                                            </td>
                                            <td class="py-3.5 px-4">
                                                @if ($expense->category)
                                                    <span class="inline-flex items-center gap-2 text-xs font-semibold px-3 py-1 rounded-full bg-white border border-gray-200 text-[#374151]">
                                                        <span class="w-2 h-2 rounded-full" style="background-color: {{ $expense->category->color }};"></span>
                                                        {{ $expense->category->name }}
                                                    </span>
                                                @else
                                                    <span class="text-xs text-gray-400">Sem categoria</span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-4 text-xs text-gray-600">
                                                {{ $expense->date->format('d/m/Y') }}
                                            </td>
                                            <td class="py-3.5 px-4 font-bold text-rose-600">
                                                - R$ {{ number_format($expense->amount, 2, ',', '.') }}
                                            </td>
                                            <td class="py-3.5 px-4 text-right space-x-2">
                                                <a href="{{ route('expenses.edit', $expense) }}"
                                                   class="text-xs font-semibold text-[#495388] hover:underline px-2 py-1">
                                                    Editar
                                                </a>

                                                <form action="{{ route('expenses.destroy', $expense) }}"
                                                      method="POST"
                                                      class="inline"
                                                      onsubmit="return confirm('Tem certeza que deseja excluir esta despesa?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="text-xs font-semibold text-rose-600 hover:underline px-2 py-1 cursor-pointer">
                                                        Excluir
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-5">
                            {{ $expenses->links() }}
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>