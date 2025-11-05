<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Produk Penjualan</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!-- Custom Style -->
<style>
  body {
    background: linear-gradient(135deg, #f8f9fa, #e3f2fd);
    font-family: 'Poppins', sans-serif;
  }
  .navbar {
    background: linear-gradient(90deg, #0d6efd, #6610f2);
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
  }
  .navbar-brand {
    font-weight: 600;
    letter-spacing: 0.5px;
  }
  .card {
    border: none;
    border-radius: 15px;
    transition: all 0.3s ease;
  }
  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
  }
  .btn-buy {
    background: linear-gradient(90deg, #0d6efd, #6610f2);
    color: #fff;
    border: none;
    transition: all 0.3s ease;
  }
  .btn-buy:hover {
    background: linear-gradient(90deg, #6610f2, #0d6efd);
    color: #fff;
  }
  footer {
    background: #0d6efd;
    color: white;
    padding: 15px;
    text-align: center;
    margin-top: 50px;
    border-radius: 8px 8px 0 0;
  }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="{{ route('beranda') }}">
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
  <h2 class="text-center mb-4 fw-bold text-primary">
    <i class="bi bi-bag-check-fill me-2"></i> Daftar Produk
  </h2>
  <div class="row justify-content-center">

    @foreach($produk as $item)
    <div class="col-md-4 col-lg-3 mb-4">
      <div class="card shadow-sm text-center">
        <img src="{{ asset($item['foto']) }}" class="card-img-top" alt="{{ $item['nama'] }}" style="height: 220px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title fw-semibold">{{ $item['nama'] }}</h5>
          <p class="card-text text-muted">{{ $item['harga'] }}</p>
          <a href="{{ route('produk.detail', $item['id']) }}" class="btn btn-buy w-100 mt-2">
            <i class="bi bi-cart-plus"></i> Beli Sekarang
          </a>
        </div>
      </div>
    </div>
    @endforeach

  </div>
</div>

<!-- Footer -->
<footer>
  <p class="mb-0"><i class="bi bi-c-circle"></i> 2025 Sistem Penjualan Modern</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
