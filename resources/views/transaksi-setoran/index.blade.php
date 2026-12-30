<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Setoran - BankSampah Digital</title>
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

        .nav-tab-active {
            background-color: #e9f7f1;
            color: #0b6e4b !important;
            border-radius: 10px;
        }

        .tab-switcher {
            background-color: #ffffff;
            border: 1px solid #d7e3de;
            border-radius: 14px;
            padding: 4px;
            display: inline-flex;
            gap: 4px;
        }

        .tab-switcher .tab-btn {
            border: none;
            background: transparent;
            color: #334155;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 8px 18px;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .tab-switcher .tab-btn.active {
            background-color: #164e3c;
            color: #ffffff;
        }

        .badge-mhs {
            background-color: #d1fae5;
            color: #065f46;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .badge-umum {
            background-color: #f1f5f9;
            color: #475569;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .code-pill {
            background-color: #e9f7f1;
            color: #0f7653;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.85em;
        }

        .table thead th {
            font-size: 0.72rem;
            letter-spacing: 0.04em;
            color: #64748b;
            font-weight: 700;
            white-space: nowrap;
        }

        .table tbody td {
            white-space: nowrap;
        }

        .keterangan-cell {
            max-width: 190px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        @media print {
            body * {
                visibility: hidden;
            }

            .modal.show .print-area,
            .modal.show .print-area * {
                visibility: visible;
            }

            .modal.show .print-area {
                position: fixed;
                left: 0;
                top: 0;
                width: 100%;
                padding: 24px;
                background: #ffffff;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body class="min-vh-100 d-flex flex-column">

    <!-- Navbar Utama -->
    <nav class="navbar navbar-expand-lg bg-white border-bottom py-2 sticky-top no-print">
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

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu Navigasi -->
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
                        <a class="nav-link px-3 text-secondary fw-medium" href="{{ route('jenis-sampah.index') }}">
                            <i class="bi bi-tag me-1"></i> Jenis Sampah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 fw-semibold nav-tab-active" href="{{ route('transaksi-setoran.index') }}">
                            <i class="bi bi-file-earmark-text me-1"></i> Transaksi Setoran
                        </a>
                    </li>
                </ul>

                <!-- Tombol Aksi & Logout -->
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

        <!-- Header & Switch Tab -->
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1 text-dark">Transaksi Setoran Sampah</h2>
                <p class="text-muted mb-0 small">
                    Input transaksi setoran dinamis dan lihat riwayat tabel <code class="code-pill">trs_setoran</code>.
                </p>
            </div>

            <div class="tab-switcher">
                <a href="{{ route('transaksi-setoran.index', ['tab' => 'riwayat']) }}" class="tab-btn {{ $activeTab === 'riwayat' ? 'active' : '' }}">
                    Daftar Riwayat
                </a>
                <a href="{{ route('transaksi-setoran.index', ['tab' => 'input']) }}" class="tab-btn {{ $activeTab === 'input' ? 'active' : '' }}">
                    + Input Setoran
                </a>
            </div>
        </div>

        @if (!$tabelSiap)
            <div class="alert alert-warning border-0 shadow-sm rounded-3 small mb-4">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                Tabel <code>mst_jenis_sampah</code> atau <code>trs_setoran</code> belum ada di database. Silakan jalankan <code>php artisan migrate</code> di terminal terlebih dahulu.
            </div>
        @endif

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

        @if ($activeTab === 'riwayat')
            <!-- PANEL 1: DAFTAR RIWAYAT TRANSAKSI SETORAN -->
            <div class="card border rounded-4 shadow-sm overflow-hidden">
                <div class="card-body p-4 pb-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div>
                        <h5 class="fw-bold text-dark mb-1">Daftar Riwayat Transaksi Setoran</h5>
                        <p class="text-muted small mb-0">Klik ikon struk untuk melihat / mencetak nota setoran sampah nasabah.</p>
                    </div>
                    <div>
                        <a href="{{ route('transaksi-setoran.index', ['tab' => 'input']) }}" class="btn btn-emerald px-3 py-2 fw-semibold rounded-3 btn-sm">
                            + Input Setoran Baru
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light border-top border-bottom">
                            <tr>
                                <th class="ps-4 py-3">ID</th>
                                <th class="py-3">TANGGAL</th>
                                <th class="py-3">NASABAH</th>
                                <th class="py-3">JENIS SAMPAH</th>
                                <th class="py-3 text-end">BERAT</th>
                                <th class="py-3 text-end">HARGA/KG</th>
                                <th class="py-3 text-end">SUBTOTAL</th>
                                <th class="py-3 text-end">BONUS</th>
                                <th class="py-3 text-end">TOTAL MASUK</th>
                                <th class="py-3">KETERANGAN</th>
                                <th class="pe-4 py-3 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse ($transaksi as $row)
                                <tr>
                                    <td class="ps-4 text-muted">#{{ $row->id }}</td>
                                    <td class="text-secondary">{{ $row->tanggal->format('Y-m-d') }}</td>
                                    <td>
                                        <span class="fw-semibold text-dark">{{ $row->nasabah->nama_nasabah ?? '-' }}</span>
                                        @if (($row->nasabah->status_nasabah ?? '') === 'Mahasiswa')
                                            <span class="badge rounded-pill badge-mhs ms-1">Mhs</span>
                                        @else
                                            <span class="badge rounded-pill badge-umum ms-1">Umum</span>
                                        @endif
                                    </td>
                                    <td class="text-secondary">{{ $row->jenisSampah->nama_jenis ?? '-' }}</td>
                                    <td class="text-end text-dark">{{ number_format($row->berat, 2, ',', '.') }} Kg</td>
                                    <td class="text-end text-secondary">Rp {{ number_format($row->harga_per_kg, 0, ',', '.') }}</td>
                                    <td class="text-end text-secondary">Rp {{ number_format($row->subtotal, 0, ',', '.') }}</td>
                                    <td class="text-end fw-semibold text-emerald">+Rp {{ number_format($row->bonus, 0, ',', '.') }}</td>
                                    <td class="text-end fw-bold text-emerald">Rp {{ number_format($row->total_masuk, 0, ',', '.') }}</td>
                                    <td class="text-muted keterangan-cell" title="{{ $row->keterangan ?? '-' }}">
                                        {{ $row->keterangan ?: '-' }}
                                    </td>
                                    <td class="pe-4 text-center">
                                        <button type="button" class="btn btn-light btn-sm border me-1" data-bs-toggle="modal" data-bs-target="#modalStruk{{ $row->id }}" title="Lihat / Cetak Struk">
                                            <i class="bi bi-receipt"></i>
                                        </button>
                                        <form action="{{ route('transaksi-setoran.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus transaksi ini? Saldo nasabah akan dikurangi kembali.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus transaksi">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-3 d-block mb-2 opacity-50"></i>
                                        Belum ada transaksi setoran. Klik <strong>+ Input Setoran Baru</strong> untuk menambahkan data pertama.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Modal Struk (di luar table agar HTML valid) -->
            @foreach ($transaksi as $row)
                <div class="modal fade" id="modalStruk{{ $row->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content rounded-4 border-0 shadow">
                            <div class="modal-header border-bottom no-print">
                                <h5 class="modal-title fw-bold text-emerald">
                                    <i class="bi bi-receipt me-1"></i> Struk Setoran #{{ $row->id }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body p-4 print-area">
                                <div class="text-center border-bottom pb-3 mb-3">
                                    <h5 class="fw-bold text-emerald mb-0">BankSampah Digital</h5>
                                    <small class="text-muted">Nota Bukti Setoran Sampah</small>
                                </div>

                                <div class="small mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">No. Transaksi</span>
                                        <span class="fw-semibold">#{{ $row->id }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Tanggal</span>
                                        <span class="fw-semibold">{{ $row->tanggal->format('d/m/Y') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Nasabah</span>
                                        <span class="fw-semibold">{{ $row->nasabah->nama_nasabah ?? '-' }} ({{ $row->nasabah->status_nasabah ?? '-' }})</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Jenis Sampah</span>
                                        <span class="fw-semibold">{{ $row->jenisSampah->nama_jenis ?? '-' }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Keterangan</span>
                                        <span>{{ $row->keterangan ?: '-' }}</span>
                                    </div>
                                </div>

                                <div class="border-top border-bottom py-3 mb-3 small">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Berat x Harga/Kg</span>
                                        <span>{{ number_format($row->berat, 2, ',', '.') }} Kg &times; Rp {{ number_format($row->harga_per_kg, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Subtotal</span>
                                        <span>Rp {{ number_format($row->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Bonus Berat</span>
                                        <span class="text-emerald">+Rp {{ number_format($row->bonus_berat, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Subsidi Mahasiswa</span>
                                        <span class="text-emerald">+Rp {{ number_format($row->subsidi_mahasiswa, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-dark">Total Masuk Saldo</span>
                                    <span class="fw-bold fs-5 text-emerald">Rp {{ number_format($row->total_masuk, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <div class="modal-footer border-top no-print">
                                <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
                                <button type="button" class="btn btn-emerald btn-sm px-3" onclick="window.print()">
                                    <i class="bi bi-printer me-1"></i> Cetak Struk
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <!-- PANEL 2: FORM INPUT SETORAN BARU -->
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border rounded-4 shadow-sm">
                        <div class="card-body p-4">
                            <h5 class="fw-bold text-dark mb-1">Form Input Transaksi Setoran</h5>
                            <p class="text-muted small mb-4">Bonus berat dan subsidi Green Campus dihitung otomatis saat transaksi disimpan.</p>

                            @if ($nasabah->isEmpty() || $jenisSampah->isEmpty())
                                <div class="alert alert-warning small mb-4">
                                    @if ($nasabah->isEmpty())
                                        <div>Data nasabah masih kosong. Tambah dulu di <a href="{{ route('nasabah.index') }}" class="fw-semibold">Data Master Nasabah</a>.</div>
                                    @endif
                                    @if ($jenisSampah->isEmpty())
                                        <div>Data jenis sampah masih kosong. Tambah dulu di <a href="{{ route('jenis-sampah.index') }}" class="fw-semibold">Data Jenis Sampah</a>.</div>
                                    @endif
                                </div>
                            @endif

                            <form action="{{ route('transaksi-setoran.store') }}" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="tanggal" class="form-label small fw-semibold">Tanggal Setoran</label>
                                        <input type="date" id="tanggal" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="berat" class="form-label small fw-semibold">Berat Sampah (Kg)</label>
                                        <input type="number" step="0.01" min="0.1" id="berat" name="berat" class="form-control" value="{{ old('berat') }}" placeholder="Contoh: 5.50" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="id_nasabah" class="form-label small fw-semibold">Pilih Nasabah</label>
                                        <select id="id_nasabah" name="id_nasabah" class="form-select" required>
                                            <option value="" data-status="">-- Pilih Nasabah --</option>
                                            @foreach ($nasabah as $n)
                                                <option value="{{ $n->id_nasabah }}" data-status="{{ $n->status_nasabah }}" {{ old('id_nasabah') == $n->id_nasabah ? 'selected' : '' }}>
                                                    {{ $n->nama_nasabah }} ({{ $n->status_nasabah }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="jenis_sampah_id" class="form-label small fw-semibold">Pilih Jenis Sampah</label>
                                        <select id="jenis_sampah_id" name="jenis_sampah_id" class="form-select" required>
                                            <option value="" data-harga="0">-- Pilih Jenis Sampah --</option>
                                            @foreach ($jenisSampah as $j)
                                                <option value="{{ $j->id }}" data-harga="{{ $j->harga_per_kg }}" {{ old('jenis_sampah_id') == $j->id ? 'selected' : '' }}>
                                                    {{ $j->nama_jenis }} - Rp {{ number_format($j->harga_per_kg, 0, ',', '.') }}/Kg ({{ $j->kategori }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <label for="keterangan" class="form-label small fw-semibold">Keterangan <span class="text-muted fw-normal">(opsional)</span></label>
                                        <textarea id="keterangan" name="keterangan" rows="2" class="form-control" placeholder="Contoh: Botol sudah dipisahkan & bersih">{{ old('keterangan') }}</textarea>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <a href="{{ route('transaksi-setoran.index', ['tab' => 'riwayat']) }}" class="btn btn-light px-4">
                                        Batal
                                    </a>
                                    <button type="submit" class="btn btn-emerald px-4 fw-semibold" {{ (!$tabelSiap || $nasabah->isEmpty() || $jenisSampah->isEmpty()) ? 'disabled' : '' }}>
                                        <i class="bi bi-check-lg me-1"></i> Simpan Transaksi Setoran
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Perhitungan Otomatis -->
                <div class="col-lg-4">
                    <div class="card border border-emerald-soft rounded-4 shadow-sm bg-emerald-soft h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <h5 class="fw-bold text-dark mb-1">Estimasi Saldo Masuk</h5>
                            <p class="text-muted small mb-4">Dihitung otomatis dari berat, harga/Kg, dan status nasabah.</p>

                            <div class="bg-white border border-emerald-soft rounded-3 p-3 small mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Harga / Kg</span>
                                    <span class="fw-semibold" id="previewHarga">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Subtotal</span>
                                    <span class="fw-semibold" id="previewSubtotal">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Bonus Berat <span id="previewBonusPersen">(0%)</span></span>
                                    <span class="fw-semibold text-emerald" id="previewBonusBerat">+Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Subsidi Mahasiswa</span>
                                    <span class="fw-semibold text-emerald" id="previewSubsidi">+Rp 0</span>
                                </div>
                            </div>

                            <div class="bg-emerald-dark text-white rounded-3 p-3 mt-auto">
                                <div class="small opacity-75">TOTAL MASUK SALDO</div>
                                <div class="fs-4 fw-bold" id="previewTotal">Rp 0</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </main>

    <!-- Footer -->
    <footer class="bg-white border-top py-3 text-center text-muted small mt-4 no-print">
        &copy; {{ date('Y') }} BankSampah Digital &middot; <a href="{{ route('dashboard') }}" class="text-emerald text-decoration-none">Dashboard</a>
    </footer>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @if ($activeTab === 'input')
        <script>
            const selectNasabah = document.getElementById('id_nasabah');
            const selectJenis = document.getElementById('jenis_sampah_id');
            const inputBerat = document.getElementById('berat');

            function formatRupiah(angka) {
                return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
            }

            function hitungEstimasi() {
                const selectedNasabah = selectNasabah.options[selectNasabah.selectedIndex];
                const selectedJenis = selectJenis.options[selectJenis.selectedIndex];

                const status = selectedNasabah ? selectedNasabah.getAttribute('data-status') : '';
                const harga = selectedJenis ? parseFloat(selectedJenis.getAttribute('data-harga') || 0) : 0;
                const berat = parseFloat(inputBerat.value || 0);

                const subtotal = berat > 0 ? Math.round(berat * harga) : 0;

                let persen = 0;
                if (berat >= 10) {
                    persen = 10;
                } else if (berat >= 5) {
                    persen = 5;
                }

                const bonusBerat = Math.round(subtotal * (persen / 100));
                const subsidi = (status === 'Mahasiswa' && berat >= 5) ? 2000 : 0;
                const total = subtotal + bonusBerat + subsidi;

                document.getElementById('previewHarga').textContent = formatRupiah(harga);
                document.getElementById('previewSubtotal').textContent = formatRupiah(subtotal);
                document.getElementById('previewBonusPersen').textContent = '(' + persen + '%)';
                document.getElementById('previewBonusBerat').textContent = '+' + formatRupiah(bonusBerat);
                document.getElementById('previewSubsidi').textContent = '+' + formatRupiah(subsidi);
                document.getElementById('previewTotal').textContent = formatRupiah(total);
            }

            selectNasabah.addEventListener('change', hitungEstimasi);
            selectJenis.addEventListener('change', hitungEstimasi);
            inputBerat.addEventListener('input', hitungEstimasi);
            hitungEstimasi();
        </script>
    @endif
</body>

</html>
