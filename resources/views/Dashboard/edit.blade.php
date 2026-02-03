@extends('layouts.app')

@section('title', 'Edit Barang - BarangMakeup')

@section('styles')
<style>
    .form-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .form-card {
        background: var(--card-bg);
        border-radius: var(--border-radius);
        padding: 35px;
        box-shadow: var(--shadow);
    }

    .form-title {
        font-size: 1.8rem;
        color: var(--text-primary);
        margin-bottom: 30px;
        text-align: center;
        font-weight: 600;
    }

    .form-title:after {
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: var(--text-primary);
        font-size: 1rem;
    }

    .form-label i {
        color: var(--primary-color);
        margin-right: 8px;
        width: 20px;
    }

    .form-input {
        width: 100%;
        padding: 14px 18px;
        border: 2px solid rgba(255, 133, 162, 0.2);
        border-radius: var(--border-radius);
        font-family: 'Quicksand', sans-serif;
        font-size: 1rem;
        color: var(--text-primary);
        background: rgba(255, 255, 255, 0.9);
        transition: var(--transition);
    }

    .form-input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(255, 133, 162, 0.1);
    }

    .form-input:hover {
        border-color: var(--primary-light);
    }

    .form-textarea {
        min-height: 120px;
        resize: vertical;
    }

    .form-actions {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 40px;
        padding-top: 30px;
        border-top: 1px solid rgba(255, 133, 162, 0.1);
    }

    .btn-cancel {
        background: var(--accent-color);
        color: var(--text-primary);
    }

    .btn-cancel:hover {
        background: var(--primary-light);
        color: white;
    }

    /* Error Styling */
    .error-message {
        color: var(--danger-color);
        font-size: 0.9rem;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .error-input {
        border-color: var(--danger-color) !important;
        background: rgba(255, 139, 167, 0.05);
    }

    /* Form Row */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    /* Back Button */
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--text-secondary);
        margin-bottom: 25px;
        transition: var(--transition);
        font-weight: 500;
    }

    .back-link:hover {
        color: var(--primary-color);
        transform: translateX(-5px);
    }

    /* ID Display */
    .item-id {
        background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
        color: white;
        padding: 8px 20px;
        border-radius: var(--border-radius);
        font-weight: 600;
        display: inline-block;
        margin-bottom: 20px;
        font-size: 0.9rem;
    }

    /* Harga formatting */
    .harga-display {
        font-size: 0.9rem;
        color: var(--text-light);
        margin-top: 5px;
        font-style: italic;
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
        
        .form-card {
            padding: 25px;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .form-actions .btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
    <div class="form-container">
        <a href="{{ route('dashboardindex') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>

        <div class="item-id">
            <i class="fas fa-hashtag"></i> ID Barang: {{ $data['id'] ?? '' }}
        </div>

        <div class="form-card">
            <h2 class="form-title">
                <i class="fas fa-edit"></i> Edit Data Barang
            </h2>

            <form action="{{ route('dashboardupdate', $data['id'] ?? '') }}" method="POST" id="formBarang">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="nama_barang" class="form-label">
                        <i class="fas fa-tag"></i> Nama Barang
                    </label>
                    <input type="text" 
                           id="nama_barang" 
                           name="nama_barang" 
                           class="form-input @error('nama_barang') error-input @enderror" 
                           placeholder="Masukkan nama barang"
                           value="{{ old('nama_barang', $data['nama_barang'] ?? '') }}">
                    @error('nama_barang')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="kategori_barang" class="form-label">
                            <i class="fas fa-filter"></i> Kategori Barang
                        </label>
                        <select id="kategori_barang" 
                                name="kategori_barang" 
                                class="form-input @error('kategori_barang') error-input @enderror">
                            <option value="">Pilih Kategori</option>
                            <option value="Makeup" {{ (old('kategori_barang', $data['kategori_barang'] ?? '') == 'Makeup') ? 'selected' : '' }}>Makeup</option>
                            <option value="Skincare" {{ (old('kategori_barang', $data['kategori_barang'] ?? '') == 'Skincare') ? 'selected' : '' }}>Skincare</option>
                            <option value="Haircare" {{ (old('kategori_barang', $data['kategori_barang'] ?? '') == 'Haircare') ? 'selected' : '' }}>Haircare</option>
                            <option value="Fragrance" {{ (old('kategori_barang', $data['kategori_barang'] ?? '') == 'Fragrance') ? 'selected' : '' }}>Fragrance</option>
                            <option value="Tools" {{ (old('kategori_barang', $data['kategori_barang'] ?? '') == 'Tools') ? 'selected' : '' }}>Tools</option>
                            <option value="Accessories" {{ (old('kategori_barang', $data['kategori_barang'] ?? '') == 'Accessories') ? 'selected' : '' }}>Accessories</option>
                        </select>
                        @error('kategori_barang')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="satuan" class="form-label">
                            <i class="fas fa-balance-scale"></i> Satuan
                        </label>
                        <select id="satuan" 
                                name="satuan" 
                                class="form-input @error('satuan') error-input @enderror">
                            <option value="">Pilih Satuan</option>
                            <option value="pcs" {{ (old('satuan', $data['satuan'] ?? '') == 'pcs') ? 'selected' : '' }}>Pieces (pcs)</option>
                            <option value="box" {{ (old('satuan', $data['satuan'] ?? '') == 'box') ? 'selected' : '' }}>Box</option>
                            <option value="set" {{ (old('satuan', $data['satuan'] ?? '') == 'set') ? 'selected' : '' }}>Set</option>
                            <option value="botol" {{ (old('satuan', $data['satuan'] ?? '') == 'botol') ? 'selected' : '' }}>Botol</option>
                            <option value="tube" {{ (old('satuan', $data['satuan'] ?? '') == 'tube') ? 'selected' : '' }}>Tube</option>
                            <option value="jar" {{ (old('satuan', $data['satuan'] ?? '') == 'jar') ? 'selected' : '' }}>Jar</option>
                        </select>
                        @error('satuan')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="harga" class="form-label">
                        <i class="fas fa-money-bill-wave"></i> Harga
                    </label>
                    <?php
                        // Format harga untuk display
                        $hargaValue = old('harga', $data['harga'] ?? '');
                        $hargaDisplay = $hargaValue ? number_format($hargaValue, 0, ',', '.') : '';
                    ?>
                    <input type="text" 
                           id="harga" 
                           name="harga" 
                           class="form-input @error('harga') error-input @enderror" 
                           placeholder="Masukkan harga (contoh: 120000)"
                           value="{{ $hargaValue }}">
                    <div class="harga-display" id="hargaDisplay">
                        @if($hargaValue)
                            Format: Rp {{ $hargaDisplay }}
                        @else
                            Format: Masukkan angka tanpa titik (contoh: 120000)
                        @endif
                    </div>
                    @error('harga')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi" class="form-label">
                        <i class="fas fa-align-left"></i> Deskripsi Barang
                    </label>
                    <textarea id="deskripsi" 
                              name="deskripsi" 
                              class="form-input form-textarea @error('deskripsi') error-input @enderror" 
                              placeholder="Masukkan deskripsi barang...">{{ old('deskripsi', $data['deskripsi_barang'] ?? $data['deskripsi'] ?? '') }}</textarea>
                    @error('deskripsi')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('dashboardindex') }}" class="btn btn-cancel">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const hargaInput = document.getElementById('harga');
        const hargaDisplay = document.getElementById('hargaDisplay');
        const form = document.getElementById('formBarang');
        
        if (hargaInput) {
            // Real-time formatting untuk display
            hargaInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/[^\d]/g, '');
                
                // Update display
                if (value) {
                    const formatted = parseInt(value).toLocaleString('id-ID');
                    hargaDisplay.textContent = `Format: Rp ${formatted}`;
                } else {
                    hargaDisplay.textContent = 'Format: Masukkan angka tanpa titik (contoh: 120000)';
                }
            });
            
            // Clean harga sebelum submit
            form.addEventListener('submit', function(e) {
                let hargaValue = hargaInput.value.replace(/[^\d]/g, '');
                
                if (!hargaValue || isNaN(hargaValue)) {
                    e.preventDefault();
                    alert('Harga harus berupa angka yang valid');
                    hargaInput.focus();
                    return false;
                }
                
                // Set nilai bersih ke input
                hargaInput.value = hargaValue;
            });
        }
    });
</script>
@endsection