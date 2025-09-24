
@extends('layouts.app')
  
@section('content')
    <h2>{{ isset($task) ? 'Edit Task' : 'Create New Task' }}</h2>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
            <strong>Whoops! Something went wrong.</strong><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ isset($task) ? route('tasks.update', $task->id) : route('tasks.store') }}" method="POST">
        @csrf
        @if(isset($task))
            @method('PUT')
        @endif

        <div>
            <label for="title">Title:</label><br>
            <input type="text" name="title" id="title" value="{{ old('title', $task->title ?? '') }}" style="width: 100%; padding: 8px;">
        </div>
        <br>
        <div>
            <label for="assignee">Assignee:</label><br>
            <input type="text" name="assignee" id="assignee" value="{{ old('assignee', $task->assignee ?? '') }}" style="width: 100%; padding: 8px;">
        </div>
        <br>
        <div>
            <label for="due_date">Due Date:</label><br>
            <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $task->due_date ?? '') }}" style="width: 100%; padding: 8px;">
        </div>
        <br>

        @if(isset($task))
        <div>
            <label for="status">Status:</label><br>
            <select name="status" id="status" style="width: 100%; padding: 8px;">
                <option value="To Do" @selected(old('status', $task->status) == 'To Do')>To Do</option>
                <option value="In Work" @selected(old('status', $task->status) == 'In Work')>In Work</option>
                <option value="Done" @selected(old('status', $task->status) == 'Done')>Done</option>
            </select>
        </div>
        <br>
        @endif

        <button type="submit" style="padding: 10px 20px;">{{ isset($task) ? 'Update Task' : 'Create Task' }}</button>
    </form>
@endsection