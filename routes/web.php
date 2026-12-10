<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard e Exportação
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::get('/dashboard/export', [DashboardController::class, 'export'])
        ->name('dashboard.export');

    // Rotas de Receitas
    Route::get('/incomes', [IncomeController::class, 'index'])
        ->name('incomes.index');
    Route::post('/incomes', [IncomeController::class, 'store'])
        ->name('incomes.store');
    Route::get('/incomes/{income}/edit', [IncomeController::class, 'edit'])
        ->name('incomes.edit');
    Route::put('/incomes/{income}', [IncomeController::class, 'update'])
        ->name('incomes.update');
    Route::delete('/incomes/{income}', [IncomeController::class, 'destroy'])
        ->name('incomes.destroy');

    // Rotas de Despesas
    Route::get('/expenses', [ExpenseController::class, 'index'])
        ->name('expenses.index');
    Route::post('/expenses', [ExpenseController::class, 'store'])
        ->name('expenses.store');
    Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])
        ->name('expenses.edit');
    Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])
        ->name('expenses.update');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])
        ->name('expenses.destroy');

    // Rotas de Categorias
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])
        ->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])
        ->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
        ->name('categories.destroy');

    // Rotas de Metas
    Route::get('/goals', [GoalController::class, 'index'])
        ->name('goals.index');
    Route::post('/goals', [GoalController::class, 'store'])
        ->name('goals.store');
    Route::get('/goals/{goal}/edit', [GoalController::class, 'edit'])
        ->name('goals.edit');
    Route::put('/goals/{goal}', [GoalController::class, 'update'])
        ->name('goals.update');
    Route::patch('/goals/{goal}/add', [GoalController::class, 'addProgress'])
        ->name('goals.add');
    Route::delete('/goals/{goal}', [GoalController::class, 'destroy'])
        ->name('goals.destroy');
});

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';