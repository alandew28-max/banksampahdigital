<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Master Nasabah - BankSampah Digital</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link href="https://jsdelivr.net" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #1e293b;
        }
        .navbar-custom {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .brand-logo {
            width: 38px;
            height: 38px;
            background-color: #059669;
            color: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .nav-link-custom {
            color: #64748b;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 8px 14px !important;
            border-radius: 8px;
        }
        .nav-link-custom:hover {
            color: #059669;
            background-color: #f0fdf4;
        }
        .nav-link-custom.active {
            color: #059669 !important;
            background-color: #ecfdf5;
            font-weight: 600;
        }
        .btn-emerald {
            background-color: #059669;
            border-color: #059669;
            color: #ffffff;
            font-weight: 500;
            border-radius: 8px;
        }
        .btn-emerald:hover {
            background-color: #047857;
            border-color: #047857;
            color: #ffffff;
        }
        .btn-logout {
            border: 1px solid #fecdd3;
            color: #e11d48;
            background-color: #fff1f2;
            font-weight: 500;
            border-radius: 8px;
            font-size: 0.88rem;
        }
        .btn-logout:hover {
            background-color: #ffe4e6;
            color: #be123c;
        }
        .card-table {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
            overflow: hidden;
            background-color: #ffffff;
        }
        .table thead th {
            background-color: #f8fafc;
            color: #64748b;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 16px;
        }
        .table tbody td {
            padding: 16px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
        }
        .badge-mahasiswa {
            background-color: #d1fae5;
            color: #065f46;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.78rem;
        }
        .badge-umum {
            background-color: #e0f2fe;
            color: #075985;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.78rem;
        }
        .btn-action-edit {
            background-color: #f1f5f9;
            color: #475569;
            border: none;
            font-size: 0.8rem;
            font-weight: 500;
            padding: 4px 12px;
            border-radius: 6px;
        }
        .btn-action-edit:hover {
            background-color: #e2e8f0;
            color: #1e293b;
        }
        .btn-action-delete {
            background-color: #ffe4e6;
            color: #e11d48;
            border: none;
            font-size: 0.8rem;
            font-weight: 500;
            padding: 4px 12px;
            border-radius: 6px;
        }
        .btn-action-delete:hover {
            background-color: #fecdd3;
            color: #be123c;
        }
        .search-box {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar (Sama persis dengan Dashboard) -->
    <nav class="navbar navbar-expand-lg navbar-custom py-2 sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/dashboard') }}">
                <div class="brand-logo">
                    <i class="bi bi-recycle"></i>
                </div>
                <div>
                    <div class="fw-bold fs-6 text-dark">BankSampah Digital</div>
                    <div class="text-muted" style="font-size: 0.72rem; margin-top: -2px;">Manajemen Tabungan Sampah & Green Economy</div>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ url('/dashboard') }}">
                            <i class="bi bi-house-door me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom active" href="{{ route('nasabah.index') }}">
                            <i class="bi bi-people me-1"></i> Data Nasabah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ url('/jenis-sampah') }}">
                            <i class="bi bi-tag me-1"></i> Jenis Sampah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ url('/transaksi') }}">
                            <i class="bi bi-receipt me-1"></i> Transaksi Setoran
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ url('/transaksi/create') }}" class="btn btn-emerald px-3 py-2" style="font-size: 0.88rem;">
                        <i class="bi bi-plus-lg me-1"></i> Setor Sampah
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-logout px-3 py-2">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Data Master Nasabah (Muncul di bawah Navbar) -->
    <main class="container my-4 flex-grow-1">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h4 class="fw-bold mb-1">Data Master Nasabah</h4>
                <p class="text-muted small mb-0">
                    Kelola data nasabah sesuai tabel <code class="text-success">profil_nasabah</code>. Saldo bertambah otomatis dari transaksi setoran.
                </p>
            </div>
            <div>
                <button type="button" class="btn btn-emerald px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahNasabah">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Nasabah
                </button>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Pencarian & Filter -->
        <form action="{{ route('nasabah.index') }}" method="GET" class="row g-2 mb-4">
            <div class="col-md-10">
                <div class="input-group search-box">
                    <span class="input-group-text bg-transparent border-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control border-0 shadow-none" placeholder="Cari nama nasabah atau alamat...">
                </div>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select search-box shadow-none" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Mahasiswa" {{ request('status') == 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                    <option value="Umum" {{ request('status') == 'Umum' ? 'selected' : '' }}>Umum</option>
                </select>
            </div>
        </form>

        <!-- Tabel Nasabah -->
        <div class="card-table">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>NAMA NASABAH</th>
                            <th>ALAMAT</th>
                            <th>NO. WHATSAPP</th>
                            <th>STATUS</th>
                            <th>TOTAL SALDO</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($nasabah as $item)
                        <tr>
                            <td class="text-muted fw-medium">#{{ $item->id_nasabah }}</td>
                            <td class="fw-semibold text-dark">{{ $item->nama_nasabah }}</td>
                            <td class="text-secondary">{{ $item->alamat }}</td>
                            <td class="text-secondary">{{ $item->no_hp }}</td>
                            <td>
                                @if($item->status_nasabah == 'Mahasiswa')
                                    <span class="badge-mahasiswa">Mahasiswa</span>
                                @else
                                    <span class="badge-umum">Umum</span>
                                @endif
                            </td>
                            <td class="fw-bold text-success">
                                Rp {{ number_format($item->total_saldo, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn-action-edit me-1" data-bs-toggle="modal" data-bs-target="#modalEditNasabah{{ $item->id_nasabah }}">
                                    Edit
                                </button>
                                <form action="{{ route('nasabah.destroy', $item->id_nasabah) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus nasabah ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit Nasabah -->
                        <div class="modal fade" id="modalEditNasabah{{ $item->id_nasabah }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form action="{{ route('nasabah.update', $item->id_nasabah) }}" method="POST" class="modal-content">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Edit Data Nasabah</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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
                                            <input type="text" name="no_hp" class="form-control" value="{{ $item->no_hp }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Status</label>
                                            <select name="status_nasabah" class="form-select" required>
                                                <option value="Mahasiswa" {{ $item->status_nasabah == 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                                                <option value="Umum" {{ $item->status_nasabah == 'Umum' ? 'selected' : '' }}>Umum</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-emerald">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data nasabah.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal Tambah Nasabah -->
    <div class="modal fade" id="modalTambahNasabah" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('nasabah.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Nasabah Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Nasabah</label>
                        <input type="text" name="nama_nasabah" class="form-control" placeholder="Contoh: Fairus Idzihar Khalisha" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2" placeholder="Masukkan alamat lengkap" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">No. WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control" placeholder="0812xxxxxxxx" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status_nasabah" class="form-select" required>
                            <option value="Mahasiswa">Mahasiswa</option>
                            <option value="Umum">Umum</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-emerald">Simpan Nasabah</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://jsdelivr.net"></script>
</body>
</html>
