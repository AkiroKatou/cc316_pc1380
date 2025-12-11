<!DOCTYPE html>
<html>
<head><title>Edit Appointment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1>Edit Appointment</h1>
    <form action="/appointments/{{ $appointment->id }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Patient Name</label>
            <input type="text" name="patient_name" class="form-control" value="{{ $appointment->patient_name }}" required>
        </div>
        <div class="mb-3">
            <label>Doctor</label>
            <select name="doctor_id" class="form-control" required>
                @foreach($doctors as $doc)
                    <option value="{{ $doc->id }}" {{ $doc->id == $appointment->doctor_id ? 'selected' : '' }}>
                        {{ $doc->name }} - {{ $doc->specialty }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Date</label>
                <input type="date" name="date" class="form-control" value="{{ $appointment->date }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Time</label>
                <input type="time" name="time" class="form-control" value="{{ $appointment->time }}" required>
            </div>
        </div>
        <div class="mb-3">
            <label>Reason</label>
            <textarea name="reason" class="form-control" rows="4">{{ $appointment->reason }}</textarea>
        </div>
        <button class="btn btn-success btn-lg">Update</button>
        <a href="/appointments" class="btn btn-secondary btn-lg">Back</a>
    </form>
</div>
</body>
</html>