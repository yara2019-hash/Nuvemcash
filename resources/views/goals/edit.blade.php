<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="font-bold text-3xl text-gray-800 leading-tight">
                    ✏️ Editar Meta
                </h2>
                <p class="text-gray-500 mt-1">
                    Atualize os valores ou o prazo da sua meta.
                </p>
            </div>

            <a href="{{ route('goals.index') }}"
               class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-5 py-2.5 rounded-xl transition">
                ← Voltar para Metas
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
                <form action="{{ route('goals.update', $goal) }}" method="POST"
                      class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @csrf
                    @method('PUT')

                    <div class="md:col-span-2">
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                            Título da Meta
                        </label>
                        <input type="text"
                               name="title"
                               id="title"
                               value="{{ old('title', $goal->title) }}"
                               required
                               class="w-full rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500">
                    </div>

                    <div>
                        <label for="current_amount" class="block text-sm font-semibold text-gray-700 mb-2">
                            Valor Guardado (R$)
                        </label>
                        <input type="number"
                               step="0.01"
                               min="0"
                               name="current_amount"
                               id="current_amount"
                               value="{{ old('current_amount', $goal->current_amount) }}"
                               required
                               class="w-full rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500">
                    </div>

                    <div>
                        <label for="target_amount" class="block text-sm font-semibold text-gray-700 mb-2">
                            Valor Objetivo (R$)
                        </label>
                        <input type="number"
                               step="0.01"
                               min="0.01"
                               name="target_amount"
                               id="target_amount"
                               value="{{ old('target_amount', $goal->target_amount) }}"
                               required
                               class="w-full rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500">
                    </div>

                    <div class="md:col-span-2">
                        <label for="deadline" class="block text-sm font-semibold text-gray-700 mb-2">
                            Prazo (Opcional)
                        </label>
                        <input type="date"
                               name="deadline"
                               id="deadline"
                               value="{{ old('deadline', $goal->deadline ? $goal->deadline->format('Y-m-d') : '') }}"
                               class="w-full rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500">
                    </div>

                    <div class="md:col-span-2 flex justify-end gap-3 pt-2">
                        <a href="{{ route('goals.index') }}"
                           class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-6 rounded-xl transition">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 px-8 rounded-xl shadow transition">
                            Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>