<?php

namespace App\Http\Controllers;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $tasks = Task::all()->groupBy('status');

    $todoTasks = $tasks->get('To Do', collect());
    $inWorkTasks = $tasks->get('In Work', collect());
    $doneTasks = $tasks->get('Done', collect());

    return view('tasks.index', compact('todoTasks', 'inWorkTasks', 'doneTasks'));
}

    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    return view('tasks.form');
}

public function store(Request $request)
{
    // The only change is adding 'status' to the validation rules.
    $request->validate([
        'title' => 'required|max:255',
        'assignee' => 'nullable|string|max:255',
        'due_date' => 'nullable|date',
        'status' => 'required|in:To Do,In Work,Done', // <-- ADD THIS RULE
    ]);

    Task::create($request->all());

    return redirect()->route('tasks.index')
                        ->with('success', 'Task created successfully.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
  public function edit(Task $task)
{
    return view('tasks.form', compact('task'));
}

public function update(Request $request, Task $task)
{
    $request->validate([
        'title' => 'required|max:255',
        'assignee' => 'nullable|string|max:255',
        'due_date' => 'nullable|date',
        'status' => 'required|in:To Do,In Work,Done',
    ]);

    $task->update($request->all());

    return redirect()->route('tasks.index')
                     ->with('success', 'Task updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
{
    $task->delete();

    return redirect()->route('tasks.index')
                     ->with('success', 'Task deleted successfully.');
}
}
