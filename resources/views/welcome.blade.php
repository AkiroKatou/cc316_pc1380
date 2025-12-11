<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedCare Clinic - Your Trusted Health Partner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .hero { padding: 120px 0; color: white; text-align: center; }
        .card { transition: 0.3s; border: none; border-radius: 15px; }
        .card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
    </style>
</head>
<body>
<div class="container hero">
    <h1 class="display-3 fw-bold mb-4">MedCare Clinic</h1>
    <p class="lead mb-5">Quality healthcare with online appointment booking</p>

    <div class="row justify-content-center g-4 mb-5">
        <div class="col-md-4">
            <div class="card h-100 text-center p-4 bg-white text-dark">
                <h4>Find a Doctor</h4>
                <p>Browse our specialist doctors</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 text-center p-4 bg-white text-dark">
                <h4>Book Appointment</h4>
                <p>Schedule your visit in seconds</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 text-center p-4 bg-white text-dark">
                <h4>Secure Records</h4>
                <p>Access your medical history anytime</p>
            </div>
        </div>
    </div>

    <div>
        @guest
            <a href="/login" class="btn btn-light btn-lg px-5 me-3">Login</a>
            <a href="/register" class="btn btn-outline-light btn-lg px-5">Register</a>
        @else
            <a href="/appointments" class="btn btn-light btn-lg px-5">My Appointments</a>
            @if(Auth::user()->email === 'admin@medcare.com')
                <a href="/doctors" class="btn btn-warning btn-lg px-5 ms-3">Admin Panel →</a>
            @endif
        @endguest
    </div>

    <footer class="text-white mt-5">
        <p>© 2025 MedCare Clinic • PC 3180 & CC 316 Combined Project</p>
    </footer>
</div>
</body>
</html>