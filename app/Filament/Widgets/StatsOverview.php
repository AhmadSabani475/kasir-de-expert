<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    // Agar widget ini update otomatis setiap 5 detik (opsional)
    protected  ?string $pollingInterval = '15s';

    protected function getStats(): array
    {
        // Hitung Total Pendapatan (Hanya yang Lunas)
        $pemasukan = Transaction::where('status', 'lunas')->sum('total_harga');

        // Hitung Transaksi Hari Ini
        $transaksiHariIni = Transaction::whereDate('created_at', today())->count();

        // Hitung Stok Menipis (Misal di bawah 5)
        $stokMenipis = \App\Models\Product::where('stok', '<', 5)->count();

        return [
            Stat::make('Total Pendapatan', 'Rp ' . number_format($pemasukan, 0, ',', '.'))
                ->description('Semua transaksi lunas')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Transaksi Hari Ini', $transaksiHariIni . ' Transaksi')
                ->description('Penjualan hari ini')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('primary'),

            Stat::make('Stok Menipis', $stokMenipis . ' Barang')
                ->description('Segera restock barang')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
        ];
    }
}
