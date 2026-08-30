<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset-link|SmartHR</title>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .reset-card { max-width: 450px; margin: 100px auto; border: none; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .btn-primary { background-color: #ff9b44; border: none; padding: 12px; font-weight: 600; }
        .btn-primary:hover { background-color: #fc8a23; }
        .brand-logo { color: #ff9b44; font-weight: bold; font-size: 24px; text-decoration: none; }
    </style>
  <body>

<div class="container">
    <div class="card reset-card">
        <div class="card-body p-5 text-center">
            <div class="mb-4">
                <a href="#" class="brand-logo">Smart<span class="text-dark">HR</span></a>
            </div>
            
            <h4 class="fw-bold mb-3">Reset Password</h4>
            <p class="text-muted mb-4">Click the button below to securely reset your account password. This link will expire shortly.</p>
            <div class="d-grid">
                <a href="{{ route('password.reset', ['token'=>$token, 'email'=>$email]) }}" class="btn btn-primary shadow-sm">
                    Reset Password
                </a>
            </div>

            <div class="mt-4">
                <small class="text-muted">If you didn't request this, you can ignore this email.</small>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
