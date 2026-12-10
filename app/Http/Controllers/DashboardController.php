<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Expense;
use App\Models\Goal;
use App\Models\Income;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        $month = $request->input('month');
        $year = $request->input('year');

        $incomesQuery = Income::where('user_id', $userId);
        $expensesQuery = Expense::where('user_id', $userId);

        if (!empty($year)) {
            $incomesQuery->whereYear('date', $year);
            $expensesQuery->whereYear('date', $year);
        }

        if (!empty($month)) {
            $incomesQuery->whereMonth('date', $month);
            $expensesQuery->whereMonth('date', $month);
        }

        $totalIncomes = (clone $incomesQuery)->sum('amount');
        $totalExpenses = (clone $expensesQuery)->sum('amount');
        $balance = $totalIncomes - $totalExpenses;

        $goals = Goal::where('user_id', $userId)->get();
        $totalGoalsTarget = $goals->sum('target_amount');
        $totalGoalsCurrent = $goals->sum('current_amount');
        $goalsPercentage = $totalGoalsTarget > 0
            ? min(100, round(($totalGoalsCurrent / $totalGoalsTarget) * 100))
            : 0;

        $categoriesCount = Category::where('user_id', $userId)->count();

        $recentIncomes = (clone $incomesQuery)
            ->with('category')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $recentExpenses = (clone $expensesQuery)
            ->with('category')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $expensesByCategory = (clone $expensesQuery)
            ->with('category')
            ->get()
            ->groupBy('category_id')
            ->map(function ($items) {
                $first = $items->first();
                return [
                    'name' => $first->category?->name ?? 'Sem categoria',
                    'color' => $first->category?->color ?? '#3f4148',
                    'total' => (float) $items->sum('amount'),
                ];
            })
            ->sortByDesc('total')
            ->values();

        $incomesByCategory = (clone $incomesQuery)
            ->with('category')
            ->get()
            ->groupBy('category_id')
            ->map(function ($items) {
                $first = $items->first();
                return [
                    'name' => $first->category?->name ?? 'Sem categoria',
                    'color' => $first->category?->color ?? '#11131a',
                    'total' => (float) $items->sum('amount'),
                ];
            })
            ->sortByDesc('total')
            ->values();

        $availableYears = Income::where('user_id', $userId)
            ->selectRaw('YEAR(date) as year')
            ->pluck('year')
            ->merge(
                Expense::where('user_id', $userId)
                    ->selectRaw('YEAR(date) as year')
                    ->pluck('year')
            )
            ->push((int) date('Y'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        return view('dashboard', compact(
            'month',
            'year',
            'availableYears',
            'totalIncomes',
            'totalExpenses',
            'balance',
            'goals',
            'totalGoalsTarget',
            'totalGoalsCurrent',
            'goalsPercentage',
            'categoriesCount',
            'recentIncomes',
            'recentExpenses',
            'expensesByCategory',
            'incomesByCategory'
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $userId = Auth::id();

        $month = $request->input('month');
        $year = $request->input('year');

        $incomesQuery = Income::where('user_id', $userId)->with('category');
        $expensesQuery = Expense::where('user_id', $userId)->with('category');

        if (!empty($year)) {
            $incomesQuery->whereYear('date', $year);
            $expensesQuery->whereYear('date', $year);
        }

        if (!empty($month)) {
            $incomesQuery->whereMonth('date', $month);
            $expensesQuery->whereMonth('date', $month);
        }

        $incomes = $incomesQuery->orderByDesc('date')->orderByDesc('id')->get();
        $expenses = $expensesQuery->orderByDesc('date')->orderByDesc('id')->get();

        $totalIncomes = $incomes->sum('amount');
        $totalExpenses = $expenses->sum('amount');
        $balance = $totalIncomes - $totalExpenses;

        $goals = Goal::where('user_id', $userId)->get();
        $totalGoalsTarget = $goals->sum('target_amount');
        $totalGoalsCurrent = $goals->sum('current_amount');

        $fileName = 'nuvemcash-painel-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use (
            $totalIncomes,
            $totalExpenses,
            $balance,
            $totalGoalsCurrent,
            $totalGoalsTarget,
            $incomes,
            $expenses,
            $goals
        ) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['RESUMO DO PAINEL - NUVEMCASH'], ';');
            fputcsv($handle, ['Receitas Totais', number_format($totalIncomes, 2, ',', '.')], ';');
            fputcsv($handle, ['Despesas Totais', number_format($totalExpenses, 2, ',', '.')], ';');
            fputcsv($handle, ['Saldo Atual', number_format($balance, 2, ',', '.')], ';');
            fputcsv($handle, ['Guardado em Metas', number_format($totalGoalsCurrent, 2, ',', '.')], ';');
            fputcsv($handle, ['Objetivo Total em Metas', number_format($totalGoalsTarget, 2, ',', '.')], ';');
            fputcsv($handle, [], ';');

            fputcsv($handle, ['RECEITAS'], ';');
            fputcsv($handle, ['Data', 'Descricao', 'Categoria', 'Valor'], ';');
            foreach ($incomes as $income) {
                fputcsv($handle, [
                    $income->date->format('d/m/Y'),
                    $income->description,
                    $income->category?->name ?? 'Sem categoria',
                    number_format($income->amount, 2, ',', '.'),
                ], ';');
            }
            fputcsv($handle, [], ';');

            fputcsv($handle, ['DESPESAS'], ';');
            fputcsv($handle, ['Data', 'Descricao', 'Categoria', 'Valor'], ';');
            foreach ($expenses as $expense) {
                fputcsv($handle, [
                    $expense->date->format('d/m/Y'),
                    $expense->description,
                    $expense->category?->name ?? 'Sem categoria',
                    number_format($expense->amount, 2, ',', '.'),
                ], ';');
            }
            fputcsv($handle, [], ';');

            fputcsv($handle, ['METAS'], ';');
            fputcsv($handle, ['Meta', 'Guardado', 'Objetivo', 'Prazo'], ';');
            foreach ($goals as $goal) {
                fputcsv($handle, [
                    $goal->title,
                    number_format($goal->current_amount, 2, ',', '.'),
                    number_format($goal->target_amount, 2, ',', '.'),
                    $goal->deadline ? $goal->deadline->format('d/m/Y') : 'Sem prazo',
                ], ';');
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}