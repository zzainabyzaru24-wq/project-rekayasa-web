
@extends('admin.template')

@section('title', 'Tambah Project')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">Tambah Project</h4>

        <a href="{{ route('projects.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Project</label>
                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        placeholder="Masukkan judul project"
                        value="{{ old('title') }}"
                        required
                    >
                    @error('title')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"
                        placeholder="Masukkan deskripsi project"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Teknologi</label>
                    <input
                        type="text"
                        name="teknologi"
                        class="form-control"
                        placeholder="Contoh: Laravel, PHP, MySQL"
                        value="{{ old('teknologi') }}"
                    >
                    @error('teknologi')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Project</label>
                    <input
                        type="file"
                        name="image"
                        class="form-control"
                        accept="image/*"
                    >
                    <small class="text-muted">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                    @error('image')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Selesai">Selesai</option>
                        <option value="Proses">Proses</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Project
                </button>

                <a href="{{ route('projects.index') }}" class="btn btn-light">
                    Batal
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
