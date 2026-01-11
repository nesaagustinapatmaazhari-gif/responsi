<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn; // Wajib di-import

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            // Menampilkan foto kecil di tabel admin
            ImageColumn::make('image')
                ->label('Foto')
                ->rounded(),

            TextColumn::make('name')
                ->label('Nama Produk')
                ->searchable(),

            TextColumn::make('price')
                ->label('Harga')
                ->money('IDR'),
        ]);
    }
}