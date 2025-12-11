<!DOCTYPE html>
<html>
<head>
    <title>Login - MedCare Clinic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light min-vh-100 d-flex align-items-center">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4 text-primary">MedCare Login</h3>
                    @if($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="/login">
                        @csrf
                        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required autofocus>
                        <input type="password" name="password" class="form-control mb-4" placeholder="Password" required>
                        <button class="btn btn-primary w-100">Login</button>
                    </form>
                    <p class="text-center mt-3">Don't have an account? <a href="/register">Register here</a></p>
                    <p class="text-center"><a href="/">← Back to Home</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>