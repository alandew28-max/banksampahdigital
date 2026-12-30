<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Master Nasabah - BankSampah Digital</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f7f6;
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

        .badge-mahasiswa {
            background-color: #d1fae5;
            color: #065f46;
            font-weight: 600;
        }

        .badge-umum {
            background-color: #e0f2fe;
            color: #075985;
            font-weight: 600;
        }

        .table thead th {
            font-size: 0.72rem;
            letter-spacing: 0.04em;
            color: #64748b;
            font-weight: 700;
            white-space: nowrap;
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
                        <a class="nav-link px-3 fw-semibold nav-tab-active" href="{{ route('nasabah.index') }}">
                            <i class="bi bi-people me-1"></i> Data Nasabah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 text-secondary fw-medium" href="{{ route('jenis-sampah.index') }}">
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
                <h2 class="fw-bold mb-1 text-dark">Data Master Nasabah</h2>
                <p class="text-muted mb-0 small">
                    Kelola data nasabah sesuai tabel <code class="bg-emerald-soft text-emerald px-2 py-1 rounded">profil_nasabah</code>. Saldo bertambah otomatis dari transaksi setoran.
                </p>
            </div>
            <div>
                <button type="button" class="btn btn-emerald px-3 py-2 fw-semibold rounded-3" data-bs-toggle="modal" data-bs-target="#modalTambahNasabah">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Nasabah
                </button>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3 small mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-3 small mb-4" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <!-- Kartu Tabel Data Nasabah -->
        <div class="card border rounded-4 shadow-sm overflow-hidden">
            <div class="card-body p-4 pb-3">
                <form action="{{ route('nasabah.index') }}" method="GET" class="row g-2">
                    <div class="col-md-9">
                        <div class="input-group border rounded-3 bg-white">
                            <span class="input-group-text bg-transparent border-0 text-muted">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control border-0 shadow-none small" placeholder="Cari nama nasabah atau alamat...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select border rounded-3 shadow-none small" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="Mahasiswa" {{ request('status') == 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                            <option value="Umum" {{ request('status') == 'Umum' ? 'selected' : '' }}>Umum</option>
                        </select>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light border-top border-bottom">
                        <tr>
                            <th class="ps-4 py-3">ID</th>
                            <th class="py-3">NAMA NASABAH</th>
                            <th class="py-3">ALAMAT</th>
                            <th class="py-3">NO. WHATSAPP</th>
                            <th class="py-3">STATUS</th>
                            <th class="py-3">TOTAL SALDO</th>
                            <th class="pe-4 py-3 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse ($nasabah as $item)
                            <tr>
                                <td class="ps-4 text-muted fw-medium">#{{ $item->id_nasabah }}</td>
                                <td class="fw-semibold text-dark">{{ $item->nama_nasabah }}</td>
                                <td class="text-secondary">{{ $item->alamat }}</td>
                                <td class="text-secondary">{{ $item->no_hp }}</td>
                                <td>
                                    @if ($item->status_nasabah === 'Mahasiswa')
                                        <span class="badge rounded-pill badge-mahasiswa px-3 py-2">Mahasiswa</span>
                                    @else
                                        <span class="badge rounded-pill badge-umum px-3 py-2">Umum</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-emerald">
                                    Rp {{ number_format($item->total_saldo, 0, ',', '.') }}
                                </td>
                                <td class="pe-4 text-center">
                                    <button type="button" class="btn btn-light btn-sm border me-1" data-bs-toggle="modal" data-bs-target="#modalEditNasabah{{ $item->id_nasabah }}">
                                        Edit
                                    </button>
                                    <form action="{{ route('nasabah.destroy', $item->id_nasabah) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus nasabah ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-people fs-3 d-block mb-2 opacity-50"></i>
                                    Belum ada data nasabah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Edit Nasabah (di luar table agar HTML valid) -->
        @foreach ($nasabah as $item)
            <div class="modal fade" id="modalEditNasabah{{ $item->id_nasabah }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <form action="{{ route('nasabah.update', $item->id_nasabah) }}" method="POST" class="modal-content rounded-4 border-0 shadow">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold text-emerald">Edit Data Nasabah</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama Nasabah</label>
                                <input type="text" name="nama_nasabah" class="form-control" value="{{ $item->nama_nasabah }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="2" required>{{ $item->alamat }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">No. WhatsApp</label>
                                <input type="text" name="no_hp" class="form-control" maxlength="15" value="{{ $item->no_hp }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Status</label>
                                <select name="status_nasabah" class="form-select" required>
                                    <option value="Mahasiswa" {{ $item->status_nasabah === 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                                    <option value="Umum" {{ $item->status_nasabah === 'Umum' ? 'selected' : '' }}>Umum</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer border-top">
                            <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-emerald btn-sm px-4">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach

        <!-- Modal Tambah Nasabah -->
        <div class="modal fade" id="modalTambahNasabah" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('nasabah.store') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
                    @csrf
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold text-emerald">Tambah Nasabah Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Nasabah</label>
                            <input type="text" name="nama_nasabah" class="form-control" value="{{ old('nama_nasabah') }}" placeholder="Contoh: Budi Santoso" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2" placeholder="Masukkan alamat lengkap" required>{{ old('alamat') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">No. WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" maxlength="15" value="{{ old('no_hp') }}" placeholder="0812xxxxxxxx" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Status</label>
                            <select name="status_nasabah" class="form-select" required>
                                <option value="Mahasiswa" {{ old('status_nasabah') === 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                                <option value="Umum" {{ old('status_nasabah') === 'Umum' ? 'selected' : '' }}>Umum</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-emerald btn-sm px-4">Simpan Nasabah</button>
                    </div>
                </form>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-top py-3 text-center text-muted small mt-4">
        &copy; {{ date('Y') }} BankSampah Digital &middot; <a href="{{ route('dashboard') }}" class="text-emerald text-decoration-none">Dashboard</a>
    </footer>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
