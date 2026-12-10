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
                        <a href="{{ route('categories.index') }}" class="px-3.5 py-1.5 rounded-full font-semibold transition bg-white text-[#2e3661] shadow-sm">
                            Categorias
                        </a>
                        <a href="{{ route('goals.index') }}" class="px-3.5 py-1.5 rounded-full font-medium transition text-white/90 hover:bg-white/15">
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
                        Categorias
                    </h1>
                    <p class="text-xs sm:text-sm text-white/85 mt-1">
                        Organize suas receitas e despesas por categoria.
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
                    <h2 class="text-base font-bold text-[#1f2430] mb-4">Nova Categoria</h2>

                    <form action="{{ route('categories.store') }}" method="POST"
                          class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                        @csrf

                        <div class="md:col-span-2">
                            <label for="name" class="block text-xs font-semibold text-[#374151] mb-1.5">
                                Nome da Categoria
                            </label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name') }}"
                                   placeholder="Ex: Alimentação, Salário, Transporte..."
                                   required
                                   class="w-full rounded-xl border-white bg-white/90 text-sm focus:border-[#58639c] focus:ring-[#58639c]">
                        </div>

                        <div>
                            <label for="type" class="block text-xs font-semibold text-[#374151] mb-1.5">
                                Tipo
                            </label>
                            <select name="type"
                                    id="type"
                                    required
                                    class="w-full rounded-xl border-white bg-white/90 text-sm focus:border-[#58639c] focus:ring-[#58639c]">
                                <option value="expense" {{ old('type') === 'expense' ? 'selected' : '' }}>Despesa</option>
                                <option value="income" {{ old('type') === 'income' ? 'selected' : '' }}>Receita</option>
                            </select>
                        </div>

                        <div>
                            <label for="color" class="block text-xs font-semibold text-[#374151] mb-1.5">
                                Cor
                            </label>
                            <input type="color"
                                   name="color"
                                   id="color"
                                   value="{{ old('color', '#58639c') }}"
                                   class="w-full h-11 rounded-xl border-white bg-white/90 cursor-pointer">
                        </div>

                        <div class="md:col-span-4 flex justify-end mt-1">
                            <button type="submit"
                                    class="bg-[#495388] hover:bg-[#3a426e] text-white font-semibold text-xs py-3 px-6 rounded-full shadow-sm transition cursor-pointer">
                                Salvar Categoria
                            </button>
                        </div>
                    </form>
                </div>

                <div class="paykey-card-clean rounded-[24px] p-6 shadow-xs">
                    <h2 class="text-base font-bold text-[#1f2430] mb-5">
                        Minhas Categorias ({{ $categories->count() }})
                    </h2>

                    @if ($categories->isEmpty())
                        <div class="border border-dashed border-gray-300 rounded-2xl p-10 text-center text-xs text-gray-500">
                            Nenhuma categoria cadastrada.
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach ($categories as $category)
                                <div class="rounded-2xl p-4 bg-white/85 border border-white flex items-center justify-between shadow-2xs">
                                    <div class="flex items-center gap-3">
                                        <span class="w-3.5 h-3.5 rounded-full shrink-0" style="background-color: {{ $category->color }};"></span>
                                        <div>
                                            <p class="font-bold text-[#1f2430] text-sm">{{ $category->name }}</p>
                                            <span class="text-xs font-semibold {{ $category->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                                {{ $category->type === 'income' ? 'Receita' : 'Despesa' }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('categories.edit', $category) }}"
                                           class="text-xs font-semibold text-[#495388] hover:underline px-2 py-1">
                                            Editar
                                        </a>

                                        <form action="{{ route('categories.destroy', $category) }}"
                                              method="POST"
                                              onsubmit="return confirm('Tem certeza que deseja excluir esta categoria?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-xs font-semibold text-rose-600 hover:underline px-2 py-1 cursor-pointer">
                                                Excluir
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>