<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Pembelian</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
  body {
    background: linear-gradient(135deg, #f8f9fa, #e3f2fd);
    font-family: 'Poppins', sans-serif;
  }
  .navbar {
    background: linear-gradient(90deg, #0d6efd, #6610f2);
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
  }
  .btn-primary-custom {
    background: linear-gradient(90deg, #0d6efd, #6610f2);
    border: none;
    color: #fff;
    transition: 0.3s;
  }
  .btn-primary-custom:hover {
    background: linear-gradient(90deg, #6610f2, #0d6efd);
  }
  footer {
    background: #0d6efd;
    color: white;
    text-align: center;
    padding: 10px;
    margin-top: 50px;
    border-radius: 8px 8px 0 0;
  }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="{{ route('produk') }}">
      <i class="bi bi-shop me-2"></i> Sistem Penjualan
    </a>
    <div class="d-flex">
      <a href="{{ route('logout') }}" class="btn btn-outline-light">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    </div>
  </div>
</nav>

<!-- Konten -->
<div class="container mt-5">
  <div class="row align-items-center">
    <div class="col-md-5 text-center">
      <img src="{{ asset($detail['foto']) }}" alt="{{ $detail['nama'] }}" class="img-fluid rounded shadow" style="max-height: 350px; object-fit: cover;">
    </div>
    <div class="col-md-7">
      <h2 class="fw-bold">{{ $detail['nama'] }}</h2>
      <h4 class="text-success mt-2">{{ $detail['harga'] }}</h4>
      <p class="mt-3">{{ $detail['deskripsi'] }}</p>
      <div class="mt-4">
        <button class="btn btn-primary-custom me-2">
          <i class="bi bi-bag-check-fill"></i> Konfirmasi Pembelian
        </button>
        <a href="{{ route('produk') }}" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left"></i> Kembali ke Produk
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer>
  <p class="mb-0"><i class="bi bi-c-circle"></i> 2025 Sistem Penjualan Modern</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
