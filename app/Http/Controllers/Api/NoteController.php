<?php

namespace App\Http\Controllers\Api;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController
{
    public function index(Request $request)
    {
        return $request->user()->notes()->get();
    }

    public function store(Request $request)
    {
        $note = $request->user()->notes()->create(
            $request->validate([
                'name' => 'required|string',
                'description' => 'nullable|string',
            ])
        );

        return response()->json($note, 201);
    }

    public function show(Request $request, Note $note)
    {
        $this->authorizeNote($request, $note);
        return $note;
    }

    public function update(Request $request, Note $note)
    {
        $this->authorizeNote($request, $note);
        $note->update($request->all());
        return $note;
    }

    public function destroy(Request $request, Note $note)
    {
        $this->authorizeNote($request, $note);
        $note->delete();
        return response()->json(['message' => 'Deleted']);
    }

    private function authorizeNote(Request $request, Note $note)
    {
        if ($note->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }
    }
}
