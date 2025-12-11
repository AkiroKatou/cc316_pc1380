<!DOCTYPE html>
<html>
<head><title>View Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1>{{ $task->title }}</h1>
    <p><strong>Description:</strong> {{ $task->description ?? 'None' }}</p>
    <p><strong>Status:</strong> {{ $task->completed ? 'Completed' : 'Pending' }}</p>
    <a href="/tasks" class="btn btn-primary">Back to List</a>
</div>
</body>
</html>