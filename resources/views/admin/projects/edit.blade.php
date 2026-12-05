
@extends('admin.template')

@section('title', 'Edit Project')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">Edit Project</h4>

        <a href="{{ route('projects.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="{{ route('projects.update', $project->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Project</label>
                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        value="{{ old('title', $project->title) }}"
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
                    >{{ old('description', $project->description) }}</textarea>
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
                        value="{{ old('teknologi', $project->teknologi) }}"
                    >
                    @error('teknologi')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Project</label>

                    @if ($project->image)
                        <div class="mb-2">
                            <img
                                src="{{ asset('storage/' . $project->image) }}"
                                width="150"
                                alt="Gambar Project"
                            >
                        </div>
                    @endif

                    <input
                        type="file"
                        name="image"
                        class="form-control"
                        accept="image/*"
                    >

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </small>

                    @error('image')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Selesai"
                            {{ old('status', $project->status) == 'Selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>

                        <option value="Proses"
                            {{ old('status', $project->status) == 'Proses' ? 'selected' : '' }}>
                            Proses
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('projects.index') }}" class="btn btn-light">
                    Batal
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
