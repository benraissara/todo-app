<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       return response()->json([ 'message' => 'Liste des tâches', 'data' => Todo::all() ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $validated = $request->validate([ 'title' => 'required|string|max:255', 'description' => 'nullable|string', 'priority' => 'in:low,medium,high' ]); $todo = Todo::create($validated); return response()->json([ 'message' => 'Tâche créée avec succès', 'data' => $todo ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $todo = Todo::find($id); if (!$todo) { return response()->json(['message' => 'Tâche non trouvée'], 404); } return response()->json(['message' => 'Tâche trouvée', 'data' => $todo], 200); }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $todo = Todo::find($id); if (!$todo) { return response()->json(['message' => 'Tâche non trouvée'], 404); } $validated = $request->validate([ 'title' => 'required|string|max:255', 'description' => 'nullable|string', 'completed' => 'boolean', 'priority' => 'in:low,medium,high' ]); $todo->update($validated); return response()->json(['message' => 'Tâche mise à jour', 'data' => $todo], 200); }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $todo = Todo::find($id); if (!$todo) { return response()->json(['message' => 'Tâche non trouvée'], 404); } $todo->delete(); return response()->json(['message' => 'Tâche supprimée'], 204); }

     function complete($id) { 
        $todo = Todo::find($id); if (!$todo) { return response()->json(['message' => 'Tâche non trouvée'], 404); } $todo->update(['completed' => true]); return response()->json(['message' => 'Tâche complétée', 'data' => $todo], 200); }
}
