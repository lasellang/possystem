@extends('layouts.app')

@section('title', 'Point of Sale')

@section('content')
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; height: calc(100vh - 100px);">
    
    <!-- LEFT COLUMN: Product List -->
    <div style="display: flex; flex-direction: column; gap: 20px; overflow: hidden;">
        <!-- Filter Bar -->
        <div class="card" style="margin-bottom: 0; padding: 15px; display: flex; gap: 10px;">
            <input type="text" id="searchPos" class="form-control" placeholder="Cari produk..." onkeyup="filterProducts()">
            <select id="catFilter" class="form-control" style="width: 150px;" onchange="filterProducts()">
                <option value="all">Semua</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Product Grid -->
        <div style="overflow-y: auto; flex: 1; padding-bottom: 20px;">
            <div id="productGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 16px;">
                @foreach($products as $product)
                <div class="product-card" 
                     data-name="{{ strtolower($product->name) }}" 
                     data-cat="{{ $product->category_id }}"
                     onclick="addToCart({{ $product }})">
                    
                    <div style="height: 100px; background: #f1f5f9; border-radius: 12px; margin-bottom: 10px; overflow: hidden;">
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <div style="display: flex; align-items: center; justify-content: center; height: 100%; color: #94a3b8;">
                                <i class="fa-solid fa-image fa-2x"></i>
                            </div>
                        @endif
                    </div>
                    <div style="font-weight: 600; font-size: 14px; margin-bottom: 5px; line-height: 1.2;">{{ $product->name }}</div>
                    <div style="color: var(--primary); font-weight: 700;">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</div>
                    <div style="font-size: 11px; color: var(--gray);">Stok: {{ $product->stock }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- RIGHT COLUMN: Cart & Checkout -->
    <div class="card" style="margin-bottom: 0; display: flex; flex-direction: column; height: 100%;">
        <div class="card-header" style="border-bottom: 1px solid #f1f5f9; padding-bottom: 15px;">
            <h3 class="card-title"><i class="fa-solid fa-cart-shopping"></i> Keranjang</h3>
            <button onclick="clearCart()" class="btn btn-sm btn-outline text-danger">Reset</button>
        </div>
        
        <!-- Cart Items -->
        <div id="cartItems" style="flex: 1; overflow-y: auto; padding-right: 5px;">
            <!-- JS will populate this -->
            <div style="text-align: center; color: var(--gray); margin-top: 50px;">
                Keranjang Kosong
            </div>
        </div>

        <!-- Totals & Pay -->
        <div style="border-top: 2px dashed #e2e8f0; padding-top: 20px; margin-top: auto;">
            <div class="summary-row"><span>Subtotal</span> <span id="summarySubtotal">0</span></div>
            <div class="summary-row"><span>PPN (11%)</span> <span id="summaryTax">0</span></div>
            <div class="summary-row total"><span>Total</span> <span id="summaryTotal">0</span></div>

            <button onclick="openPaymentModal()" class="btn-pay">
                BAYAR SEKARANG
            </button>
        </div>
    </div>
</div>

<!-- Modal Pembayaran -->
<div id="paymentModal" class="modal-overlay" style="display: none;">
    <div class="modal-content" style="max-width: 400px;">
        <div class="modal-header">
            <h3>Pembayaran</h3>
            <button onclick="closeModal()" class="close-btn">&times;</button>
        </div>
        <div style="text-align: center; margin-bottom: 20px;">
            <div style="font-size: 13px; color: var(--gray);">Total Tagihan</div>
            <div style="font-size: 32px; font-weight: 800; color: var(--primary);" id="modalTotal">0</div>
        </div>
        
        <div class="form-group">
            <label class="form-label">Metode Pembayaran</label>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <button type="button" class="pay-method active" onclick="setMethod(this, 'cash')">
                    <i class="fa-solid fa-money-bill"></i> Tunai
                </button>
                <button type="button" class="pay-method" onclick="setMethod(this, 'bank_transfer')">
                    <i class="fa-solid fa-building-columns"></i> Transfer
                </button>
                <button type="button" class="pay-method" onclick="setMethod(this, 'qris')">
                    <i class="fa-solid fa-qrcode"></i> QRIS
                </button>
                <button type="button" class="pay-method" onclick="setMethod(this, 'ewallet')">
                    <i class="fa-solid fa-wallet"></i> E-Wallet
                </button>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Uang Diterima (Cash)</label>
            <input type="number" id="payAmount" class="form-control" style="font-size: 18px; font-weight: bold;" onkeyup="calcChange()">
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; font-weight: 600;">
            <span>Kembalian:</span>
            <span id="changeAmount" class="text-success">0</span>
        </div>

        <button onclick="processCheckout()" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 16px;">
            PROSES TRANSAKSI
        </button>
    </div>
</div>

<style>
    .product-card { background: white; border: 1px solid #f1f5f9; padding: 12px; border-radius: 16px; cursor: pointer; transition: 0.2s; }
    .product-card:hover { transform: translateY(-3px); box-shadow: var(--shadow); border-color: var(--primary-light); }
    
    .cart-item { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9; }
    .qty-control { display: flex; align-items: center; gap: 8px; background: #f8fafc; padding: 4px; border-radius: 8px; }
    .qty-btn { width: 24px; height: 24px; border: none; background: white; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    
    .summary-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px; color: var(--gray); }
    .summary-row.total { font-size: 18px; font-weight: 700; color: var(--dark); margin-top: 15px; border-top: 1px solid #e2e8f0; padding-top: 15px; }
    
    .btn-pay { width: 100%; background: var(--primary); color: white; border: none; padding: 16px; border-radius: 12px; font-weight: 700; margin-top: 20px; cursor: pointer; transition: 0.3s; }
    .btn-pay:hover { background: var(--primary-dark); letter-spacing: 1px; }

    .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 999; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(5px); }
    .modal-content { background: white; padding: 24px; border-radius: 20px; width: 90%; animation: popIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
    
    .pay-method { background: #f1f5f9; border: 2px solid transparent; padding: 10px; border-radius: 10px; cursor: pointer; font-size: 12px; font-weight: 600; display: flex; flex-direction: column; align-items: center; gap: 5px; transition: 0.2s; }
    .pay-method.active { background: #e0e7ff; border-color: var(--primary); color: var(--primary); }
    .pay-method i { font-size: 18px; }

    @keyframes popIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }

    /* ... style lama ... */

    /* OVERRIDE FOR DARK THEME */
    .product-card {
        background: rgba(255, 255, 255, 0.03); /* Transparan gelap */
        border: 1px solid var(--border-color);
        color: white;
    }
    .product-card:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: var(--primary);
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(168, 85, 247, 0.2);
    }
    .product-card img {
        opacity: 0.8;
        transition: 0.3s;
    }
    .product-card:hover img {
        opacity: 1;
    }

    .qty-control {
        background: rgba(0,0,0,0.3);
        border: 1px solid var(--border-color);
    }
    .qty-btn {
        background: var(--primary);
        color: white;
        border: none;
    }
    
    .pay-method {
        background: rgba(0,0,0,0.2);
        color: var(--text-muted);
        border: 1px solid var(--border-color);
    }
    .pay-method.active {
        background: rgba(168, 85, 247, 0.2);
        border-color: var(--primary);
        color: white;
    }
    
    /* Modal Dark Override */
    .modal-content {
        background: #1e1633; /* Solid dark purple agar tulisan terbaca */
        border: 1px solid var(--primary);
        color: white;
    }
</style>

<script>
    let cart = [];
    let currentMethod = 'cash';
    let grandTotal = 0;

    // --- CART LOGIC ---
    function addToCart(product) {
        let item = cart.find(i => i.id === product.id);
        if (item) {
            if (item.qty < product.stock) {
                item.qty++;
            } else {
                alert('Stok tidak mencukupi!');
            }
        } else {
            cart.push({
                id: product.id,
                name: product.name,
                price: product.sell_price,
                stock: product.stock,
                qty: 1
            });
        }
        renderCart();
    }

    function updateQty(id, change) {
        let item = cart.find(i => i.id === id);
        if (item) {
            let newQty = item.qty + change;
            if (newQty > 0 && newQty <= item.stock) {
                item.qty = newQty;
            } else if (newQty <= 0) {
                cart = cart.filter(i => i.id !== id);
            } else {
                alert('Mencapai batas stok!');
            }
        }
        renderCart();
    }

    function renderCart() {
        let html = '';
        let subtotal = 0;

        if(cart.length === 0) {
            document.getElementById('cartItems').innerHTML = 
                '<div style="text-align: center; color: var(--gray); margin-top: 50px;"><i class="fa-solid fa-basket-shopping" style="font-size: 40px; margin-bottom:10px;"></i><br>Keranjang Kosong</div>';
            
            document.getElementById('summarySubtotal').innerText = 0;
            document.getElementById('summaryTax').innerText = 0;
            document.getElementById('summaryTotal').innerText = 0;
            grandTotal = 0;
            return;
        }

        cart.forEach(item => {
            let total = item.price * item.qty;
            subtotal += total;
            html += `
                <div class="cart-item">
                    <div>
                        <div style="font-weight: 600; font-size: 13px;">${item.name}</div>
                        <div style="font-size: 12px; color: var(--gray);">Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</div>
                    </div>
                    <div style="display:flex; align-items:center; gap: 10px;">
                         <div class="qty-control">
                            <button class="qty-btn" onclick="updateQty(${item.id}, -1)">-</button>
                            <span style="font-size: 13px; font-weight: 600; width: 20px; text-align: center;">${item.qty}</span>
                            <button class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
                        </div>
                        <div style="font-weight: 600; font-size: 13px;">${new Intl.NumberFormat('id-ID').format(total)}</div>
                    </div>
                </div>
            `;
        });

        document.getElementById('cartItems').innerHTML = html;

        let tax = subtotal * 0.11;
        grandTotal = subtotal + tax;

        document.getElementById('summarySubtotal').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal);
        document.getElementById('summaryTax').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(tax);
        document.getElementById('summaryTotal').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(grandTotal);
    }

    function clearCart() {
        cart = [];
        renderCart();
    }

    // --- SEARCH FILTER ---
    function filterProducts() {
        let term = document.getElementById('searchPos').value.toLowerCase();
        let cat = document.getElementById('catFilter').value;
        let cards = document.querySelectorAll('.product-card');

        cards.forEach(card => {
            let name = card.getAttribute('data-name');
            let cardCat = card.getAttribute('data-cat');
            
            let matchName = name.includes(term);
            let matchCat = (cat === 'all') || (cat == cardCat);

            if (matchName && matchCat) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // --- PAYMENT MODAL ---
    function openPaymentModal() {
        if(cart.length === 0) return alert('Keranjang masih kosong!');
        
        document.getElementById('modalTotal').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(grandTotal);
        document.getElementById('paymentModal').style.display = 'flex';
        document.getElementById('payAmount').value = '';
        document.getElementById('changeAmount').innerText = '0';
        document.getElementById('payAmount').focus();
    }

    function closeModal() {
        document.getElementById('paymentModal').style.display = 'none';
    }

    function setMethod(el, method) {
        document.querySelectorAll('.pay-method').forEach(b => b.classList.remove('active'));
        el.classList.add('active');
        currentMethod = method;
        
        // Auto fill amount for non-cash
        if(method !== 'cash') {
            document.getElementById('payAmount').value = grandTotal;
            calcChange();
        } else {
             document.getElementById('payAmount').value = '';
        }
    }

    function calcChange() {
        let pay = parseFloat(document.getElementById('payAmount').value) || 0;
        let change = pay - grandTotal;
        document.getElementById('changeAmount').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(change);
        
        if (change < 0) document.getElementById('changeAmount').style.color = 'red';
        else document.getElementById('changeAmount').style.color = 'var(--success)';
    }

    // --- PROCESS CHECKOUT ---
    function processCheckout() {
        let pay = parseFloat(document.getElementById('payAmount').value) || 0;
        
        if (pay < grandTotal) {
            alert('Pembayaran kurang!');
            return;
        }

        // Prepare Data
        let data = {
            cart: cart,
            cash_amount: pay,
            payment_method: currentMethod,
            _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        };

        // Send to Server
        fetch('{{ route("pos.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                closeModal();
                clearCart();
                // Opsi Print Struk
                if(confirm('Transaksi Berhasil! Cetak Struk?')) {
                    window.open('/transactions/' + data.transaction_id + '/print', '_blank');
                }
                window.location.reload(); // Refresh untuk update stok
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan sistem.');
        });
    }
</script>
@endsection