<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Models\Category;
use App\Models\Expense;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $userId = Auth::id();
        CategoryController::ensureDefaultCategoriesForUser($userId);

        $month = $request->input('month');
        $year = $request->input('year');

        $query = Expense::where('user_id', $userId)->with('category');

        if (!empty($year)) {
            $query->whereYear('date', $year);
        }

        if (!empty($month)) {
            $query->whereMonth('date', $month);
        }

        $totalExpenses = (clone $query)->sum('amount');

        $expenses = $query->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::where('user_id', $userId)
            ->where('type', 'expense')
            ->orderBy('name')
            ->get();

        $availableYears = Expense::where('user_id', $userId)
            ->selectRaw('YEAR(date) as year')
            ->pluck('year')
            ->push((int) date('Y'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        return view('expenses.index', compact(
            'expenses',
            'categories',
            'totalExpenses',
            'month',
            'year',
            'availableYears'
        ));
    }

    public function store(StoreExpenseRequest $request)
    {
        Expense::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'description' => $request->description,
            'amount' => $request->amount,
            'date' => $request->date,
        ]);

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Despesa cadastrada com sucesso!');
    }

    public function edit(Expense $expense)
    {
        $this->authorize('update', $expense);

        $categories = Category::where('user_id', Auth::id())
            ->where('type', 'expense')
            ->orderBy('name')
            ->get();

        return view('expenses.edit', compact('expense', 'categories'));
    }

    public function update(StoreExpenseRequest $request, Expense $expense)
    {
        $this->authorize('update', $expense);

        $expense->update([
            'category_id' => $request->category_id,
            'description' => $request->description,
            'amount' => $request->amount,
            'date' => $request->date,
        ]);

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Despesa atualizada com sucesso!');
    }

    public function destroy(Expense $expense)
    {
        $this->authorize('delete', $expense);

        $expense->delete();

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Despesa excluída com sucesso!');
    }
}