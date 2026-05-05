<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::orderBy('date_time', 'desc')->get();

        return response()->json([
            'success' => true,
            'data'    => $notes,
            'total'   => $notes->count(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'date_time'      => 'required|date',
            'body'           => 'required|string',
            'classification' => 'required|in:personal,work,school,other',
        ]);

        $note = Note::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Nota creada exitosamente.',
            'data'    => $note,
        ], 201);
    }

    public function show($id)
    {
        $note = Note::find($id);

        if (!$note) {
            return response()->json([
                'success' => false,
                'message' => 'Nota no encontrada.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $note,
        ]);
    }

    public function update(Request $request, $id)
    {
        $note = Note::find($id);

        if (!$note) {
            return response()->json([
                'success' => false,
                'message' => 'Nota no encontrada.',
            ], 404);
        }

        $note->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Nota actualizada exitosamente.',
            'data'    => $note,
        ]);
    }

    public function destroy($id)
    {
        $note = Note::find($id);

        if (!$note) {
            return response()->json([
                'success' => false,
                'message' => 'Nota no encontrada.',
            ], 404);
        }

        $note->delete();

        return response()->json([
            'success' => true,
            'message' => 'Nota eliminada exitosamente.',
        ]);
    }

    public function byClassification($type)
    {
        $allowed = ['personal', 'work', 'school', 'other'];

        if (!in_array($type, $allowed)) {
            return response()->json([
                'success' => false,
                'message' => 'Clasificación inválida.',
            ], 422);
        }

        $notes = Note::where('classification', $type)
                     ->orderBy('date_time', 'desc')
                     ->get();

        return response()->json([
            'success'        => true,
            'classification' => $type,
            'data'           => $notes,
            'total'          => $notes->count(),
        ]);
    }
}