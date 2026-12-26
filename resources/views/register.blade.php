<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Praktikum DWP</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light min-vh-100 d-flex align-items-center justify-content-center">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-8 col-md-5 col-lg-4">
                <div class="card shadow-sm border-0 rounded-3 p-3">
                    <div class="card-body">

                        <!-- Header / Judul -->
                        <div class="text-center mb-4">
                            <h3 class="fw-bold text-success">Daftar Akun</h3>
                            <p class="text-muted small">Lengkapi data di bawah ini untuk membuat akun baru.</p>
                        </div>

                        @if ($errors->any())
                        <div class="alert alert-danger py-2 small">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <!-- Form Register -->
                        <form action="{{ route('register.process') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap anda" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Alamat Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="contoh@gmail.com" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 8 Karakter" required>
                            </div>
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Masukkan kata sandi anda kembali" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">Daftar</button>
                        </form>

                        <!-- Footer Link -->
                        <div class="text-center mt-4">
                            <p class="text-muted small mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="text-success text-decoration-none">Masuk di sini</a></p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>