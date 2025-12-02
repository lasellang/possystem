@extends('layouts.app')

@section('title', 'Manajemen Produk')

@section('content')
<div class="page-header animate-fade-down">
    <div>
        <h1 class="page-title">Daftar Produk</h1>
        <p style="color: var(--text-muted);">Kelola stok, harga, dan kategori barang.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <!-- Tombol Scan AI -->
        <button onclick="openModal('scanModal')" class="btn btn-success" style="background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4); border: none;">
            <i class="fa-solid fa-camera"></i> Scan Struk AI
        </button>
        
        <!-- Tombol Tambah Manual -->
        <button onclick="openModal('addModal')" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Tambah Produk
        </button>
    </div>
</div>

<!-- Filter & Search Bar -->
<div class="card animate-fade-up" style="padding: 15px; display: flex; gap: 15px; flex-wrap: wrap;">
    <div style="flex: 1; position: relative;">
        <i class="fa-solid fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
        <input type="text" id="searchInput" class="form-control" style="padding-left: 40px;" placeholder="Cari nama atau kode produk..." onkeyup="filterTable()">
    </div>
    <div style="width: 250px;">
        <select id="categoryFilter" class="form-control" onchange="filterTable()">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
</div>

<!-- Tabel Produk -->
<div class="card animate-fade-up" style="padding: 0;">
    <div class="table-responsive">
        <table id="productTable">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Kode / Nama</th>
                    <th>Kategori</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="img" style="width: 40px; height: 40px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color);">
                        @else
                            <div style="width: 40px; height: 40px; background: rgba(255,255,255,0.05); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--text-muted);">
                                <i class="fa-solid fa-box"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight: 600; color: var(--text-main);">{{ $product->name }}</div>
                        <div style="font-size: 12px; color: var(--text-muted);">{{ $product->code }}</div>
                    </td>
                    <td><span class="badge badge-primary">{{ $product->category->name ?? '-' }}</span></td>
                    <td>Rp {{ number_format($product->buy_price, 0, ',', '.') }}</td>
                    <td style="color: var(--success-text); font-weight: 600;">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</td>
                    <td>
                        @if($product->stock <= $product->min_stock_alert)
                            <span class="badge badge-danger">{{ $product->stock }} {{ $product->unit }}</span>
                        @else
                            <span class="badge badge-success">{{ $product->stock }} {{ $product->unit }}</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <button onclick="editProduct({{ $product }})" class="btn btn-outline btn-icon" title="Edit">
                                <i class="fa-solid fa-pen-to-square" style="color: #60a5fa;"></i>
                            </button>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline btn-icon" title="Hapus" style="border-color: rgba(239,68,68,0.3);">
                                    <i class="fa-solid fa-trash" style="color: #f87171;"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- ==========================
     MODAL TAMBAH PRODUK
     ========================== -->
<div id="addModal" class="modal-overlay" style="display: none;">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header">
            <h3>Tambah Produk Baru</h3>
            <button onclick="closeModal('addModal')" class="close-btn">&times;</button>
        </div>
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Kode Produk (Barcode)</label>
                    <input type="text" name="code" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-control" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="unit" class="form-control" placeholder="Pcs, Kg, Box" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Harga Beli</label>
                    <input type="number" name="buy_price" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Harga Jual</label>
                    <input type="number" name="sell_price" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Stok Awal</label>
                    <input type="number" name="stock" class="form-control" value="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Alert Stok Minimum</label>
                    <input type="number" name="min_stock_alert" class="form-control" value="5" required>
                </div>
            </div>
            <div class="form-group" style="margin-top: 15px;">
                <label class="form-label">Gambar Produk</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div style="text-align: right; margin-top: 20px;">
                <button type="button" onclick="closeModal('addModal')" class="btn btn-outline">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- ==========================
     MODAL EDIT PRODUK
     ========================== -->
<div id="editModal" class="modal-overlay" style="display: none;">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header">
            <h3>Edit Produk</h3>
            <button onclick="closeModal('editModal')" class="close-btn">&times;</button>
        </div>
        <form id="editForm" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Kode Produk</label>
                    <input type="text" id="editCode" class="form-control" disabled style="background: rgba(0,0,0,0.2); opacity: 0.7;">
                    <small style="color: var(--danger-text);">*Kode tidak bisa diedit</small>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" id="editCategory" class="form-control" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="unit" id="editUnit" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Harga Beli</label>
                    <input type="number" name="buy_price" id="editBuy" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Harga Jual</label>
                    <input type="number" name="sell_price" id="editSell" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Alert Stok Minimum</label>
                    <input type="number" name="min_stock_alert" id="editAlert" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Gambar (Kosongkan jika tidak ubah)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
            </div>
            <div style="text-align: right; margin-top: 20px;">
                <button type="button" onclick="closeModal('editModal')" class="btn btn-outline">Batal</button>
                <button type="submit" class="btn btn-primary">Update Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- ==========================
     MODAL SCAN STRUK AI (Baru)
     ========================== -->
