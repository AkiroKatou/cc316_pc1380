<!DOCTYPE html>
<html>
<head><title>Our Doctors</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h1>Our Specialist Doctors</h1>
    @if(Auth::user()?->email === 'admin@medcare.com')
        <a href="/doctors/create" class="btn btn-primary mb-3">+ Add Doctor</a>
    @endif

    <div class="row">
        @foreach($doctors as $doc)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $doc->name }}</h5>
                    <p class="text-primary fw-bold">{{ $doc->specialty }}</p>
                    <p>Phone: {{ $doc->phone }}</p>
                    <p>Schedule: {{ $doc->schedule }}</p>
                    @if(Auth::user()?->email === 'admin@medcare.com')
                        <a href="/doctors/{{$doc->id}}/edit" class="btn btn-warning btn-sm">Edit</a>
                        <form action="/doctors/{{$doc->id}}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Delete doctor?')">Delete</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <a href="/appointments" class="btn btn-success">← My Appointments</a>
</div>
</body>
</html>