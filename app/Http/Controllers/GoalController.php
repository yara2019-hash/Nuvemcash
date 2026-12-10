<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGoalRequest;
use App\Http\Requests\UpdateGoalRequest;
use App\Models\Goal;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GoalController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $goals = Goal::where('user_id', Auth::id())
            ->orderBy('deadline')
            ->orderByDesc('id')
            ->get();

        return view('goals.index', compact('goals'));
    }

    public function store(StoreGoalRequest $request)
    {
        Goal::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'target_amount' => $request->target_amount,
            'current_amount' => $request->current_amount ?? 0,
            'deadline' => $request->deadline,
        ]);

        return redirect()
            ->route('goals.index')
            ->with('success', 'Meta cadastrada com sucesso!');
    }

    public function edit(Goal $goal)
    {
        $this->authorize('update', $goal);

        return view('goals.edit', compact('goal'));
    }

    public function update(UpdateGoalRequest $request, Goal $goal)
    {
        $this->authorize('update', $goal);

        $goal->update([
            'title' => $request->title,
            'target_amount' => $request->target_amount,
            'current_amount' => $request->current_amount,
            'deadline' => $request->deadline,
        ]);

        return redirect()
            ->route('goals.index')
            ->with('success', 'Meta atualizada com sucesso!');
    }

    public function addProgress(Request $request, Goal $goal)
    {
        $this->authorize('update', $goal);

        $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $goal->update([
            'current_amount' => $goal->current_amount + $request->amount,
        ]);

        return redirect()
            ->route('goals.index')
            ->with('success', 'Valor adicionado à meta!');
    }

    public function destroy(Goal $goal)
    {
        $this->authorize('delete', $goal);

        $goal->delete();

        return redirect()
            ->route('goals.index')
            ->with('success', 'Meta excluída com sucesso!');
    }
}