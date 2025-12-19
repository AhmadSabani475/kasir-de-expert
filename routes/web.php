<?php

use Illuminate\Support\Facades\Route;
use App\Models\Transaction;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/struk/{id}', function ($id) {
    $transaction = Transaction::with(['details.product', 'user'])->findOrFail($id);
    return view('struk', compact('transaction'));
})->name('struk.print');


Route::get('/laporan/cetak', function (Request $request) {
    $dari = $request->query('dari');
    $sampai = $request->query('sampai');

    // Ambil data transaksi LUNAS dalam rentang waktu
    $transactions = Transaction::where('status', 'lunas')
        ->whereDate('created_at', '>=', $dari)
        ->whereDate('created_at', '<=', $sampai)
        ->with('user') // ambil nama kasir
        ->get();

    $total_pendapatan = $transactions->sum('total_harga');

    return view('laporan-cetak', compact('transactions', 'total_pendapatan', 'dari', 'sampai'));
})->name('laporan.cetak');
