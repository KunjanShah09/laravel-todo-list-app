@extends('layouts.app')

@section('content')
    <div class="board">
        <div class="column">
            <div class="column-header">
                <h2>To Do</h2>
                <a href="{{ route('tasks.index', ['show_form' => 'true']) }}" class="btn btn-primary">+ New Task</a>
            </div>

            @if(request('show_form') == 'true')
                <div class="task-card">
                    <form action="{{ route('tasks.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="To Do">
                        <div class="form-group">
                            <input type="text" name="title" placeholder="What needs to be done?" required>
                        </div>
                        <div class="form-group">
                            <input type="text" name="assignee" placeholder="Assignee">
                        </div>
                        <div class="form-group">
                            <input type="date" name="due_date">
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-success">Add Task</button>
                            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            @endif

            @foreach ($todoTasks as $task)
                <div class="task-card">
                    <h4>{{ $task->title }}</h4>
                    <p><strong>Assignee:</strong> {{ $task->assignee ?? 'N/A' }}</p>
                    <p><strong>Due:</strong> {{ $task->due_date ? date('d M Y', strtotime($task->due_date)) : 'N/A' }}</p>
                    <div class="actions">
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-info btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i> Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="column">
            <div class="column-header">
                <h2>In Work</h2>
            </div>
            @foreach ($inWorkTasks as $task)
                <div class="task-card">
                    <h4>{{ $task->title }}</h4>
                    <p><strong>Assignee:</strong> {{ $task->assignee ?? 'N/A' }}</p>
                    <p><strong>Due:</strong> {{ $task->due_date ? date('d M Y', strtotime($task->due_date)) : 'N/A' }}</p>
                    <div class="actions">
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-info btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i> Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="column">
            <div class="column-header">
                <h2>Done</h2>
            </div>
            @foreach ($doneTasks as $task)
                <div class="task-card">
                    <h4>{{ $task->title }}</h4>
                    <p><strong>Assignee:</strong> {{ $task->assignee ?? 'N/A' }}</p>
                    <p><strong>Due:</strong> {{ $task->due_date ? date('d M Y', strtotime($task->due_date)) : 'N/A' }}</p>
                    <div class="actions">
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-info btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i> Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection