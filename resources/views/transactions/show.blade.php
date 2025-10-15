<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Detail Transaksi #{{ $transaction->id }}</title>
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
        }
        .header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
        }
        h1 {
            font-size: 2em;
            margin-bottom: 10px;
        }
        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .card-title {
            font-size: 1.4em;
            color: #667eea;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            color: #666;
            font-weight: 500;
        }
        .info-value {
            color: #333;
            font-weight: 600;
        }
        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
        }
        .status-badge.pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-badge.paid {
            background: #d4edda;
            color: #155724;
        }
        .status-badge.failed {
            background: #f8d7da;
            color: #721c24;
        }
        .total-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-top: 20px;
        }
        .total-label {
            font-size: 1.1em;
            margin-bottom: 10px;
        }
        .total-amount {
            font-size: 2.5em;
            font-weight: bold;
        }
        .btn-back {
            display: inline-block;
            padding: 12px 24px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: opacity 0.3s ease;
            margin-top: 20px;
        }
        .btn-back:hover {
            opacity: 0.9;
        }
        .timestamp {
            color: #999;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧾 Detail Transaksi</h1>
            <p>Order ID: {{ $transaction->order_id ?? '#' . $transaction->id }}</p>
        </div>

        <div class="card">
            <div class="card-title">📦 Informasi Produk</div>
            <div class="info-row">
                <span class="info-label">Nama Produk</span>
                <span class="info-value">{{ $transaction->product->name ?? 'N/A' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Harga Satuan</span>
                <span class="info-value">Rp {{ number_format($transaction->product->price ?? 0, 0, ',', '.') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Jumlah</span>
                <span class="info-value">{{ $transaction->quantity }} unit</span>
            </div>
        </div>

        <div class="card">
            <div class="card-title">👤 Informasi Customer</div>
            <div class="info-row">
                <span class="info-label">Nama</span>
                <span class="info-value">{{ $transaction->customer->name ?? 'N/A' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $transaction->customer->email ?? 'N/A' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Telepon</span>
                <span class="info-value">{{ $transaction->customer->phone_number ?? 'N/A' }}</span>
            </div>
            @if($transaction->customer && $transaction->customer->address)
            <div class="info-row">
                <span class="info-label">Alamat</span>
                <span class="info-value">{{ $transaction->customer->address }}</span>
            </div>
            @endif
        </div>

        <div class="card">
            <div class="card-title">💳 Informasi Pembayaran</div>
            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">
                    <span class="status-badge {{ $transaction->status }}">
                        @if($transaction->status == 'pending')
                            ⏳ Menunggu Pembayaran
                        @elseif($transaction->status == 'paid')
                            ✅ Lunas
                        @else
                            ❌ Gagal
                        @endif
                    </span>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal Transaksi</span>
                <span class="info-value">{{ $transaction->created_at->format('d F Y, H:i') }} WIB</span>
            </div>
            @if($transaction->status == 'paid')
            <div class="info-row">
                <span class="info-label">Dibayar Pada</span>
                <span class="info-value">{{ $transaction->updated_at->format('d F Y, H:i') }} WIB</span>
            </div>
            @endif
        </div>

        <div class="card">
            <div class="total-section">
                <div class="total-label">Total Pembayaran</div>
                <div class="total-amount">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</div>
            </div>
        </div>

        <div style="text-align: center;">
            <a href="/transactions" class="btn-back">← Kembali ke Riwayat Transaksi</a>
        </div>
    </div>
</body>
</html>
