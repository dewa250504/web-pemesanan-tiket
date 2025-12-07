@extends('layout')

@section('content')
<div class="custom-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="m-0 font-weight-bold text-primary">Data Praktikan</h5>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#formModal" onclick="resetForm()">
            <i class="fas fa-plus"></i> Tambah
        </button>
    </div>
    
    <div class="mb-3">
        <form action="{{ url('/') }}" method="GET">
            <input type="text" name="search" class="form-control d-inline-block w-auto" placeholder="Cari data..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NBI</th>
                    <th>Kelas</th>
                    <th>Praktikum</th>
                    <th>Sesi</th>
                    <th style="width: 150px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $key => $item)
                <tr>
                    <td>{{ $data->firstItem() + $key }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->nbi }}</td>
                    <td>{{ $item->kelas }}</td>
                    <td>{{ $item->praktikum }}</td>
                    <td>{{ $item->sesi }}</td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="editData({{ $item }})">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="hapusData({{ $item->id }})">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Data Kosong</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-start mt-3">
        <div class="ms-auto">
            {{ $data->links() }}
        </div>
    </div>
</div>

<div class="modal fade" id="formModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formModalLabel">Form Praktikum</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="praktikumForm">
                    <input type="hidden" id="editId">
                    <div class="mb-2"><label>Nama</label><input type="text" class="form-control" id="nama"></div>
                    <div class="mb-2"><label>NBI</label><input type="text" class="form-control" id="nbi"></div>
                    <div class="mb-2"><label>Kelas</label><input type="text" class="form-control" id="kelas"></div>
                    <div class="mb-2"><label>Praktikum</label><input type="text" class="form-control" id="praktikum"></div>
                    <div class="mb-2"><label>Sesi</label><input type="text" class="form-control" id="sesi"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="saveBtn">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentEditId = null;
    const myModal = new bootstrap.Modal(document.getElementById('formModal'));

    document.getElementById('saveBtn').addEventListener('click', saveData);

    function resetForm() {
        document.getElementById('praktikumForm').reset();
        currentEditId = null;
        document.getElementById('formModalLabel').innerText = "Tambah Data";
    }

    function editData(item) {
        document.getElementById('editId').value = item.id;
        document.getElementById('nama').value = item.nama;
        document.getElementById('nbi').value = item.nbi;
        document.getElementById('kelas').value = item.kelas;
        document.getElementById('praktikum').value = item.praktikum;
        document.getElementById('sesi').value = item.sesi;
        currentEditId = item.id;
        document.getElementById('formModalLabel').innerText = "Edit Data";
        myModal.show();
    }

    async function saveData() {
        const formData = {
            nama: document.getElementById('nama').value,
            nbi: document.getElementById('nbi').value,
            kelas: document.getElementById('kelas').value,
            praktikum: document.getElementById('praktikum').value,
            sesi: document.getElementById('sesi').value
        };
        
        let url = currentEditId ? `/api/praktikum/${currentEditId}` : '/api/praktikum';
        let method = currentEditId ? 'PUT' : 'POST';

        try {
            let res = await fetch(url, {
                method: method,
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify(formData)
            });
            if(res.ok) {
                location.reload(); 
            } else {
                alert('Gagal menyimpan data');
            }
        } catch(e) { console.error(e); }
    }

    async function hapusData(id) {
        if(confirm('Yakin hapus?')) {
            await fetch(`/api/praktikum/${id}`, {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });
            location.reload();
        }
    }
</script>
@endsection