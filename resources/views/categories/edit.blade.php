<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="font-bold text-3xl text-gray-800 leading-tight">
                    ✏️ Editar Categoria
                </h2>
                <p class="text-gray-500 mt-1">
                    Atualize o nome, o tipo ou a cor da categoria.
                </p>
            </div>

            <a href="{{ route('categories.index') }}"
               class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-5 py-2.5 rounded-xl transition">
                ← Voltar para Categorias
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
                <form action="{{ route('categories.update', $category) }}" method="POST"
                      class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nome da Categoria
                        </label>
                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name', $category->name) }}"
                               required
                               class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="type" class="block text-sm font-semibold text-gray-700 mb-2">
                            Tipo
                        </label>
                        <select name="type"
                                id="type"
                                required
                                class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="expense" {{ old('type', $category->type) === 'expense' ? 'selected' : '' }}>
                                Despesa
                            </option>
                            <option value="income" {{ old('type', $category->type) === 'income' ? 'selected' : '' }}>
                                Receita
                            </option>
                        </select>
                    </div>

                    <div>
                        <label for="color" class="block text-sm font-semibold text-gray-700 mb-2">
                            Cor de Identificação
                        </label>
                        <input type="color"
                               name="color"
                               id="color"
                               value="{{ old('color', $category->color ?? '#4f46e5') }}"
                               class="w-full h-11 rounded-xl border-gray-300 cursor-pointer">
                    </div>

                    <div class="md:col-span-3 flex justify-end gap-3 pt-2">
                        <a href="{{ route('categories.index') }}"
                           class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-6 rounded-xl transition">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-8 rounded-xl shadow transition">
                            Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>