<div id="scanModal" class="modal-overlay" style="display: none;">
    <div class="modal-content" style="max-width: 900px; max-height: 90vh; overflow-y: auto;">
        <div class="modal-header">
            <h3 class="text-gradient"><i class="fa-solid fa-robot"></i> AI Receipt Scanner</h3>
            <button onclick="closeModal('scanModal')" class="close-btn">&times;</button>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 24px;">
            <!-- Kiri: Upload & Preview -->
            <div>
                <div class="upload-area" id="dropZone">
                    <i class="fa-solid fa-cloud-arrow-up" style="font-size: 32px; margin-bottom: 10px; color: var(--primary);"></i>
                    <p>Klik atau Seret Foto Struk kesini</p>
                    <input type="file" id="receiptInput" accept="image/*" style="display: none;">
                </div>
                <div id="imagePreview" style="display: none; margin-top: 15px; border-radius: 12px; overflow: hidden; border: 1px solid var(--border-color);">
                    <img id="previewImg" src="" style="width: 100%; display: block;">
                </div>
                <button onclick="processImage()" id="btnScan" class="btn btn-primary" style="width: 100%; margin-top: 15px; display: none;">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> Analisis Struk
                </button>
            </div>

            <!-- Kanan: Hasil Scan -->
            <div>
                <!-- Loading State -->
                <div id="scanLoading" style="display: none; text-align: center; padding: 40px;">
                    <div class="loader-ring"><div></div><div></div><div></div><div></div></div>
                    <p style="color: var(--text-muted);">AI sedang membaca struk belanja Anda...</p>
                </div>

                <!-- Form Hasil -->
                <form id="importForm" style="display: none;">
                    <div style="background: var(--success-bg); border: 1px solid rgba(16, 185, 129, 0.3); padding: 10px; border-radius: 8px; font-size: 13px; color: var(--success-text); margin-bottom: 15px;">
                        <i class="fa-solid fa-circle-check"></i> Scan selesai! Silakan periksa dan edit kategori jika perlu.
                    </div>

                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table" style="font-size: 13px; width: 100%;">
                            <thead>
                                <tr>
                                    <th>Nama Produk</th>
                                    <th width="140">Kategori (Auto)</th>
                                    <th width="100">Hrg Beli</th>
                                    <th width="70">Qty</th>
                                    <th width="50">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="scanResults">
                                <!-- JS akan mengisi ini -->
                            </tbody>
                        </table>
                    </div>

                    <div style="margin-top: 20px; text-align: right;">
                        <button type="button" onclick="submitImport()" class="btn btn-success">
                            <i class="fa-solid fa-save"></i> Simpan Semua ke Stok
                        </button>
                    </div>
                </form>
                
                <!-- Placeholder Awal -->
                <div id="scanPlaceholder" style="text-align: center; color: var(--text-muted); padding-top: 50px;">
                    <i class="fa-solid fa-receipt" style="font-size: 48px; opacity: 0.3; margin-bottom: 15px;"></i>
                    <p>Hasil scan produk akan muncul disini.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- STYLE TAMBAHAN (MODAL & UPLOAD) -->
