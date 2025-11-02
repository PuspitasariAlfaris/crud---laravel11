<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f6f7fb;
            font-family: 'Poppins', sans-serif;
        }

        .container {
            max-width: 850px;
        }

        .card-table {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(90deg, #4e54c8, #8f94fb);
            color: white;
            padding: 18px 25px;
            font-size: 22px;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-group-top a {
            margin-left: 6px;
        }

        .table {
            margin-bottom: 0;
            border-collapse: collapse;
            width: 100%;
            border: 1px solid #dee2e6;
        }

        .table thead {
            background-color: #eef2ff;
        }

        .table thead th {
            border: 1px solid #dee2e6;
            color: #333;
            font-weight: 600;
            text-align: center;
            padding: 12px 18px;
        }

        .table tbody td {
            border: 1px solid #dee2e6;
            padding: 12px 18px;
            vertical-align: middle;
            text-align: center;
        }

        .table tbody tr:hover {
            background-color: #f8f9ff;
            transition: 0.2s;
        }

        .btn-success { background-color: #28a745; border: none; }
        .btn-danger { background-color: #dc3545; border: none; }
        .btn-warning { background-color: #ffc107; border: none; }
        .btn-info { background-color: #0dcaf0; border: none; }

        .btn-warning:hover, .btn-danger:hover, .btn-success:hover, .btn-info:hover {
            opacity: 0.9;
        }

        .aksi { white-space: nowrap; }

        /* Style form pencarian */
        .search-box {
            background: #fff;
            padding: 15px 20px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .search-box input {
            flex: 1;
            border-radius: 8px;
            border: 1px solid #ccc;
            padding: 8px 12px;
        }

        /* Pagination */
        .pagination {
            justify-content: center;
            margin: 20px 0;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card-table">

        <!-- Header -->
        <div class="card-header">
            <div>🎓 Daftar Mahasiswa</div>
            <div class="btn-group-top">
                <a href="{{ route('mahasiswa.create') }}" class="btn btn-success btn-sm">+ Tambah</a>
                <a href="{{ route('mahasiswa.export.excel') }}" class="btn btn-info btn-sm">📊 Excel</a>
                <a href="{{ route('mahasiswa.cetak.pdf') }}" class="btn btn-danger btn-sm">📄 PDF</a>
            </div>
        </div>

        <!-- Alert sukses -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- Form Pencarian -->
        <form action="{{ route('mahasiswa.index') }}" method="GET" class="search-box">
            <input type="text" name="search" placeholder="Cari nama, NIM, atau email..." value="{{ $keyword ?? '' }}">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </form>

        <!-- Tabel -->
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th style="width: 200px;">Nama</th>
                        <th style="width: 150px;">NIM</th>
                        <th style="width: 280px;">Email</th>
                        <th style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswa as $index => $mhs)
                    <tr>
                        <td>{{ $mahasiswa->firstItem() + $index }}</td>
                        <td>{{ $mhs->nama }}</td>
                        <td>{{ $mhs->nim }}</td>
                        <td>{{ $mhs->email }}</td>
                        <td class="aksi">
                            <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn btn-warning btn-sm me-1">✏️ Edit</a>
                            <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data?')">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Tidak ada data ditemukan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-3">
            {{ $mahasiswa->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>