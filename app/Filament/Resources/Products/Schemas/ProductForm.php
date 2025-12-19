<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('kode_barang')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('nama_barang')
                    ->required(),
                TextInput::make('stok')
                    ->numeric()
                    ->default(0)
                    ->required(),
                TextInput::make('harga')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),
                FileUpload::make('gambar')
                    ->disk('public')
                    ->directory('products')
                    ->visibility('public')
                    ->preserveFilenames()
                    ->image(),
            ]);
    }
}
