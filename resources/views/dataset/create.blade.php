@extends('layouts.main')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Dataset Baru</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Pilih Topik (Dropdown dari database) -->
                <div class="mb-3">
                    <label for="id_topik" class="form-label">Topik</label>
                    <select class="form-select @error('id_topik') is-invalid @enderror" id="id_topik" name="id_topik" required>
                        <option value="" selected disabled>-- Pilih Topik --</option>
                        @foreach($topik as $value)
                            <option value="{{ $value->id }}" {{ old('id_topik') == $value->id ? 'selected' : '' }}>
                                {{ $value->nama_topik }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_topik')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Nama Dataset -->
                <div class="mb-3">
                    <label for="nama_dataset" class="form-label">Nama Dataset</label>
                    <input type="text" class="form-control @error('nama_dataset') is-invalid @enderror" 
                           id="nama_dataset" name="nama_dataset" value="{{ old('nama_dataset') }}" required>
                    @error('nama_dataset')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Upload File Excel -->
                <div class="mb-3">
                    <label for="file" class="form-label">File Excel</label>
                    <input type="file" class="form-control @error('file') is-invalid @enderror" 
                           id="file" name="file" accept=".xlsx,.xls" required>
                    <small class="text-muted">Format file: .xlsx atau .xls (Maks 2MB)</small>
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Meta Data Info -->
                <div class="mb-3">
                    <label for="meta_data_info" class="form-label">Deskripsi Dataset</label>
                    <textarea class="form-control @error('meta_data_info') is-invalid @enderror" 
                              id="meta_data_info" name="meta_data_info" rows="3">{{ old('meta_data_info') }}</textarea>
                    @error('meta_data_info')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('show') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Dataset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Preview Modal untuk Excel (Opsional) -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview Data Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="excel-preview"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('additional_script')
    <script>
        $('#id_topik').select2({
            placeholder: 'Pilih Topik',
            allowClear: true
        });
        document.getElementById('file').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validasi ukuran file
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file melebihi 2MB');
                    e.target.value = '';
                }
                
                // Validasi ekstensi file
                const validExtensions = ['.xlsx', '.xls'];
                const fileName = file.name.toLowerCase();
                const isValid = validExtensions.some(ext => fileName.endsWith(ext));
                
                if (!isValid) {
                    alert('Hanya file Excel (.xlsx, .xls) yang diperbolehkan');
                    e.target.value = '';
                }
            }
        });
    </script>
@endsection
