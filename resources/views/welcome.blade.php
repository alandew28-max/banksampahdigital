<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Sampah Digital</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="{{ url('/') }}">
                Bank Sampah Digital
            </a>

            <div class="d-flex gap-2">
                @if (session('user_id'))
                <a href="{{ route('dashboard') }}" class="btn btn-success btn-sm">Dashboard</a>
                @else
                <a href="{{ route('register') }}" class="btn btn-outline-success btn-sm">Daftar</a>
                <a href="{{ route('login') }}" class="btn btn-success btn-sm">Masuk / Login</a>
                @endif
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="container my-5 flex-grow-1">

        <!-- Hero Section -->
        <div class="text-center mb-5">
            <h1 class="fw-bold text-success mb-2">Bank Sampah Digital</h1>
            <p class="text-muted mb-4">
                Setor sampah terpilah seperti plastik, kertas, dan logam untuk mendapatkan saldo rupiah.
            </p>

            <div class="d-flex justify-content-center gap-2 mb-4">
                @if (session('user_id'))
                <a href="{{ route('dashboard') }}" class="btn btn-success px-4">Buka Dashboard</a>
                @else
                <a href="{{ route('login') }}" class="btn btn-success px-4">Masuk / Login</a>
                <a href="{{ route('register') }}" class="btn btn-outline-success px-4">Daftar Akun</a>
                @endif
            </div>

            <div class="mx-auto" style="max-width: 820px;">
                <img src="{{ asset('images/hero-banksampah.jpg') }}" alt="Bank Sampah Digital" class="img-fluid rounded border shadow-sm">
            </div>
        </div>

        <!-- Cara Kerja Sederhana -->
        <h4 class="text-center fw-bold mb-3">Cara Kerja</h4>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card h-100 text-center p-3">
                    <div class="card-body">
                        <h5 class="fw-bold text-success">1. Pilah Sampah</h5>
                        <p class="text-muted small mb-0">
                            Pisahkan sampah plastik, kertas, dan logam dalam kondisi bersih.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 text-center p-3">
                    <div class="card-body">
                        <h5 class="fw-bold text-success">2. Timbang &amp; Catat</h5>
                        <p class="text-muted small mb-0">
                            Petugas menimbang sampah secara akurat dan mencatatnya ke akunmu.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 text-center p-3">
                    <div class="card-body">
                        <h5 class="fw-bold text-success">3. Dapat Saldo</h5>
                        <p class="text-muted small mb-0">
                            Saldo rupiah langsung bertambah dan bisa ditarik tunai atau lewat QRIS.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-top py-3 text-center text-muted small">
        &copy; {{ date('Y') }} Bank Sampah Digital
    </footer>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>