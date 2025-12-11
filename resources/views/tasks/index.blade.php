<!DOCTYPE html>
<html>
<head>
    <title>My Tasks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>My Tasks</h1>
        <div>
            <span class="me-3">Hello, {{ Auth::user()->name }}</span>
            <form action="/logout" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div>
    </div>

    <a href="/tasks/create" class="btn btn-success mb-3">+ Add New Task</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tasks as $task)
            <tr>
                <td>{{ $task->title }}</td>
                <td>{{ $task->description ?? '-' }}</td>
                <td>{{ $task->completed ? 'Completed' : 'Pending' }}</td>
                <td>
                    <a href="/tasks/{{$task->id}}" class="btn btn-info btn-sm">View</a>
                    <a href="/tasks/{{$task->id}}/edit" class="btn btn-warning btn-sm">Edit</a>
                    <form action="/tasks/{{$task->id}}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center">No tasks yet. Create one!</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>