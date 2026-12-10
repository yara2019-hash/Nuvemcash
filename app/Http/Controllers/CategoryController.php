<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    use AuthorizesRequests;

    public static function ensureDefaultCategoriesForUser(int $userId): void
    {
        if (Category::where('user_id', $userId)->exists()) {
            return;
        }

        $defaults = [
            ['name' => 'Hospedagem', 'type' => 'expense', 'color' => '#58639c'],
            ['name' => 'Gasto fixo', 'type' => 'expense', 'color' => '#495388'],
            ['name' => 'Alimentação', 'type' => 'expense', 'color' => '#7c87be'],
            ['name' => 'Transporte', 'type' => 'expense', 'color' => '#3f487a'],
            ['name' => 'Saúde', 'type' => 'expense', 'color' => '#6f7ab3'],
            ['name' => 'Salário', 'type' => 'income', 'color' => '#4f5d95'],
            ['name' => 'Freelance', 'type' => 'income', 'color' => '#6b78b4'],
        ];

        foreach ($defaults as $item) {
            Category::create([
                'user_id' => $userId,
                'name' => $item['name'],
                'type' => $item['type'],
                'color' => $item['color'],
            ]);
        }
    }

    public function index()
    {
        $userId = Auth::id();
        self::ensureDefaultCategoriesForUser($userId);

        $categories = Category::where('user_id', $userId)
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function store(StoreCategoryRequest $request)
    {
        Category::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'type' => $request->type,
            'color' => $request->color ?? '#58639c',
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Categoria cadastrada com sucesso!');
    }

    public function edit(Category $category)
    {
        $this->authorize('update', $category);

        return view('categories.edit', compact('category'));
    }

    public function update(StoreCategoryRequest $request, Category $category)
    {
        $this->authorize('update', $category);

        $category->update([
            'name' => $request->name,
            'type' => $request->type,
            'color' => $request->color ?? '#58639c',
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Categoria atualizada com sucesso!');
    }

    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Categoria excluída com sucesso!');
    }
}