<?php

namespace App\Filament\Resources\VideoSections\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VideoSectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('background_image')
                    ->disk('public')
                    ->label('Görsel'),

                TextColumn::make('title')
                    ->label('Başlık (TR)')
                    ->getStateUsing(fn ($record) => $record->trans('title')),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
