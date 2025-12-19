<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
// PERBAIKAN 1: Ganti Import Form jadi Schema
use Filament\Schemas\Schema;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Schemas\Components\Section as ComponentsSection;

class LaporanPenjualan extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Laporan Penjualan';
    protected string $view = 'filament.pages.laporan-penjualan';

    public ?array $data = [];

    public function mount(): void
    {
        // Pastikan form terisi saat halaman dimuat
        $this->form->fill();
    }

    // PERBAIKAN 2: Ubah Type Hint dari 'Form' menjadi 'Schema'
    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                ComponentsSection::make('Pilih Periode Laporan')
                    ->description('Silakan tentukan tanggal awal dan akhir laporan yang ingin dicetak.')
                    ->schema([
                        DatePicker::make('dari_tanggal')
                            ->label('Dari Tanggal')
                            ->required()
                            ->default(now()->startOfMonth()),

                        DatePicker::make('sampai_tanggal')
                            ->label('Sampai Tanggal')
                            ->required()
                            ->default(now()),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function cetak()
    {
        $data = $this->form->getState();

        return redirect()->route('laporan.cetak', [
            'dari' => $data['dari_tanggal'],
            'sampai' => $data['sampai_tanggal'],
        ]);
    }
}
