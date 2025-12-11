<!-- create.blade.php -->
<!DOCTYPE html><html><head><title>Add Doctor</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container mt-5">
<h1>Add New Doctor</h1>
<form action="/doctors" method="POST">@csrf
<input type="text" name="name" class="form-control mb-3" placeholder="Doctor Name" required>
<input type="text" name="specialty" class="form-control mb-3" placeholder="Specialty" required>
<input type="text" name="phone" class="form-control mb-3" placeholder="Phone" required>
<input type="text" name="schedule" class="form-control mb-3" placeholder="Schedule (e.g. Mon-Fri 9AM-5PM)" required>
<button class="btn btn-success btn-lg">Save Doctor</button>
</form>
</div></body></html>