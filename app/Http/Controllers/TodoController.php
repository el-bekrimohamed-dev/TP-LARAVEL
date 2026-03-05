<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index() {
        return response()->json([
            'data' => Todo::all(),
            'message' => 'Toutes les tâches'
        ], 200);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'in:low,medium,high'
        ]);

        $todo = Todo::create($validated);
        return response()->json(['data' => $todo, 'message' => 'Tache cree'], 201);
    }

    public function show($id) {
        $todo = Todo::find($id);
        if (!$todo) return response()->json(['message' => 'Tache non trouvee'], 404);
        return response()->json(['data' => $todo, 'message' => 'Details de la tache'], 200);
    }

    public function update(Request $request, $id) {
        $todo = Todo::find($id);
        if (!$todo) return response()->json(['message' => 'Tâche non trouvee'], 404);

        $validated = $request->validate([
            'title' => 'sometimes|string',
            'completed' => 'sometimes|boolean',
            'priority' => 'sometimes|in:low,medium,high'
        ]);

        $todo->update($validated);
        return response()->json(['data' => $todo, 'message' => 'Tache modifiee'], 200);
    }

    public function complete($id) {
        $todo = Todo::find($id);
        if (!$todo) return response()->json(['message' => 'Tache non trouvee'], 404);

        $todo->update(['completed' => true]);
        return response()->json(['data' => $todo, 'message' => 'Tache completee'], 200);
    }

    public function destroy($id) {
        $todo = Todo::find($id);
        if (!$todo) return response()->json(['message' => 'Tache non trouvee'], 404);

        $todo->delete();
        return response()->json(['message' => 'Tache supprimee'], 204);
    }
}