<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Sistem Penjualan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
  body {
    background: linear-gradient(135deg, #e3f2fd, #ede7f6);
    font-family: 'Poppins', sans-serif;
  }
  .card {
    border-radius: 15px;
    border: none;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
  }
  .card-header {
    background: linear-gradient(90deg, #0d6efd, #6610f2);
    border-radius: 15px 15px 0 0;
  }
  .btn-login {
    background: linear-gradient(90deg, #0d6efd, #6610f2);
    border: none;
  }
  .btn-login:hover {
    background: linear-gradient(90deg, #6610f2, #0d6efd);
  }
  footer {
    text-align: center;
    color: #777;
    margin-top: 30px;
  }
</style>
</head>
<body>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card">
        <div class="card-header text-white text-center">
          <h4><i class="bi bi-person-circle"></i> Login</h4>
        </div>
        <div class="card-body">
          @if(session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
          @endif

          <form action="{{ route('login.process') }}" method="POST">
            @csrf
            <div class="mb-3">
              <label class="form-label"><i class="bi bi-person-fill"></i> Username</label>
              <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="bi bi-lock-fill"></i> Password</label>
              <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-login text-white">
                <i class="bi bi-box-arrow-in-right"></i> Login
              </button>
            </div>
          </form>
        </div>
        <div class="card-footer text-center bg-light">
          <small>Gunakan username: <b>admin</b> dan password: <b>12345</b></small>
        </div>
      </div>
    </div>
  </div>
</div>

<footer>
  <small>© 2025 Sistem Penjualan Modern</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
