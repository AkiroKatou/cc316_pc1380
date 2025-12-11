<!-- edit.blade.php -->
<!DOCTYPE html><html><head><title>Edit Doctor</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container mt-5">
<h1>Edit Doctor</h1>
<form action="/doctors/{{$doctor->id}}" method="POST">@csrf @method('PUT')
<input type="text" name="name" value="{{ $doctor->name }}" class="form-control mb-3" required>
<input type="text" name="specialty" value="{{ $doctor->specialty }}" class="form-control mb-3" required>
<input type="text" name="phone" value="{{ $doctor->phone }}" class="form-control mb-3" required>
<input type="text" name="schedule" value="{{ $doctor->schedule }}" class="form-control mb-3" required>
<button class="btn btn-success btn-lg">Update</button>
</form>
</div></body></html>