<style>
    /* Modal Overlay & Content */
    .modal-overlay { 
        position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
        background: rgba(0,0,0,0.7); backdrop-filter: blur(5px);
        z-index: 1000; display: flex; align-items: center; justify-content: center; 
    }
    .modal-content { 
        background: #1e1633; border: 1px solid var(--border-color); 
        padding: 30px; border-radius: 20px; width: 90%; 
        box-shadow: 0 20px 50px rgba(0,0,0,0.5); 
        animation: slideDown 0.3s ease; 
    }
    .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .close-btn { background: none; border: none; font-size: 24px; cursor: pointer; color: var(--text-muted); }
    .close-btn:hover { color: var(--danger-text); }

    @keyframes slideDown { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

    /* Upload Area */
    .upload-area {
        border: 2px dashed var(--border-color);
        border-radius: 16px;
        padding: 30px;
        text-align: center;
        cursor: pointer;
        transition: 0.3s;
        background: rgba(255,255,255,0.02);
        color: var(--text-muted);
    }
    .upload-area:hover { border-color: var(--primary); background: rgba(139, 92, 246, 0.05); color: white; }
    .text-gradient { background: linear-gradient(to right, #fff, #a855f7); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 800; margin: 0; }
    
    /* Loader Ring */
    .loader-ring { display: inline-block; position: relative; width: 60px; height: 60px; margin-bottom: 10px; }
    .loader-ring div { box-sizing: border-box; display: block; position: absolute; width: 48px; height: 48px; margin: 6px; border: 3px solid var(--primary); border-radius: 50%; animation: ring 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite; border-color: var(--primary) transparent transparent transparent; }
    .loader-ring div:nth-child(1) { animation-delay: -0.45s; }
    .loader-ring div:nth-child(2) { animation-delay: -0.3s; }
    .loader-ring div:nth-child(3) { animation-delay: -0.15s; }
    @keyframes ring { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
</style>

<!-- SCRIPTS LOGIC -->
<script>
    // --- MODAL & CRUD UTILS ---
    function openModal(id) { document.getElementById(id).style.display = 'flex'; }
    function closeModal(id) { document.getElementById(id).style.display = 'none'; }
    
    function editProduct(product) {
        document.getElementById('editCode').value = product.code;
        document.getElementById('editName').value = product.name;
        document.getElementById('editCategory').value = product.category_id;
        document.getElementById('editUnit').value = product.unit;
        document.getElementById('editBuy').value = product.buy_price;
        document.getElementById('editSell').value = product.sell_price;
        document.getElementById('editAlert').value = product.min_stock_alert;
        
        document.getElementById('editForm').action = '/products/' + product.id;
        openModal('editModal');
    }

    function filterTable() {
        var input = document.getElementById("searchInput").value.toUpperCase();
        var catFilter = document.getElementById("categoryFilter").value.toUpperCase();
        var rows = document.querySelectorAll("#productTable tbody tr");

        rows.forEach(row => {
            var name = row.querySelector("td:nth-child(2)").textContent.toUpperCase();
            var cat = row.querySelector("td:nth-child(3)").textContent.toUpperCase();
            
            if (name.indexOf(input) > -1 && (catFilter === "" || cat.indexOf(catFilter) > -1)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    }

    // --- SCAN AI LOGIC ---
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('receiptInput');
    
    dropZone.onclick = () => fileInput.click();
    fileInput.onchange = (e) => handleFile(e.target.files[0]);

    // Drag & Drop support
    dropZone.ondragover = (e) => { e.preventDefault(); dropZone.style.borderColor = 'var(--primary)'; };
    dropZone.ondragleave = (e) => { e.preventDefault(); dropZone.style.borderColor = 'var(--border-color)'; };
    dropZone.ondrop = (e) => { 
        e.preventDefault(); 
        dropZone.style.borderColor = 'var(--border-color)';
        handleFile(e.dataTransfer.files[0]); 
    };

    function handleFile(file) {
        if(file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
                document.getElementById('btnScan').style.display = 'inline-flex';
                document.querySelector('.upload-area p').innerText = file.name;
            };
            reader.readAsDataURL(file);
        }
    }

    function processImage() {
        const file = fileInput.files[0];
        if(!file) return alert('Pilih foto struk dulu!');

        // UI State
        document.getElementById('btnScan').disabled = true;
        document.getElementById('btnScan').innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses...';
        document.getElementById('scanPlaceholder').style.display = 'none';
        document.getElementById('scanLoading').style.display = 'block';
        document.getElementById('importForm').style.display = 'none';

        const formData = new FormData();
        formData.append('receipt_image', file);
        formData.append('_token', '{{ csrf_token() }}');

        fetch('{{ route("products.scan") }}', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            document.getElementById('btnScan').disabled = false;
            document.getElementById('btnScan').innerHTML = '<i class="fa-solid fa-wand-magic-sparkles"></i> Analisis Struk';
            document.getElementById('scanLoading').style.display = 'none';

            if(data.status === 'success') {
                renderScanResults(data.items);
                document.getElementById('importForm').style.display = 'block';
            } else {
                alert('Gagal: ' + data.message);
                document.getElementById('scanPlaceholder').style.display = 'block';
            }
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan koneksi.');
            document.getElementById('btnScan').disabled = false;
            document.getElementById('scanLoading').style.display = 'none';
        });
    }

    function renderScanResults(items) {
        const tbody = document.getElementById('scanResults');
        tbody.innerHTML = '';

        items.forEach((item, index) => {
            const row = `
                <tr>
                    <td><input type="text" name="products[${index}][name]" class="form-control" value="${item.name}" style="padding: 6px;"></td>
                    <td>
                        <input type="text" name="products[${index}][category]" class="form-control" value="${item.category || 'Umum'}" style="padding: 6px; border-color: var(--primary);">
                    </td>
                    <td><input type="number" name="products[${index}][buy_price]" class="form-control" value="${item.buy_price}" style="padding: 6px;"></td>
                    <td><input type="number" name="products[${index}][stock]" class="form-control" value="${item.stock}" style="padding: 6px; text-align: center;"></td>
                    <td>
                        <button type="button" onclick="this.closest('tr').remove()" class="btn btn-sm btn-danger btn-icon" title="Hapus baris">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </td>
                </tr>
            `;
            tbody.insertAdjacentHTML('beforeend', row);
        });
    }

    function submitImport() {
        const data = { products: [] };
        const rows = document.querySelectorAll('#scanResults tr');
        
        rows.forEach(row => {
            const inputs = row.querySelectorAll('input');
            if(inputs.length > 0) {
                data.products.push({
                    name: inputs[0].value,
                    category: inputs[1].value,
                    buy_price: inputs[2].value,
                    stock: inputs[3].value
                });
            }
        });

        if(data.products.length === 0) return alert('Tidak ada data untuk disimpan.');

        fetch('{{ route("products.import") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                alert(data.message);
                window.location.reload();
            } else {
                alert('Gagal menyimpan.');
            }
        });
    }
</script>
@endsection