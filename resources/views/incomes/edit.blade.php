<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="font-bold text-3xl text-gray-800 leading-tight">
                    ✏️ Editar Receita
                </h2>
                <p class="text-gray-500 mt-1">
                    Atualize os dados da receita selecionada.
                </p>
            </div>

            <a href="{{ route('incomes.index') }}"
               class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-5 py-2.5 rounded-xl transition">
                ← Voltar para Receitas
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if ($errors->any())
                <div class="bg-red-100 border border-red-300 text-red-800 px-6 py-4 rounded-2xl shadow-sm">
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                <form action="{{ route('incomes.update', $income) }}" method="POST"
                      class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @csrf
                    @method('PUT')

                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                            Descrição
                        </label>
                        <input type="text"
                               name="description"
                               id="description"
                               value="{{ old('description', $income->description) }}"
                               required
                               class="w-full rounded-xl border-gray-300 focus:border-green-500 focus:ring-green-500">
                    </div>

                    <div>
                        <label for="amount" class="block text-sm font-semibold text-gray-700 mb-2">
                            Valor (R$)
                        </label>
                        <input type="number"
                               step="0.01"
                               min="0.01"
                               name="amount"
                               id="amount"
                               value="{{ old('amount', $income->amount) }}"
                               required
                               class="w-full rounded-xl border-gray-300 focus:border-green-500 focus:ring-green-500">
                    </div>

                    <div>
                        <label for="date" class="block text-sm font-semibold text-gray-700 mb-2">
                            Data
                        </label>
                        <input type="date"
                               name="date"
                               id="date"
                               value="{{ old('date', $income->date->format('Y-m-d')) }}"
                               required
                               class="w-full rounded-xl border-gray-300 focus:border-green-500 focus:ring-green-500">
                    </div>

                    <div class="md:col-span-2">
                        <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            Categoria
                        </label>
                        <select name="category_id"
                                id="category_id"
                                class="w-full rounded-xl border-gray-300 focus:border-green-500 focus:ring-green-500">
                            <option value="">Sem categoria</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $income->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2 flex justify-end gap-3 pt-2">
                        <a href="{{ route('incomes.index') }}"
                           class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-6 rounded-xl transition">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-8 rounded-xl shadow transition">
                            Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>