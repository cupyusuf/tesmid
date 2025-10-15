<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Toko Laptop Online - Daftar Produk</title>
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
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        h1 {
            color: white;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        .btn-transactions {
            padding: 12px 24px;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: opacity 0.3s ease;
        }
        .btn-transactions:hover {
            opacity: 0.9;
        }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }
        .product-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4em;
        }
        .product-info {
            padding: 20px;
        }
        .product-name {
            font-size: 1.4em;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        .product-description {
            color: #666;
            font-size: 0.95em;
            line-height: 1.5;
            margin-bottom: 15px;
            min-height: 60px;
        }
        .product-price {
            font-size: 1.8em;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }
        .product-stock {
            color: #28a745;
            font-size: 0.9em;
            margin-bottom: 15px;
        }
        .product-stock.low {
            color: #ffc107;
        }
        .product-stock.out {
            color: #dc3545;
        }
        .btn-buy {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: opacity 0.3s ease;
        }
        .btn-buy:hover {
            opacity: 0.9;
        }
        .btn-buy:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🛒 Toko Laptop Online</h1>
            <a href="/transactions" class="btn-transactions">📋 Riwayat Transaksi</a>
        </div>

        <div class="products-grid">
            @foreach($products as $product)
            <div class="product-card">
                <div class="product-image">💻</div>
                <div class="product-info">
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-description">{{ $product->description }}</div>
                    <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <div class="product-stock {{ $product->stock < 5 ? 'low' : '' }} {{ $product->stock == 0 ? 'out' : '' }}">
                        @if($product->stock > 0)
                            Stock: {{ $product->stock }} unit
                        @else
                            Stok Habis
                        @endif
                    </div>
                    <form action="/checkout/{{ $product->id }}" method="GET">
                        <button type="submit" class="btn-buy" {{ $product->stock == 0 ? 'disabled' : '' }}>
                            {{ $product->stock > 0 ? 'Beli Sekarang' : 'Stok Habis' }}
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>
