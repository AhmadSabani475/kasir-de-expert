<?php

namespace App\Filament\Resources\Transactions\Pages;

use App\Filament\Resources\Transactions\TransactionResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreateTransaction extends CreateRecord
{
    protected static string $resource = TransactionResource::class;
    // Fungsi ini jalan OTOMATIS setelah tombol "Create" ditekan
    // Variabel penanda apakah user klik tombol cetak
    public $isPrinting = false;

    // 1. Definisikan tombol-tombol di form
    protected function getFormActions(): array
    {
        return [
            // Tombol Simpan Biasa (Bawaan)
            $this->getCreateFormAction(),

            // Tombol Baru: Simpan & Cetak
            Action::make('saveAndPrint')
                ->label('Simpan & Cetak')
                ->icon('heroicon-o-printer')
                ->color('success') // Warna Hijau
                ->action('createAndPrint'), // Memanggil fungsi createAndPrint di bawah

            // Tombol Batal
            $this->getCancelFormAction(),
        ];
    }

    // 2. Logika saat tombol "Simpan & Cetak" diklik
    public function createAndPrint()
    {
        $this->isPrinting = true; // Set penanda jadi TRUE
        $this->create();          // Jalankan proses simpan bawaan Filament
    }

    // 3. Logika Redirect setelah simpan
    protected function getRedirectUrl(): string
    {
        // Jika user tadi klik "Simpan & Cetak", arahkan ke struk
        if ($this->isPrinting && $this->record) {
            return route('struk.print', ['id' => $this->record->id]);
        }

        // Jika tidak, kembali ke halaman index biasa
        return $this->getResource()::getUrl('index');
    }

    // 4. Logika Potong Stok (Kode sebelumnya tetap ada)
    protected function afterCreate(): void
    {
        $transaction = $this->record;
        foreach ($transaction->details as $detail) {
            $product = $detail->product;
            if ($product) {
                $product->stok = $product->stok - $detail->jumlah;
                $product->save();
            }
        }
    }
}
