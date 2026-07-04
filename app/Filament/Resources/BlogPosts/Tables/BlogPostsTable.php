<?php

namespace App\Filament\Resources\BlogPosts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class BlogPostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->disk('public')
                    ->label('Görsel'),

                TextColumn::make('title')
                    ->label('Başlık (TR)')
                    ->getStateUsing(fn ($record) => $record->trans('title')),

                TextColumn::make('tag')
                    ->label('Etiket (TR)')
                    ->badge()
                    ->getStateUsing(fn ($record) => $record->trans('tag')),

                TextColumn::make('published_at')
                    ->label('Tarih')
                    ->date('d.m.Y')
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('Yayında'),
            ])
            ->defaultSort('published_at', 'desc')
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
