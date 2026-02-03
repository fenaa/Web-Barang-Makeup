@extends('layouts.app')

@section('title', 'Dashboard - BarangMakeup')

@section('styles')
<style>
    /* STATS CARDS */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: var(--card-bg);
        border-radius: var(--border-radius);
        padding: 25px;
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
        gap: 20px;
        transition: var(--transition);
        border: 1px solid rgba(255, 133, 162, 0.1);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(255, 133, 162, 0.15);
    }

    .stat-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
    }

    .stat-content {
        flex: 1;
    }

    .stat-title {
        font-size: 0.95rem;
        color: var(--text-light);
        margin-bottom: 5px;
        font-weight: 500;
    }

    .stat-value {
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1;
        margin-bottom: 5px;
    }

    .stat-desc {
        font-size: 0.85rem;
        color: var(--text-secondary);
    }

    /* TABEL BARANG */
    .table-container {
        background: var(--card-bg);
        border-radius: var(--border-radius);
        padding: 30px;
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .table-title {
        font-size: 1.8rem;
        color: var(--text-primary);
        font-weight: 600;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }

    .data-table th {
        background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
        color: white;
        font-weight: 600;
        text-align: left;
        padding: 18px 15px;
        font-size: 1rem;
    }

    .data-table th:first-child {
        border-top-left-radius: 10px;
    }

    .data-table th:last-child {
        border-top-right-radius: 10px;
    }

    .data-table td {
        padding: 16px 15px;
        border-bottom: 1px solid rgba(255, 133, 162, 0.1);
        color: var(--text-secondary);
    }

    .data-table tr:hover {
        background-color: rgba(255, 204, 213, 0.1);
    }

    .data-table tr:last-child td {
        border-bottom: none;
    }

    /* BADGE KATEGORI */
    .category-badge {
        display: inline-block;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        background: var(--accent-color);
        color: var(--text-primary);
    }

    /* ACTION BUTTONS */
    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition);
        border: none;
    }

    .btn-icon.edit {
        background: rgba(255, 209, 102, 0.2);
        color: #e6b400;
    }

    .btn-icon.edit:hover {
        background: var(--warning-color);
        color: white;
    }

    .btn-icon.delete {
        background: rgba(255, 139, 167, 0.2);
        color: var(--danger-color);
    }

    .btn-icon.delete:hover {
        background: var(--danger-color);
        color: white;
    }

    /* Harga Styling */
    .harga {
        font-weight: 700;
        color: var(--primary-dark);
        font-size: 1.1rem;
    }

    /* No Data */
    .no-data {
        text-align: center;
        padding: 50px 20px;
        color: var(--text-light);
    }

    .no-data-icon {
        font-size: 4rem;
        color: var(--primary-light);
        margin-bottom: 20px;
    }

    .no-data-text {
        font-size: 1.2rem;
        margin-bottom: 15px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .table-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .stat-card {
            padding: 20px;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            font-size: 1.8rem;
        }
        
        .stat-value {
            font-size: 1.8rem;
        }
    }
</style>
@endsection

@section('content')
    <h1 class="page-title">Dashboard Barang</h1>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #ff85a2, #ff69b4);">
                <i class="fas fa-boxes"></i>
            </div>
            <div class="stat-content">
                <div class="stat-title">Total Barang</div>
                <div class="stat-value">{{ $stats['total'] ?? 0 }}</div>
                <div class="stat-desc">Item tersedia</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #d4a5e2, #b76fd3);">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-content">
                <div class="stat-title">Total Kategori</div>
                <div class="stat-value">{{ $stats['categories'] ?? 0 }}</div>
                <div class="stat-desc">Jenis kategori</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #98d8aa, #5cb85c);">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-content">
                <div class="stat-title">Total Nilai</div>
                <div class="stat-value">Rp {{ number_format($stats['total_value'] ?? 0, 0, ',', '.') }}</div>
                <div class="stat-desc">Total nilai barang</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #ffd166, #ffb347);">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-content">
                <div class="stat-title">Rata-rata Harga</div>
                <div class="stat-value">Rp {{ number_format($stats['average_price'] ?? 0, 0, ',', '.') }}</div>
                <div class="stat-desc">Per item</div>
            </div>
        </div>
    </div>

    <!-- Data Barang Table -->
    <div class="table-container">
        <div class="table-header">
            <h2 class="table-title">Daftar Barang</h2>
            <a href="{{ route('dashboardcreate') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Tambah Barang Baru
            </a>
        </div>

        @if(isset($error))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                {{ $error }}
            </div>
        @endif

        @if(empty($data))
            <div class="no-data">
                <div class="no-data-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <div class="no-data-text">Belum ada data barang</div>
                <p>Mulai dengan menambahkan barang pertama Anda!</p>
                <a href="{{ route('dashboardcreate') }}" class="btn btn-primary" style="margin-top: 20px;">
                    <i class="fas fa-plus-circle"></i> Tambah Barang Pertama
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Harga</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $barang)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $barang['nama_barang'] }}</strong>
                            </td>
                            <td>
                                <span class="category-badge">{{ $barang['kategori_barang'] }}</span>
                            </td>
                            <td>{{ $barang['satuan'] }}</td>
                            <td class="harga">Rp {{ number_format($barang['harga'], 0, ',', '.') }}</td>
                            <td>{{ Str::limit($barang['deskripsi_barang'] ?? $barang['deskripsi'], 50) }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('dashboardedit', $barang['id']) }}" class="btn-icon edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('dashboardestroy', $barang['id']) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon delete" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection