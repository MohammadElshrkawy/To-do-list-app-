<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $task = Task::latest()->get();
        return view('index', compact('task'));
    }
    public function store(Request $request){
        $request->validate([
        'title' => 'required|string|max:255'
    ]);
    Task::create([
        'title' => $request->title,
        'is_completed' => false
    ]);
    return redirect()->route('tasks.store')->with('success', 'Task Created Successfully.');
    }

    public function complete($id){
        $task = Task::find($id);
        $task->is_completed = true;
        $task->save();
        return redirect()->route('tasks.store')->with('success', 'Task Completed Successfully.');
    }
    public function delete($id){
        $task = Task::findOrFail($id);
        $task->delete();
        return redirect()->route('tasks.store')->with('success', 'Task Deleted Successfully.');
    }
}
