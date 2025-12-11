<!DOCTYPE html>
<html>
<head><title>Book Appointment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1>Book New Appointment</h1>
    <div class="card">
        <div class="card-body">
            <form action="/appointments" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Patient Name</label>
                    <input type="text" name="patient_name" class="form-control" value="{{ Auth::user()->name }}" required>
                </div>
                <div class="mb-3">
                    <label>Choose Doctor</label>
                    <select name="doctor_id" class="form-control" required>
                        @foreach($doctors as $doc)
                            <option value="{{ $doc->id }}">{{ $doc->name }} - {{ $doc->specialty }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Date</label>
                        <input type="date" name="date" class="form-control" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Time</label>
                        <input type="time" name="time" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Reason for Visit</label>
                    <textarea name="reason" class="form-control" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-success btn-lg">Book Appointment</button>
                <a href="/appointments" class="btn btn-secondary btn-lg">Back</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>