<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload; // Wajib di-import

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama Produk')
                ->required(),

            TextInput::make('price')
                ->label('Harga')
                ->numeric()
                ->prefix('Rp')
                ->required(),

            // Fitur Utama Manajemen Media
            FileUpload::make('image')
                ->label('Foto Produk')
                ->image() // Memastikan hanya file gambar
                ->disk('public') // Menyimpan ke storage/app/public
                ->directory('products') // Masuk ke folder products
                ->required(),
        ]);
    }
}