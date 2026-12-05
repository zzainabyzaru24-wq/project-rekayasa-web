```blade
@extends('admin.template')

@section('title', 'Data Projects')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">Data Projects</h4>

        <div>
            <a href="{{ route('projects.pdf') }}" class="btn btn-danger me-2">
                <i class="bi bi-file-earmark-pdf"></i> Download PDF
            </a>

            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                + Tambah Project
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul Project</th>
                            <th>Deskripsi</th>
                            <th>Teknologi</th>
                            <th>Status</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($projects as $project)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    @if ($project->image)
                                        <img
                                            src="{{ asset('storage/' . $project->image) }}"
                                            alt="{{ $project->title }}"
                                            width="80"
                                            height="60"
                                            style="object-fit: cover;"
                                        >
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>{{ $project->title }}</td>

                                <td>{{ Str::limit($project->description, 50) }}</td>

                                <td>{{ $project->teknologi }}</td>

                                <td>
                                    <span class="badge bg-success">
                                        {{ $project->status }}
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="{{ route('projects.edit', $project->id) }}"
                                        class="btn btn-warning btn-sm"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('projects.destroy', $project->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus project ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data project.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
```