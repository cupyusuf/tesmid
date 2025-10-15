<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Riwayat Transaksi - Toko Laptop Online</title>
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
        .btn-back {
            padding: 12px 24px;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: opacity 0.3s ease;
        }
        .btn-back:hover {
            opacity: 0.9;
        }
        .transactions-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        tr:hover {
            background: #f8f9fa;
        }
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: bold;
            display: inline-block;
        }
        .status.pending {
            background: #fff3cd;
            color: #856404;
        }
        .status.paid {
            background: #d4edda;
            color: #155724;
        }
        .status.failed {
            background: #f8d7da;
            color: #721c24;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        .empty-state-icon {
            font-size: 4em;
            margin-bottom: 20px;
        }
        .btn-detail {
            padding: 8px 16px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.9em;
            transition: opacity 0.3s ease;
        }
        .btn-detail:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 Riwayat Transaksi</h1>
            <a href="/" class="btn-back">← Kembali ke Toko</a>
        </div>

        <div class="transactions-table">
            @if($transactions->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>ID Order</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Customer</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $transaction)
                    <tr>
                        <td><strong>{{ $transaction->order_id ?? '#' . $transaction->id }}</strong></td>
                        <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $transaction->product->name ?? 'N/A' }}</td>
                        <td>{{ $transaction->customer->name ?? 'N/A' }}</td>
                        <td>{{ $transaction->quantity }} unit</td>
                        <td><strong>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</strong></td>
                        <td>
                            <span class="status {{ $transaction->status }}">
                                @if($transaction->status == 'pending')
                                    ⏳ Pending
                                @elseif($transaction->status == 'paid')
                                    ✅ Paid
                                @else
                                    ❌ Failed
                                @endif
                            </span>
                        </td>
                        <td>
                            <a href="/transactions/{{ $transaction->id }}" class="btn-detail">Detail</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <h2>Belum Ada Transaksi</h2>
                <p>Mulai berbelanja untuk melihat riwayat transaksi Anda</p>
            </div>
            @endif
        </div>
    </div>
</body>
</html>
