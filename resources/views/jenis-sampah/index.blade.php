<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Master Jenis Sampah - BankSampah Digital</title>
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

        .bg-emerald-soft {
            background-color: #e9f7f1;
        }

        .text-emerald {
            color: #0f7653;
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

        .nav-tab-active {
            background-color: #e9f7f1;
            color: #0b6e4b !important;
            border-radius: 10px;
        }

        .badge-kertas {
            background-color: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .badge-plastik {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .badge-logam {
            background-color: #e2e8f0;
            color: #334155;
            border: 1px solid #cbd5e1;
        }

        .badge-kaca {
            background-color: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }

        .badge-default {
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }
    </style>
</head>

<body class="min-vh-100 d-flex flex-column">

    <!-- Navbar Utama -->
    <nav class="navbar navbar-expand-lg bg-white border-bottom py-2 sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ route('dashboard') }}">
                <span class="brand-box">
                    <i class="bi bi-recycle"></i>
                </span>
                <div class="lh-sm">
                    <div class="fw-bold text-dark fs-6">BankSampah Digital</div>
                    <small class="text-muted" style="font-size: 0.72rem;">Manajemen Tabungan Sampah &amp; Green Economy</small>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link px-3 text-secondary fw-medium" href="{{ route('dashboard') }}">
                            <i class="bi bi-house-door me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 text-secondary fw-medium" href="{{ route('nasabah.index') }}">
                            <i class="bi bi-people me-1"></i> Data Nasabah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 fw-semibold nav-tab-active" href="{{ route('jenis-sampah.index') }}">
                            <i class="bi bi-tag me-1"></i> Jenis Sampah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 text-secondary fw-medium" href="{{ route('transaksi-setoran.index') }}">
                            <i class="bi bi-file-earmark-text me-1"></i> Transaksi Setoran
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('transaksi-setoran.index', ['tab' => 'input']) }}" class="btn btn-emerald btn-sm px-3 py-2 fw-semibold rounded-3">
                        + Setor Sampah
                    </a>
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

        <!-- Header -->
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1 text-dark">Data Master Jenis Sampah</h2>
                <p class="text-muted mb-0 small">
                    Kelola katalog &amp; harga per Kg sesuai tabel <code class="bg-emerald-soft text-emerald px-2 py-1 rounded">mst_jenis_sampah</code>. Perubahan harga langsung berlaku di form transaksi.
                </p>
            </div>
            <div>
                <button type="button" class="btn btn-emerald px-3 py-2 fw-semibold rounded-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Jenis Sampah
                </button>
            </div>
        </div>

        <!-- Notifikasi Sukses -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show small rounded-3" role="alert">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Error Validasi -->
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show small rounded-3" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filter & Pencarian -->
        <div class="card border rounded-4 shadow-sm mb-4">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('jenis-sampah.index') }}" class="row g-2 align-items-center">
                    <div class="col-12 col-md-9">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0 shadow-none small" placeholder="Cari nama jenis sampah...">
                        </div>
                    </div>
                    <div class="col-8 col-md-2">
                        <select name="kategori" class="form-select shadow-none small" onchange="this.form.submit()">
                            <option value="Semua Kategori">Semua Kategori</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>
                                    {{ $kat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-4 col-md-1 d-grid">
                        <button type="submit" class="btn btn-dark btn-sm py-2">Cari</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Jenis Sampah -->
        <div class="card border rounded-4 shadow-sm overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="small text-muted px-4 py-3">ID</th>
                            <th class="small text-muted py-3">NAMA JENIS SAMPAH</th>
                            <th class="small text-muted py-3">KATEGORI</th>
                            <th class="small text-muted py-3">SATUAN</th>
                            <th class="small text-muted py-3">HARGA PER KG</th>
                            <th class="small text-muted text-center py-3 pe-4">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($jenisSampah as $item)
                            @php
                                $badgeClass = match($item->kategori) {
                                    'Kertas' => 'badge-kertas',
                                    'Plastik' => 'badge-plastik',
                                    'Logam' => 'badge-logam',
                                    'Kaca' => 'badge-kaca',
                                    default => 'badge-default',
                                };
                            @endphp
                            <tr>
                                <td class="px-4 py-3 text-muted fw-medium">#{{ $item->id }}</td>
                                <td class="py-3 fw-semibold text-dark">{{ $item->nama_jenis }}</td>
                                <td class="py-3">
                                    <span class="badge rounded-pill px-3 py-1 {{ $badgeClass }}">
                                        {{ $item->kategori }}
                                    </span>
                                </td>
                                <td class="py-3 text-secondary">{{ $item->satuan }}</td>
                                <td class="py-3 fw-bold text-dark">
                                    Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}
                                </td>
                                <td class="py-3 text-center pe-4">
                                    <form action="{{ route('jenis-sampah.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus {{ $item->nama_jenis }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm px-3">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    Belum ada data jenis sampah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal Tambah -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('jenis-sampah.store') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-emerald">Tambah Jenis Sampah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Jenis Sampah</label>
                        <input type="text" name="nama_jenis" class="form-control" placeholder="Contoh: Kardus Bekas" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Satuan</label>
                            <input type="text" name="satuan" class="form-control" value="Kg" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Harga per Kg (Rp)</label>
                            <input type="number" name="harga_per_kg" class="form-control" min="0" placeholder="2500" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-emerald btn-sm px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-top py-3 text-center text-muted small mt-4">
        &copy; {{ date('Y') }} BankSampah Digital &middot; Project Pemrograman Web
    </footer>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>