<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::orderBy('created_at','desc')->get();
        return view('notes.note',compact('notes'));
    }


    public function store(Request $request)
    {
        try {
            Note::create($request->all());
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Note Create Failed!');
        }
        return back()->with('success','Note Succesfully Created.');
    }

    public function update(Request $request, $id)
    {
        try {
            Note::findOrFail($id)->update([
                'category_id'=> $request->category_id,
                'name'=> $request->note,
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('warning', 'Note Update Failed!');
        }
        return back()->with('success','Note Succesfully Updated.');
    }


    public function delete($id)
    {
        Note::findOrFail($id)->delete();
        return back()->with('success','Note Succesfully Deleted.');
    }
}
