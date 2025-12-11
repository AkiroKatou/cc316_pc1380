<!DOCTYPE html>
<html>
<head>
    <title>Register - MedCare Clinic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light min-vh-100 d-flex align-items-center">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4 text-success">Create Account</h3>
                    <form method="POST" action="/register">
                        @csrf
                        <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>
                        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                        <input type="password" name="password_confirmation" class="form-control mb-4" placeholder="Confirm Password" required>
                        <button class="btn btn-success w-100">Register</button>
                    </form>
                    <p class="text-center mt-3">Already have account? <a href="/login">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>