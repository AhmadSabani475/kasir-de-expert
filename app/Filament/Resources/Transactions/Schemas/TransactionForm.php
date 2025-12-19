<?php

namespace App\Filament\Resources\Transactions\Schemas;

use App\Models\Product;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Component; // Tambahan penting

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        // Fungsi pembantu untuk hitung total secara paksa & akurat
        $calculateTotal = function ($get, $set) {
            // Ambil semua data di repeater
            $details = $get('details');

            if (!$details) {
                $set('total_harga', 0);
                return;
            }

            $total = 0;
            foreach ($details as $item) {
                // Hitung manual: Jumlah * Harga
                // Kita gunakan ?? 0 agar tidak error jika kosong
                $subtotal = ($item['jumlah'] ?? 0) * ($item['harga_satuan'] ?? 0);
                $total += $subtotal;
            }

            $set('total_harga', $total);
        };

        return $schema->components([
            Section::make('Informasi Transaksi')
                ->columns(2)
                ->components([
                    TextInput::make('nomor_transaksi')
                        ->default(fn() => 'TRX-' . now()->format('Ymd') . '-' . random_int(1000, 9999))
                        ->disabled()
                        ->dehydrated()
                        ->required(),

                    Select::make('user_id')
                        ->relationship('user', 'name')
                        ->label('Kasir')
                        ->default(fn() => auth()->id())
                        ->disabled()
                        ->dehydrated()
                        ->required(),

                    Select::make('metode_pembayaran')
                        ->options([
                            'tunai' => 'Tunai',
                            'transfer' => 'Transfer Bank',
                        ])
                        ->live()
                        ->required(),

                    DatePicker::make('created_at')
                        ->label('Tanggal')
                        ->default(now())
                        ->disabled()
                        ->dehydrated(),
                ]),

            Section::make('Keranjang Belanja')
                ->components([
                    Repeater::make('details')
                        ->relationship()
                        ->columns(12)
                        ->live()
                        // Saat baris dihapus, hitung ulang total
                        ->afterStateUpdated(function ($get, $set) use ($calculateTotal) {
                            $calculateTotal($get, $set);
                        })
                        ->schema([
                            Select::make('product_id')
                                ->relationship('product', 'nama_barang')
                                ->label('Produk')
                                ->required()
                                ->searchable()
                                ->preload()
                                ->live() // PENTING: Gunakan live biar langsung update
                                ->columnSpan(5)
                                ->afterStateUpdated(function ($state, $set, $get) use ($calculateTotal) {
                                    $product = Product::find($state);
                                    if ($product) {
                                        $set('harga_satuan', $product->harga);
                                        $set('jumlah', 1);
                                        $set('subtotal', $product->harga);
                                    }
                                    // Panggil hitung total setelah data diset
                                    $calculateTotal($get, $set);
                                }),

                            TextInput::make('jumlah')
                                ->numeric()
                                ->minValue(1)
                                ->live(onBlur: true) // PENTING: Update saat selesai ketik (onBlur) biar gak "ngaco"
                                ->columnSpan(2)
                                ->required()
                                ->afterStateUpdated(function ($state, $set, $get) use ($calculateTotal) {
                                    // 1. Hitung subtotal baris ini dulu
                                    $harga = $get('harga_satuan') ?? 0;
                                    $subtotal = $state * $harga;
                                    $set('subtotal', $subtotal);

                                    // 2. Hitung Total Keseluruhan
                                    // Kita panggil fungsi helper di atas
                                    $calculateTotal($get, $set);
                                }),

                            TextInput::make('harga_satuan')
                                ->numeric()
                                ->prefix('Rp')
                                ->readOnly()
                                ->dehydrated()
                                ->columnSpan(2),

                            TextInput::make('subtotal')
                                ->numeric()
                                ->prefix('Rp')
                                ->readOnly()
                                ->dehydrated()
                                ->columnSpan(3),
                        ])
                        ->addActionLabel('Tambah Barang')
                        ->reorderable(false),
                ]),

            Section::make('Pembayaran')
                ->columns(3) // Mengatur layout jadi 3 kolom
                ->components([
                    // 1. Pilihan Metode Pembayaran
                    Select::make('metode_pembayaran')
                        ->options([
                            'tunai' => 'Tunai',
                            'transfer' => 'Transfer Bank',
                        ])
                        ->live() // WAJIB ADA: Biar sistem tahu kapan harus munculkan QR
                        ->required()
                        ->columnSpanFull(), // Agar pilihan ini lebar penuh

                    // 2. Tampilan QR Code (Kode dari kamu)
                    \Filament\Forms\Components\Placeholder::make('qr_code_info')
                        ->label('Scan QRIS')
                        ->content(new \Illuminate\Support\HtmlString('
                <div style="text-align:center; padding: 10px; border: 1px dashed #ccc; border-radius: 8px; background: #f9f9f9;">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg" width="100" style="margin: 0 auto; display:block;">
                    <small style="color:red; font-weight:bold;">Silakan scan QR di atas</small>
                </div>
            '))
                        ->visible(fn($get) => $get('metode_pembayaran') === 'transfer')
                        ->columnSpanFull(),
                    // 4. Input Nominal
                    TextInput::make('total_harga')
                        ->numeric()
                        ->prefix('Rp')
                        ->readOnly()
                        ->reactive()
                        ->required(),

                    TextInput::make('uang_diterima')
                        ->numeric()
                        ->prefix('Rp')
                        ->live(onBlur: true)
                        ->visible(fn($get) => $get('metode_pembayaran') === 'tunai')
                        ->afterStateUpdated(function ($state, $get, $set) {
                            $total = $get('total_harga') ?? 0;
                            $bayar = is_numeric($state) ? $state : 0;
                            $kembalian = $bayar - $total;
                            $set('kembalian', $kembalian > 0 ? $kembalian : 0);
                        }),

                    TextInput::make('kembalian')
                        ->numeric()
                        ->prefix('Rp')
                        ->readOnly()
                        ->dehydrated(false)
                        ->visible(fn($get) => $get('metode_pembayaran') === 'tunai'),

                    Select::make('status')
                        ->options([
                            'pending' => 'Pending',
                            'lunas' => 'Lunas',
                        ])
                        ->default('lunas')
                        ->required(),
                ]),
        ]);
    }
}
