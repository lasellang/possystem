@extends('layouts.app')

@section('title', 'Manajemen Kategori')

@section('content')
<div class="page-header">
    <h1 class="page-title">Kategori Produk</h1>
    <button onclick="openModal('addModal')" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Tambah Kategori
    </button>
</div>

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr>
                    <td style="font-weight: 600;">{{ $category->name }}</td>
                    <td>{{ $category->description ?? '-' }}</td>
                    <td><span class="badge badge-warning">{{ $category->products_count }} Item</span></td>
                    <td>
                        <button onclick="editCategory({{ $category }})" class="btn btn-sm btn-outline text-info">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline text-danger">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div id="addModal" class="modal-overlay" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Kategori</h3>
            <button onclick="closeModal('addModal')" class="close-btn">&times;</button>
        </div>
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            <div style="text-align: right; margin-top: 20px;">
                <button type="button" onclick="closeModal('addModal')" class="btn btn-outline">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="editModal" class="modal-overlay" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Kategori</h3>
            <button onclick="closeModal('editModal')" class="close-btn">&times;</button>
        </div>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="name" id="editName" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" id="editDesc" class="form-control" rows="3"></textarea>
            </div>
            <div style="text-align: right; margin-top: 20px;">
                <button type="button" onclick="closeModal('editModal')" class="btn btn-outline">Batal</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Styles khusus Modal -->
<style>
    .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; display: flex; align-items: center; justify-content: center; }
    .modal-content { background: white; padding: 24px; border-radius: 16px; width: 100%; max-width: 500px; box-shadow: var(--shadow-lg); animation: slideDown 0.3s ease; }
    .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .close-btn { background: none; border: none; font-size: 24px; cursor: pointer; color: var(--gray); }
    @keyframes slideDown { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>

<script>
    function openModal(id) { document.getElementById(id).style.display = 'flex'; }
    function closeModal(id) { document.getElementById(id).style.display = 'none'; }
    
    function editCategory(cat) {
        document.getElementById('editName').value = cat.name;
        document.getElementById('editDesc').value = cat.description;
        document.getElementById('editForm').action = '/categories/' + cat.id;
        openModal('editModal');
    }
</script>
@endsection