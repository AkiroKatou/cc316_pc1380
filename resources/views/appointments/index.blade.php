<!DOCTYPE html>
<html>
<head>
    <title>My Appointments - MedCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>My Appointments</h1>
        <div>
            <span class="me-3">Welcome, {{ Auth::user()->name }}</span>
            <a href="/doctors" class="btn btn-info">View Doctors</a>
            <a href="/appointments/create" class="btn btn-success">+ Book New</a>
            <form action="/logout" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-primary">
                <tr>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Reason</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $appt)
                <tr>
                    <td>{{ $appt->patient_name }}</td>
                    <td>{{ $appt->doctor->name }} ({{ $appt->doctor->specialty }})</td>
                    <td>{{ $appt->date }}</td>
                    <td>{{ $appt->time }}</td>
                    <td>{{ Str::limit($appt->reason, 30) }}</td>
                    <td>
                        <a href="/appointments/{{$appt->id}}/edit" class="btn btn-warning btn-sm">Edit</a>
                        <form action="/appointments/{{$appt->id}}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Cancel this appointment?')">Cancel</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">No appointments yet. <a href="/appointments/create">Book one now!</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <a href="/" class="btn btn-secondary">← Back to Home</a>
</div>
</body>
</html>