<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout - {{ $product->name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        .product-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .product-summary h2 {
            color: #667eea;
            margin-bottom: 15px;
        }
        .product-detail {
            margin-bottom: 10px;
            color: #666;
        }
        .product-detail strong {
            color: #333;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s ease;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .quantity-btn {
            width: 40px;
            height: 40px;
            border: 2px solid #667eea;
            background: white;
            color: #667eea;
            font-size: 1.5em;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .quantity-btn:hover {
            background: #667eea;
            color: white;
        }
        .quantity-input {
            width: 80px;
            text-align: center;
            font-weight: bold;
        }
        .total-price {
            background: #667eea;
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
        }
        .total-price h3 {
            margin-bottom: 10px;
        }
        .total-price .amount {
            font-size: 2em;
            font-weight: bold;
        }
        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            transition: opacity 0.3s ease;
        }
        .btn-submit:hover {
            opacity: 0.9;
        }
        .btn-back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #667eea;
            text-decoration: none;
        }
        .btn-back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛒 Checkout Produk</h1>

        <div class="product-summary">
            <h2>{{ $product->name }}</h2>
            <div class="product-detail"><strong>Deskripsi:</strong> {{ $product->description }}</div>
            <div class="product-detail"><strong>Harga Satuan:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}</div>
            <div class="product-detail"><strong>Stok Tersedia:</strong> {{ $product->stock }} unit</div>
        </div>

        <form id="checkout-form">
            <input type="hidden" name="product_id" value="{{ $product->id }}" />
            <input type="hidden" id="unit-price" value="{{ $product->price }}" />

            <div class="form-group">
                <label>Pilih Customer</label>
                <select name="customer_id" id="customer-select" required>
                    <option value="">-- Pilih Customer --</option>
                    @foreach($customers as $customer)
                    <option value="{{ $customer->id }}"
                            data-name="{{ $customer->name }}"
                            data-email="{{ $customer->email }}"
                            data-phone="{{ $customer->phone_number }}">
                        {{ $customer->name }} ({{ $customer->email }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" id="customer-name" required />
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="customer-email" required />
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="tel" name="phone_number" id="customer-phone" required />
            </div>

            <div class="form-group">
                <label>Jumlah</label>
                <div class="quantity-selector">
                    <button type="button" class="quantity-btn" onclick="changeQuantity(-1)">-</button>
                    <input type="number" name="quantity" id="quantity" class="quantity-input" value="1" min="1" max="{{ $product->stock }}" required readonly />
                    <button type="button" class="quantity-btn" onclick="changeQuantity(1)">+</button>
                </div>
            </div>

            <div class="total-price">
                <h3>Total Pembayaran</h3>
                <div class="amount" id="total-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
            </div>

            <input type="hidden" name="total_price" id="total-price-input" value="{{ $product->price }}" />

            <button type="button" class="btn-submit" id="pay-button">💳 Bayar Sekarang</button>
        </form>

        <a href="/" class="btn-back">← Kembali ke Daftar Produk</a>
    </div>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        const unitPrice = parseFloat(document.getElementById('unit-price').value);
        const maxStock = {{ $product->stock }};

        // Auto fill customer data when selected
        document.getElementById('customer-select').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            document.getElementById('customer-name').value = selected.dataset.name || '';
            document.getElementById('customer-email').value = selected.dataset.email || '';
            document.getElementById('customer-phone').value = selected.dataset.phone || '';
        });

        function changeQuantity(delta) {
            const quantityInput = document.getElementById('quantity');
            let newValue = parseInt(quantityInput.value) + delta;

            if (newValue < 1) newValue = 1;
            if (newValue > maxStock) newValue = maxStock;

            quantityInput.value = newValue;
            updateTotal();
        }

        function updateTotal() {
            const quantity = parseInt(document.getElementById('quantity').value);
            const total = unitPrice * quantity;

            document.getElementById('total-price').textContent =
                'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('total-price-input').value = total;
        }

        document.getElementById('quantity').addEventListener('change', updateTotal);

        document.getElementById('pay-button').addEventListener('click', async function () {
            const form = document.getElementById('checkout-form');
            const formData = new FormData(form);
            const body = {};
            formData.forEach((v, k) => body[k] = v);

            // Validation
            if (!body.customer_id || !body.name || !body.email || !body.phone_number) {
                alert('Mohon lengkapi semua data customer!');
                return;
            }

            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            try {
                const res = await fetch('/checkout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify(body)
                });

                const json = await res.json();

                if (!res.ok) {
                    throw new Error(json.message || 'Terjadi kesalahan');
                }

                const snapToken = json.snap_token;

                window.snap.pay(snapToken, {
                    onSuccess: function(result){
                        alert('Pembayaran berhasil!');
                        console.log('success', result);
                        window.location.href = '/payment/success';
                    },
                    onPending: function(result){
                        alert('Menunggu pembayaran...');
                        console.log('pending', result);
                        window.location.href = '/payment/pending';
                    },
                    onError: function(result){
                        alert('Pembayaran gagal!');
                        console.log('error', result);
                    },
                    onClose: function(){
                        console.log('Customer menutup popup tanpa menyelesaikan pembayaran');
                    }
                });
            } catch (error) {
                alert('Error: ' + error.message);
                console.error(error);
            }
        });
    </script>
</body>
</html>
