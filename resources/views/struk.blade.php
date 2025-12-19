<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            /* Font ala struk */
            width: 300px;
            /* Lebar kertas thermal 80mm/58mm */
            margin: 0 auto;
            padding: 10px;
            font-size: 12px;
        }

        .header,
        .footer {
            text-align: center;
            margin-bottom: 10px;
        }

        .line {
            border-bottom: 1px dashed #000;
            margin: 5px 0;
        }

        .item {
            display: flex;
            justify-content: space-between;
        }

        .total-section {
            margin-top: 10px;
        }

        .flex-between {
            display: flex;
            justify-content: space-between;
        }

        /* Hilangkan tombol print saat dicetak */
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="header">
        <strong>TOKO SERBA ADA</strong><br>
        Jl. Contoh No. 123, Kota Kita<br>
        Telp: 0812-3456-7890
    </div>

    <div class="line"></div>

    <div>
        No: {{ $transaction->nomor_transaksi }}<br>
        Tgl: {{ $transaction->created_at->format('d-m-Y H:i') }}<br>
        Kasir: {{ $transaction->user->name }}
    </div>

    <div class="line"></div>

    @foreach ($transaction->details as $detail)
        <div style="margin-bottom: 5px;">
            <div>{{ $detail->product->nama_barang }}</div>
            <div class="item">
                <span>{{ $detail->jumlah }} x {{ number_format($detail->harga_satuan, 0, ',', '.') }}</span>
                <span>{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
    @endforeach

    <div class="line"></div>

    <div class="total-section">
        <div class="flex-between">
            <strong>Total:</strong>
            <strong>Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</strong>
        </div>

        @if ($transaction->metode_pembayaran == 'tunai')
            <div class="flex-between">
                <span>Tunai:</span>
                <span>Rp {{ number_format($transaction->uang_diterima, 0, ',', '.') }}</span>
            </div>
            <div class="flex-between">
                <span>Kembali:</span>
                <span>Rp
                    {{ number_format($transaction->uang_diterima - $transaction->total_harga, 0, ',', '.') }}</span>
            </div>
        @else
            <div class="flex-between">
                <span>Metode:</span>
                <span>{{ ucfirst($transaction->metode_pembayaran) }}</span>
            </div>
        @endif
    </div>

    <div class="line"></div>
    <div class="footer">
        Terima Kasih atas Kunjungan Anda<br>
        Barang yang dibeli tidak dapat ditukar
    </div>

    <button class="no-print" style="margin-top:20px; width:100%" onclick="window.print()">Cetak Lagi</button>
    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">Cetak Lagi</button>

        <br><br>

        <a href="/admin/transactions/create"
            style="text-decoration: none; background: #333; color: white; padding: 10px 20px; border-radius: 5px;">
            Kembali ke Kasir
        </a>
    </div>
</body>

</html>
