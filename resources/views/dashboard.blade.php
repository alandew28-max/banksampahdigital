<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BankSampah Digital</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f7f6;
        }

        .bg-emerald {
            background-color: #0f7653;
        }

        .bg-emerald-dark {
            background-color: #0b5d3f;
        }

        .bg-emerald-soft {
            background-color: #e9f7f1;
        }

        .text-emerald {
            color: #0f7653;
        }

        .border-emerald-soft {
            border-color: #b7e4d0 !important;
        }

        .btn-emerald {
            background-color: #0f8a5f;
            color: #ffffff;
            border: none;
        }

        .btn-emerald:hover {
            background-color: #0b6e4b;
            color: #ffffff;
        }

        .btn-emerald-dark {
            background-color: #164e3c;
            color: #ffffff;
            border: none;
        }

        .btn-emerald-dark:hover {
            background-color: #0f3a2c;
            color: #ffffff;
        }

        .brand-box {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background-color: #0f8a5f;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .icon-box {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background-color: #e9f7f1;
            color: #0f8a5f;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .icon-box-dark {
            background-color: rgba(255, 255, 255, 0.14);
            color: #ffffff;
        }

        .nav-tab-active {
            background-color: #e9f7f1;
            color: #0b6e4b !important;
            border-radius: 10px;
        }

        .rule-number {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background-color: #0f8a5f;
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
    </style>
</head>

<body class="min-vh-100 d-flex flex-column">

    <!-- Navbar Utama -->
    <nav class="navbar navbar-expand-lg bg-white border-bottom py-2 sticky-top">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ route('dashboard') }}">
                <span class="brand-box">
                    <i class="bi bi-recycle"></i>
                </span>
                <div class="lh-sm">
                    <div class="fw-bold text-dark fs-6">BankSampah Digital</div>
                    <small class="text-muted" style="font-size: 0.72rem;">Manajemen Tabungan Sampah &amp; Green Economy</small>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarDashboard">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu Navigasi -->
            <div class="collapse navbar-collapse" id="navbarDashboard">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link px-3 fw-semibold nav-tab-active" href="{{ route('dashboard') }}">
                            <i class="bi bi-house-door me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 text-secondary fw-medium" href="#statistik">
                            <i class="bi bi-people me-1"></i> Data Nasabah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 text-secondary fw-medium" href="#kategori-sampah">
                            <i class="bi bi-tag me-1"></i> Jenis Sampah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 text-secondary fw-medium" href="#riwayat-setoran">
                            <i class="bi bi-file-earmark-text me-1"></i> Transaksi Setoran
                        </a>
                    </li>
                </ul>

                <!-- Tombol Aksi & Logout -->
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-emerald btn-sm px-3 py-2 fw-semibold rounded-3" data-bs-toggle="modal" data-bs-target="#modalSetor">
                        + Setor Sampah
                    </button>

                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm px-3 py-2 fw-semibold rounded-3" title="Keluar dari akun">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="container my-4 flex-grow-1">

        <!-- Header Dashboard -->
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1 text-dark">Dashboard Ringkasan</h2>
                <p class="text-muted mb-0 small">
                    Halo, <strong class="text-emerald">{{ session('user_name', 'Nasabah') }}</strong>! Pantau aktivitas tabungan sampah, kategori terkumpul, dan total saldo secara real-time.
                </p>
            </div>
            <div>
                <button type="button" class="btn btn-emerald-dark px-3 py-2 fw-semibold rounded-3" data-bs-toggle="modal" data-bs-target="#modalSetor">
                    + Input Setoran Baru
                </button>
            </div>
        </div>

        <!-- 4 Kartu Statistik -->
        <div id="statistik" class="row g-3 mb-4">
            <!-- Kartu 1 -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border rounded-4 shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center p-3">
                        <div>
                            <div class="text-uppercase text-muted fw-semibold mb-1" style="font-size: 0.7rem;">Total Nasabah Aktif</div>
                            <h3 class="fw-bold text-dark mb-1">4</h3>
                            <small class="text-muted">Tabel: profil_nasabah</small>
                        </div>
                        <span class="icon-box">
                            <i class="bi bi-people"></i>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Kartu 2 -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border rounded-4 shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center p-3">
                        <div>
                            <div class="text-uppercase text-muted fw-semibold mb-1" style="font-size: 0.7rem;">Total Berat Sampah</div>
                            <h3 class="fw-bold text-dark mb-1">28,00 Kg</h3>
                            <small class="text-muted">Akumulasi setoran</small>
                        </div>
                        <span class="icon-box">
                            <i class="bi bi-speedometer2"></i>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Kartu 3 -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border rounded-4 shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center p-3">
                        <div>
                            <div class="text-uppercase text-muted fw-semibold mb-1" style="font-size: 0.7rem;">Total Transaksi Setoran</div>
                            <h3 class="fw-bold text-dark mb-1">4</h3>
                            <small class="text-muted">Tabel: trs_setoran</small>
                        </div>
                        <span class="icon-box">
                            <i class="bi bi-file-earmark-text"></i>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Kartu 4 (Highlight Hijau Gelap) -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 rounded-4 shadow-sm h-100 bg-emerald-dark text-white">
                    <div class="card-body d-flex justify-content-between align-items-center p-3">
                        <div>
                            <div class="text-uppercase opacity-75 fw-semibold mb-1" style="font-size: 0.7rem;">Total Saldo Tabungan</div>
                            <h3 class="fw-bold mb-1">Rp 125.750</h3>
                            <small class="opacity-75">Total hak nasabah aktif</small>
                        </div>
                        <span class="icon-box icon-box-dark">
                            <i class="bi bi-currency-dollar"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris Tengah: Berat Sampah per Kategori & Aturan Transaksi -->
        <div class="row g-4 mb-4">
            <!-- Kiri: Berat Sampah per Kategori -->
            <div id="kategori-sampah" class="col-lg-8">
                <div class="card border rounded-4 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div>
                                <h5 class="fw-bold text-dark mb-1">Berat Sampah per Kategori</h5>
                                <p class="text-muted small mb-0">Distribusi akumulasi berat (Kg) berdasarkan kategori sampah</p>
                            </div>
                            <span class="badge rounded-pill bg-emerald-soft text-emerald border border-emerald-soft px-3 py-2">
                                Dinamis
                            </span>
                        </div>

                        <!-- Plastik -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-semibold text-dark small">Plastik</span>
                                <span class="fw-bold text-dark small">12,50 Kg</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 12px; background-color: #eef2f1;">
                                <div class="progress-bar rounded-pill" role="progressbar" style="width: 89%; background-color: #059669;" aria-valuenow="12.5" aria-valuemin="0" aria-valuemax="14"></div>
                            </div>
                        </div>

                        <!-- Kertas -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-semibold text-dark small">Kertas</span>
                                <span class="fw-bold text-dark small">13,00 Kg</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 12px; background-color: #eef2f1;">
                                <div class="progress-bar rounded-pill" role="progressbar" style="width: 93%; background-color: #f59e0b;" aria-valuenow="13" aria-valuemin="0" aria-valuemax="14"></div>
                            </div>
                        </div>

                        <!-- Logam -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-semibold text-dark small">Logam</span>
                                <span class="fw-bold text-dark small">2,50 Kg</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 12px; background-color: #eef2f1;">
                                <div class="progress-bar rounded-pill" role="progressbar" style="width: 18%; background-color: #475569;" aria-valuenow="2.5" aria-valuemin="0" aria-valuemax="14"></div>
                            </div>
                        </div>

                        <!-- Kaca -->
                        <div class="mb-0">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-semibold text-dark small">Kaca</span>
                                <span class="fw-bold text-dark small">0,00 Kg</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 12px; background-color: #eef2f1;">
                                <div class="progress-bar rounded-pill" role="progressbar" style="width: 0%; background-color: #0ea5e9;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="14"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kanan: Aturan Transaksi Aktif -->
            <div class="col-lg-4">
                <div class="card border border-emerald-soft rounded-4 shadow-sm h-100 bg-emerald-soft">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="rounded-3 bg-emerald text-white d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                <i class="bi bi-lightning-charge"></i>
                            </span>
                            <h5 class="fw-bold text-dark mb-0">Aturan Transaksi Aktif</h5>
                        </div>

                        <p class="text-muted small mb-3">
                            Design rule yang otomatis dihitung pada Form Transaksi Setoran:
                        </p>

                        <!-- Rule 1 -->
                        <div class="bg-white border border-emerald-soft rounded-3 p-3 mb-2 d-flex gap-2">
                            <span class="rule-number">1</span>
                            <div class="small text-secondary">
                                <strong class="text-dark">Bonus Berat 5%:</strong> Otomatis untuk setoran &ge; 5 kg s/d &lt; 10 kg.
                            </div>
                        </div>

                        <!-- Rule 2 -->
                        <div class="bg-white border border-emerald-soft rounded-3 p-3 mb-2 d-flex gap-2">
                            <span class="rule-number">2</span>
                            <div class="small text-secondary">
                                <strong class="text-dark">Bonus Berat 10%:</strong> Otomatis untuk setoran &ge; 10 kg dari subtotal.
                            </div>
                        </div>

                        <!-- Rule 3 -->
                        <div class="bg-white border border-emerald-soft rounded-3 p-3 mb-3 d-flex gap-2">
                            <span class="rule-number">3</span>
                            <div class="small text-secondary">
                                <strong class="text-dark">Subsidi Green Campus:</strong> Tambahan <strong class="text-emerald">+ Rp 2.000</strong> khusus status <strong class="text-dark">Mahasiswa</strong> jika berat &ge; 5 kg.
                            </div>
                        </div>

                        <div class="mt-auto pt-2 border-top border-emerald-soft text-emerald small">
                            Total Masuk Saldo = Subtotal + Bonus Berat + Subsidi Mahasiswa
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Riwayat Setoran Terbaru -->
        <div id="riwayat-setoran" class="card border rounded-4 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold text-dark mb-0">Riwayat Setoran Terbaru</h5>
                        <small class="text-muted">Contoh data sementara sebelum terhubung ke tabel database</small>
                    </div>
                    <span class="badge bg-light text-secondary border px-3 py-2">Data Contoh</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="small text-muted">Tanggal</th>
                                <th class="small text-muted">Nasabah</th>
                                <th class="small text-muted">Kategori</th>
                                <th class="small text-muted">Berat</th>
                                <th class="small text-muted">Bonus / Subsidi</th>
                                <th class="small text-muted text-end">Total Saldo</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <tr>
                                <td>26 Des 2026</td>
                                <td class="fw-semibold">{{ session('user_name', 'Andi Pratama') }}</td>
                                <td><span class="badge rounded-pill" style="background-color: #d1fae5; color: #065f46;">Plastik</span></td>
                                <td>12,50 Kg</td>
                                <td>Bonus 10% + Subsidi</td>
                                <td class="text-end fw-bold text-emerald">Rp 57.000</td>
                            </tr>
                            <tr>
                                <td>25 Des 2026</td>
                                <td class="fw-semibold">Siti Rahma</td>
                                <td><span class="badge rounded-pill" style="background-color: #fef3c7; color: #92400e;">Kertas</span></td>
                                <td>8,00 Kg</td>
                                <td>Bonus 5% + Subsidi</td>
                                <td class="text-end fw-bold text-emerald">Rp 33.500</td>
                            </tr>
                            <tr>
                                <td>24 Des 2026</td>
                                <td class="fw-semibold">Budi Santoso</td>
                                <td><span class="badge rounded-pill" style="background-color: #fef3c7; color: #92400e;">Kertas</span></td>
                                <td>5,00 Kg</td>
                                <td>Bonus 5%</td>
                                <td class="text-end fw-bold text-emerald">Rp 21.000</td>
                            </tr>
                            <tr>
                                <td>23 Des 2026</td>
                                <td class="fw-semibold">Dewi Lestari</td>
                                <td><span class="badge rounded-pill" style="background-color: #e2e8f0; color: #334155;">Logam</span></td>
                                <td>2,50 Kg</td>
                                <td>-</td>
                                <td class="text-end fw-bold text-emerald">Rp 14.250</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-top py-3 text-center text-muted small mt-4">
        &copy; {{ date('Y') }} BankSampah Digital &middot; <a href="{{ url('/') }}" class="text-emerald text-decoration-none">Halaman Utama</a>
    </footer>

    <!-- Modal Info Input Setoran -->
    <div class="modal fade" id="modalSetor" tabindex="-1" aria-labelledby="modalSetorLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-emerald" id="modalSetorLabel">Input Setoran Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small mb-0">
                        Form transaksi setoran belum terhubung ke database. Saat tabel <code>profil_nasabah</code> dan <code>trs_setoran</code> sudah dibuat, form input setoran bisa langsung dipasang di sini.
                    </p>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-emerald btn-sm px-4" data-bs-dismiss="modal">Mengerti</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
