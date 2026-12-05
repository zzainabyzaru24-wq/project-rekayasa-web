
@extends('admin.template')

@section('title', 'AJAX CRUD Projects')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between mb-4">
        <h4 class="fw-bold">AJAX CRUD Projects</h4>

        <button class="btn btn-primary" onclick="tambahProject()">
            + Tambah Project
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Judul Project</th>
                        <th>Deskripsi</th>
                        <th>Teknologi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="data-project">
                    <tr>
                        <td colspan="6" class="text-center">Memuat data...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- FORM MODAL -->
<div class="modal fade" id="modalProject" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="judulModal">Tambah Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <input type="hidden" id="project_id">

                <label>Judul Project</label>
                <input type="text" id="title" class="form-control mb-3">

                <label>Deskripsi</label>
                <textarea id="description" class="form-control mb-3"></textarea>

                <label>Teknologi</label>
                <input type="text" id="teknologi" class="form-control mb-3">

                <label>Status</label>
                <select id="status" class="form-select mb-3">
                    <option value="Selesai">Selesai</option>
                    <option value="OTW">OTW</option>
                </select>

                <label>Path Gambar</label>
                <input type="text" id="image" class="form-control"
                    placeholder="projects/projects1.png">

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary" onclick="simpanProject()">Simpan</button>
            </div>

        </div>
    </div>
</div>

<!-- BOOTSTRAP JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const apiUrl = '/api/projects';
let modalProject;

document.addEventListener('DOMContentLoaded', function () {

    if (typeof bootstrap !== 'undefined') {
        modalProject = new bootstrap.Modal(
            document.getElementById('modalProject')
        );
    }

    tampilProject();
});

// MENCEGAH HTML DARI INPUT
function aman(teks) {
    return String(teks ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[c]);
}

// GET DATA PROJECT
function tampilProject() {

    fetch(apiUrl, {
        headers: {
            'Accept': 'application/json'
        }
    })

    .then(response => {
        if (!response.ok) {
            throw new Error('API gagal diakses. Status: ' + response.status);
        }
        return response.json();
    })

    .then(result => {

        let html = '';

        if (!result.data || result.data.length === 0) {
            html = `
                <tr>
                    <td colspan="6" class="text-center">
                        Belum ada data project.
                    </td>
                </tr>`;
        } else {

            result.data.forEach((p, i) => {

                html += `
                    <tr>
                        <td>${i + 1}</td>
                        <td>${aman(p.title)}</td>
                        <td>${aman(p.description)}</td>
                        <td>${aman(p.teknologi)}</td>
                        <td>${aman(p.status)}</td>
                        <td>
                            <button class="btn btn-warning btn-sm"
                                onclick="editProject(${p.id})">
                                Edit
                            </button>

                            <button class="btn btn-danger btn-sm"
                                onclick="hapusProject(${p.id})">
                                Hapus
                            </button>
                        </td>
                    </tr>`;
            });
        }

        document.getElementById('data-project').innerHTML = html;

    })

    .catch(error => {

        document.getElementById('data-project').innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-danger">
                    ${aman(error.message)}
                </td>
            </tr>`;

    });
}

// TAMBAH PROJECT
function tambahProject() {

    document.getElementById('judulModal').innerText = 'Tambah Project';
    document.getElementById('project_id').value = '';
    document.getElementById('title').value = '';
    document.getElementById('description').value = '';
    document.getElementById('teknologi').value = '';
    document.getElementById('status').value = 'Selesai';
    document.getElementById('image').value = '';

    if (modalProject) {
        modalProject.show();
    } else {
        alert('Bootstrap belum berhasil dimuat. Periksa koneksi internet.');
    }
}

// SIMPAN PROJECT (POST DAN PUT)
function simpanProject() {

    const id = document.getElementById('project_id').value;

    const data = {
        title: document.getElementById('title').value,
        description: document.getElementById('description').value,
        teknologi: document.getElementById('teknologi').value,
        status: document.getElementById('status').value,
        image: document.getElementById('image').value || null
    };

    if (!data.title.trim()) {
        alert('Judul project wajib diisi!');
        return;
    }

    fetch(id ? `${apiUrl}/${id}` : apiUrl, {
        method: id ? 'PUT' : 'POST',

        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },

        body: JSON.stringify(data)
    })

    .then(async response => {

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Gagal menyimpan project');
        }

        return result;
    })

    .then(result => {

        alert(result.message);

        if (modalProject) {
            modalProject.hide();
        }

        tampilProject();

    })

    .catch(error => {
        alert(error.message);
    });
}

// EDIT PROJECT
function editProject(id) {

    fetch(`${apiUrl}/${id}`, {
        headers: {
            'Accept': 'application/json'
        }
    })

    .then(response => response.json())

    .then(result => {

        const p = result.data;

        document.getElementById('judulModal').innerText = 'Edit Project';
        document.getElementById('project_id').value = p.id;
        document.getElementById('title').value = p.title || '';
        document.getElementById('description').value = p.description || '';
        document.getElementById('teknologi').value = p.teknologi || '';
        document.getElementById('status').value = p.status || 'Selesai';
        document.getElementById('image').value = p.image || '';

        if (modalProject) {
            modalProject.show();
        }

    })

    .catch(() => {
        alert('Gagal mengambil detail project');
    });
}

// HAPUS PROJECT
function hapusProject(id) {

    if (!confirm('Yakin ingin menghapus project ini?')) {
        return;
    }

    fetch(`${apiUrl}/${id}`, {
        method: 'DELETE',
        headers: {
            'Accept': 'application/json'
        }
    })

    .then(response => response.json())

    .then(result => {

        alert(result.message);
        tampilProject();

    })

    .catch(() => {
        alert('Gagal menghapus project');
    });
}
</script>

@endsection
