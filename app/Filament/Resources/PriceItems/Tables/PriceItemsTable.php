<?php

namespace App\Filament\Resources\PriceItems\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PriceItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category.name')
                    ->label('Kategori (TR)')
                    ->badge()
                    ->getStateUsing(fn ($record) => $record->category?->trans('name')),

                TextColumn::make('name')
                    ->label('Hizmet Adı (TR)')
                    ->getStateUsing(fn ($record) => $record->trans('name')),

                TextColumn::make('price')
                    ->label('Fiyat')
                    ->money('TRY'),

                TextColumn::make('sort_order')
                    ->label('Sıra')
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
