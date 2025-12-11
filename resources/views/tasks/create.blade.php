<!DOCTYPE html>
<html>
<head><title>Add Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist Chứa/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1>Add New Task</h1>
    <form action="/tasks" method="POST">
        @csrf
        <div class="mb-3"><input type="text" name="title" class="form-control" placeholder="Title" required></div>
        <div class="mb-3"><textarea name="description" class="form-control" placeholder="Description (optional)"></textarea></div>
        <button type="submit" class="btn btn-success">Save Task</button>
        <a href="/tasks" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>