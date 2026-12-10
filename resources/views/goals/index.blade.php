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
                        <a href="{{ route('expenses.index') }}" class="px-3.5 py-1.5 rounded-full font-medium transition text-white/90 hover:bg-white/15">
                            Despesas
                        </a>
                        <a href="{{ route('categories.index') }}" class="px-3.5 py-1.5 rounded-full font-medium transition text-white/90 hover:bg-white/15">
                            Categorias
                        </a>
                        <a href="{{ route('goals.index') }}" class="px-3.5 py-1.5 rounded-full font-semibold transition bg-white text-[#2e3661] shadow-sm">
                            Metas
                        </a>
                    </nav>

                    <a href="{{ route('dashboard') }}"
                       class="bg-white/90 hover:bg-white text-[#1f2430] text-xs font-semibold px-4 py-2 rounded-full shadow-sm transition">
                        ← Dashboard
                    </a>
                </div>

                <div class="pt-6">
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">
                        Metas Financeiras
                    </h1>
                    <p class="text-xs sm:text-sm text-white/85 mt-1">
                        Defina objetivos e acompanhe o quanto já guardou.
                    </p>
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
                    <h2 class="text-base font-bold text-[#1f2430] mb-4">Nova Meta</h2>

                    <form action="{{ route('goals.store') }}" method="POST"
                          class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                        @csrf

                        <div>
                            <label for="title" class="block text-xs font-semibold text-[#374151] mb-1.5">
                                Título da Meta
                            </label>
                            <input type="text"
                                   name="title"
                                   id="title"
                                   value="{{ old('title') }}"
                                   placeholder="Ex: Reserva de emergência"
                                   required
                                   class="w-full rounded-xl border-white bg-white/90 text-sm focus:border-[#58639c] focus:ring-[#58639c]">
                        </div>

                        <div>
                            <label for="target_amount" class="block text-xs font-semibold text-[#374151] mb-1.5">
                                Valor Objetivo (R$)
                            </label>
                            <input type="number"
                                   step="0.01"
                                   min="0.01"
                                   name="target_amount"
                                   id="target_amount"
                                   value="{{ old('target_amount') }}"
                                   placeholder="1000.00"
                                   required
                                   class="w-full rounded-xl border-white bg-white/90 text-sm focus:border-[#58639c] focus:ring-[#58639c]">
                        </div>

                        <div>
                            <label for="current_amount" class="block text-xs font-semibold text-[#374151] mb-1.5">
                                Valor Inicial (R$)
                            </label>
                            <input type="number"
                                   step="0.01"
                                   min="0"
                                   name="current_amount"
                                   id="current_amount"
                                   value="{{ old('current_amount', 0) }}"
                                   placeholder="0.00"
                                   class="w-full rounded-xl border-white bg-white/90 text-sm focus:border-[#58639c] focus:ring-[#58639c]">
                        </div>

                        <div>
                            <label for="deadline" class="block text-xs font-semibold text-[#374151] mb-1.5">
                                Prazo (Opcional)
                            </label>
                            <input type="date"
                                   name="deadline"
                                   id="deadline"
                                   value="{{ old('deadline') }}"
                                   class="w-full rounded-xl border-white bg-white/90 text-sm focus:border-[#58639c] focus:ring-[#58639c]">
                        </div>

                        <div class="md:col-span-4 flex justify-end mt-1">
                            <button type="submit"
                                    class="bg-[#495388] hover:bg-[#3a426e] text-white font-semibold text-xs py-3 px-6 rounded-full shadow-sm transition cursor-pointer">
                                Criar Meta
                            </button>
                        </div>
                    </form>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @forelse ($goals as $goal)
                        @php
                            $percentage = $goal->target_amount > 0
                                ? min(100, round(($goal->current_amount / $goal->target_amount) * 100))
                                : 0;
                        @endphp

                        <div class="paykey-card-clean rounded-[24px] p-5 shadow-xs flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="text-base font-bold text-[#1f2430]">{{ $goal->title }}</h3>
                                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-[#eef1f7] text-[#495388]">
                                        {{ $percentage }}%
                                    </span>
                                </div>

                                @if ($goal->deadline)
                                    <p class="text-[11px] text-gray-500 mt-1">
                                        Prazo: {{ $goal->deadline->format('d/m/Y') }}
                                    </p>
                                @endif

                                <p class="text-xs text-gray-600 mt-3">
                                    Guardado: <span class="font-bold text-[#1f2430]">R$ {{ number_format($goal->current_amount, 2, ',', '.') }}</span>
                                    de <span class="font-semibold">R$ {{ number_format($goal->target_amount, 2, ',', '.') }}</span>
                                </p>

                                <div class="w-full bg-gray-200 rounded-full h-2 mt-2.5 overflow-hidden">
                                    <div class="bg-[#58639c] h-2 rounded-full transition-all" style="width: {{ $percentage }}%;"></div>
                                </div>
                            </div>

                            <form action="{{ route('goals.add', $goal) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number"
                                       step="0.01"
                                       min="0.01"
                                       name="amount"
                                       placeholder="Adicionar R$"
                                       required
                                       class="w-full rounded-xl border-gray-200 bg-white text-xs focus:border-[#58639c] focus:ring-[#58639c]">
                                <button type="submit"
                                        class="bg-[#495388] hover:bg-[#3a426e] text-white text-xs font-semibold px-3.5 py-2 rounded-xl transition shrink-0 cursor-pointer">
                                    + Guardar
                                </button>
                            </form>

                            <div class="flex items-center justify-between pt-3 border-t border-gray-200/70">
                                <a href="{{ route('goals.edit', $goal) }}"
                                   class="text-xs font-semibold text-[#495388] hover:underline">
                                    Editar meta
                                </a>

                                <form action="{{ route('goals.destroy', $goal) }}"
                                      method="POST"
                                      onsubmit="return confirm('Tem certeza que deseja excluir esta meta?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">
                                        Excluir
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="md:col-span-2 lg:col-span-3 paykey-card-clean rounded-[24px] p-10 text-center text-xs text-gray-500">
                            Nenhuma meta cadastrada.
                        </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</x-app-layout>