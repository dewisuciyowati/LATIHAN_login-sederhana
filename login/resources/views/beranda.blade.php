<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Beranda | Sistem Penjualan</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!-- Custom Style -->
<style>
  body {
    background: linear-gradient(135deg, #f8f9fa, #e3f2fd);
    font-family: 'Poppins', sans-serif;
    color: #333;
  }
  .navbar {
    background: linear-gradient(90deg, #0d6efd, #6610f2);
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
  }
  .hero {
    margin-top: 80px;
  }
  .hero img {
    width: 220px;
    margin-top: 30px;
    animation: float 3s ease-in-out infinite;
  }
  @keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
  }
  .btn-start {
    background: linear-gradient(90deg, #0d6efd, #6610f2);
    border: none;
    color: #fff;
    padding: 10px 25px;
    border-radius: 30px;
    transition: 0.3s;
  }
  .btn-start:hover {
    background: linear-gradient(90deg, #6610f2, #0d6efd);
    color: #fff;
    transform: scale(1.05);
  }
  footer {
    background: #0d6efd;
    color: white;
    padding: 15px;
    text-align: center;
    margin-top: 80px;
    border-radius: 8px 8px 0 0;
  }
</style>
</head>

<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="{{ route('beranda') }}">
      <i class="bi bi-shop me-2"></i> Sistem Penjualan
    </a>
    <div class="d-flex">
      <a href="{{ route('login') }}" class="btn btn-outline-light">
        <i class="bi bi-box-arrow-in-right"></i> Login
      </a>
    </div>
  </div>
</nav>

<!-- Konten -->
<div class="container text-center hero">
  <h1 class="fw-bold text-primary mb-3">
    Selamat Datang di <span class="text-gradient">Sistem Penjualan Online</span>
  </h1>
  <p class="lead text-muted mb-4">
    Temukan berbagai produk menarik dengan harga terbaik hanya di sini.
  </p>
  <a href="{{ route('login') }}" class="btn btn-start">
    <i class="bi bi-arrow-right-circle"></i> Mulai Belanja
  </a>
  <div>
    <img src="https://cdn-icons-png.flaticon.com/512/891/891462.png" alt="Shopping Icon" class="img-fluid mt-4">
  </div>
</div>

<!-- Footer -->
<footer>
  <p class="mb-0"><i class="bi bi-c-circle"></i> 2025 Sistem Penjualan Modern</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
