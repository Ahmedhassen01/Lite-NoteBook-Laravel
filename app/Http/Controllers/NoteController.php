<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Notebook;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notes = Note::whereBelongsTo(Auth::user())->latest('updated_at')->get();
        return view('notes.index')->with('notes', $notes);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $notebooks = Notebook::where('user_id', Auth::id())->get();
        return view('notes.create')->with('notebooks', $notebooks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'text' => 'required|string',
        ]);

        $note = new Note ([
            'user_id' => Auth::id(),
            'uuid' => Str::uuid(),
            'title' => $request->input('title'),
            'text' => $request->input('text'),
            'notebook_id' => $request->input('notebook_id'),
            
        ]);
        $note->save();

        return redirect()->route('notes.index')->with('success', 'Note created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Note $note)
    {
        if (!$note->user->is(Auth::user())) {
            abort(403);
        }
       return view('notes.show', ['note' => $note]);    
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Note $note)
    {
        if (!$note->user->is(Auth::user())) {
            abort(403);
        }

        $notebooks = Notebook::where('user_id', Auth::id())->get();
       return view('notes.edit', ['note' => $note, 'notebooks' => $notebooks]);  
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Note $note)
    {
        if (!$note->user->is(Auth::user())) {
            abort(403);
        }

         $request->validate([
            'title' => 'required|string|max:255',
            'text' => 'required|string',
        ]);

        $note->update([
            'title' => $request->input('title'),
            'text' => $request->input('text'),
            'notebook_id' => $request->input('notebook_id'),
        ]);
        return redirect()->route('notes.show', $note)->with('success', 'Note updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Note $note)
    {
        if (!$note->user->is(Auth::user())) {
            abort(403);
        }

        $note->delete();
        return redirect()->route('notes.index')->with('success', 'Note successfully moved to trash.');
    }
}
