<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Note\StoreNoteRequest;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    /**
     * Store a newly created note in storage.
     */
    public function store(StoreNoteRequest $request): RedirectResponse
    {
        Note::create([
            ...$request->validated(),
            'user_id' => Auth::id(),
        ]);

        return back()->with('flash', [
            'message' => 'Note added successfully!',
            'type' => 'success',
        ]);
    }

    /**
     * Update the specified note in storage.
     */
    public function update(StoreNoteRequest $request, Note $note): RedirectResponse
    {
        $note->update($request->validated());

        return back()->with('flash', [
            'message' => 'Note updated successfully!',
            'type' => 'success',
        ]);
    }

    /**
     * Remove the specified note from storage.
     */
    public function destroy(Note $note): RedirectResponse
    {
        $note->delete();

        return back()->with('flash', [
            'message' => 'Note deleted successfully!',
            'type' => 'success',
        ]);
    }
}
