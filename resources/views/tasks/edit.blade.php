<!DOCTYPE html>
<html>
<head><title>Edit Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1>Edit Task</h1>
    <form action="/tasks/{{$task->id}}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3"><input type="text" name="title" class="form-control" value="{{ $task->title }}" required></div>
        <div class="mb-3"><textarea name="description" class="form-control">{{ $task->description }}</textarea></div>
        <div class="mb-3">
            <label><input type="checkbox" name="completed" value="1" {{ $task->completed ? 'checked' : '' }}> Completed</label>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="/tasks" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>