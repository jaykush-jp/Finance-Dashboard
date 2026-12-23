<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GoalController extends Controller
{
    public function index(Request $request): View
    {
        return view('goals.index', [
            'goals' => Goal::forUser($request->user()->dataOwnerId())->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'         => ['required', 'string', 'max:120'],
            'icon'          => ['nullable', 'string', 'max:40'],
            'target_amount' => ['required', 'numeric', 'min:1'],
            'saved_amount'  => ['nullable', 'numeric', 'min:0'],
            'deadline'      => ['nullable', 'date'],
            'color'         => ['nullable', 'string', 'max:16'],
        ]);
        $data['user_id'] = $request->user()->dataOwnerId();

        $goal = Goal::create($data);

        return $request->expectsJson()
            ? response()->json(['message' => 'Goal created.', 'data' => $goal], 201)
            : back()->with('success', 'Goal created.');
    }

    public function update(Request $request, Goal $goal)
    {
        abort_unless((int) $goal->user_id === (int) $request->user()->dataOwnerId(), 403);

        $data = $request->validate([
            'saved_amount'  => ['required', 'numeric', 'min:0'],
        ]);
        $data['is_completed'] = (float) $data['saved_amount'] >= (float) $goal->target_amount;

        $goal->update($data);

        return $request->expectsJson()
            ? response()->json(['message' => 'Goal updated.', 'data' => $goal->fresh()])
            : back()->with('success', 'Goal updated.');
    }

    public function destroy(Request $request, Goal $goal)
    {
        abort_unless((int) $goal->user_id === (int) $request->user()->dataOwnerId(), 403);
        $goal->delete();

        return $request->expectsJson()
            ? response()->json(['message' => 'Goal deleted.'])
            : back()->with('success', 'Goal deleted.');
    }
}
