<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIncomeRequest;
use App\Models\Category;
use App\Models\Income;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncomeController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $userId = Auth::id();
        CategoryController::ensureDefaultCategoriesForUser($userId);

        $month = $request->input('month');
        $year = $request->input('year');

        $query = Income::where('user_id', $userId)->with('category');

        if (!empty($year)) {
            $query->whereYear('date', $year);
        }

        if (!empty($month)) {
            $query->whereMonth('date', $month);
        }

        $totalIncomes = (clone $query)->sum('amount');

        $incomes = $query->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::where('user_id', $userId)
            ->where('type', 'income')
            ->orderBy('name')
            ->get();

        $availableYears = Income::where('user_id', $userId)
            ->selectRaw('YEAR(date) as year')
            ->pluck('year')
            ->push((int) date('Y'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        return view('incomes.index', compact(
            'incomes',
            'categories',
            'totalIncomes',
            'month',
            'year',
            'availableYears'
        ));
    }

    public function store(StoreIncomeRequest $request)
    {
        Income::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'description' => $request->description,
            'amount' => $request->amount,
            'date' => $request->date,
        ]);

        return redirect()
            ->route('incomes.index')
            ->with('success', 'Receita cadastrada com sucesso!');
    }

    public function edit(Income $income)
    {
        $this->authorize('update', $income);

        $categories = Category::where('user_id', Auth::id())
            ->where('type', 'income')
            ->orderBy('name')
            ->get();

        return view('incomes.edit', compact('income', 'categories'));
    }

    public function update(StoreIncomeRequest $request, Income $income)
    {
        $this->authorize('update', $income);

        $income->update([
            'category_id' => $request->category_id,
            'description' => $request->description,
            'amount' => $request->amount,
            'date' => $request->date,
        ]);

        return redirect()
            ->route('incomes.index')
            ->with('success', 'Receita atualizada com sucesso!');
    }

    public function destroy(Income $income)
    {
        $this->authorize('delete', $income);

        $income->delete();

        return redirect()
            ->route('incomes.index')
            ->with('success', 'Receita excluída com sucesso!');
    }
}